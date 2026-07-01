---
name: webkit-frontend-implement
description: >
  Generates and implements modular base structure folder and files for frontend modules.
  Detects the target framework (Vue, React, etc.) based on package.json, file extensions, or config files, and scaffolds appropriately.
  Focuses primarily on the frontend UI, setting up pages, components, hooks/composables, and routes (static mockup/UI first).
  Supports dragging folder or file paths into the command to specify the target module.
  Triggered when the user runs the command `/webkit.frontend-implement <target_path> <prompt>` or `/webkit.frontend-implement <prompt>`.
---

# Webkit Frontend Implement

This skill coordinates the generation of a standard web module folder structure and its main files inside the web frontend of the application, focusing on high visual quality and standard design.

## Overview

When the user requests to implement or scaffold the frontend structure of a module (e.g., using `/webkit.frontend-implement <target_path> <prompt>` or `/webkit.frontend-implement <prompt>`), the agent must:
1. Check if a folder or file path was dragged/passed into the command.
2. If a path is provided, parse it to extract the `<portal_name>` (e.g., `hr`, `employee`, `manager`, `admin`, `payroll`, `timekeeping`) and `<module_name>`.
3. If no path is provided, dynamically resolve the portal and module names from the prompt text or context.
4. **Detect Frontend Framework**: Check the project's setup files/directories (e.g. `package.json` dependencies, config files like `vite.config.js`, or file extensions in adjacent modules) to identify the target framework (Vue, React, or standard JS).
5. **Check for Global & Cross-Module Reusable Components**: Before implementing component files, check if there are global/shared components already defined in the project (e.g., in `resources/views/web/src/components/`, such as `Modal.vue`, `CSelect.vue`, `Pagination.vue`, `Spinner.vue`, `Loading.vue`). Also check adjacent feature modules (e.g., inside `@/src/module/`) for pre-existing tables, selectors, headers, or forms. Import and reuse these components directly instead of creating duplicate local copies.
6. **Identify Potential Global Components**: If the current feature includes a component that is highly reusable (e.g., custom dropdowns, general forms, file uploading boxes, confirmation alerts), consider creating it inside the global/shared components directory (e.g. `resources/views/web/src/components/`) as a global component and importing/registering it as needed.
7. Generate the complete frontend folder structure and UI views matching the detected framework (mock static data first).

---

## Path Parsing Rules (Dragged Folder / File Support)

If a path parameter is passed in the command (e.g. `/webkit.frontend-implement @[/Users/.../web/src/module/hr/employees] <prompt>`):
- **Extract Portal Name**: Identify the folder segment immediately following `resources/views/web/src/module/` (e.g., `hr`, `admin`, `employee`, `manager`, `payroll`, `timekeeping`).
- **Extract Module Name**: Identify the next folder segment (e.g., `employees`, `sick_leave_monitoring`).
- **Sub-folder resolution**: If the path points to a component, page, or script inside a module (e.g., `.../module/hr/employees/components`), traverse upwards to resolve the module directory name (`employees`) and the portal name (`hr`).

---

## Framework Detection & Target Directory Structure

The agent must automatically inspect setup files (like `package.json` dependencies) or parent directories to determine the framework.

### 1. Vue.js Structure
If Vue is used, the module must be created under `resources/views/web/src/module/<portal_name>/<module_name>` with the following structure:
```
<module_name>/
├── components/           # Vue sub-components (.vue)
├── pages/                # Main Vue views/pages (e.g., <ModuleName>.vue)
├── script/               # Composable files and API requests
│   ├── useApiRequest.js  # API request functions utilizing global `http` (mock first)
│   └── use<ModuleName>.js # Composable state machine managing filters, lists, and actions
└── webRoute.js           # Route configuration for dynamic route importing
```

### 2. React Structure
If React is used, the module must be created under the React module path (e.g., `src/modules/<portal_name>/<module_name>/` or equivalent folder structure found in the project) with the following structure:
```
<module_name>/
├── components/           # React sub-components (.jsx or .tsx)
├── pages/                # Main React page components (e.g., <ModuleName>.jsx)
├── hooks/                # React custom hooks managing state and actions (e.g., use<ModuleName>.js)
├── services/             # React API request hooks or client calls (e.g., useApiRequest.js / .ts)
└── routes.js             # Route configurations
```
---
### Frontend Implementation Guidelines

The guidelines below show standard implementation patterns. Adapt these to the detected framework (Vue composition API vs. React functional hooks):

#### 1. Routes Definition (`webRoute.js` / `routes.js`)
Export a default array or route list for the module's pages.
- **For Vue**:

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
- **For React**: Export standard React routes matching the project's routing system (e.g. React Router config).

#### 2. API Request Layer (`useApiRequest.js` / `.ts`)
Create functions/hooks to communicate with the backend. 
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

#### 3. State Management (Vue Composable or React Custom Hook)
Manage reactive states, active filters, loading indicators, and actions:
- **For Vue**: Use Vue's reactive refs and watchers in `use<ModuleName>.js`.
- **For React**: Use custom hook state (`useState`, `useEffect`, `useMemo`) in `hooks/use<ModuleName>.js`.

```javascript
import { ref, onMounted, onUnmounted, watch } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";
import { debounce } from "@/src/utils/debounce";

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

  // Create a debounced function for fetching data
  const debouncedFetch = debounce((params) => {
    fetchData(params);
  }, 300);

  // Watch search query with debounce to prevent excessive API calls
  watch(searchQuery, (newVal) => {
    debouncedFetch({
      search: newVal,
      status: selectedStatus.value,
      page: 1
    });
  });

  // Watch non-text filters for immediate update
  watch(selectedStatus, (newVal) => {
    fetchData({
      search: searchQuery.value,
      status: newVal,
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

  // Clean up pending debounced calls on unmount to prevent memory leaks/unwanted updates
  onUnmounted(() => {
    debouncedFetch.cancel();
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
- **View/Page Files**: Main page files should go in the `pages/` directory (e.g., `pages/<ModuleName>.vue` for Vue, or `pages/<ModuleName>.jsx` / `pages/<ModuleName>.tsx` for React).
- **Framework Standards**: Always use `<script setup>` and composition hooks for Vue. For React, use modern functional components, hooks, and proper type definitions if TypeScript is used.
- **Breadcrumbs**: Include a styled breadcrumb navigation mapping the module path (e.g., `<PORTAL_NAME> / <ModuleName>`).
- **Premium Aesthetics**:
  - Grid & list view toggling with state persistence via `localStorage`.
  - Search inputs with modern icons (like `mdi-magnify`).
  - Loading states using a shared `<LoadingState>` component.
  - Floating action buttons for mobile layouts (`lg:hidden`).
  - **Premium Tailwind gradients, subtle shadows, and borders**: Use premium aesthetics.
  - **Card Background & Border Standard (Dark Mode Pop)**: All layout cards, panel blocks, and table containers must use `bg-white dark:bg-slate-800` backgrounds (rather than `dark:bg-slate-900` which blends flatly into the body background in dark mode), paired with borders using `border-slate-200/60 dark:border-slate-700` and soft shadow styling (e.g., `shadow-sm` or `shadow-md`).
  - **Portal-Specific Accent Colors**: All layout accent classes, welcome banner gradients, button styles (hovers/active borders), and active sidebar link classes MUST be synchronized based on the target portal theme:
    - **Employee**: Amber/Orange (e.g. `bg-amber-600`, `from-amber-700 via-amber-600 to-orange-600`, `active-class="nav-link-active-employee"`)
    - **Manager**: Red (e.g. `bg-red-600`, `from-red-700 via-red-650 to-rose-600`, `active-class="nav-link-active-manager"`)
    - **HR**: Emerald (e.g. `bg-emerald-600`, `from-emerald-700 via-emerald-600 to-teal-600`, `active-class="nav-link-active-hr"`)
    - **Timekeeping**: Blue (e.g. `bg-blue-600`, `from-blue-700 via-blue-600 to-indigo-600`, `active-class="nav-link-active-timekeeping"`)
    - **Payroll**: Cyan (e.g. `bg-cyan-600`, `from-cyan-700 via-cyan-600 to-sky-600`, `active-class="nav-link-active-payroll"`)
    - **Admin**: Slate (e.g. `bg-slate-700`, `from-slate-700 via-slate-600 to-zinc-700`, `active-class="nav-link-active-admin"`)
    Avoid using hardcoded values of other portals unless they represent standard semantic states (e.g., Red for errors/alerts, Emerald for active check-ins, Amber for warnings).
  - Responsive alignment (flex layouts, responsive grids).

#### 5. Reusable & Global Components Guideline
- **Prioritize Reuse**: Always check for existing global or cross-module components before writing components locally:
  - **Codebase Search**: Search the workspace using grep or listing commands for pre-existing UI modules or table representations (e.g., `TimesheetTable`, `EmployeeSelector`, `LeavesCredit` panels).
  - **Cross-Module Imports**: If a reusable component is found in another module (e.g., under `@/src/module/timekeeping/...`), import it directly instead of copying its code or generating local duplicates.
  - **Modals/Dialogs**: Use `Modal` (imported from `@/src/components/Modal.vue`). Do not write custom backdrop overlays or custom modal frames in the local page/component files.
  - **Dropdowns & Selectors**: Check if `CSelect` (registered globally) can be used.
  - **Pagination**: Use `Pagination` (registered globally) for lists and grids.
  - **Loaders**: Use `LoadingState` or `Spinner` / `Loading` (registered globally).
  - **Status Badges**: Use `<StatusBadge>` (registered globally) for all state indicators (Active/Inactive, Approved/Pending/Rejected, etc.) to keep status representations consistent. No import is needed.
  - **Empty Result States**: Use `<EmptyState>` (registered globally) when tables, selectors, or search listings return zero records. No import is needed.
  - **Skeleton Loaders**: Use `<TableSkeleton>` (registered globally) for visual-friendly loading states in tabular listings. No import is needed.
- **Global Utilities**: Leverage shared functions in `@/src/utils/` instead of writing custom inline parsing/formatting logic:
  - `debounce` (from `@/src/utils/debounce`): Debouncing text inputs.
  - `throttle` (from `@/src/utils/throttle`): Throttling fast-firing scroll/resize events.
  - `formatDate`, `daysBetween`, `timeAgo` (from `@/src/utils/dateFormatter`): Managing dates, calculating leave durations, and relative log timestamps.
  - `formatCurrency`, `parseCurrency` (from `@/src/utils/currency`): Formatting currency rates (e.g. PHP `₱12,500.00`) and payroll parsing.
- **Global Composables**:
  - `useLocalStorage` (from `@/src/composables/useLocalStorage`): For persistent reactive state syncing (like saving active tabs, table views, or search filter states).
- **Custom Directives**:
  - `v-click-outside` (registered globally): For closing custom dropdowns, select options, and context menus when clicking outside the bound element. No manual import or registration is needed.
- **Creating New Global Components**: If you are implementing a modular page and realize a component is general-purpose enough to be useful elsewhere (e.g. a custom date range picker, user profile card, file uploader widget), create it inside `resources/views/web/src/components/` (for Web portal) or the corresponding mobile components directory. Make sure to:
  - Follow the styling patterns of other components in that folder.
  - Document its props and usage so other components/pages can easily consume it.

#### 6. System Design & Performance Optimization Guidelines
- **Lazy Loading**:
  - **Dynamic Route Importing**: Always dynamic-import page components in route files (`webRoute.js` / `routes.js`) using `() => import(...)`.
  - **Async/Lazy Components**: For large, heavy, or secondary components (e.g., Modals, Charts, rich editors, document viewers), load them asynchronously (Vue: `defineAsyncComponent()`, React: `React.lazy()`) to reduce initial package size.
  - **Images & Media**: Use native `loading="lazy"` on all off-screen images to save network bandwidth and speed up page rendering.
- **Search & Input Optimization (Debouncing/Throttling)**:
  - **Debounced Inputs**: When text input triggers dynamic searches, lists, or suggestions, always apply a debounce (usually 300ms) to wait until the user stops typing before making API calls.
  - **Throttling UI Listeners**: Limit execution frequency of scroll, resize, or drag events using throttling to keep frame rates steady.
- **Resource Management & Memory Leak Prevention**:
  - **Lifecycle Cleanup**: Always clean up timeouts, intervals, resize observers, custom event listeners, and subscriptions inside `onUnmounted` (Vue) or the cleanup function of `useEffect` (React) to avoid memory leaks.
  - **API Request Cancellation**: Cancel pending requests when filters change or when the component unmounts using `AbortController` to avoid race conditions and save network bandwidth.
- **Data Rendering & Computations**:
  - **Pagination**: Implement pagination for lists and grids to avoid high-volume payload rendering issues.
  - **Virtual Scrolling**: Use virtual list rendering for non-paginated lists with hundreds of elements to keep the DOM clean.
  - **Memoization**: Cache heavy values using computed properties (`computed` in Vue) or memoization hooks (`useMemo`, `useCallback` in React) to prevent recalculating on every redraw.
