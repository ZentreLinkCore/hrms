<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Gemini API & LLM Assistant Configuration
    |--------------------------------------------------------------------------
    |
    | Defines the keys, endpoints, models, and policy mappings used by the
    | AI HRMS Copilot and Model Context Protocol (MCP) integrations.
    |
    */

    'gemini_key' => env('GEMINI_API_KEY'),

    'model' => env('GEMINI_MODEL', 'gemini-2.0-flash'),

    'api_version' => env('GEMINI_API_VERSION', 'v1beta'),

    'mcp_internal_token' => env('MCP_INTERNAL_TOKEN', 'mcp_secure_access_secret_token_2026'),

    'policies' => [
        'handbook' => resource_path('markdown/policies/handbook.md'),
        'leaves' => resource_path('markdown/policies/leaves.md'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Laravel AI SDK (laravel/ai)
    |--------------------------------------------------------------------------
    |
    | Keys consumed by the laravel/ai package. We only register the Gemini
    | provider the HRMS Copilot agent uses; the SDK reads the API key/URL from
    | here. Conversation history is handled by our existing ai_chat_messages
    | table (via the agent's Conversational contract), so no SDK conversation
    | tables/migrations are used.
    |
    */

    'default' => env('AI_DEFAULT_PROVIDER', 'gemini'),

    'providers' => [
        'gemini' => [
            'driver' => 'gemini',
            'key' => env('GEMINI_API_KEY'),
            'url' => env('GEMINI_URL', 'https://generativelanguage.googleapis.com/v1beta/'),
        ],
    ],
];
