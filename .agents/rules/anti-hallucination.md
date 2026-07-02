# Anti-Hallucination

This document establishes constraints and guidelines to reduce AI hallucinations and ensure all generated logic, files, and schemas align strictly with real database fields and existing codebase endpoints.

---

## 1. Do Not Fabricate

Never invent, assume, or fabricate any of the following items:

- Database Tables & Column Names
- Models & Relationship Mappings
- Routes & HTTP Endpoints
- Controllers & Namespace Structures
- Services, Queries, & Handler Names
- Policies, Gates, or Auth Roles
- Permission Keys
- Status Enums
- API Payload Schema Shapes
- Environment Variables (`.env`)

---

## 2. Verify First

- **Search Existing Code**: Always perform searches (using grep or file checks) to verify database fields, route names, or model classes before using them in code.
- **Project Convention Mapping**: If a required class, model, route, or utility does not exist, scaffold a new implementation following the project's exact namespace, file organization, and suffix patterns.
- **Clarify When Unsure**: If database structures, endpoint paths, or payroll rules cannot be verified confidently, stop and ask the user for clarification rather than guessing or assuming shapes.
- **Real Code Over Assumption**: Never copy hypothetical structures from external generic documentation. Always match the repository's concrete implementations.
