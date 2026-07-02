# Incremental Generation

This document defines the rules for modifying existing files safely, preserving comments, formats, and custom logic while introducing updates as minimal diffs.

---

## 1. Safety Checks & Modifiers

- **Verify File Existence**: Before performing edits, inspect whether the target file already exists in the system.
- **Update Missing Segments Only**: If the file exists, modify only the missing lines or insert the specific methods requested. Never overwrite working files or replace entire class files when a simple insert is sufficient.
- **Never Overwrite Functional Code**: Avoid replacement blocks that destroy existing capabilities, customized business configurations, or developer validations.

---

## 2. Preservation Rules

When editing existing source code files, you MUST preserve:

- **Developer Comments**: Keep inline comments, documentation blocks (JSDoc, PHPDoc), and custom guidelines.
- **Business Logic**: Do not modify surrounding calculations, constraints, or validation logic unless explicitly requested.
- **File Formatting**: Follow the existing indentation (2-space vs. 4-space), bracket styles, and spacing of the file.
- **Existing Imports**: Retain imports and dependencies. Add new imports cleanly at the top of the file without creating duplicates.
- **Custom Methods**: Keep custom methods or routes intact, appending new endpoints or handlers at the end of groups.

---

## 3. Minimal Diffs

- **Generate Smallest Changes**: Focus edits on precise lines of code. The resulting modification should be a minimal and readable diff.
- **Avoid Unnecessary Refactoring**: Do not rewrite or reorganize working files unless the user explicitly requests code cleanups or optimizations.
