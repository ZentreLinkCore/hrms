import type { IncidentSeverity, IncidentStatus } from "../types/types.incident_report";

export const CATEGORY_ICONS: Record<string, string> = {
    "Workplace Safety": "mdi-hard-hat",
    "Security": "mdi-shield-alert-outline",
    "HR Conduct": "mdi-account-alert-outline",
    "Environmental": "mdi-leaf",
    "Data Privacy": "mdi-lock-alert-outline",
    "Facilities": "mdi-office-building-cog-outline",
};

export const SEVERITY_STYLES: Record<IncidentSeverity | string, string> = {
    low: "bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700",
    medium: "bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40",
    high: "bg-orange-50 text-orange-700 dark:bg-orange-950/40 dark:text-orange-300 border border-orange-200/60 dark:border-orange-800/40",
    critical: "bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40 animate-pulse",
};

export const STATUS_STYLES: Record<IncidentStatus | string, string> = {
    open: "bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40",
    investigating: "bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40",
    resolved: "bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40",
    closed: "bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700",
    cancelled: "bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40",
};

export const ALLOWED_TRANSITIONS: Record<IncidentStatus | string, IncidentStatus[]> = {
    open: ["investigating", "cancelled"],
    investigating: ["resolved", "cancelled"],
    resolved: ["closed", "investigating"],
    closed: [],
    cancelled: [],
};
