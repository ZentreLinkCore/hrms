# ZentreLink Core · HRMS — Brand Guidelines (Stepped Growth Prism)

> Official brand identity manual and design system tokens for **ZentreLink Core** and its flagship module **HRMS** (Human Resource & Payroll Management System).

---

## 1. Brand Concept & Mark Anatomy

```
               ▲ Top Tier: Executive Strategy & Accurate Payroll (Indigo)
             ╱───╲
           ╱───────╲
          ─────────── Middle Tier: Managerial Workflows & Shift Approval (Cyan)
         ─────────────
        ─────────────── Base Tier: Attendance Stability & Foundation (Emerald)
```

- **Symbol Concept:** Usa ka **Isometric 3-Tier Stepped Growth Prism** nga nag-representar sa tulo ka haligi sa HRMS:
  - 🟢 **Emerald Base Tier (`#10B981` / `#059669`):** Foundation — Daily Employee Attendance, Timekeeping & Compliance.
  - 🔵 **Cyan Middle Tier (`#06B6D4` / `#0284C7`):** Workflow — Shift Scheduling, Leave Approvals & Organization Structure.
  - 🟣 **Indigo Top Tier (`#4F46E5` / `#6366F1`):** Strategy & Scale — Accurate Payroll Computation, Tax Filing & Executive Insights.
- **Available Deliverables:**
  - `zentrelink-horizontal.svg` — Primary horizontal lockup para sa web headers ug navigation rails.
  - `zentrelink-horizontal-dark.svg` — High-contrast horizontal lockup para sa dark SaaS sidebars.
  - `zentrelink-stacked.svg` — Stacked centered lockup para sa login screens ug portal modals.
  - `zentrelink-symbol.svg` — Standalone 256×256 master symbol.
  - `zentrelink-symbol-small.svg` / `zentrelink-favicon.svg` — 16px / 32px favicon cut nga may gipadak-ang gaps.
  - `zentrelink-app-icon.svg` — Squircle app icon para sa PWA ug mobile devices.

---

## 2. Clear Space & Safe Zone

Ipadayon ang minimum clear breathing space nga **1 × [Top Prism Height]** (gibana-bana nga 25% sa gitas-on sa logomark) sa tanang kilid.

```
       ┌───────────────────────────────┐
       │   ▲                           │
       │   │  [Clear Space = 1x]       │
       │ ┌─┴─────────────────────────┐ │
       │ │   [Stepped Growth Prism]  │ │
       │ └─┬─────────────────────────┘ │
       │   │  [Clear Space = 1x]       │
       │   ▼                           │
       └───────────────────────────────┘
```

---

## 3. Minimum Sizing Guidelines

| Asset Variant | Minimum Screen Width | Minimum Print Width | Recommended File |
| :--- | :--- | :--- | :--- |
| **Horizontal Lockup** | 140 px width | 36 mm width | `zentrelink-horizontal.svg` |
| **Stacked Lockup** | 100 px width | 26 mm width | `zentrelink-stacked.svg` |
| **Standard Symbol** | 32 × 32 px | 8 × 8 mm | `zentrelink-symbol.svg` |
| **Favicon Cut** | 16 × 16 px | 4 × 4 mm | `zentrelink-favicon.svg` / `zentrelink-symbol-small.svg` |

---

## 4. Colour Palette & Design Tokens

### Master Brand Palette

| Token | Name | HEX | RGB | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| `--color-zl-indigo` | **Enterprise Indigo** | `#4F46E5` | `79, 70, 229` | Top prism tier, primary buttons, active UI states |
| `--color-zl-cyan` | **Workflow Cyan** | `#06B6D4` | `6, 182, 212` | Middle prism tier, HRMS product badge, financial charts |
| `--color-zl-emerald` | **Foundation Emerald**| `#10B981` | `16, 185, 129` | Base prism tier, attendance active status, positive states |
| `--color-zl-slate-900` | **Deep Slate** | `#0F172A` | `15, 23, 42` | Primary dark sidebar surface, light-mode title typography |

---

## 5. File Map

Ang tanang vector master ug derivative files anaa sa:
`public/assets/images/logos/zentrelink/`

```text
public/assets/images/logos/zentrelink/
├── zentrelink-symbol.svg              # Light theme master symbol (Gradient tiers)
├── zentrelink-symbol-dark.svg         # Dark sidebar master symbol
├── zentrelink-symbol-tile.svg         # Solid brand-tile overlay symbol
├── zentrelink-symbol-small.svg        # 16-32px favicon optimized cut
├── zentrelink-horizontal.svg          # Primary horizontal lockup (ZentreLink Core + HRMS)
├── zentrelink-horizontal-dark.svg     # Dark sidebar horizontal lockup
├── zentrelink-horizontal-black.svg    # 1-color black horizontal lockup
├── zentrelink-horizontal-white.svg    # 1-color white horizontal lockup
├── zentrelink-stacked.svg             # Stacked centered lockup
├── zentrelink-stacked-dark.svg        # Stacked centered dark lockup
├── zentrelink-app-icon.svg            # Squircle PWA / Mobile app tile icon
├── zentrelink-favicon.svg             # Browser tab favicon SVG
├── zentrelink-black.svg               # 1-color black symbol
├── zentrelink-white.svg               # 1-color white symbol
├── zentrelink-mono-4f46e5.svg         # Single-colour indigo symbol
├── zentrelink-square.svg              # 1:1 padded avatar
├── presentation.html                  # Interactive 5-slide SaaS presentation board
├── presentation-spec.json             # Presentation board spec
└── brand-guidelines.md                # Identity manual & tokens
```
