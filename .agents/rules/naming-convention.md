# Naming Convention Standards

This document defines the naming conventions for all file types, variables, databases, and architectural layers in the HRMS project.

---

## 1. Frontend Casing Guidelines

- **Vue Components (`.vue`)**: Use **PascalCase** for all component names (e.g., `EmployeeSelector.vue`, `LeaveDetailsModal.vue`).
- **Composables / Hooks (`.js`)**: Use **camelCase** prefixed with "use" (e.g., `useEmployee.js`, `useApiRequest.js`).
- **Utility Scripts / Assets**: Use **camelCase** or **kebab-case** (e.g., `dateFormatter.js`, `useFileUpload.js`).
- **Routes / Views Configuration**: Use **camelCase** (e.g., `webRoute.js`, `routes.js`).

- **Naming Convention Detection**: Always detect whether the project uses `PascalCase`, `kebab-case`, or `snake_case` in adjacent portal directories and preserve the existing naming convention instead of introducing mixed naming styles.

---

## 2. Backend Casing Guidelines

- **Models**: Use **PascalCase** singular (e.g., `Employee`, `LeaveApplication`).
- **Controllers**: Use **PascalCase** plural ending with "Controller" (e.g., `EmployeesController`, `LeaveApplicationsController`).
- **Form Requests**: Use **PascalCase** starting with action or class name (e.g., `StoreEmployeeRequest`, `UpdateLeaveStatusRequest`).
- **Eloquent Resources**: Use **PascalCase** ending with "Resource" (e.g., `EmployeeResource`).
- **Seeders & Factories**: Use **PascalCase** ending with "Seeder" or "Factory" (e.g., `EmployeeSeeder`, `LeaveApplicationFactory`).

---

## 3. Database Naming Rules

- **Tables**: Use **snake_case** plural (e.g., `employees`, `leave_applications`, `attendance_logs`).
- **Columns / Attributes**: Use **snake_case** (e.g., `employee_id`, `first_name`, `clock_in_time`, `status`).
- **Foreign Keys**: Match target singular table name appended with `_id` (e.g., `employee_id`, `department_id`).
- **Pivot Tables**: Match singular model names in alphabetical order (e.g., `employee_project`).

---

## 4. Coding Variables & Constants

- **JavaScript Variables & Functions**: Use **camelCase** (e.g., `isLoading`, `fetchDataList()`).
- **PHP Variables**: Use **camelCase** or **snake_case** matching local codebase patterns.
- **Constants**: Use **UPPER_SNAKE_CASE** (e.g., `STATUS_ACTIVE`, `MAX_LEAVE_DAYS`).
- **API Keys & Keys in JSON Responses**: Standardize on **snake_case** or camelCase based on active controller resources.
