# Testing Standards

This document outlines the testing strategies, frameworks, and requirements to ensure logical correctness and prevent code regression in the HRMS application.

---

## 1. Backend Testing (PHPUnit)

- **Test Suite Structure**:
  - **Unit Tests**: Test logic isolated from database access (e.g. calculation engines, helper scripts, rate matrices).
  - **Feature Tests**: Test requests, authentication guards, validations, and database writes (e.g., submitting a leave request, checking in).
- **Database Operations**:
  - Always use the `RefreshDatabase` trait for testing database states to keep the environment clean.
- **Mocking**:
  - Mock external integrations (e.g. SMS gateways, biometric clock devices, email notifications) to isolate unit execution.

---

## 2. Frontend Testing (Vitest & Vue Test Utils)

- **Focus Areas**:
  - Verify reactive properties, computer attributes, and custom input handlers.
  - Test modal popups, click-outside events, and dropdown selections.
- **Mocking API Calls**:
  - Stub axios/http handlers to verify UI responses to network variations (success states, payload failures, structural shifts).

---

## 3. High-Priority Coverage Target (HRMS Domain)

Due to the critical nature of HR calculations, write comprehensive test cases covering the following logic:

- **Leave Credits Balance**: Deducting balances correctly based on half-days, weekends, holidays, and unpaid leave types.
- **Overtime & Differential Calculations**: Asserting correct rates for night differentials (10 PM to 6 AM), special holidays, regular holidays, and rest days.
- **Tax & Contributions**: Confirming payroll calculations (withholding tax brackets, SSS table matches, PhilHealth percentage matches, Pag-IBIG limits).
