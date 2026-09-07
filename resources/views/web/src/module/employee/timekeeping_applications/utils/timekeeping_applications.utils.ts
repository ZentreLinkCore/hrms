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
    [APP_TYPES.AA]: "Attendance Adjustment",
    [APP_TYPES.OT]: "Overtime",
    [APP_TYPES.OBT]: "Official Business Trip",
    [APP_TYPES.LEAVE]: "Leave",
};

export const STATUS_PENDING = 0;

// Type Selector Modal — one card per filing type (matches mobile app NewApplicationModal.tsx)
export const APPLICATION_TYPE_OPTIONS: ApplicationTypeOption[] = [
    {
        type: APP_TYPES.CS,
        label: TYPE_LABELS[APP_TYPES.CS],
        description: "Request to change your work schedule",
        icon: "mdi mdi-swap-horizontal",
        color: "blue",
        gradient: "from-[#2563EB] to-[#3B82F6]",
    },
    {
        type: APP_TYPES.AA,
        label: TYPE_LABELS[APP_TYPES.AA],
        description: "Correct missing or incorrect attendance logs",
        icon: "mdi mdi-clock-outline",
        color: "cyan",
        gradient: "from-[#0891B2] to-[#22D3EE]",
    },
    {
        type: APP_TYPES.OT,
        label: TYPE_LABELS[APP_TYPES.OT],
        description: "Apply for overtime work approval",
        icon: "mdi mdi-account-clock-outline",
        color: "amber",
        gradient: "from-[#CB793A] to-[#D97706]",
    },
    {
        type: APP_TYPES.OBT,
        label: TYPE_LABELS[APP_TYPES.OBT],
        description: "Request for official business travel",
        icon: "mdi mdi-briefcase-outline",
        color: "purple",
        gradient: "from-[#8B5CF6] to-[#A78BFA]",
    },
    {
        type: APP_TYPES.LEAVE,
        label: TYPE_LABELS[APP_TYPES.LEAVE],
        description: "Apply for vacation, sick, or other leave",
        icon: "mdi mdi-calendar-blank-outline",
        color: "rose",
        gradient: "from-[#DC2626] to-[#F87171]",
    },
];

// Shared color-legend classes for the 5 filing types — full Tailwind class names are
// kept literal here so the JIT scanner picks them up.
export const APPLICATION_TYPE_COLOR_STYLES: Record<string, { bg: string; iconBg: string; iconText: string; gradient: string; accentColor: string; selectedBorder: string; hoverBorder: string }> = {
    blue: {
        bg: "bg-blue-50/60 dark:bg-blue-950/20",
        iconBg: "bg-gradient-to-br from-[#2563EB] to-[#3B82F6]",
        iconText: "text-white",
        gradient: "from-[#2563EB] to-[#3B82F6]",
        accentColor: "#2563EB",
        selectedBorder: "border-blue-500 dark:border-blue-400",
        hoverBorder: "hover:border-blue-400 dark:hover:border-blue-500",
    },
    cyan: {
        bg: "bg-cyan-50/60 dark:bg-cyan-950/20",
        iconBg: "bg-gradient-to-br from-[#0891B2] to-[#22D3EE]",
        iconText: "text-white",
        gradient: "from-[#0891B2] to-[#22D3EE]",
        accentColor: "#0891B2",
        selectedBorder: "border-cyan-500 dark:border-cyan-400",
        hoverBorder: "hover:border-cyan-400 dark:hover:border-cyan-500",
    },
    amber: {
        bg: "bg-amber-50/60 dark:bg-amber-950/20",
        iconBg: "bg-gradient-to-br from-[#CB793A] to-[#D97706]",
        iconText: "text-white",
        gradient: "from-[#CB793A] to-[#D97706]",
        accentColor: "#D97706",
        selectedBorder: "border-amber-500 dark:border-amber-400",
        hoverBorder: "hover:border-amber-400 dark:hover:border-amber-500",
    },
    purple: {
        bg: "bg-purple-50/60 dark:bg-purple-950/20",
        iconBg: "bg-gradient-to-br from-[#8B5CF6] to-[#A78BFA]",
        iconText: "text-white",
        gradient: "from-[#8B5CF6] to-[#A78BFA]",
        accentColor: "#8B5CF6",
        selectedBorder: "border-purple-500 dark:border-purple-400",
        hoverBorder: "hover:border-purple-400 dark:hover:border-purple-500",
    },
    rose: {
        bg: "bg-rose-50/60 dark:bg-rose-950/20",
        iconBg: "bg-gradient-to-br from-[#DC2626] to-[#F87171]",
        iconText: "text-white",
        gradient: "from-[#DC2626] to-[#F87171]",
        accentColor: "#DC2626",
        selectedBorder: "border-rose-500 dark:border-rose-400",
        hoverBorder: "hover:border-rose-400 dark:hover:border-rose-500",
    },
    // Backwards-compatible aliases
    yellow: {
        bg: "bg-amber-50/60 dark:bg-amber-950/20",
        iconBg: "bg-gradient-to-br from-[#CB793A] to-[#D97706]",
        iconText: "text-white",
        gradient: "from-[#CB793A] to-[#D97706]",
        accentColor: "#D97706",
        selectedBorder: "border-amber-500 dark:border-amber-400",
        hoverBorder: "hover:border-amber-300 dark:hover:border-amber-700",
    },
    pink: {
        bg: "bg-cyan-50/60 dark:bg-cyan-950/20",
        iconBg: "bg-gradient-to-br from-[#0891B2] to-[#22D3EE]",
        iconText: "text-white",
        gradient: "from-[#0891B2] to-[#22D3EE]",
        accentColor: "#0891B2",
        selectedBorder: "border-cyan-500 dark:border-cyan-400",
        hoverBorder: "hover:border-cyan-300 dark:hover:border-cyan-700",
    },
    green: {
        bg: "bg-emerald-50/60 dark:bg-emerald-950/20",
        iconBg: "bg-gradient-to-br from-[#10B981] to-[#34D399]",
        iconText: "text-white",
        gradient: "from-[#10B981] to-[#34D399]",
        accentColor: "#10B981",
        selectedBorder: "border-emerald-500 dark:border-emerald-400",
        hoverBorder: "hover:border-emerald-300 dark:hover:border-emerald-700",
    },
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