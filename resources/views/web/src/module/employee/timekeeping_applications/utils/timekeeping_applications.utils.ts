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
        color: "green",
        gradient: "from-[#059669] to-[#10B981]",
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
        iconBg: "bg-gradient-to-br from-[#059669] to-[#10B981]",
        iconText: "text-white",
        gradient: "from-[#059669] to-[#10B981]",
        accentColor: "#059669",
        selectedBorder: "border-emerald-500 dark:border-emerald-400",
        hoverBorder: "hover:border-emerald-400 dark:hover:border-emerald-500",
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

export function formatTimeDisplay(t: any): string {
    if (!t) return '—';
    const parts = String(t).split(':');
    if (parts.length < 2) return String(t);
    let h = parseInt(parts[0], 10);
    const m = parts[1];
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 === 0 ? 12 : h % 12;
    return `${h}:${m} ${ampm}`;
}

export function dayNameOf(val?: string): string {
    if (!val) return '';
    const d = new Date(val.split('T')[0]);
    return isNaN(d.getDay()) ? '' : ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'][d.getDay()];
}

export function parseTimeToMinutes(t: string | null | undefined): number | null {
    if (!t) return null;
    const match = String(t).match(/(\d{1,2}):(\d{2})(?::(\d{2}))?\s*(AM|PM)?/i);
    if (!match) return null;
    let h = parseInt(match[1], 10);
    const m = parseInt(match[2], 10);
    const ampm = match[4]?.toUpperCase();
    if (ampm === 'PM' && h !== 12) h += 12;
    if (ampm === 'AM' && h === 12) h = 0;
    return h * 60 + m;
}

/**
 * Resolves the real calendar dates for an Overtime start and end time.
 * Handles overnight shifts, rest days, and shifts that cross midnight.
 */
export function resolveOtDates(
    scheduleDate: string,
    stime: string,
    etime: string,
    shiftStime?: string | null,
    shiftFtime?: string | null,
    timein?: string | null,
    dateIn?: string | null,
    dateOut?: string | null,
    backendStartDate?: string | null,
    backendEndDate?: string | null
): { startDate: string; endDate: string } {
    const cleanSchedule = (scheduleDate || '').split(' ')[0].split('T')[0];
    const baseDate = (dateIn || cleanSchedule).split(' ')[0].split('T')[0];

    const addDays = (dStr: string, days: number) => {
        const [y, m, d] = dStr.split('-').map(Number);
        const dt = new Date(y, m - 1, d);
        dt.setDate(dt.getDate() + days);
        const yr = dt.getFullYear();
        const mo = String(dt.getMonth() + 1).padStart(2, '0');
        const da = String(dt.getDate()).padStart(2, '0');
        return `${yr}-${mo}-${da}`;
    };

    const sMin = parseTimeToMinutes(stime);
    const eMin = parseTimeToMinutes(etime);
    const inMin = parseTimeToMinutes(timein);
    const shiftStartMin = parseTimeToMinutes(shiftStime);
    const shiftEndMin = parseTimeToMinutes(shiftFtime);

    if (backendStartDate && backendEndDate) {
        const cleanBackStart = backendStartDate.split(' ')[0].split('T')[0];
        const cleanBackEnd = backendEndDate.split(' ')[0].split('T')[0];

        // Safety check: If shift is overnight (e.g. 10 PM - 6 AM) and OT starts in the morning (e.g. 6 AM),
        // but backendStartDate is still the base schedule date, correct it to the next day.
        if (
            shiftStartMin !== null &&
            shiftEndMin !== null &&
            shiftEndMin <= shiftStartMin &&
            sMin !== null &&
            sMin <= shiftStartMin &&
            cleanBackStart === cleanSchedule
        ) {
            const correctedStart = addDays(cleanSchedule, 1);
            const correctedEnd = cleanBackEnd === cleanBackStart ? correctedStart : cleanBackEnd;
            return { startDate: correctedStart, endDate: correctedEnd };
        }
        return { startDate: cleanBackStart, endDate: cleanBackEnd };
    }

    if (!baseDate || !stime || !etime) {
        return { startDate: baseDate || '', endDate: baseDate || '' };
    }

    let otStartDate = baseDate;

    // Check if shift crossed midnight before OT started:
    // e.g. Shift 10:00 PM - 06:00 AM (shiftStart > shiftEnd)
    // If shift started in late evening and ended next morning, shift end (and thus OT start) is on the next day!
    if (shiftStartMin !== null && shiftEndMin !== null && shiftEndMin <= shiftStartMin) {
        if (sMin !== null && sMin <= shiftStartMin) {
            otStartDate = addDays(baseDate, 1);
        }
    } else if (inMin !== null && sMin !== null && sMin <= inMin && (shiftStartMin === null || shiftStartMin > sMin)) {
        otStartDate = addDays(baseDate, 1);
    }

    // Check if OT End is next day relative to otStartDate or baseDate
    let otEndDate = dateOut ? dateOut.split(' ')[0].split('T')[0] : otStartDate;
    if (new Date(otEndDate).getTime() < new Date(otStartDate).getTime()) {
        otEndDate = otStartDate;
    }
    if (eMin !== null && sMin !== null && eMin < sMin) {
        otEndDate = addDays(otStartDate, 1);
    } else if (!dateOut && otStartDate !== baseDate) {
        otEndDate = otStartDate;
    }

    return { startDate: otStartDate, endDate: otEndDate };
}

/**
 * Formats an Overtime start or end time with date prefix when crossing midnight / next day.
 * Rule:
 * If the time's date is different from the schedule date (e.g. next day Sep 02 vs Sep 01),
 * display: "Sep 02, 2026 01:00 AM" or "Sep 02, 2026 09:00 AM".
 * If on the same date as the schedule date, display: "11:00 PM" or "06:00 PM".
 */
export function formatOtTimeWithDate(
    timeStr: string | null | undefined,
    targetDateStr: string | null | undefined,
    scheduleDateStr: string | null | undefined
): string {
    if (!timeStr) return '—';

    // Parse time into HH:mm AM/PM cleanly
    const match = String(timeStr).match(/(\d{1,2}):(\d{2})(?::(\d{2}))?\s*(AM|PM)?/i);
    let formattedTime = timeStr;
    if (match) {
        let h = parseInt(match[1], 10);
        const m = (match[2] || '00').padStart(2, '0');
        const ampm = match[4] ? match[4].toUpperCase() : (h >= 12 ? 'PM' : 'AM');
        h = h % 12 === 0 ? 12 : h % 12;
        formattedTime = `${String(h).padStart(2, '0')}:${m} ${ampm}`;
    }

    // Determine if date prefix is needed
    if (targetDateStr && scheduleDateStr) {
        const cleanTarget = targetDateStr.split(' ')[0].split('T')[0];
        const cleanSchedule = scheduleDateStr.split(' ')[0].split('T')[0];
        if (cleanTarget !== cleanSchedule) {
            try {
                const [y, m, d] = cleanTarget.split('-').map(Number);
                const dateObj = new Date(y, m - 1, d);
                const datePrefix = dateObj.toLocaleDateString('en-US', {
                    month: 'short',
                    day: '2-digit',
                    year: 'numeric',
                }); // e.g. "Sep 02, 2026"
                return `${datePrefix} ${formattedTime}`;
            } catch {}
        }
    }

    return formattedTime;
}

/**
 * Quick Reason Templates tailored per Application Type
 */
export const QUICK_REASONS_BY_TYPE: Record<string, string[]> = {
    [APP_TYPES.LEAVE]: [
        'Personal / Vacation',
        'Medical / Sick Leave',
        'Family Emergency',
        'Medical Appointment',
        'Bereavement',
    ],
    [APP_TYPES.OT]: [
        'Project Deadline',
        'Urgent Deliverable',
        'High Workload / Backlog',
        'System Deployment / Maintenance',
        'Client Support Request',
    ],
    [APP_TYPES.CS]: [
        'Shift Swap with Peer',
        'Personal / Family Commitment',
        'Health / Medical Reason',
        'Commute / Transit Constraint',
        'Academic / School Schedule',
    ],
    [APP_TYPES.AA]: [
        'Biometric Device Malfunction',
        'Forgot to Clock In / Out',
        'Network / Power Outage',
        'Official Errand during Punch',
        'Offsite / Field Assignment',
    ],
    [APP_TYPES.OBT]: [
        'Client Meeting / Presentation',
        'Site Inspection / Visit',
        'Branch / Field Audit',
        'Training / Seminar',
        'Company Event / Conference',
    ],
};

export const DEFAULT_QUICK_REASONS: string[] = [
    'Personal Errand',
    'Emergency Situation',
    'Medical Appointment',
    'Transportation Issue',
    'Family Matter',
];