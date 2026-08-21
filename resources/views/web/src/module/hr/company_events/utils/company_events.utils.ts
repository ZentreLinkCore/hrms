import { format, parseISO, isValid } from 'date-fns';

/**
 * Safely parse a date string or Date object into a valid Date.
 */
export function parseValidDate(dateInput: string | Date | null | undefined): Date | null {
    if (!dateInput) return null;
    if (dateInput instanceof Date) return isValid(dateInput) ? dateInput : null;
    
    // Try standard constructor
    const parsed = new Date(dateInput);
    if (isValid(parsed) && !isNaN(parsed.getTime())) return parsed;
    
    // Try ISO parser as fallback
    try {
        const iso = parseISO(dateInput);
        if (isValid(iso) && !isNaN(iso.getTime())) return iso;
    } catch {
        return null;
    }
    return null;
}

/**
 * Format date string to 3-letter uppercase month (e.g. "AUG").
 */
export function formatMonth(dateStr: string | null | undefined): string {
    const d = parseValidDate(dateStr);
    if (!d) return '---';
    try {
        return format(d, 'MMM').toUpperCase();
    } catch {
        return '---';
    }
}

/**
 * Format date string to day of month (e.g. "19").
 */
export function formatDay(dateStr: string | null | undefined): string {
    const d = parseValidDate(dateStr);
    if (!d) return '--';
    try {
        return format(d, 'd');
    } catch {
        return '--';
    }
}

/**
 * Format full date string to "MMMM d, yyyy" (e.g. "August 19, 2026").
 */
export function formatEventDate(dateStr: string | null | undefined): string {
    const d = parseValidDate(dateStr);
    if (!d) return 'N/A';
    try {
        return format(d, 'MMMM d, yyyy');
    } catch {
        return 'N/A';
    }
}

/**
 * Strip numeric timestamp prefixes and ellipsize long filenames for display.
 * Example: "1724239845_company_event_policy.pdf" -> "company_event_policy.pdf"
 */
export function truncateFilename(name: string | null | undefined, max = 24): string {
    if (!name) return '';
    // Strip time() or numeric timestamp prefixes (e.g., "1724239845_" or "1724239845-")
    const cleanName = name.replace(/^\d+[-_]/, '');
    if (cleanName.length <= max) return cleanName;

    const lastDot = cleanName.lastIndexOf('.');
    if (lastDot > 0 && cleanName.length - lastDot <= 6) {
        const ext = cleanName.slice(lastDot);
        const nameWithoutExt = cleanName.slice(0, lastDot);
        const charsToShow = max - ext.length - 3;
        if (charsToShow > 0) {
            return `${nameWithoutExt.slice(0, charsToShow)}...${ext}`;
        }
    }
    return `${cleanName.slice(0, max - 3)}...`;
}

/**
 * Resolve stored attachment filename against the public asset URL.
 */
export function getFilePath(filename: string | null | undefined): string {
    if (!filename) return '#';
    const baseUrl = ((import.meta.env?.VITE_API_URL as string) || '').replace(/\/api\/?$/, '');
    return `${baseUrl}/assets/documents/activity_events/${filename}`;
}
