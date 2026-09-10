export const MESSAGE_AVATAR_COLORS = ["purple", "blue", "green", "orange", "teal", "pink", "indigo"] as const;

export function getMessageInitials(name: string): string {
    return (name || "?")
        .split(" ")
        .map((part) => part[0])
        .join("")
        .substring(0, 2)
        .toUpperCase();
}

export function getMessageAvatarColor(id: number | string): string {
    const numericId = Number(id || 0);
    return MESSAGE_AVATAR_COLORS[numericId % MESSAGE_AVATAR_COLORS.length];
}

/**
 * Chat day-separator helpers.
 *
 * These mirror the mobile app's date-divider logic
 * (mobapp `components/ChatDateDivider.tsx`) so a conversation reads the same
 * on both clients.
 */

/** Best available timestamp for a message. */
export function getMessageDateKey(message?: { created_at?: string; time?: string; pending?: boolean } | null): Date {
    if (!message) return new Date();
    if (message.created_at) {
        const parsed = new Date(message.created_at);
        if (!Number.isNaN(parsed.getTime())) return parsed;
    }
    // Optimistic messages carry no server timestamp yet — they are always "now".
    if (message.pending) return new Date();
    if (message.time && /yesterday/i.test(message.time)) {
        return new Date(Date.now() - 86400000);
    }
    return new Date();
}

/** True when both timestamps fall on the same calendar day. */
export function isSameCalendarDay(a?: Date | null, b?: Date | null): boolean {
    if (!a || !b) return false;
    if (Number.isNaN(a.getTime()) || Number.isNaN(b.getTime())) return false;
    return (
        a.getFullYear() === b.getFullYear() &&
        a.getMonth() === b.getMonth() &&
        a.getDate() === b.getDate()
    );
}

const WEEKDAY_NAMES = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
const MONTH_NAMES = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

/**
 * Day-separator label: "Today", "Yesterday", a weekday name within the last
 * week, otherwise "Sep 2, 2026".
 */
export function getChatDayLabel(date?: Date | null): string {
    if (!date || Number.isNaN(date.getTime())) return 'Today';

    const now = new Date();
    const messageMidnight = new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime();
    const todayMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime();
    const diffDays = Math.round((todayMidnight - messageMidnight) / 86400000);

    if (diffDays <= 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return WEEKDAY_NAMES[date.getDay()];
    return `${MONTH_NAMES[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
}
