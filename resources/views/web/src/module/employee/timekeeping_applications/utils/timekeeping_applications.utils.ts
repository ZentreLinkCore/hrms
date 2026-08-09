import { format, parse, parseISO } from "date-fns";
import type { ApplicationTypeOption, EmployeeApplicationType, TimekeepingEventDetails } from "../types/types.timekeeping_applications";

export const APP_TYPES = {
    CS: "cs",
    AA: "aa",
    OT: "ot",
    OBT: "obt",
    LEAVE: "leave",
} as const;

export const TYPE_LABELS: Record<EmployeeApplicationType, string> = {
    [APP_TYPES.CS]: "Change Shift",
    [APP_TYPES.AA]: "Missed Logs",
    [APP_TYPES.OT]: "Overtime",
    [APP_TYPES.OBT]: "Official Business Trip",
    [APP_TYPES.LEAVE]: "Leave Application",
};

export const STATUS_PENDING = 0;

// Type Selector Modal — one card per filing type (date-click filing flow)
export const APPLICATION_TYPE_OPTIONS: ApplicationTypeOption[] = [
    {
        type: APP_TYPES.LEAVE,
        label: TYPE_LABELS[APP_TYPES.LEAVE],
        description: "Request for paid or unpaid time off.",
        icon: "mdi mdi-calendar-minus",
        color: "yellow",
    },
    {
        type: APP_TYPES.CS,
        label: TYPE_LABELS[APP_TYPES.CS],
        description: "Modify your scheduled work hours.",
        icon: "mdi mdi-swap-horizontal",
        color: "blue",
    },
    {
        type: APP_TYPES.OT,
        label: TYPE_LABELS[APP_TYPES.OT],
        description: "File additional hours worked beyond your shift.",
        icon: "mdi mdi-account-clock-outline",
        color: "purple",
    },
    {
        type: APP_TYPES.AA,
        label: TYPE_LABELS[APP_TYPES.AA],
        description: "Correct a missed or incorrect time log.",
        icon: "mdi mdi-clock-alert-outline",
        color: "pink",
    },
    {
        type: APP_TYPES.OBT,
        label: TYPE_LABELS[APP_TYPES.OBT],
        description: "Log approved off-site work engagements.",
        icon: "mdi mdi-briefcase-outline",
        color: "green",
    },
];

// Shared color-legend classes for the 5 filing types — full Tailwind class names are
// kept literal here (rather than built at runtime) so the JIT scanner picks them up.
// Reused by ApplicationTypeSelectorModal and the dashboard's Quick Filing widget.
export const APPLICATION_TYPE_COLOR_STYLES: Record<string, { bg: string; iconBg: string; iconText: string; selectedBorder: string; hoverBorder: string }> = {
    yellow: { bg: "bg-amber-50/60 dark:bg-amber-900/10", iconBg: "bg-amber-100 dark:bg-amber-900/40", iconText: "text-amber-600 dark:text-amber-400", selectedBorder: "border-amber-500 dark:border-amber-400", hoverBorder: "hover:border-amber-300 dark:hover:border-amber-700" },
    blue: { bg: "bg-blue-50/60 dark:bg-blue-900/10", iconBg: "bg-blue-100 dark:bg-blue-900/40", iconText: "text-blue-600 dark:text-blue-400", selectedBorder: "border-blue-500 dark:border-blue-400", hoverBorder: "hover:border-blue-300 dark:hover:border-blue-700" },
    purple: { bg: "bg-purple-50/60 dark:bg-purple-900/10", iconBg: "bg-purple-100 dark:bg-purple-900/40", iconText: "text-purple-600 dark:text-purple-400", selectedBorder: "border-purple-500 dark:border-purple-400", hoverBorder: "hover:border-purple-300 dark:hover:border-purple-700" },
    pink: { bg: "bg-pink-50/60 dark:bg-pink-900/10", iconBg: "bg-pink-100 dark:bg-pink-900/40", iconText: "text-pink-600 dark:text-pink-400", selectedBorder: "border-pink-500 dark:border-pink-400", hoverBorder: "hover:border-pink-300 dark:hover:border-pink-700" },
    green: { bg: "bg-emerald-50/60 dark:bg-emerald-900/10", iconBg: "bg-emerald-100 dark:bg-emerald-900/40", iconText: "text-emerald-600 dark:text-emerald-400", selectedBorder: "border-emerald-500 dark:border-emerald-400", hoverBorder: "hover:border-emerald-300 dark:hover:border-emerald-700" },
};

// Status (0=Pending, 1=Approved, 2=Declined) badge/dot classes — shared by activity feeds.
export function statusBadgeClass(status: number | null | undefined): string {
    if (status === 1) return "bg-emerald-500";
    if (status === 2) return "bg-rose-500";
    return "bg-amber-500";
}

export function statusLabel(status: number | null | undefined): string {
    if (status === 1) return "Approved";
    if (status === 2) return "Declined";
    return "Pending";
}

export function formatHours(hours: string | number | null | undefined): string {
    if (!hours || hours === 0) return "0h";
    const totalHours = parseFloat(String(hours));
    const wholeHours = Math.floor(totalHours);
    const minutes = Math.round((totalHours - wholeHours) * 60);
    return minutes === 0 ? `${wholeHours}h` : `${wholeHours}h ${minutes}m`;
}

export function formatTime(timeStr: string | null | undefined): string | null {
    if (!timeStr) return null;
    return format(parse(timeStr, "HH:mm:ss", new Date()), "hh:mm a");
}

export function formatDateTime(dateStr: string | null | undefined): string | null {
    if (!dateStr) return null;
    return format(new Date(dateStr), "MMM d, yyyy hh:mm a");
}

export function formatDate(dateStr: string | null | undefined, pattern = "MMMM d, yyyy"): string | null {
    if (!dateStr) return null;
    return format(new Date(dateStr), pattern);
}

export function formatDateRange(startDate: string | null | undefined, endDate: string | null | undefined): string {
    if (!startDate || !endDate) return "";

    const start = new Date(startDate);
    const end = new Date(endDate);

    if (startDate === endDate || start.getTime() === end.getTime()) {
        return format(start, "MMM d, yyyy");
    }

    if (start.getFullYear() === end.getFullYear()) {
        return `${format(start, "MMM d")} - ${format(end, "MMM d, yyyy")}`;
    }

    return `${format(start, "MMM d, yyyy")} - ${format(end, "MMM d, yyyy")}`;
}

export function setFormattedDate(dateStr: string): string {
    return format(parseISO(dateStr), "MMM d, yyyy");
}

export function calculateHours(breakDuration: number, timein: string, timeout: string): string {
    if (!timein || !timeout) return "0.00";

    const parseTime = (time: string) => {
        const match = time.match(/(\d+):(\d+)\s*(AM|PM)/i);
        if (!match) return 0;
        const [, hour, minute, period] = match;
        let parsedHours = parseInt(hour, 10);
        if (period.toUpperCase() === "PM" && parsedHours !== 12) parsedHours += 12;
        if (period.toUpperCase() === "AM" && parsedHours === 12) parsedHours = 0;
        return parsedHours * 60 + parseInt(minute, 10);
    };

    let totalMinutes = parseTime(timeout) - parseTime(timein);
    if (totalMinutes < 0) totalMinutes += 24 * 60;

    const totalHours = totalMinutes / 60 - breakDuration;
    return totalHours > 0 ? totalHours.toFixed(2) : "0.00";
}

export function buildTypeDetails(app: any, type: EmployeeApplicationType): TimekeepingEventDetails {
    const details: TimekeepingEventDetails = {};

    switch (type) {
        case APP_TYPES.CS:
            details.old_shift = app.oldshift_str;
            details.new_shift = app.newshift_str;
            break;
        case APP_TYPES.AA:
            details.timein = formatTime(app.stime);
            details.timeout = formatTime(app.etime);
            details.hrs = formatHours(app.hrs);
            break;
        case APP_TYPES.OT:
            details.stime = formatTime(app.stime);
            details.etime = formatTime(app.etime);
            details.planhrs = formatHours(app.planhrs);
            break;
        case APP_TYPES.OBT:
            details.obt_type = app.obt_type;
            details.hrs = formatHours(app.hrs);
            break;
        case APP_TYPES.LEAVE:
            details.shift = app.shift_str;
            details.stime = formatTime(app.stime);
            details.etime = formatTime(app.etime);
            details.hrs = formatHours(app.hrs);
            details.type = app.type;
            break;
    }

    return details;
}