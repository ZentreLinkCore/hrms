# Duplicate Prevention

This document enforces code reuse and prevents duplicate class, utility, and component definitions in the project workspace.

---

## 1. Search Before Creation

Before generating a new file or class, search the current directory structure and global folders to check for existing matches of:

- Components (Modals, Dropdowns, Tables, Buttons)
- Controllers
- Models
- Services
- Queries (Domain Queries)
- Handlers (Domain Actions)
- Requests (FormRequests)
- Policies & Gates
- API Resources
- Utilities (Date/Time formats, currency formatters)
- Helper Functions

---

## 2. Reuse & Extension Rules

- **Reuse Existing Implementation**: If a matching or highly similar class/helper/component exists, import and reuse it directly.
- **Extend Rather Than Duplicate**: If the existing implementation lacks a required field or method, extend it by adding the missing field or helper rather than writing a new duplicate version.
- **No Duplicate Logic**: Never recreate identical business calculations (e.g. daily rate calculator, holiday premium multipliers, tax brackets) in different parts of the project. Maintain a single source of truth.
- **Keep Directories Clean**: Never save duplicates of helper libraries or modules under local feature folders. If a helper is useful in multiple locations, refactor it into the global folders.
