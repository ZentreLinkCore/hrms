export interface ProcessingCheckpointData {
  id?: number;
  idacct?: number;
  task_type: string;
  scope_key: string;
  total_records: number;
  processed_count: number;
  progress_pct: number;
  last_processed_id: string | null;
  completed_ids: (string | number)[];
  pending_ids: (string | number)[];
  payload_params: Record<string, any>;
  status: 'in_progress' | 'interrupted' | 'completed' | 'cancelled' | 'failed';
  last_heartbeat_at?: string;
  started_at?: string;
  completed_at?: string | null;
}
