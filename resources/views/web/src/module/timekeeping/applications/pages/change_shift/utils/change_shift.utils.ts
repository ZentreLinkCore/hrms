// utils/change_shift.utils.ts — single source of truth for change shift status presentation.
// app_shift.status codes tracked by this report: 0 = Pending, 1 = Approved, 2 = Disapproved.

/**
 * Maps the numeric status to a StatusBadge style key.
 * @param status app_shift.status code
 */
export function getStatusKey(status: number): string {
  switch (status) {
    case 1:
      return 'approved';
    case 2:
      return 'rejected';
    case 0:
    default:
      return 'pending';
  }
}

/**
 * Presentation tokens for the read-only status banner (icon + tailwind tones).
 * @param status app_shift.status code
 */
export function getStatusPresentation(status: number): { icon: string; container: string; iconTone: string } {
  switch (status) {
    case 1:
      return {
        icon: 'mdi-check-circle',
        container: 'bg-emerald-50 dark:bg-emerald-950/30 border-emerald-200/60 dark:border-emerald-800/40',
        iconTone: 'text-emerald-600 dark:text-emerald-400',
      };
    case 2:
      return {
        icon: 'mdi-close-circle',
        container: 'bg-rose-50 dark:bg-rose-950/30 border-rose-200/60 dark:border-rose-800/40',
        iconTone: 'text-rose-600 dark:text-rose-400',
      };
    case 0:
    default:
      return {
        icon: 'mdi-clock-alert',
        container: 'bg-amber-50 dark:bg-amber-950/30 border-amber-200/60 dark:border-amber-800/40',
        iconTone: 'text-amber-600 dark:text-amber-400',
      };
  }
}
