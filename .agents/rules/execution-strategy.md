# Execution Strategy

This document defines the rules and protocols for how the AI agent searches and inspects the workspace, optimizing search efficiency and minimizing token consumption.

---

## 1. Search Order Priority

When looking for implementations, helpers, templates, or files, follow this sequence:

1. **Current Module**: Search the directory of the target feature first.
2. **Shared/Global Resources**: Check global utilities, shared components, or base classes.
3. **Related Sibling Modules**: Scan adjacent modules inside the same portal.
4. **Current Portal**: Look across the active portal folder.
5. **Entire Project**: Check the whole repository **only** when explicitly requested by the user.

---

## 2. Scan Minimization & Early Exit

- **Stop Searching Immediately**: As soon as a suitable, functional, or reusable implementation is discovered, stop the search. Do not continue scanning for "better" alternative implementations.
- **Inspect Module-Specific Files Only**: Limit file inspection strictly to files that are directly related to the active module.
- **No Repository-Wide Analysis**: Never run project-wide grep searches or file listings for normal implementation tasks unless requested.
- **Optimize Token Usage**: Avoid scanning unrelated folders (e.g. vendor, node_modules, storage, or documentation paths) to keep context size clean.
