<?php

namespace App\Mcp\Tools;

use App\Models\Account;
use App\Policies\McpToolPolicy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

/**
 * Base class for all HRMS MCP tools.
 *
 * Centralises the cross-cutting concerns that used to live in
 * {@see \App\Http\Controllers\AI\McpInternalController::execute()}: resolving the
 * authenticated HRMS account, enforcing role-based access control through the
 * existing {@see McpToolPolicy}, and recording every attempt in `ai_audit_logs`.
 *
 * Concrete tools only implement {@see run()} with the actual data logic — the
 * same class then powers both the Gemini chatbot and the public MCP endpoint,
 * so the tool definition lives in exactly one place.
 */
abstract class HrmsTool extends Tool
{
    /**
     * Resolve the user, authorise, audit, then delegate to the concrete tool.
     */
    public function handle(Request $request): Response
    {
        /** @var Account|null $user */
        $user = $request->user();

        if (! $user) {
            return Response::error('Unauthenticated: no HRMS account resolved for this request.');
        }

        $args = $request->all();
        $tool = $this->name();

        $authorized = app(McpToolPolicy::class)->authorize($user, $tool, $args);

        // Record the attempt (mirrors the legacy McpInternalController audit trail).
        $auditId = DB::table('ai_audit_logs')->insertGetId([
            'user_id' => $user->id,
            'tool_name' => $tool,
            'arguments' => json_encode($args),
            'authorized' => $authorized,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (! $authorized) {
            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'failed',
                'error_message' => 'Role-based access control validation failed for tool '.$tool,
            ]);

            return Response::error('Permission denied. Role cannot execute '.$tool);
        }

        try {
            $result = $this->run($request, $user, $args);

            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'success',
            ]);

            return Response::text(json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        } catch (\Throwable $e) {
            Log::error('MCP Tool Exception in '.$tool.': '.$e->getMessage());

            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'error',
                'error_message' => $e->getMessage(),
            ]);

            return Response::error('Internal Service Error: '.$e->getMessage());
        }
    }

    /**
     * Execute the concrete tool logic against live HRMS models.
     *
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>|list<mixed>
     */
    abstract protected function run(Request $request, Account $user, array $args): array;
}
