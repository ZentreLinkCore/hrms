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
4. Scaffold the database layer (if needed), models, domain handlers/queries, Laravel controllers, and route registrations.
5. Update the frontend composable (`script/useApiRequest.js`) to replace mock data with live HTTP requests.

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

---

## Target Frontend Connection Setup

Once the backend endpoints are implemented and registered in `routes/api.php`, update the frontend composable file `resources/views/web/src/module/<portal_name>/<module_name>/script/useApiRequest.js` to call the live API endpoints:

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
- Ensure the components and reactive states in `use<ModuleName>.js` map correctly to the dynamic properties in the JSON response payload.
