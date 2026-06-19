---
name: webkit-frontend-implement
description: >
  Generates and implements modular base structure folder and files under resources/views/web/src/module/ for Vue.js modules.
  Focuses primarily on the frontend UI, setting up pages, components, composable scripts, and routes (static mockup/UI first).
  Supports dragging folder or file paths into the command to specify the target module.
  Triggered when the user runs the command `/webkit.frontend-implement <target_path> <prompt>` or `/webkit.frontend-implement <prompt>`.
---

# Webkit Frontend Implement

This skill coordinates the generation of a standard web module folder structure and its main files inside the web frontend of the application, focusing on high visual quality and standard composition design.

## Overview

When the user requests to implement or scaffold the frontend structure of a module (e.g., using `/webkit.frontend-implement <target_path> <prompt>` or `/webkit.frontend-implement <prompt>`), the agent must:
1. Check if a folder or file path was dragged/passed into the command.
2. If a path is provided, parse it to extract the `<portal_name>` (e.g., `hr`, `employee`, `manager`, `admin`, `payroll`, `timekeeping`) and `<module_name>`.
3. If no path is provided, dynamically resolve the portal and module names from the prompt text or context.
4. Generate the complete frontend folder structure and UI views with beautiful mock static data first.

---

## Path Parsing Rules (Dragged Folder / File Support)

If a path parameter is passed in the command (e.g. `/webkit.frontend-implement @[/Users/.../web/src/module/hr/employees] <prompt>`):
- **Extract Portal Name**: Identify the folder segment immediately following `resources/views/web/src/module/` (e.g., `hr`, `admin`, `employee`, `manager`, `payroll`, `timekeeping`).
- **Extract Module Name**: Identify the next folder segment (e.g., `employees`, `sick_leave_monitoring`).
- **Sub-folder resolution**: If the path points to a component, page, or script inside a module (e.g., `.../module/hr/employees/components`), traverse upwards to resolve the module directory name (`employees`) and the portal name (`hr`).

---

## Target Frontend Directory Structure

The module must be created under `resources/views/web/src/module/<portal_name>/<module_name>`. The structure MUST be:

```
<module_name>/
├── components/           # Sub-components like headers, tables, grids, and filters
├── pages/                # Main Vue views/pages (e.g., <ModuleName>.vue, <ModuleName>Details.vue)
├── script/               # Composable files and API requests
│   ├── useApiRequest.js  # API request functions utilizing the global `http` client (mock first)
│   └── use<ModuleName>.js # Composable state machine managing filters, lists, and actions
└── webRoute.js           # Route configuration for dynamic route importing
```

### Frontend Implementation Guidelines

#### 1. Routes Definition (`webRoute.js`)
Export a default array containing the routes for the module's pages. These routes are dynamically imported by `useApiWebRoute.js` inside the portal directory.

```javascript
export default [
  {
    path: '<portal_name>/<module_name>',
    name: '<portal_name>_<module_name>',
    component: () => import('@/src/module/<portal_name>/<module_name>/pages/<ModuleName>.vue'),
    meta: { title: '<Module Title>' }
  }
];
```

#### 2. API Request Layer (`script/useApiRequest.js`)
Create functions to communicate with the backend. 
- **CRITICAL**: Do NOT import `http` in `useApiRequest.js`; the `http` client is globally registered in the application.
- **Mock Setup**: For the frontend-only phase, return mockup data resembling the final expected JSON response structure.

```javascript
export function useApiRequest() {
  return {
    getData: async (params = {}) => {
      // Mock Data response first
      return {
        data: [
          { id: 1, name: 'Mock Item 1', status: 1, created_at: '2026-06-19' },
          { id: 2, name: 'Mock Item 2', status: 0, created_at: '2026-06-19' }
        ],
        total: 2
      };
    },
    saveData: async (params = {}) => {
      return { success: true };
    }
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
- **Breadcrumbs**: Include a styled breadcrumb navigation mapping the module path (e.g., `<PORTAL_NAME> / <ModuleName>`).
- **Premium Aesthetics**:
  - Grid & list view toggling with state persistence via `localStorage`.
  - Search inputs with modern icons (like `mdi-magnify`).
  - Loading states using a shared `<LoadingState>` component.
  - Floating action buttons for mobile layouts (`lg:hidden`).
  - Premium Tailwind gradients, subtle shadows, and borders.
  - Responsive alignment (flex layouts, responsive grids).
