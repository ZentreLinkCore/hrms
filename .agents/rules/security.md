# Security Standards

This document defines the security parameters and protocols required to protect sensitive employee records, attendance details, and payroll data in the HRMS system.

---

## 1. Frontend Security Rules

- **Avoid Raw HTML (`v-html`)**: Never use `v-html` to render user-supplied strings or data columns. Standardize on `v-text` or default bindings (`{{ }}`) to prevent Cross-Site Scripting (XSS) attacks. If raw HTML formatting is required, sanitize it.
- **Client-Side Authorization Guards**: Intercept routes in `webRoute.js` to ensure users cannot load views that mismatch their active portal permissions (e.g. standard employees entering payroll dashboard routes).
- **Secure Storage**: Do not save sensitive data (such as salaries, tax details, ID numbers, password fields) in `localStorage` or `sessionStorage` in plain text. Store only routing configurations or UI toggle settings (e.g., dark mode settings, list vs. grid views).

---

## 2. Backend Security & Data Protection

- **Input Validation**: Never trust incoming HTTP requests. Every route modification must be validated through a `FormRequest` class.
- **Strict Authorization Policies**: Every model action must be checked using Laravel policies:
  ```php
  // In Controller:
  $this->authorize('view', $leaveApplication);
  ```
  Ensure employees can only access their own files, while managers can access their direct reports, and only designated HR users can view system-wide files.
- **Prevent SQL Injection**: Avoid raw DB query queries (`DB::raw()`). Always bind parameters when dynamic inputs are required:
  ```php
  // Good:
  Employee::whereRaw('salary > ?', [$minSalary])->get();
  ```
- **PII Data Encryption**: Personally Identifiable Information (such as bank details, social security numbers, or tax declarations) must be encrypted inside database tables using Laravel's database encryption capabilities before write.
- **API Rate Limiting**: Apply rate-limiting middleware to sensitive endpoints (like authentication, check-in log registers, or password updates).
