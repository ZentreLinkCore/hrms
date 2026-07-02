---
name: webkit-backend-implement
description: >
  Generates and implements modular backend setup for Vue.js modules using Laravel, creating controllers,
  domain query/handler classes, registering routes in routes/api.php, and integrating the backend endpoints with the frontend components.
  Supports dragging folder or file paths into the command to specify the target module.
  Triggered when the user runs the command `/webkit.backend-implement <target_path> <prompt>` or `/webkit.backend-implement <prompt>`.
---

# Webkit Backend Implement

This skill coordinates the backend implementation of a standard Laravel module, setting up controllers, domain query/handler classes, API routes, and linking the frontend composables to these endpoints.

---

## Overview

When the user requests to implement or scaffold the backend structure of a module (e.g., using `/webkit.backend-implement <target_path> <prompt>` or `/webkit.backend-implement <prompt>`), the agent must:
1. Check if a folder or file path was dragged/passed into the command.
2. If a path is provided, parse it to extract the `<portal_name>` (e.g., `hr`, `employee`, `manager`, `admin`, `payroll`, `timekeeping`) and `<module_name>`.
3. If no path is provided, dynamically resolve the portal and module names from the prompt text or context.
4. **Verify Frontend Existence**: Check if the frontend UI components, page files, or request composables/hooks exist (either Vue or React). If the frontend structure/UI has not been created yet, **stop and instruct the user to run the frontend implementation first** (e.g., using `/webkit-frontend-implement` or scaffolding the layout), as the backend relies on the frontend fields and logic to design optimized database schemas and endpoints.
5. Check if the database table for the module exists. If the table does not exist, create the Laravel migration, model, and ensure the Eloquent model is created.
6. Scaffold and optimize the domain queries, handler functions, Laravel controllers, and route registrations.
7. Update the frontend composable or React API request layer (e.g., `useApiRequest.js`, custom hooks, or service files) to replace mock data with live HTTP requests.
8. **Strict Rules Adherence**: The generated code and files must strictly adhere to the guidelines defined in the [.agents/rules/](../../rules/) directory, specifically [Laravel Standards](../../rules/laravel-standards.md), [Naming Convention Standards](../../rules/naming-convention.md), and [HRMS Domain Rules](../../rules/hrms-rules.md).

---

## Execution Strategy (Performance Optimized)

The agent MUST minimize workspace scanning and token consumption.

- **Targeted Scanning**: Search only relevant backend files in the current module's namespace and directories.
- **Early Exit**: Stop searching immediately once a suitable implementation is found.
- **Hard Stop Rule**: If a reusable component/class with $\ge 80\%$ feature match is found, stop searching and reuse it immediately unless the user explicitly requests a new/separate implementation.
- **No Global Scans**: Never perform repository-wide or project-wide analysis unless explicitly requested.
- **Inspect Module-Related Files Only**: Limit file inspection strictly to files that are directly related to the requested module or related domain schemas.

---

## Context Loading Strategy

Only load context that is required.

### Search Priority
1. Current module (controllers, queries, handlers)
2. Related model (e.g., `app/Models/<ModelName>.php`)
3. Related domain classes (in `app/Domain/`)
4. Controller
5. Routes (`routes/api.php` or custom route groups)
6. Request classes (FormRequests)
7. API Resources
8. Policies & Gates
9. Existing frontend API layer (to match field shapes)
10. Entire backend (ONLY if explicitly requested by the user)

- **Token Protection**: Never load more than 2 full files simultaneously unless performing a merge or refactor operation. Prefer targeted snippets over full-file context whenever possible.
- **Scope Restriction**: Never inspect unrelated modules, mobile code, or frontend UI files beyond the request layer unless absolutely necessary.

---

## Workspace Inspection Budget

To reduce unnecessary token usage, the agent must limit the number of files scanned in a single turn.

### Maximum Files to Inspect:
- **Controllers**: 10 files
- **Models**: 10 files
- **Domain Queries**: 15 files
- **Domain Handlers**: 15 files
- **Routes**: 3 files
- **Request Classes (FormRequests)**: 5 files
- **API Resources**: 5 files
- **Policies**: 5 files
- **Migrations**: 5 files

If the budget is exceeded:
1. Stop scanning.
2. Use the best matching implementation already discovered.

---

## Duplicate Prevention & Incremental Generation

### Duplicate Prevention
Before generating any new backend class or script, search the codebase for existing implementations:
- Controller
- Model
- Query (Domain)
- Handler (Domain)
- Request (FormRequest)
- Policy
- Resource (API Resource)
- Migration
- Service
- Repository
- Action

If one exists, reuse or extend it. Never generate duplicate files.

### Incremental Generation
Before creating a file, check if it already exists:
- If it exists, update/modify only the missing sections (e.g., appending a route, adding a method, introducing a relationship).
- **Preserve**: Developer comments, business logic, formatting, existing imports, existing methods, and custom code.
- Never overwrite working implementations.

---

## Architecture & Convention Detection

### Laravel Architecture Detection
Before generating new classes, inspect the existing project setup. Detect whether the project implements:
- **Domain Query/Handler Pattern** (Query/Handler classes in `app/Domain/`)
- **Service Layer**
- **Repository Pattern**
- **Action Classes**
- **Jobs / Queues**
- **API Resources**
- **Form Requests**

Always follow the discovered architecture. Do not introduce new architectural patterns or layers unless requested.

### Naming Convention Detection
Follow existing backend casing and class suffixes (e.g., standardizing on `<ModuleName>Controller.php`, `Store<ModelName>Request.php`, `<ModelName>Resource.php`, `<QueryName>Query.php`).

---

## Path Parsing Rules (Dragged Folder / File Support)

If a path parameter is passed in the command (e.g. `/webkit.backend-implement @[/Users/.../web/src/module/hr/employees] <prompt>`):
- **Extract Portal Name**: Identify the folder segment immediately following `resources/views/web/src/module/` (e.g., `hr`, `admin`, `employee`, `manager`, `payroll`, `timekeeping`).
- **Extract Module Name**: Identify the next folder segment (e.g., `employees`, `sick_leave_monitoring`).
- **Sub-folder resolution**: If the path points to a component, page, or script inside a module (e.g., `.../module/hr/employees/components`), traverse upwards to resolve the module directory name (`employees`) and the portal name (`hr`).

---

## Target Backend Directory Structure & Setup

The backend logic for the module is structured inside the Laravel framework.

```
database/migrations/           # Database migrations
app/Models/                    # Eloquent models
└── <ModelName>.php            # The Eloquent model representation
app/Http/Controllers/
└── <Namespace>/               # e.g., hr, payroll, tk, employee, manager, admin
    └── <ModuleName>Controller.php # The Laravel controller handling the endpoints
app/Http/Requests/
└── <Namespace>/               # Dedicated FormRequests
    └── Store<ModuleName>Request.php
app/Domain/
├── Handlers/                  # Business logic actions/handlers
└── Queries/                   # Database queries classes
routes/
└── api.php                    # Route definitions for all endpoints
```

---

## Backend Implementation Guidelines

### 1. Database Safety & Optimization

- **Database Safety (Do NOT Run Migrations Automatically)**: 
  - Generate migration files and Eloquent models.
  - Explain to the user that migrations should only be executed upon their explicit request. Do not attempt to run migrations or modify live schemas automatically.
- **Database Optimization**:
  - Add appropriate indices on foreign keys and commonly filtered columns.
  - Set up foreign key constraints where appropriate.
  - Detect and utilize lookup tables or pivot tables instead of duplicate definitions.
  - Implement `SoftDeletes` and standard `timestamps` on all transactional models.
  - Avoid duplicate schema definitions.

### 2. Validation Standards (Form Requests)

- **Always use FormRequest validation**: Never validate inputs inline in controllers using `$request->validate()`.
- **Search & Reuse**: Search for existing FormRequests and extend or reuse them if they cover the validation scope.

### 3. API Resource & Response Pattern Detection

- **API Resource Detection**: Always check if API Resources are used in adjacent modules. If they exist, reuse or create corresponding API Resources (e.g., `LeaveResource`) to format JSON responses instead of returning raw arrays or manually mapping arrays in controllers.
- **Response Helper Detection**: Search for and reuse existing Response helpers, standard `JsonResponse` formats, or Response traits. Do not introduce a new response format.

### 4. Authorization Detection

- **Authorization Checking**: Before creating endpoints, search for existing Policies, Gates, role-based middlewares, or permission checks.
- **Bypass prevention**: Reuse existing authorization patterns and attach them to routes or controller actions. Never bypass authorization.

### 5. Transaction Rules

- Wrap all write operations (create, update, delete, and batch updates/inserts) inside a database transaction (`DB::transaction`) to ensure data integrity.

### 6. Existing Relationship Detection

- Search existing models for relationships (`belongsTo`, `hasMany`, `belongsToMany`, `morphTo`, `morphMany`).
- Reuse existing relationships and model methods instead of recreating identical query filters.

### 7. Existing Exception Handling

- Search the project for custom exception handlers, validation formatters, and API error formatters.
- Ensure thrown exceptions align with the existing error response format.

### 8. Route Registration

- Search `routes/api.php` to ensure you do not create duplicate routes.
- Always insert new routes in the correct existing route group, inheriting the appropriate prefixes and middlewares (e.g., auth group, portal prefix group).

---

## Technical Standards & Code Templates

### 1. Domain-Driven Queries & Handlers (`app/Domain/`)

To keep controllers small, write database operations in Domain Query/Handler classes.
- **Queries**: Save query classes under `app/Domain/Queries/<DomainName>/<QueryName>Query.php` extending `App\Domain\Queries\Query`.
- **Handlers**: Save handlers under `app/Domain/Handlers/<DomainName>/<HandlerName>Handler.php` extending `App\Domain\Handlers\Handler`.

Example Query:
```php
<?php

namespace App\Domain\Queries\<DomainName>;

use App\Domain\Queries\Query;
use App\Models\<ModelName>;

class Get<ModuleName>Query extends Query
{
    public static function execute($params = [])
    {
        $query = <ModelName>::query();
        // apply filters/searching
        return $query->paginate($params['entries'] ?? 10);
    }
}
```

### 2. Controller Namespace and Boilerplate (Thin Controller Pattern)

Controllers must match their subfolder namespace, serve only as HTTP entrypoints, and delegate database logic to Domain Query/Handler classes.

```php
<?php

namespace App\Http\Controllers\<Namespace>;

use App\Http\Controllers\Controller;
use App\Http\Requests\<Namespace>\Store<ModuleName>Request;
use App\Domain\Queries\<DomainName>\Get<ModuleName>Query;
use App\Domain\Handlers\<DomainName>\Save<ModuleName>Handler;

class <ModuleName>Controller extends Controller
{
    public function index(Request $request)
    {
        $results = Get<ModuleName>Query::execute($request->all());

        return response()->json([
            'data' => $results,
        ]);
    }

    public function store(Store<ModuleName>Request $request)
    {
        $result = Save<ModuleName>Handler::execute($request->validated());

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
```

### 3. Route Registration Template

```php
// routes/api.php imports
use App\Http\Controllers\<Namespace>\<ModuleName>Controller;

// Inside Route::middleware(['auth:sanctum'])->group(...)
Route::prefix('<portal_name>')->group(function(){
    // Existing routes...
    Route::get('/<module_endpoint>', [<ModuleName>Controller::class, 'index']);
    Route::post('/<module_endpoint>/save', [<ModuleName>Controller::class, 'store']);
});
```

---

## Performance & Anti-Hallucination Standards

### 1. Performance Standards
- **Avoid N+1 Queries**: Eager load relations (`with()`) on list views.
- **Select Specific Columns**: Do not run `select *` on columns when only specific keys are required.
- **Pagination**: Eagerly apply pagination for large lists instead of full collections.
- **Chunking**: Use `chunk()` or `lazy()` for bulk data updates.

### 2. Anti-Hallucination Rules
- **Verify Existence**: Never invent routes, models, tables, permissions, services, or helper classes. Always search the codebase first.
- **Convention Matching**: If no class or helper exists for a required capability, generate a new implementation following the project's exact namespace and suffix patterns.

---

## Target Frontend Connection Setup

- **Preserve Frontend Logic**: Do not rewrite or modify the frontend UI components or pages.
- **Update Request Layer Only**: Update the API integration layer (`useApiRequest.js`, custom React hooks, or service layers) to replace mock responses with live Axios/Fetch parameters:

```javascript
export function useApiRequest() {
  return {
    getData: async (params = {}) => {
      // Connect to live backend endpoint
      const response = await http.get("api/<portal_name>/<module_endpoint>", { params });
      return response.data;
    },
    saveData: async (params = {}) => {
      const response = await http.post("api/<portal_name>/<module_endpoint>/save", params);
      return response.data;
    }
  };
}
```
- Ensure the components and reactive/state variables map correctly to the dynamic properties in the JSON response payload.
