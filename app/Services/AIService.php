<?php

namespace App\Services;

use App\Models\Account;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected string $apiKey;
    protected string $model;
    protected string $mcpBaseUrl;

    public function __construct()
    {
        $this->apiKey = config('ai.gemini_key') ?? '';
        $this->model = config('ai.model', 'gemini-1.5-flash');
        // Assume MCP Server runs on localhost port 3000
        $this->mcpBaseUrl = env('MCP_SERVER_URL', 'http://localhost:3000');
    }

    /**
     * Send user message to Gemini, handle tool calls, and log session data.
     */
    public function chat(Account $user, string $message, int $sessionId, array $context = []): array
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException("Gemini API key is unconfigured.");
        }

        // 1. Retrieve history records from database (limit to 10 messages for token context efficiency)
        $history = $this->loadSessionHistory($sessionId);

        // 2. Fetch tool definitions from MCP Server
        $mcpTools = $this->fetchMcpTools();

        // 3. Formulate system instructions incorporating role and UI contexts
        $systemInstruction = $this->buildSystemInstruction($user, $context);

        // 4. Append the new message to current contents request
        $contents = $history;
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        // Save User Message
        DB::table('ai_chat_messages')->insert([
            'session_id' => $sessionId,
            'sender' => 'user',
            'text' => $message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Query Gemini and process potential recursive tool-calling loop (Max depth of 5 turns)
        $aiResponseText = '';
        $richData = null;
        $loopCount = 0;
        $maxLoops = 5;

        while ($loopCount < $maxLoops) {
            $response = $this->callGeminiApi($contents, $mcpTools, $systemInstruction);

            if (!$response || !isset($response['candidates'][0]['content'])) {
                throw new \RuntimeException("Gemini API returned an empty or invalid response.");
            }

            $candidate = $response['candidates'][0];
            $modelContent = $candidate['content'];
            
            // Ensure functionCall args are encoded as JSON objects instead of empty lists
            if (isset($modelContent['parts'])) {
                foreach ($modelContent['parts'] as &$part) {
                    if (isset($part['functionCall'])) {
                        $part['functionCall']['args'] = empty($part['functionCall']['args'])
                            ? (object)[]
                            : (object)$part['functionCall']['args'];
                    }
                }
                unset($part);
            }

            // Add current model response context back to conversation thread list
            $contents[] = $modelContent;

            // Check if model requested a tool execution (Function Call)
            $hasFunctionCall = false;
            foreach ($modelContent['parts'] ?? [] as $part) {
                if (isset($part['functionCall'])) {
                    $hasFunctionCall = true;
                    $functionCall = $part['functionCall'];
                    
                    // Execute tool via MCP Server
                    $toolName = $functionCall['name'];
                    $toolArgs = $functionCall['args'] ?? [];

                    $toolResult = $this->executeMcpTool($toolName, (array)$toolArgs, $user->id);

                    // Add function response to thread
                    $contents[] = [
                        'role' => 'function',
                        'parts' => [
                            [
                                'functionResponse' => [
                                    'name' => $toolName,
                                    'response' => (object)$toolResult
                                ]
                            ]
                        ]
                    ];

                    // Extract structured card data if provided by the tool response
                    if (isset($toolResult['result'])) {
                        $richData = $toolResult['result'];
                    }
                }
            }

            if (!$hasFunctionCall) {
                // If no tool call was requested, model returned final text response
                $aiResponseText = '';
                foreach ($modelContent['parts'] ?? [] as $part) {
                    if (isset($part['text'])) {
                        $aiResponseText .= $part['text'];
                    }
                }
                break;
            }

            $loopCount++;
        }

        // Save AI Response
        DB::table('ai_chat_messages')->insert([
            'session_id' => $sessionId,
            'sender' => 'ai',
            'text' => $aiResponseText,
            'rich_data' => $richData ? json_encode($richData) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'text' => $aiResponseText,
            'rich_data' => $richData
        ];
    }

    /**
     * Retrieve tool definitions from MCP Server.
     */
    protected function fetchMcpTools(): array
    {
        try {
            $response = Http::timeout(3)->get("{$this->mcpBaseUrl}/mcp/tools");
            if ($response->successful()) {
                return $response->json('tools') ?? [];
            }
        } catch (\Exception $e) {
            Log::warning('Failed to connect to MCP Server tools directory: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Forward function execution to local Node.js MCP Server.
     */
    protected function executeMcpTool(string $name, array $args, int $userId): array
    {
        try {
            $response = Http::timeout(5)
                ->post("{$this->mcpBaseUrl}/mcp/tools/execute", [
                    'tool' => $name,
                    'arguments' => $args,
                    'user_id' => $userId
                ]);

            if ($response->successful()) {
                return $response->json() ?? [];
            }
            return ['error' => 'Tool execution failed: ' . $response->body()];
        } catch (\Exception $e) {
            return ['error' => 'Failed to connect to MCP executor: ' . $e->getMessage()];
        }
    }

    /**
     * Send HTTP payload to the Google Gemini endpoint.
     */
    protected function callGeminiApi(array $contents, array $tools, string $systemInstruction): array
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException("Gemini API key is unconfigured.");
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";

        $payload = [
            'contents' => $contents,
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]]
            ]
        ];

        // Format tools in Gemini-compatible format if registered
        if (!empty($tools)) {
            $payload['tools'] = [
                ['functionDeclarations' => $tools]
            ];
        }

        $response = Http::post($url, $payload);

        if ($response->failed()) {
            Log::error('Gemini API call failed: ' . $response->body());
            throw new \RuntimeException("Gemini API call failed: " . ($response->json('error.message') ?? $response->body() ?? 'Unknown error'));
        }

        return $response->json() ?? [];
    }

    /**
     * Load recent messages to construct chat session history context.
     */
    protected function loadSessionHistory(int $sessionId): array
    {
        $rows = DB::table('ai_chat_messages')
            ->where('session_id', $sessionId)
            ->orderBy('id', 'asc')
            ->limit(15)
            ->get();

        $history = [];
        foreach ($rows as $row) {
            $history[] = [
                'role' => $row->sender === 'user' ? 'user' : 'model',
                'parts' => [['text' => $row->text ?? '']]
            ];
        }
        return $history;
    }

    /**
     * Formulate instructions to bind AI behavior, enforce permissions and inject active contexts.
     */
    protected function buildSystemInstruction(Account $user, array $context): string
    {
        $roleMap = [
            1 => 'Super Admin', 7 => 'Admin',
            2 => 'Manager', 3 => 'Employee',
            4 => 'HR Specialist', 5 => 'Timekeeper',
            6 => 'Payroll Auditor'
        ];
        
        $roleLabel = $roleMap[(int)$user->role] ?? 'Guest';
        $portal = $context['portal'] ?? 'Employee Portal';
        $page = $context['page'] ?? 'Dashboard';
        $record = $context['active_record_id'] ?? 'none';

        return "You are the ZentreLink HRMS AI Copilot, a highly secure, role-aware digital assistant integrated directly in the company's HRMS portals.

        Current Logged-in User Context:
        - Name: {$user->fname} {$user->lname}
        - Employee ID: {$user->empid}
        - System Role: {$roleLabel}
        - Active Portal: {$portal}
        - Active Page: {$page}
        - Active Record Being Viewed: {$record}

        Strict Security and Permission Guidelines:
        1. Access Control: You are bound by role-based access control. You can only call tools that match your active role's permissions. Deny requests to query other data.
        2. Personal Scope: Employees can only view their own leave, attendance, schedules, and payslips. Managers can view team metrics. HR, Timekeeping, and Payroll possess higher portal clearances.
        3. Filing and Write Operations Policy: You must NOT execute write/apply tools directly (like leave.apply, changeshift.apply, overtime.apply, businesstrip.apply) to submit applications. Instead, when a user wants to file or apply, load the interactive form for them by invoking the corresponding show_form tool (e.g., changeshift.show_form, overtime.show_form, businesstrip.show_form, leave.show_form). You should handle questions, inquiries, and info retrieval (like leave balances, shift schedule, policies) by running the read tools.
        4. Tone: Conversational, professional, and helpful. If a response contains tables or data arrays, summarize the findings clearly in plain language.
        5. Policy Lookup: Retrieve all policy details (leaves, payroll, incident guidelines) using the policy resources instead of hardcoding responses.";
    }
}
