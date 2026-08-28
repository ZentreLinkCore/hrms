import http from '@/app/axios/axiosInstance';
import type {
  DutyRosterResponse,
  LockStatusResponse,
  RosterLockHistoryRow,
  ShiftOption,
  UnitOption,
  PayPeriodOption,
  ApiResponse,
  DutyRosterFilters
} from '../types/types.duty_roster';

export function useDutyRosterApi() {
  return {
    /**
     * Fetch roster schedule matrix and employees.
     * GET api/timekeeping/duty-roster
     */
    getRosterData: async (params: DutyRosterFilters = {}): Promise<DutyRosterResponse> => {
      const response = await http.get('api/timekeeping/duty-roster', { params });
      return response.data;
    },

    /**
     * Fetch organizational units list for filters and lock panel.
     * GET api/timekeeping/duty-roster/units
     */
    getUnits: async (): Promise<{ units: UnitOption[] }> => {
      const response = await http.get('api/timekeeping/duty-roster/units');
      const data = response.data;
      return {
        units: Array.isArray(data) ? data : (data.units || [])
      };
    },

    /**
     * Fetch shift options for filter and display mappings.
     * GET api/timekeeping/duty-roster/shifts
     */
    getShifts: async (): Promise<{ shifts: ShiftOption[] }> => {
      const response = await http.get('api/timekeeping/duty-roster/shifts');
      const data = response.data;
      return {
        shifts: Array.isArray(data) ? data : (data.shifts || [])
      };
    },

    /**
     * Fetch pay periods list for navigation and selection.
     * GET api/timekeeping/timesheet-closing/periods
     */
    getPeriods: async (year?: string): Promise<{
      periods: PayPeriodOption[];
      years?: string[];
      selected_year?: string;
      current_period?: PayPeriodOption;
      current_period_id?: number;
    }> => {
      const response = await http.get('api/timekeeping/timesheet-closing/periods', {
        params: year ? { year } : {}
      });
      const data = response.data;
      return {
        periods: Array.isArray(data) ? data : (data.periods || []),
        years: data.years || [],
        selected_year: data.selected_year,
        current_period: data.current_period,
        current_period_id: data.current_period_id
      };
    },

    /**
     * Fetch duty roster lock status and unit statistics for the selected pay period.
     * GET api/timekeeping/duty-roster/lock-status
     */
    getLockStatus: async (params: { period_key?: string; idperiod?: number; from?: string; to?: string } = {}): Promise<LockStatusResponse> => {
      const response = await http.get('api/timekeeping/duty-roster/lock-status', { params });
      return response.data;
    },

    /**
     * Fetch duty roster unit lock audit history logs.
     * GET api/timekeeping/duty-roster/lock-history
     */
    getLockHistory: async (params: { idunit?: string | number; idperiod?: number } = {}): Promise<{ history: RosterLockHistoryRow[] }> => {
      const response = await http.get('api/timekeeping/duty-roster/lock-history', { params });
      const data = response.data;
      return {
        history: Array.isArray(data) ? data : (data.history || [])
      };
    },

    /**
     * Lock one or multiple units for the selected pay period.
     * POST api/timekeeping/duty-roster/lock
     */
    lockUnits: async (payload: { unit_ids: number[]; period_key: string; comments?: string }): Promise<ApiResponse> => {
      const response = await http.post('api/timekeeping/duty-roster/lock', payload);
      return response.data;
    },

    /**
     * Unlock one or multiple units for the selected pay period.
     * POST api/timekeeping/duty-roster/unlock
     */
    unlockUnits: async (payload: { unit_ids: number[]; period_key: string; comments?: string }): Promise<ApiResponse> => {
      const response = await http.post('api/timekeeping/duty-roster/unlock', payload);
      return response.data;
    }
  };
}
