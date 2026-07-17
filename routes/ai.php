<?php

use App\Mcp\Servers\HrmsServer;
use Laravel\Mcp\Facades\Mcp;

/*
|--------------------------------------------------------------------------
| MCP Servers
|--------------------------------------------------------------------------
|
| The HRMS MCP server exposes role-aware HRMS tools over the Model Context
| Protocol. The web endpoint (auth:sanctum) lets external MCP clients such as
| Claude Desktop consume the same tools that power the in-app AI chatbot, so
| tool definitions live in exactly one place (app/Mcp/Tools).
|
*/

Mcp::web('/mcp/hrms', HrmsServer::class)
    ->middleware('auth:sanctum');

// Local (stdio) server for CLI use: `php artisan mcp:start hrms`
Mcp::local('hrms', HrmsServer::class);
