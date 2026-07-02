# Documentation Standards

This document establishes standard procedures for writing inline code comments, docstrings, API descriptions, and system setup logs.

---

## 1. Inline Comments & Docstrings

- **Explain the "Why", not the "What"**: Do not write comments describing obvious code execution. Write comments explaining business exceptions, compliance logic, or calculation choices (e.g. why specific tax deductions apply only to certain employee statuses).
- **PHP Docstrings (PHPDoc)**: Write PHPDocs for all controllers, models, and action classes:
  ```php
  /**
   * Calculate regular and holiday overtime rates for a given attendance record.
   *
   * @param  \App\Models\AttendanceLog  $log
   * @param  bool  $isHoliday
   * @return array{amount: float, regular_hours: float, overtime_hours: float}
   * @throws \InvalidArgumentException
   */
  ```
- **JavaScript Docstrings (JSDoc)**: Write JSDoc comments for all composables, custom helper utilities, and props parameters:
  ```javascript
  /**
   * Formats a raw number or string into Philippine Peso (PHP) format.
   * @param {number|string} amount
   * @returns {string} e.g. "₱12,500.00"
   */
  ```

---

## 2. API Documentation

- **Request & Response Models**: Document API parameters (path inputs, query parameters, request body schemas) and standard output structures (success blocks, validation error models, system failures).
- **Synchronize changes**: When altering route actions, updating column details, or altering payload formats, immediately reflect these changes in the api reference or developer documentation.

---

## 3. Readme & System Setup

- **Keep it build-ready**: If a new environment key is added to `.env.example`, document its purpose and options in the main workspace README.
- **Docker & Dependencies**: Keep npm packages and composer libraries documented if they require specific system library dependencies or Docker system setups.
