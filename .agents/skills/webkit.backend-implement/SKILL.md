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

## Overview

When the user requests to implement or scaffold the backend structure of a module (e.g., using `/webkit.backend-implement <target_path> <prompt>` or `/webkit.backend-implement <prompt>`), the agent must:
1. Check if a folder or file path was dragged/passed into the command.
2. If a path is provided, parse it to extract the `<portal_name>` (e.g., `hr`, `employee`, `manager`, `admin`, `payroll`, `timekeeping`) and `<module_name>`.
3. If no path is provided, dynamically resolve the portal and module names from the prompt text or context.
4. **Verify Frontend Existence**: Check if the frontend UI components, page files, or request composables/hooks exist (either Vue or React). If the frontend structure/UI has not been created yet, **stop and instruct the user to run the frontend implementation first** (e.g., using `/webkit-frontend-implement` or scaffolding the layout), as the backend relies on the frontend fields and logic to design optimized database schemas and endpoints.
5. Check if the database table for the module exists. If the table does not exist, create the Laravel migration, run/apply it, and ensure the Eloquent model is created.
6. Scaffold and optimize the domain queries, handler functions, Laravel controllers, and route registrations.
7. Update the frontend composable or React API request layer (e.g., `useApiRequest.js`, custom hooks, or service files) to replace mock data with live HTTP requests.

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
└── table/                     # Folder for table structures
    └── <module_name>/         # Module-specific migrations
app/Models/                    # Eloquent models
└── <ModelName>.php            # The Eloquent model representation
app/Http/Controllers/
└── <Namespace>/               # e.g., hr, payroll, tk, employee, manager, admin
    └── <ModuleName>Controller.php # The Laravel controller handling the endpoints
app/Domain/
├── Handlers/                  # Business logic actions/handlers
└── Queries/                   # Database queries classes
routes/
└── api.php                    # Route definitions for all endpoints
```

### Backend Implementation Guidelines

#### 1. Reusability and Model Usage (CRITICAL)
- **NO Raw DB Queries**: Do NOT write raw `DB::table()` operations directly in the Controller if Eloquent models exist under `app/Models/`. Check and use appropriate models (e.g. `App\Models\PayPeriod`, `App\Models\AppLeave`).
- **Reusability Check**: Before implementing any backend logic, check if the required functions already exist in existing model methods or in `app/Domain/` and reuse them.
- **Automatic Migration & Model Creation**: If the database table for the module does not exist, create the corresponding Laravel migration file under `database/migrations/table/<module_name>/`, run it to update the database, and create the Eloquent model under `app/Models/` with proper properties and relationships.

#### 2. Domain-Driven Queries & Handlers (`app/Domain/`)
To keep controllers small, write custom database operations, imports, or handlers in the Domain folder.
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

#### 3. Controller Namespace and Boilerplate (Thin Controller Pattern)
Controllers must match their subfolder namespace, serve only as HTTP entrypoints, and delegate database logic to Domain Query/Handler classes.

```php
<?php

namespace App\Http\Controllers\<Namespace>;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\<DomainName>\Get<ModuleName>Query;

class <ModuleName>Controller extends Controller
{
    public function index(Request $request)
    {
        $results = Get<ModuleName>Query::execute($request->all());

        return response()->json([
            'data' => $results,
        ]);
    }
}
```

#### 4. Laravel Route Registration (`routes/api.php`)
Register the routes inside the existing Sanctum authenticated API route group:
- Ensure the route class is imported at the top of `routes/api.php`.
- Insert the route in the appropriate prefix group (e.g., `hr`, `payroll`, `tk`, `employee`, `manager`, `admin`, etc.).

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

#### 5. Performance & Optimization Guidelines (CRITICAL)
Ensure all endpoints, database queries, and domain handler/query functions are optimized:
- **Avoid N+1 Queries**: Always eager load relationships using `with()` when accessing related models (e.g. `$query->with('account')`).
- **Select Specific Columns**: Do not select all columns (`select *`) when only a subset of fields is needed, especially for large datasets. Specify columns using `select(...)` to reduce memory and network footprint.
- **Proper Pagination**: Use Laravel's pagination (e.g. `paginate($entries)`) rather than loading full datasets into memory (`get()`, `all()`).
- **Index Optimization**: In migration files, define database indices on foreign keys and columns commonly used in search filters, `where` clauses, and sorting (`orderBy`).
- **Chunk / Lazy Load**: Use `chunk()`, `chunkById()`, or `lazy()` for processing large batches of records in handlers or queries to avoid memory exhaustion.
- **Thin Controllers**: Maintain controllers as thin request wrappers. Delegate optimization, logic, and queries directly to Domain Queries or Domain Handlers.

---

## Target Frontend Connection Setup

Once the backend endpoints are implemented and registered in `routes/api.php`, update the frontend connection layer:
- **For Vue Projects**: Locate `resources/views/web/src/module/<portal_name>/<module_name>/script/useApiRequest.js` (or similar composable) and update the functions to call the live API endpoints:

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

- **For React / Other Projects**: If the project is a React project or has a different frontend architecture, search for equivalent hook or API service files (e.g., `useApiRequest.ts`, `apiService.ts`, or custom hooks under a React `src/` directory) and update the mock functions/endpoints to connect to the backend routes in the same optimized manner.
- Ensure the components and reactive/state variables map correctly to the dynamic properties in the JSON response payload.
