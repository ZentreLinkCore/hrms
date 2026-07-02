# Vue Standards

This document outlines the Vue.js architecture, style guidelines, and code quality expectations for frontend development in the HRMS project.

---

## 1. Composition API & `<script setup>`

- **Mandatory setup**: Always use the `<script setup>` syntax for all Vue 3 components.
- **Imports order**:
  1. Vue imports (`ref`, `reactive`, `computed`, `watch`, lifecycle hooks)
  2. Router/store hooks (`useRoute`, `useRouter`, etc.)
  3. Composables & API helper layers (`useApiRequest`, `useEmployee`, etc.)
  4. Global utilities (`debounce`, `formatDate`, etc.)
  5. Component imports
  6. Props and emits definitions (`defineProps`, `defineEmits`)

---

## 2. Reactivity Guidelines (`ref` vs `reactive`)

- **Standardize on `ref`**: Use `ref` for primary reactivity (scalars, arrays, objects) to keep variable access syntax explicit (`.value` inside script tags).
- **Use `reactive` only for grouping forms/filters**: Use `reactive` for form submissions or search filters states where grouping properties improves read/write operations (e.g. `const filters = reactive({ name: '', department_id: null })`).
- **Do NOT Destructure Reactive Objects**: Destructuring `reactive` fields breaks reactivity. Always use `toRefs(reactiveObject)` if destructuring is necessary.

---

## 3. Component Communication & Structuring

- **Props validation**: Define strict typing and default values for all props.
  ```javascript
  const props = defineProps({
    employeeId: {
      type: Number,
      required: true
    },
    isOpen: {
      type: Boolean,
      default: false
    }
  });
  ```
- **Custom Events (`defineEmits`)**: Explicitly declare emitted events using `defineEmits`. Use kebab-case for custom events (e.g., `emit('update-list')`).
- **Scoped Styling**: Always scope CSS style blocks (`<style scoped>`) to avoid visual leaks to parent layouts. Prefer Tailwind CSS utilities over custom styles.

---

## 4. Composables & State Management

- **Modular state management**: Create a composable (`use<ModuleName>.js`) under the module's `script/` folder to manage the state flow, loaders, filters, and actions.
- **API separation**: Keep raw HTTP logic in `useApiRequest.js`. The state composable (`use<ModuleName>.js`) should import `useApiRequest` and call its methods, mapping response data to local reactive references.
- **Shared composables**: Keep general features (e.g., local storage sync, window resize trackers) in the global composables folder (`resources/views/web/src/composables/`).

---

## 5. Visual Consistency & Global Components

- **Check before build**: Before building any local component, check if it's already defined globally under `resources/views/web/src/components/`.
- **Global registration usage**: Do not import globally registered components like `Modal.vue`, `CSelect.vue`, `Pagination.vue`, `<StatusBadge>`, `<EmptyState>`, or `<TableSkeleton>` — consume them directly.
