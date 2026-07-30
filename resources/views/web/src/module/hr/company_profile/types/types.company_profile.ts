export interface CompanyProfileItem {
  id?: number | string;
  [key: string]: any;
}

export interface CompanyProfileFilters {
  industry: Array<{ id: number | string; text: string }>;
  [key: string]: any;
}

/** Employee handbook attachment row, keyed by id in the API response. */
export interface CompanyAttachmentItem {
  id: number | string;
  doctype: string;
  attachment?: string | null;
  [key: string]: any;
}

/** Shape returned by GET api/hr/companyProfile. */
export interface CompanyProfileResponse {
  company: CompanyProfileItem | null;
  filter: CompanyProfileFilters;
  attachment: Record<string, CompanyAttachmentItem>;
}

/** Sidebar summary tile. */
export interface CompanySummaryStat {
  label: string;
  value: string;
  icon: string;
  color: string;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
