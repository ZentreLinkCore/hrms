export interface AiHealthFailure {
  id: number;
  session_id: number;
  status: 'error' | 'empty';
  error_code: string | null;
  created_at: string;
  user_id: number | null;
  active_portal: string | null;
  active_page: string | null;
}

export interface AiHealth {
  start: string | null;
  end: string | null;
  /** Assistant replies in range, successful or not. */
  total_turns: number;
  /** Failed turns keyed by error_code. */
  failures_by_code: Record<string, number>;
  /** RBAC denials keyed by tool name. */
  denials_by_tool: Record<string, number>;
  /** 95th-percentile tool wall-clock, or null when nothing ran. */
  p95_duration_ms: number | null;
  /** Most recent failed turns, max 20. Carries no message text. */
  recent_failures: AiHealthFailure[];
}
