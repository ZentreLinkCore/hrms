import type { ApplicationRecord, ReportType } from '../types/types.applications';

/**
 * Derives status key ('pending' | 'approved' | 'rejected' | 'cancelled')
 */
export function getStatusKey(status: number | string, cancel_at?: string | null): 'pending' | 'approved' | 'rejected' | 'cancelled' {
  if (cancel_at) {
    return 'cancelled';
  }
  const numStatus = typeof status === 'string' ? parseInt(status, 10) : status;
  switch (numStatus) {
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
 * Returns human readable status label
 */
export function getStatusLabel(row: ApplicationRecord): string {
  if (row.cancel_at) {
    return 'Cancelled';
  }
  switch (row.status) {
    case 1:
      return 'Approved';
    case 2:
      return 'Disapproved';
    case 0:
    default:
      return 'Pending';
  }
}

/**
 * Styling class maps for application status presentation cards & alerts
 */
export function getStatusPresentation(status: number | string, cancel_at?: string | null) {
  const key = getStatusKey(status, cancel_at);
  switch (key) {
    case 'approved':
      return {
        container: 'border-emerald-200 dark:border-emerald-800/40 bg-emerald-50/60 dark:bg-emerald-950/20',
        iconTone: 'text-emerald-600 dark:text-emerald-400',
        icon: 'mdi-check-circle-outline',
      };
    case 'rejected':
      return {
        container: 'border-rose-200 dark:border-rose-800/40 bg-rose-50/60 dark:bg-rose-950/20',
        iconTone: 'text-rose-600 dark:text-rose-400',
        icon: 'mdi-close-circle-outline',
      };
    case 'cancelled':
      return {
        container: 'border-slate-200 dark:border-slate-700 bg-slate-100/70 dark:bg-slate-800/60',
        iconTone: 'text-slate-500 dark:text-slate-400',
        icon: 'mdi-cancel',
      };
    case 'pending':
    default:
      return {
        container: 'border-amber-200 dark:border-amber-800/40 bg-amber-50/60 dark:bg-amber-950/20',
        iconTone: 'text-amber-600 dark:text-amber-400',
        icon: 'mdi-clock-outline',
      };
  }
}

/**
 * Document number fallback: {PREFIX}-{id} if docnumber is null/empty
 */
export function formatDocNumber(docnumber?: string | null, type?: ReportType | string, id?: number): string {
  if (docnumber && docnumber.trim() !== '') {
    return docnumber;
  }
  const prefixMap: Record<string, string> = {
    leaves: 'LV',
    logsheet: 'AA',
    overtime: 'OT',
    obt: 'OB',
    'change-shift': 'CS',
    cancelled: 'CN',
  };
  const prefix = (type && prefixMap[type]) ? prefixMap[type] : 'APP';
  return id ? `${prefix}-${String(id).padStart(6, '0')}` : `${prefix}-000000`;
}

/**
 * Format time range, e.g., "08:00 AM - 05:00 PM"
 */
export function formatTimeRange(stime?: string | null, etime?: string | null): string {
  if (!stime && !etime) return 'Full Day';
  if (stime && !etime) return stime;
  if (!stime && etime) return etime;
  return `${stime} - ${etime}`;
}

/**
 * Day type label for leave filings (1: Whole Day, 2: 1st Half, 3: 2nd Half)
 */
export function formatDayType(idtimeleavetype?: number | string): string {
  const typeId = typeof idtimeleavetype === 'string' ? parseInt(idtimeleavetype, 10) : idtimeleavetype;
  switch (typeId) {
    case 1:
      return 'Whole Day';
    case 2:
      return '1st Half';
    case 3:
      return '2nd Half';
    default:
      return 'Whole Day';
  }
}

/**
 * Human readable label for application types in the Cancelled report
 */
export function getApplicationTypeLabel(type?: ReportType | string): string {
  switch (type) {
    case 'leaves':
      return 'Leave Filing';
    case 'logsheet':
      return 'Logsheet Correction';
    case 'obt':
      return 'Official Business Trip';
    case 'overtime':
      return 'Overtime';
    case 'change-shift':
      return 'Change Shift';
    default:
      return 'Application';
  }
}

/**
 * Color classes for Application Type badges in Cancelled report
 */
export function getApplicationTypeBadgeClass(type?: ReportType | string): string {
  switch (type) {
    case 'leaves':
      return 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 border-purple-200 dark:border-purple-800';
    case 'logsheet':
      return 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-blue-200 dark:border-blue-800';
    case 'obt':
      return 'bg-teal-50 text-teal-700 dark:bg-teal-950/40 dark:text-teal-300 border-teal-200 dark:border-teal-800';
    case 'overtime':
      return 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200 dark:border-amber-800';
    case 'change-shift':
      return 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800';
    default:
      return 'bg-slate-50 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700';
  }
}
