export interface ResolutionCenterItem {
  id?: number | string;
  [key: string]: any;
}

export interface ResolutionCenterFilters {
  [key: string]: any;
}

export interface ResolutionCenterStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
