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
];
