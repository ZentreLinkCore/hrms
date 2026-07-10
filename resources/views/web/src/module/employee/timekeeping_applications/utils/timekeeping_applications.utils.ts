import { format, parse, parseISO } from "date-fns";
import type { EmployeeApplicationType, TimekeepingEventDetails } from "../types/types.timekeeping_applications";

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