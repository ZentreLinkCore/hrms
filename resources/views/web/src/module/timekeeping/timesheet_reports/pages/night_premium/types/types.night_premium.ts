export interface NightPremiumItem {
  id?: number | string;
  [key: string]: any;
}

export interface NightPremiumFilters {
  [key: string]: any;
}

export interface NightPremiumStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
