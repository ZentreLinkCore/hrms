export interface DutyRosterItem {
  id?: number | string;
  [key: string]: any;
}

export interface DutyRosterFilters {
  [key: string]: any;
}

export interface DutyRosterStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
