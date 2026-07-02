# Laravel Standards

This document establishes development standards, architectural patterns, and code guidelines for the Laravel backend in the HRMS project.

---

## 1. Controller Design (Thin Controllers)

- **Thin controllers, thick models/services**: Keep controllers focused strictly on HTTP operations (handling requests, validating, delegating tasks, and returning responses).
- **Route model binding**: Always use route model binding (e.g., `public function show(Employee $employee)`) to automatically fetch models and handle 404 responses.
- **Do not write query logic in Controllers**: Never execute raw database queries, complex filters, or loops inside controller actions. Delegate to services, actions, or query scopes.

---

## 2. Request Validation (FormRequests)

- **Never validate inline**: Do not use `$request->validate([...])` inside controllers. Always create a dedicated `FormRequest` class (e.g., `StoreLeaveRequest`).
- **Authorization rule**: Implement the `authorize` method in FormRequest classes to verify permissions before running validation rules.
- **Strict rules**: Use absolute types (e.g., `exists:employees,id`, `date_format:Y-m-d`, `enum:App\Enums\LeaveStatus`).

---

## 3. Database & Eloquent Models

- **Eager loading (N+1 Prevention)**: Eager load relationships by default using `$with` on the model or `with()` inside database queries to prevent database bottlenecks.
- **Database transactions**: Wrap any operation modifying multiple tables or running loops (e.g., payroll generation, attendance processing) inside a database transaction:
  ```php
  DB::transaction(function () use ($data) {
      // Multiple database insertions / updates
  });
  ```
- **Query Scopes**: Define common filter states (e.g. `scopeActive`, `scopeByDepartment`) as query scopes on the Eloquent model instead of appending conditions dynamically.

---

## 4. API Responses (Eloquent Resources)

- **Never return raw models**: Always transform Eloquent models into JSON payloads using `JsonResource` or `ResourceCollection`.
- **Expose only safe fields**: Ensure sensitive information (such as password hashes, API tokens, internal flags) is excluded from resources.
- **CamelCase formatting**: Convert snake_case database attributes to camelCase within API resources for frontend consistency if needed, or follow a strict consistent output standard.

---

## 5. Domain Architecture (Services & Actions)

- **Service Pattern**: Group related business logic (e.g. `LeaveCalculationService`) inside Domain Services.
- **Single Action Classes**: For distinct domain transactions (e.g. `ProcessAttendanceAction`, `CalculateTaxAction`), implement single-action classes containing a public `execute()` method. This simplifies testing and reuse across Web, API, and Console commands.
