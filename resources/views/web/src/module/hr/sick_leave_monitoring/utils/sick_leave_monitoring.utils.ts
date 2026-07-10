export const LEAVE_STATUS_STYLES: Record<string | number, string> = {
    0: "bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-900/40",
    1: "bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-900/40",
    2: "bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 border-rose-200 dark:border-rose-900/40",
    3: "bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-700",
};

export const APPROVER_STATUS_COLORS: Record<string, string> = {
    Approved: "text-emerald-600 dark:text-emerald-400",
    Disapproved: "text-rose-600 dark:text-rose-400",
    Canceled: "text-slate-400",
    Pending: "text-amber-600 dark:text-amber-400",
};

export function leaveStatusClass(status: string | number): string {
    return LEAVE_STATUS_STYLES[status] ?? LEAVE_STATUS_STYLES[3];
}

export function approverStatusClass(status: string): string {
    return APPROVER_STATUS_COLORS[status] ?? APPROVER_STATUS_COLORS.Pending;
}

export function profileSrc(profile: string | null): string {
    if (!profile) return "/assets/images/profile/default.webp";
    if (profile.startsWith("http") || profile.startsWith("/")) return profile;
    return `/assets/images/profile/${profile}`;
}
