<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Ai\Agents\HrmsCopilot;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Post a new message to the chat assistant.
     */
    public function chat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string',
            'session_id' => 'nullable|integer',
            'portal' => 'nullable|string',
            'page' => 'nullable|string',
            'active_record_id' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $sessionId = $request->input('session_id');

        // Create a new session if one isn't provided
        if (!$sessionId) {
            $sessionId = DB::table('ai_chat_sessions')->insertGetId([
                'user_id' => $user->id,
                'active_portal' => $request->input('portal', 'Employee Portal'),
                'active_page' => $request->input('page', 'Dashboard'),
                'active_record_id' => $request->input('active_record_id'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            // Update session active context
            DB::table('ai_chat_sessions')
                ->where('id', $sessionId)
                ->update([
                    'active_portal' => $request->input('portal', 'Employee Portal'),
                    'active_page' => $request->input('page', 'Dashboard'),
                    'active_record_id' => $request->input('active_record_id'),
                    'updated_at' => now(),
                ]);
        }

        $context = [
            'portal' => $request->input('portal', 'Employee Portal'),
            'page' => $request->input('page', 'Dashboard'),
            'active_record_id' => $request->input('active_record_id')
        ];

        try {
            // Send to AI service orchestrator
            $response = $this->aiService->chat($user, $request->input('message'), $sessionId, $context);

            return response()->json([
                'session_id' => $sessionId,
                'text' => $response['text'],
                'rich_data' => $response['rich_data']
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'session_id' => $sessionId,
                'error' => $e->getMessage()
            ], 503);
        }
    }

    /**
     * PILOT: post a message to the Laravel AI SDK agent (App\Ai\Agents\HrmsCopilot).
     *
     * Runs alongside chat() to validate the SDK + MCP-tool path end-to-end. It
     * reuses the same ai_chat_sessions / ai_chat_messages tables, so a session
     * can be inspected via history(). Only the MCP-migrated tools are available
     * to the agent; the full chatbot stays on chat() until all tools migrate.
     */
    public function agentChat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string',
            'session_id' => 'nullable|integer',
            'portal' => 'nullable|string',
            'page' => 'nullable|string',
            'active_record_id' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $sessionId = $request->input('session_id');

        if (!$sessionId) {
            $sessionId = DB::table('ai_chat_sessions')->insertGetId([
                'user_id' => $user->id,
                'active_portal' => $request->input('portal', 'Employee Portal'),
                'active_page' => $request->input('page', 'Dashboard'),
                'active_record_id' => $request->input('active_record_id'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $context = [
            'portal' => $request->input('portal', 'Employee Portal'),
            'page' => $request->input('page', 'Dashboard'),
            'active_record_id' => $request->input('active_record_id')
        ];

        try {
            $message = $request->input('message');

            // Prior history is read by the agent's messages(); the current turn
            // is passed to prompt(), so persist it only AFTER the call.
            $agent = new HrmsCopilot($user, (int) $sessionId, $context);
            $text = (string) $agent->prompt($message);

            DB::table('ai_chat_messages')->insert([
                ['session_id' => $sessionId, 'sender' => 'user', 'text' => $message, 'created_at' => now(), 'updated_at' => now()],
                ['session_id' => $sessionId, 'sender' => 'ai', 'text' => $text, 'created_at' => now(), 'updated_at' => now()],
            ]);

            return response()->json([
                'session_id' => $sessionId,
                'text' => $text,
                'engine' => 'laravel-ai-sdk'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'session_id' => $sessionId,
                'error' => $e->getMessage()
            ], 503);
        }
    }

    /**
     * Retrieve historical transcript for a session.
     */
    public function history($sessionId)
    {
        $messages = DB::table('ai_chat_messages')
            ->where('session_id', $sessionId)
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'session_id' => $sessionId,
            'messages' => $messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender' => $msg->sender,
                    'text' => $msg->text,
                    'rich_data' => $msg->rich_data ? json_decode($msg->rich_data, true) : null,
                    'created_at' => $msg->created_at
                ];
            })
        ], 200);
    }

    /**
     * Clear thread session.
     */
    public function clear($sessionId)
    {
        DB::table('ai_chat_sessions')->where('id', $sessionId)->delete();
        return response()->json(['success' => true, 'message' => 'Session deleted successfully.'], 200);
    }
}
