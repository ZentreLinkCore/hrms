export const INCIDENT_STATUSES = [
    { id: "all", label: "All" },
    { id: "open", label: "Open" },
    { id: "investigating", label: "Investigating" },
    { id: "resolved", label: "Resolved" },
    { id: "closed", label: "Closed" },
];

export const INCIDENT_SEVERITIES = [
    { id: "all", label: "All severities" },
    { id: "low", label: "Low" },
    { id: "medium", label: "Medium" },
    { id: "high", label: "High" },
    { id: "critical", label: "Critical" },
];

export const MOCK_INCIDENTS = [
    {
        id: "IR-2026-0042",
        title: "Slip and fall in warehouse aisle B",
        category: "Workplace Safety",
        severity: "high",
        status: "investigating",
        reportedBy: "Maria Santos",
        department: "Logistics",
        location: "Warehouse — Aisle B",
        reportedAt: "2026-06-17T09:15:00",
        updatedAt: "2026-06-17T14:30:00",
        assignee: "Safety Officer — Juan Dela Cruz",
        description:
            "Employee slipped on a wet floor near the loading dock. No serious injury reported; first aid was administered on site. Area was cordoned off pending cleanup.",
        witnesses: ["Carlos Mendoza", "Ana Reyes"],
        actions: ["First aid administered", "Area cordoned off", "Incident form filed"],
    },
    {
        id: "IR-2026-0041",
        title: "Unauthorized access attempt — server room",
        category: "Security",
        severity: "critical",
        status: "open",
        reportedBy: "IT Security Desk",
        department: "Information Technology",
        location: "HQ — Server Room Level 2",
        reportedAt: "2026-06-16T22:40:00",
        updatedAt: "2026-06-16T23:05:00",
        assignee: "Security Lead — Paolo Garcia",
        description:
            "Badge reader logged failed entry attempts outside business hours. CCTV review in progress. No physical breach confirmed.",
        witnesses: ["Night shift guard"],
        actions: ["CCTV footage secured", "Access logs exported"],
    },
    {
        id: "IR-2026-0040",
        title: "Verbal harassment complaint — Team Alpha",
        category: "HR Conduct",
        severity: "medium",
        status: "investigating",
        reportedBy: "Anonymous (HR Hotline)",
        department: "Customer Support",
        location: "Floor 3 — Open Office",
        reportedAt: "2026-06-15T11:20:00",
        updatedAt: "2026-06-16T10:00:00",
        assignee: "HR Business Partner — Liza Tan",
        description:
            "Report of repeated inappropriate comments during team meetings. HR interview schedule sent to involved parties.",
        witnesses: ["Confidential"],
        actions: ["Initial intake completed", "Interviews scheduled"],
    },
    {
        id: "IR-2026-0039",
        title: "Minor chemical spill — cleaning supply",
        category: "Environmental",
        severity: "low",
        status: "resolved",
        reportedBy: "Facilities Team",
        department: "Administration",
        location: "Pantry — 2nd Floor",
        reportedAt: "2026-06-14T08:05:00",
        updatedAt: "2026-06-14T12:00:00",
        assignee: "Facilities — Mark Lim",
        description:
            "Small quantity of cleaning agent spilled during restocking. Contained with spill kit. No exposure injuries.",
        witnesses: ["Facilities staff on duty"],
        actions: ["Spill contained", "MSDS reviewed", "Area cleared"],
    },
    {
        id: "IR-2026-0038",
        title: "Equipment malfunction — forklift brake failure",
        category: "Workplace Safety",
        severity: "high",
        status: "resolved",
        reportedBy: "Warehouse Supervisor",
        department: "Logistics",
        location: "Warehouse — Bay 3",
        reportedAt: "2026-06-12T15:45:00",
        updatedAt: "2026-06-13T09:30:00",
        assignee: "Safety Officer — Juan Dela Cruz",
        description:
            "Forklift brake response delayed during routine move. Unit tagged out of service. Vendor maintenance completed.",
        witnesses: ["Operator — Rico Bautista"],
        actions: ["Equipment tagged out", "Vendor repair", "Re-inspection passed"],
    },
    {
        id: "IR-2026-0037",
        title: "Data privacy — misdirected payroll email",
        category: "Data Privacy",
        severity: "medium",
        status: "closed",
        reportedBy: "Payroll Team",
        department: "Finance",
        location: "Remote / Email",
        reportedAt: "2026-06-10T16:00:00",
        updatedAt: "2026-06-11T17:00:00",
        assignee: "DPO — Elena Villanueva",
        description:
            "Payslip PDF sent to incorrect internal distribution list. Email recalled within 15 minutes. Affected users notified.",
        witnesses: ["Payroll admin"],
        actions: ["Email recall", "User notification", "Process review"],
    },
    {
        id: "IR-2026-0036",
        title: "Fire alarm false activation — cafeteria",
        category: "Facilities",
        severity: "low",
        status: "closed",
        reportedBy: "Building Admin",
        department: "Administration",
        location: "Cafeteria",
        reportedAt: "2026-06-08T12:10:00",
        updatedAt: "2026-06-08T13:00:00",
        assignee: "Facilities — Mark Lim",
        description:
            "Smoke detector triggered during kitchen equipment test. Evacuation lasted 8 minutes. No fire found.",
        witnesses: ["All floor occupants"],
        actions: ["Evacuation drill noted", "Detector recalibrated"],
    },
    {
        id: "IR-2026-0035",
        title: "Workplace injury — repetitive strain (initial report)",
        category: "Workplace Safety",
        severity: "medium",
        status: "open",
        reportedBy: "Employee Self-Report",
        department: "Engineering",
        location: "Floor 5 — Dev Pod",
        reportedAt: "2026-06-07T10:30:00",
        updatedAt: "2026-06-07T10:30:00",
        assignee: "Unassigned",
        description:
            "Employee reports wrist discomfort after extended typing sessions. Ergonomic assessment requested.",
        witnesses: [],
        actions: ["Report logged", "Pending assignment"],
    },
];

export const STATUS_STYLES: Record<string, string> = {
    open: "bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-900/40",
    investigating: "bg-blue-50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-900/40",
    resolved: "bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-900/40",
    closed: "bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-700",
};

export const SEVERITY_STYLES: Record<string, string> = {
    low: "bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400",
    medium: "bg-yellow-50 dark:bg-yellow-950/30 text-yellow-700 dark:text-yellow-400",
    high: "bg-orange-50 dark:bg-orange-950/30 text-orange-700 dark:text-orange-400",
    critical: "bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400",
};

export const CATEGORY_ICONS: Record<string, string> = {
    "Workplace Safety": "mdi-hard-hat",
    Security: "mdi-shield-alert-outline",
    "HR Conduct": "mdi-account-alert-outline",
    Environmental: "mdi-leaf",
    "Data Privacy": "mdi-lock-alert-outline",
    Facilities: "mdi-office-building-outline",
};
export type Incident = typeof MOCK_INCIDENTS[number];
export type StatusStyle = keyof typeof STATUS_STYLES;
export type SeverityStyle = keyof typeof SEVERITY_STYLES;
