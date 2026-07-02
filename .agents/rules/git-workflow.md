# Git Workflow Standards

This document establishes the Git branching models, commit message rules, and pull request procedures for the HRMS development cycle.

---

## 1. Branch Naming Conventions

All branch names must be prefixed with their scope followed by a short description:

- **`feature/`**: New page, dashboard, or layout implementations (e.g., `feature/leave-application-form`, `feature/payroll-sss-table`).
- **`bugfix/`**: Resolving errors, visual quirks, or logical flaws (e.g., `bugfix/attendance-timezone-offset`, `bugfix/employee-dropdown-modal`).
- **`hotfix/`**: Critical patches targeting production systems (e.g., `hotfix/payroll-total-negative-value`).
- **`refactor/`**: Optimizing imports, code structural shifts, or performance changes without adding features (e.g., `refactor/lazy-load-employee-details`).

---

## 2. Commit Message Standards

Follow **Conventional Commits** formatting (`type(scope): description`):

- **Types**:
  - `feat`: A new user-facing capability.
  - `fix`: A patch/fix resolving an error.
  - `refactor`: Structural changes to active code.
  - `docs`: Modifying READMEs, setup guides, or comments.
  - `test`: Adding or revising test blocks (PHPUnit/Vitest).
  - `chore`: Modifying build scripts, package files, or configs.
- **Examples**:
  - `feat(leave): implement balance calculator UI`
  - `fix(payroll): prevent negative deductions during tax checks`
  - `refactor(components): move custom dropdown to global CSelect`

---

## 3. Pull Request & Merging Process

- **Single Purpose**: Keep pull requests focused on a single issue or card.
- **Clean Git History**:
  - Squash and merge branches to keep the main branch history clean and linear.
  - Delete features/bugfix branches immediately after merging.
- **Strict Rule**: Never commit directly to the `main` or `master` branches. All changes must pass through a Pull Request and code review.
