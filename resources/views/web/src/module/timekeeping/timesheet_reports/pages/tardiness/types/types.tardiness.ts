export interface TardinessItem {
  id?: number | string;
  [key: string]: any;
}

export interface TardinessFilters {
  [key: string]: any;
}

export interface TardinessStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
