export interface PreferenceItem {
  id: number;
  alias: string;
  prefname: string;
  remarks?: string;
  idmeasure: number;
  measure?: string;
  value: string;
  flags: number;
  status?: string;
}

export interface PreferenceFilters {
  code?: string;
  description?: string;
  measure?: string | number;
  status?: string | number;
}

export interface ApiResponse<T = any> {
  success: boolean;
  message?: string;
  data?: T;
}
