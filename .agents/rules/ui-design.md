# UI & Design Standards

This document establishes the UI design guidelines, layout principles, and consistency standards for the HRMS frontend, ensuring a premium visual presentation and layout unity.

---

## 1. Card & Panel Layout Standards

- **Standard Cards**: Layout cards, lists, panels, and table containers must use the following styling:
  - **Light Mode**: `bg-white border border-slate-200/60 shadow-sm`
  - **Dark Mode**: `dark:bg-slate-800 dark:border-slate-700` (Avoid `dark:bg-slate-900` which blends flatly into the body background).
- **Rounded Corners**: Follow a uniform border-radius structure:
  - `rounded-lg` (8px) for buttons, select inputs, and small alerts.
  - `rounded-xl` (12px) for general tables, cards, and modal sheets.
  - `rounded-2xl` (16px) for master page banners or dashboard dashboards.

---

## 2. Portal-Specific Accent Colors

To provide clear contextual orientation, all color accents, active states, and layout details must align with the target portal:

| Portal | Primary Tail class | Gradient Theme | Active Link Class |
| :--- | :--- | :--- | :--- |
| **Employee** | `bg-amber-600` | `from-amber-700 via-amber-600 to-orange-600` | `nav-link-active-employee` |
| **Manager** | `bg-red-600` | `from-red-700 via-red-650 to-rose-600` | `nav-link-active-manager` |
| **HR** | `bg-emerald-600` | `from-emerald-700 via-emerald-600 to-teal-600` | `nav-link-active-hr` |
| **Timekeeping**| `bg-blue-600` | `from-blue-700 via-blue-600 to-indigo-600` | `nav-link-active-timekeeping` |
| **Payroll** | `bg-cyan-600` | `from-cyan-700 via-cyan-600 to-sky-600` | `nav-link-active-payroll` |
| **Admin** | `bg-slate-700` | `from-slate-700 via-slate-600 to-zinc-700` | `nav-link-active-admin` |

- **Strict Rule**: Do not use hardcoded values of other portals unless they represent standard semantic states (e.g., Red for errors/alerts, Emerald for active check-ins, Amber for warnings).

---

## 3. Form & Input Design

- **Structure**: Group form controls inside responsive grids: `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4`.
- **Labels**: Always use standard, readable fonts for input labels (`text-slate-700 dark:text-slate-350 text-sm font-medium mb-1 block`).
- **Required Fields**: Indicate required fields with a red asterisk (`<span class="text-rose-500">*</span>`).
- **Focus States**: Match the focus border color to the portal-specific accent class (e.g., `focus:border-emerald-500 focus:ring-emerald-500/20` in HR Portal).

---

## 4. Visual Feedback & Micro-Animations

- **Hover States**: Apply subtle transitions (`transition duration-200 ease-in-out hover:shadow-md hover:scale-[1.01]`) to clickable cards or list items.
- **Button Interactivity**: Add responsive scale adjustments on click (`active:scale-[0.98]`).
- **Loading Skeleton Standard**: For all dynamic tabular data tables, use `<TableSkeleton>` to avoid abrupt content shifting.
- **Status Badges**: Indicators for records (e.g. Active, Pending, Approved, Denied) must strictly use the `<StatusBadge>` component to keep coloring, font sizes, and roundness consistent.
