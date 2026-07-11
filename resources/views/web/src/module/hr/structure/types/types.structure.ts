export interface StructureItem {
  id?: number | string;
  [key: string]: any;
}

export interface StructureFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
