export type NotificationCategory =
  | 'all'
  | 'applications_approvals'
  | 'attendance'
  | 'payroll_compensation'
  | 'announcements'
  | 'hr_lifecycle'
  | 'system_alerts'
  | 'messages';

export type NotificationPriority = 'critical' | 'high' | 'normal' | 'low';

export interface NotificationActor {
  id: number;
  fullname: string;
  empid: string;
}

export interface NotificationItem {
  id: number;
  type: string;
  category: string;
  title: string;
  body: string;
  priority: NotificationPriority;
  actor: NotificationActor | null;
  resource_type: string | null;
  resource_id: number | null;
  action_url?: string | null;
  action_type?: string | null;
  data: Record<string, any> | null;
  is_actionable: boolean;
  action_state: string | null;
  is_read: boolean;
  read_at: string | null;
  created_at: string;
  time_ago: string;
}

export interface NotificationListResponse {
  data: NotificationItem[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

export interface NotificationCountResponse {
  total_unread: number;
  by_category: Record<string, number>;
}

export interface NotificationSettings {
  dnd_enabled: boolean;
  dnd_start_time: string;
  dnd_end_time: string;
  email_notifications_enabled: boolean;
  push_notifications_enabled: boolean;
  in_app_notifications_enabled: boolean;
  reminder_missing_attendance: boolean;
  reminder_filing_deadlines: boolean;
  reminder_lead_hours: number;
  birthday_privacy_opt_out: boolean;
  anniversary_privacy_opt_out: boolean;
}

export interface NotificationPreference {
  category: string;
  name: string;
  channel_in_app: boolean;
  channel_push: boolean;
  channel_email: boolean;
  is_mandatory: boolean;
}

export interface NotificationSettingsResponse {
  settings: NotificationSettings;
  preferences: NotificationPreference[];
}
