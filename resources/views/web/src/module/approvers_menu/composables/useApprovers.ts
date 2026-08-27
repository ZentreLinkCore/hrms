import type { CutoffPeriod, TypeMetaEntry, FilterOption } from '../types/types.approvers_menu';
import { ref, computed } from 'vue';
import type { RouteLocationNormalizedLoaded } from 'vue-router';

// ── Shared helpers ─────────────────────────────────────────

export function formatDate(dateStr: string | number | Date | null | undefined): string {
    if (!dateStr) return '';
    try {
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return String(dateStr);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    } catch {
        return String(dateStr);
    }
}

export function formatTime(timeStr: string | null | undefined): string {
    if (!timeStr) return '—';
    try {
        const parts = timeStr.split(':');
        if (parts.length < 2) return timeStr;
        const hrs = parseInt(parts[0], 10);
        const mins = parts[1];
        const ampm = hrs >= 12 ? 'PM' : 'AM';
        const displayHrs = hrs % 12 || 12;
        return `${displayHrs}:${mins} ${ampm}`;
    } catch {
        return String(timeStr);
    }
}

export const FILTER_OPTIONS: FilterOption[] = [
    { value: 'all',   label: 'All Types',                 icon: 'mdi-view-grid-outline' },
    { value: 'cs',    label: 'Change Shift',              icon: 'mdi-swap-horizontal' },
    { value: 'aa',    label: 'Attendance Adjustment',     icon: 'mdi-clock-edit-outline' },
    { value: 'ot',    label: 'Overtime',                  icon: 'mdi-account-clock-outline' },
    { value: 'obt',   label: 'Official Business Trip',    icon: 'mdi-briefcase-clock-outline' },
    { value: 'leave', label: 'Leaves',                    icon: 'mdi-calendar-remove-outline' },
];

export const TYPE_META: Record<string, TypeMetaEntry> = {
    'Change Shift': {
        icon: 'mdi-swap-horizontal',
        color: 'text-indigo-600 dark:text-indigo-400',
        bg: 'bg-indigo-50 dark:bg-indigo-950/40',
        border: 'border-indigo-200/60 dark:border-indigo-800/40',
    },
    'Attendance Adjustment': {
        icon: 'mdi-clock-edit-outline',
        color: 'text-violet-600 dark:text-violet-400',
        bg: 'bg-violet-50 dark:bg-violet-950/40',
        border: 'border-violet-200/60 dark:border-violet-800/40',
    },
    'Overtime': {
        icon: 'mdi-account-clock-outline',
        color: 'text-amber-600 dark:text-amber-400',
        bg: 'bg-amber-50 dark:bg-amber-950/40',
        border: 'border-amber-200/60 dark:border-amber-800/40',
    },
    'Official Business Trip': {
        icon: 'mdi-briefcase-clock-outline',
        color: 'text-sky-600 dark:text-sky-400',
        bg: 'bg-sky-50 dark:bg-sky-950/40',
        border: 'border-sky-200/60 dark:border-sky-800/40',
    },
    'Leaves': {
        icon: 'mdi-calendar-remove-outline',
        color: 'text-rose-600 dark:text-rose-400',
        bg: 'bg-rose-50 dark:bg-rose-950/40',
        border: 'border-rose-200/60 dark:border-rose-800/40',
    },
    'Log Sheet': {
        icon: 'mdi-clock-check-outline',
        color: 'text-teal-600 dark:text-teal-400',
        bg: 'bg-teal-50 dark:bg-teal-950/40',
        border: 'border-teal-200/60 dark:border-teal-800/40',
    },
    'Cancellation': {
        icon: 'mdi-cancel',
        color: 'text-amber-600 dark:text-amber-400',
        bg: 'bg-amber-50 dark:bg-amber-950/40',
        border: 'border-amber-200/60 dark:border-amber-800/40',
    },
};

export function typeMeta(type: string | number | null | undefined): TypeMetaEntry {
    const key = String(type || '');
    return TYPE_META[key] ?? {
        icon: 'mdi-file-document-outline',
        color: 'text-slate-600 dark:text-slate-400',
        bg: 'bg-slate-50 dark:bg-slate-800/60',
        border: 'border-slate-200/60 dark:border-slate-700/60',
    };
}

export function avatarSrc(pic?: string | null): string {
    if (!pic) return '/assets/images/profile/default.webp';
    if (pic.startsWith('http') || pic.startsWith('/')) return pic;
    return `/assets/images/profile/${pic}`;
}

// ── Portal Resolver Helper ─────────────────────────────────

export interface PortalInfo {
    key: 'manager' | 'hr' | 'employee' | 'timekeeping' | 'payroll' | 'admin' | string;
    prefix: string;
    name: string;
    homeLink: string;
    accentClass: string;
    btnClass: string;
    badgeClass: string;
}

export function resolvePortal(route?: RouteLocationNormalizedLoaded | { path: string }): PortalInfo {
    const path = route?.path || '';
    const match = path.match(/^\/([^/]+)/);
    const portalKey = (match ? match[1] : 'manager').toLowerCase();

    const portalMap: Record<string, { name: string; accent: string; btn: string; badge: string }> = {
        employee: {
            name: 'Employee',
            accent: 'text-amber-600 dark:text-amber-400',
            btn: 'bg-amber-600 hover:bg-amber-700 text-white',
            badge: 'bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/40',
        },
        manager: {
            name: 'Manager',
            accent: 'text-rose-600 dark:text-rose-400',
            btn: 'bg-rose-600 hover:bg-rose-700 text-white',
            badge: 'bg-rose-50 text-rose-700 border-rose-200/60 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800/40',
        },
        hr: {
            name: 'HR',
            accent: 'text-emerald-600 dark:text-emerald-400',
            btn: 'bg-emerald-600 hover:bg-emerald-700 text-white',
            badge: 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800/40',
        },
        timekeeping: {
            name: 'Timekeeping',
            accent: 'text-blue-600 dark:text-blue-400',
            btn: 'bg-blue-600 hover:bg-blue-700 text-white',
            badge: 'bg-blue-50 text-blue-700 border-blue-200/60 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800/40',
        },
        payroll: {
            name: 'Payroll',
            accent: 'text-cyan-600 dark:text-cyan-400',
            btn: 'bg-cyan-600 hover:bg-cyan-700 text-white',
            badge: 'bg-cyan-50 text-cyan-700 border-cyan-200/60 dark:bg-cyan-950/40 dark:text-cyan-300 dark:border-cyan-800/40',
        },
        admin: {
            name: 'Admin',
            accent: 'text-indigo-600 dark:text-indigo-400',
            btn: 'bg-indigo-600 hover:bg-indigo-700 text-white',
            badge: 'bg-indigo-50 text-indigo-700 border-indigo-200/60 dark:bg-indigo-950/40 dark:text-indigo-300 dark:border-indigo-800/40',
        },
    };

    const info = portalMap[portalKey] || portalMap.manager;

    return {
        key: portalKey,
        prefix: `/${portalKey}`,
        name: info.name,
        homeLink: `/${portalKey}/dashboard`,
        accentClass: info.accent,
        btnClass: info.btn,
        badgeClass: info.badge,
    };
}

// ── Period Composable ──────────────────────────────────────

export function useCutoffPeriod() {
    const period = ref<CutoffPeriod>({
        id: 1,
        period_start: '2026-06-01',
        period_end: '2026-06-15',
        label: 'Jun 1 – Jun 15, 2026',
    });

    const cutoffDates = computed(() => [
        new Date(`${period.value.period_start}T00:00:00+08:00`),
        new Date(`${period.value.period_end}T00:00:00+08:00`),
    ]);

    return { period, cutoffDates };
}

export function useApprovers() {
    return {
        formatDate,
        formatTime,
        typeMeta,
        avatarSrc,
        resolvePortal,
        FILTER_OPTIONS,
        TYPE_META,
    };
}
