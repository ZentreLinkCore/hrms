<?php

namespace App\Ai\Agents;

use App\Ai\Support\CopilotInstructions;
use App\Mcp\Tools\EmployeeProfileTool;
use App\Mcp\Tools\LeaveBalanceTool;
use App\Mcp\Tools\LeaveHistoryTool;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Laravel\Ai\Tools\McpServerTool;

/**
 * HRMS AI Copilot built on the Laravel AI SDK (laravel/ai).
 *
 * Runs on Gemini (the project's existing provider) and reuses the MCP tools in
 * app/Mcp/Tools as its capabilities via the SDK's built-in McpServerTool
 * wrapper — so the same tool classes power the chatbot AND the /mcp/hrms
 * endpoint (single source of truth for schema + RBAC + audit logging).
 *
 * Conversation history comes from the existing ai_chat_messages table through
 * the Conversational contract, so no SDK conversation tables are introduced.
 */
class HrmsCopilot implements Agent, Conversational, HasTools
{
    use Promptable;

    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        protected Account $user,
        protected int $sessionId,
        protected array $context = [],
    ) {
    }

    /**
     * Provider/model are resolved by Promptable when these methods exist,
     * taking precedence over config('ai.default'). Both stay config-driven.
     */
    public function provider(): Lab
    {
        return Lab::Gemini;
    }

    public function model(): string
    {
        return config('ai.model', 'gemini-2.0-flash');
    }

    public function instructions(): string
    {
        return CopilotInstructions::for($this->user, $this->context);
    }

    /**
     * MCP tools exposed to the agent. Each is wrapped by the SDK's McpServerTool
     * so its RBAC + audit logic (App\Mcp\Tools\HrmsTool) runs unchanged.
     *
     * @return iterable<McpServerTool>
     */
    public function tools(): iterable
    {
        return [
            new McpServerTool(app(EmployeeProfileTool::class)->usingEngine('laravel-ai-sdk')),
            new McpServerTool(app(LeaveBalanceTool::class)->usingEngine('laravel-ai-sdk')),
            new McpServerTool(app(LeaveHistoryTool::class)->usingEngine('laravel-ai-sdk')),
        ];
    }

    /**
     * Prior conversation turns for this session, from the existing table.
     * The current user prompt is NOT included here — it is passed to prompt().
     *
     * The NEWEST 15, returned chronologically: reading the oldest 15 froze the
     * agent's context on the start of the conversation. Failed turns are
     * skipped — an empty AI row carries nothing the model can use.
     *
     * @return iterable<Message>
     */
    public function messages(): iterable
    {
        return DB::table('ai_chat_messages')
            ->where('session_id', $this->sessionId)
            ->where('status', 'ok')
            ->orderBy('id', 'desc')
            ->limit(15)
            ->get()
            ->reverse()
            ->map(fn ($row) => new Message(
                $row->sender === 'user' ? 'user' : 'assistant',
                $row->text ?? '',
            ))
            ->all();
    }
}
