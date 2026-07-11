export interface IncidentReportItem {
  id?: number | string;
  [key: string]: any;
}

export interface IncidentReportFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
