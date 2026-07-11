import type { CutoffPeriod, TypeMetaEntry } from '../types/types.approvers_menu';
import { ref, computed } from 'vue';

// ── Shared helpers ─────────────────────────────────────────
export function formatDate(dateStr: string | number | Date) {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

export const FILTER_OPTIONS = [
    { value: 'all',   label: 'All Types' },
    { value: 'cs',    label: 'Change Shift' },
    { value: 'aa',    label: 'Attendance Adjustment' },
    { value: 'ot',    label: 'Overtime' },
    { value: 'obt',   label: 'Official Business Trip' },
    { value: 'leave', label: 'Leaves' },
];

export const TYPE_META: Record<string, TypeMetaEntry> = {
    'Change Shift':              { icon: 'mdi-swap-horizontal',         color: 'text-indigo-600 dark:text-indigo-400',  bg: 'bg-indigo-50 dark:bg-indigo-900/30' },
    'Attendance Adjustment':     { icon: 'mdi-clock-edit-outline',      color: 'text-violet-600 dark:text-violet-400', bg: 'bg-violet-50 dark:bg-violet-900/30' },
    'Overtime':                  { icon: 'mdi-account-clock-outline',   color: 'text-orange-600 dark:text-orange-400', bg: 'bg-orange-50 dark:bg-orange-900/30' },
    'Official Business Trip':    { icon: 'mdi-briefcase-clock-outline', color: 'text-sky-600 dark:text-sky-400',       bg: 'bg-sky-50 dark:bg-sky-900/30' },
    'Leaves':                    { icon: 'mdi-calendar-remove-outline', color: 'text-rose-600 dark:text-rose-400',     bg: 'bg-rose-50 dark:bg-rose-900/30' },
    'Log Sheet':                 { icon: 'mdi-clock-check-outline',     color: 'text-teal-600 dark:text-teal-400',     bg: 'bg-teal-50 dark:bg-teal-900/30' },
    'Cancellation':              { icon: 'mdi-cancel',                  color: 'text-amber-600 dark:text-amber-400',   bg: 'bg-amber-50 dark:bg-amber-900/30' },
};

export function typeMeta(type: string | number): TypeMetaEntry {
    return TYPE_META[type] ?? { icon: 'mdi-file-document-outline', color: 'text-slate-600', bg: 'bg-slate-50 dark:bg-slate-800' };
}

export function avatarSrc(pic: string) {
    if (!pic) return '/assets/images/profile/default.webp';
    if (pic.startsWith('http') || pic.startsWith('/')) return pic;
    return `/assets/images/profile/${pic}`;
}

// ── Period composable ──────────────────────────────────────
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
