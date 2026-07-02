# Coding Standards

This document defines the general coding standards and guidelines for the HRMS project. These practices ensure maintainability, readability, and consistency across both frontend (JavaScript/Vue) and backend (PHP/Laravel) systems.

---

## 1. Clean Code & Readability

- **Expressive Names**: Variable, function, and class names must be self-descriptive. Avoid cryptic abbreviations (e.g., use `$employeeRepository` instead of `$empRepo`).
- **Single Responsibility Principle (SRP)**: Each class, method, or function must have exactly one responsibility. If a function does more than one thing, split it.
- **Function/Method Length**: Keep functions small. As a guideline, a function should fit on a single screen (ideally under 40 lines of logic).
- **Self-Documenting Code**: Write code that is easy to read without comments. Use comments only to explain *why* something is done, not *what* or *how* it is done.

---

## 2. Code Style & Formatting

- **JavaScript/Vue Formatting**: Follow standard ESLint rules. 
  - Use 2-space indentation.
  - Use single quotes (`'`) for strings unless template literals (backticks) are required.
  - Always use semicolons.
  - Use trailing commas in multi-line arrays and objects.
- **PHP/Laravel Formatting**: Follow PSR-12 and PSR-4 coding standards.
  - Use 4-space indentation.
  - Use camelCase for methods, PascalCase for classes, and snake_case for array keys and properties.
  - Always use typed properties and return types where possible.

---

## 3. Error & Exception Handling

- **Fail Loudly & Early**: Validate inputs and preconditions immediately. Avoid nested loops or conditional hierarchies.
- **Catch Specific Exceptions**: Do not catch generic classes like `Exception` or `Error` unless absolutely necessary. Catch the specific exception (e.g., `ModelNotFoundException`).
- **Graceful UI Feedback**: Always intercept backend/API errors on the frontend and show user-friendly alert/toast notifications (e.g., using `confirmAlert.js` or global error catchers) instead of silent failures or raw system stack traces.

---

## 4. No Duplicate Implementations

- **DRY Principle (Don't Repeat Yourself)**: Before writing any utility, component, or logic:
  - Check the existing global utilities (`resources/views/web/src/utils/`).
  - Check global components (`resources/views/web/src/components/`).
  - Search sibling modules for reusable patterns.
- **Refactor to Reusable Blocks**: If you write the same block of logic three times, refactor it into a shared helper function, composable, or custom component.
