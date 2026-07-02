# Performance Standards

This document establishes performance guidelines, data scaling policies, and loading strategies to ensure fast page loads, low network consumption, and optimal server execution.

---

## 1. Frontend Performance & Memory Management

- **Dynamic Routes & Lazy Loading**:
  - Always lazy-load routes in `webRoute.js` / `routes.js` using `() => import(...)`.
  - For complex secondary modules (e.g. modals with large charts, document editors, PDF viewers), load them as async components:
    ```javascript
    import { defineAsyncComponent } from 'vue';
    const LeaveChartModal = defineAsyncComponent(() => import('./components/LeaveChartModal.vue'));
    ```
- **Debounced Inputs**:
  - Always debounce text-based search fields or auto-suggest selectors by `300ms` using the global `debounce` utility to avoid duplicate/consecutive API requests.
- **Resource Cleanup**:
  - Clean up intervals, timeouts, custom events, and window resize listeners in `onUnmounted` (Vue) or return function in `useEffect` (React) to prevent memory leaks.
  - Abort active axios/fetch queries (`AbortController`) on component unmount or when filters update.

---

## 2. Database & Backend Optimization

- **Eloquent N+1 Prevention**:
  - Never load relationships in loop constructs. Eager-load relations (`with(['department', 'position'])`) when querying lists.
- **Database Chunking**:
  - Use `chunk()` or `lazy()` when parsing thousands of records (e.g. payroll processing, daily attendance logs) to avoid memory limits:
    ```php
    Employee::active()->chunk(100, function ($employees) {
        foreach ($employees as $employee) {
            // Process payroll
        }
    });
    ```
- **Cursor Pagination**:
  - Use `cursorPaginate()` instead of traditional `paginate()` for high-volume logs (e.g., audit/transaction trails, daily temperature checks) to avoid heavy offset database scans.
- **DB Indexing**:
  - Ensure foreign keys and commonly searched fields (`employee_id`, `date`, `status`, `portal_access`) are indexed in migrations.
