---
name: webkit-implement
description: >
  Generates and implements modular base structure folder and files under resources/views/web/src/module/ for Vue.js modules,
  and structures corresponding Laravel backend controllers and routes in routes/api.php.
  Triggered when the user runs the command `/webkit.implement <prompt>` or requests a new module structure.
---

# Webkit Implement

This skill coordinates the generation of a standard web module folder structure and its main files inside the web frontend of the application, alongside the Laravel backend controllers and route registration.

## Overview

When the user requests to implement or scaffold a module (e.g., using `/webkit.implement <prompt>`), the agent must generate a complete module folder structure mirroring the standard pattern found in the app.

---

## Target Frontend Directory Structure

The module must be created under `resources/views/web/src/module/hr/<module_name>` (or another sub-path inside `web/src/module/` if specified in the prompt). The structure MUST be:

```
<module_name>/
├── components/           # Sub-components like headers, tables, grids, and filters
├── pages/                # Main Vue views/pages (e.g., <ModuleName>.vue, <ModuleName>Details.vue)
├── script/               # Composable files and API requests
│   ├── useApiRequest.js  # API request functions utilizing the global `http` client
│   └── use<ModuleName>.js # Composable state machine managing filters, lists, and actions
└── webRoute.js           # Route configuration for dynamic route importing
```

### Frontend Implementation Guidelines

#### 1. Routes Definition (`webRoute.js`)
Export a default array containing the routes for the module's pages. These routes are dynamically imported by `useApiWebRoute.js` using glob import.

```javascript
export default [
  {
    path: 'hr/<module_name>',
    name: 'hr_<module_name>',
    component: () => import('@/src/module/hr/<module_name>/pages/<ModuleName>.vue'),
    meta: { title: '<Module Title>' }
  }
];
```

#### 2. API Request Layer (`script/useApiRequest.js`)
Create functions to communicate with the backend. 
- **CRITICAL**: Do NOT import `http` in `useApiRequest.js`; the `http` client is globally registered in the application.

```javascript
export function useApiRequest() {
  return {
    getData: async (params = {}) => {
      const response = await http.get("api/hr/<module_endpoint>", { params });
      return response.data;
    },
    saveData: async (params = {}) => {
      const response = await http.post("api/hr/<module_endpoint>/save", params);
      return response.data;
    },
    // Add additional endpoints as requested by the prompt
  };
}
```

#### 3. State Composable (`script/use<ModuleName>.js`)
Use Vue's reactive refs to manage the UI states, lists, active filters, and loading indicators.

```javascript
import { ref, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";

export function use<ModuleName>() {
  const route = useRoute();
  const apiRequest = useApiRequest();

  const isLoading = ref(false);
  const dataList = ref({ data: [] });
  const totalItems = ref(0);
  const isModalOpen = ref(false);

  // Filter States
  const searchQuery = ref('');
  const selectedStatus = ref('');

  // Watchers for immediate filtering
  watch([searchQuery, selectedStatus], () => {
    fetchData({
      search: searchQuery.value,
      status: selectedStatus.value,
      page: 1
    });
  });

  async function fetchData(params = {}) {
    isLoading.value = true;
    try {
      const res = await apiRequest.getData(params);
      dataList.value = res.data || { data: [] };
      totalItems.value = res.total || 0;
    } catch (err) {
      console.error(err);
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(() => {
    fetchData({
      page: route.query.page || 1
    });
  });

  return {
    fetchData,
    isLoading,
    dataList,
    totalItems,
    isModalOpen,
    searchQuery,
    selectedStatus
  };
}
```

#### 4. UI Components & Layouts
- **View/Page Files**: Main page files should go in the `pages/` directory (e.g., `pages/<ModuleName>.vue`).
- **Composition API**: Always use `<script setup>` with standard composition hooks (`ref`, `computed`, `onMounted`, etc.).
- **Breadcrumbs**: Include a styled breadcrumb navigation mapping the module path (e.g., `HR / <ModuleName>`).
- **Premium Aesthetics**:
  - Grid & list view toggling with state persistence via `localStorage`.
  - Search inputs with modern icons (like `mdi-magnify`).
  - Loading states using a shared `<LoadingState>` component.
  - Floating action buttons for mobile layouts (`lg:hidden`).
  - Premium Tailwind gradients, subtle shadows, and borders.
  - Responsive alignment (flex layouts, responsive grids).

---

## Target Backend Directory Structure & Setup

The backend logic for the module is structured inside the Laravel framework.

```
app/Http/Controllers/
└── <Namespace>/               # e.g., hr, payroll, tk, employee
    └── <ModuleName>Controller.php # The Laravel controller handling the endpoints
routes/
└── api.php                    # Route definitions for all endpoints
```

### Backend Implementation Guidelines

#### 1. Controller Namespace and Boilerplate
Controllers must match their subfolder namespace (e.g., `App\Http\Controllers\hr` or `App\Http\Controllers\payroll`), extend the base controller, and accept `Illuminate\Http\Request` for inputs.

```php
<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class <ModuleName>Controller extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;
        $status = $request->input('status');

        // Query creation & filtering
        $query = DB::table('some_table')
            ->select('id', 'name', 'status', 'created_at');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        $results = $query->paginate($entries);

        // Standard summary metrics or stats
        $stats = [
            'total_pending' => DB::table('some_table')->where('status', 0)->count(),
            'total_approved_this_month' => DB::table('some_table')
                ->where('status', 1)
                ->whereMonth('created_at', Carbon::now()->month)
                ->count(),
        ];

        return response()->json([
            'data' => $results,
            'stats' => $stats
        ]);
    }
}
```

#### 2. Laravel Route Registration (`routes/api.php`)
Register the routes inside the existing Sanctum authenticated API route group:
- Ensure the route class is imported at the top of `routes/api.php`.
- Insert the route in the appropriate prefix group (e.g., `hr`, `payroll`, `tk`, etc.).

```php
// routes/api.php imports
use App\Http\Controllers\<Namespace>\<ModuleName>Controller;

// Inside Route::middleware(['auth:sanctum'])->group(...)
Route::prefix('hr')->group(function(){
    // Existing routes...
    Route::get('/<module_endpoint>', [<ModuleName>Controller::class, 'index']);
    Route::post('/<module_endpoint>/save', [<ModuleName>Controller::class, 'store']);
});
```
