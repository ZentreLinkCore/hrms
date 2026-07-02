# Context Loading

This document controls the amount of file context loaded by the AI agent before code generation, ensuring token efficiency and layout scoping.

---

## 1. Context Priority Hierarchy

When loading context to understand features or debug issues, prioritize files in this order:

1. **Current File**: The active document being edited or reviewed.
2. **Current Folder**: Adjacent files and subfolders within the module directory.
3. **Shared Components / Base Classes**: Global helper modules and shared widgets.
4. **Related Module**: Sibling features under the same portal namespace.
5. **Current Portal**: Portal-level configurations and routes.
6. **Entire Project**: Loaded **only** if the user explicitly requests repository-wide context.

---

## 2. Context Protection Rules

- **Token Protection Limits**: Never load more than **2 full files** into the active context window simultaneously, unless executing a complex multi-file merge or refactoring task.
- **Snippet-First Inspections**: Prefer reading specific line ranges or targeted code snippets (using `view_file` boundaries) over loading full-file context whenever possible.
- **Strict Boundary Separation**:
  - Never inspect backend logic (Controllers, Models, Migrations) during frontend client implementations.
  - Never inspect frontend templates or CSS code when scaffolding API routes or databases.
  - Never load or inspect mobile application code (iOS/Android/React Native) during web dashboard updates.
- **Unrelated Module Scoping**: Avoid loading logs, configuration arrays, or logic from unrelated functional areas (e.g. do not load payroll calculator logic when editing timekeeper adjustments).
