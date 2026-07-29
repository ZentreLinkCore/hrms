export const enum TransLogActionType {
  Insert = 0,
  Update = 1,
  Delete = 2,
}

export interface TransactionLog {
  id: number;
  module: string;
  action: string;
  action_type: TransLogActionType;
  action_type_str: 'Insert' | 'Update' | 'Delete';
  oldvalue: Record<string, any>;
  newvalue: Record<string, any>;
  createdby: string;
  ip_address: string;
  mac_address: string | null;
  created_at: string;
  date: string;
  time: string;
  displayvalue?: Array<{ key: string; old?: any; new?: any }>;
}

export interface TransactionLogFilters {
  search?: string;
  module?: string;
  action_type?: '' | TransLogActionType | number;
  datefrom?: string;
  dateto?: string;
  sort?: 'asc' | 'desc';
  entries?: string | number;
  page?: number;
}

export interface TransactionLogStats {
  total_today: number;
  total_inserts: number;
  total_updates: number;
  total_deletes: number;
  total_audits: number;
}

export interface TransactionLogResponse {
  translog: {
    data: TransactionLog[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  stats: TransactionLogStats;
  modules: string[];
}
