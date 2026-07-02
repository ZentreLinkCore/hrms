# Project Structure Standards

This document describes the directory organization, module architecture, and folder expectations for the HRMS repository.

---

## 1. Directory Blueprint

The repository matches a modular Laravel + Vue structure:

```
hrms/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Thin HTTP Controllers
│   │   └── Requests/       # Form Request Validation classes
│   └── Models/             # Eloquent Models
├── config/                 # Laravel system configurations
├── database/
│   ├── migrations/         # DB Migrations (highly structured, with indexes)
│   └── seeders/            # Dev seeders (with mock data)
├── resources/
│   └── views/
│       └── web/            # Portal Web frontend
│           └── src/
│               ├── components/ # Global reusable components (Modal, CSelect, etc.)
│               ├── layout/     # Master templates (SidebarLayout, NavbarLayout)
│               ├── utils/      # Shared helpers (dateFormatter, debounce, etc.)
│               └── module/     # Portal-specific modules (employees, timesheets)
├── routes/
│   ├── api.php             # API endpoints
│   └── web.php             # Web controller entries
└── rules/                  # Workspace Coding & Architecture Rules
```

---

## 2. Frontend Module Structure

Every feature module inside `resources/views/web/src/module/<portal_name>/<module_name>/` must follow this structure:

- **`components/`**: local Vue components specific only to this module (e.g. `EmployeeTable.vue`, `LeaveDetailsModal.vue`).
- **`pages/`**: Main wrapper pages loaded directly via routes. Name matching module name (e.g. `EmployeeMasterlist.vue`).
- **`script/`**: Composable state machines and API request functions:
  - `useApiRequest.js`: Handles API integrations and returns mock datasets during frontend-only setup.
  - `use<ModuleName>.js`: Manages filters, lists, modal states, loading toggles, and data tables.
- **`webRoute.js`**: Router config exporting route configurations for lazy-loading views.

---

## 3. Boundary Rules

- **No Shared Frontend-Backend Folders**: Frontend assets must remain strictly under `resources/views/web/src/`. Never save Vue components in the `public/` directory or root folders.
- **No Cross-Module Layout Contamination**: Modules should never directly read local component files inside a sibling portal unless declared inside a shared component layer (`resources/views/web/src/components/`).
- **Workspace Scratch Scripts**: Temporary scripts or debugging helper files must be saved in `.agents/scratch/` or `storage/` — never commit scratch files to the root directory.
