export interface DeviceManagementItem {
  id?: number | string;
  [key: string]: any;
}

export interface DeviceManagementFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
