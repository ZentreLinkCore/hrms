export type IncidentSeverity = 'low' | 'medium' | 'high' | 'critical';

export type IncidentStatus = 'open' | 'investigating' | 'resolved' | 'closed' | 'cancelled';

export type IncidentCategory =
    | 'Workplace Safety'
    | 'Security'
    | 'HR Conduct'
    | 'Environmental'
    | 'Data Privacy'
    | 'Facilities';

export type IncidentPartyRole = 'Subject' | 'Witness' | 'Reporter';

export interface IncidentParty {
    id?: number;
    id_incident?: number;
    role: IncidentPartyRole;
    idacct?: number | null;
    name?: string | null;
    empid?: string | null;
    fullname?: string | null;
    unit?: string | null;
    position?: string | null;
    remarks?: string | null;
}

export interface IncidentAction {
    id?: number;
    id_incident?: number;
    action: string;
    notes?: string | null;
    acted_by?: number | null;
    acted_by_name?: string | null;
    acted_at: string;
}

export interface IncidentReportItem {
    id: number | string;
    ir_number: string;
    title: string;
    category: IncidentCategory | string;
    severity: IncidentSeverity;
    status: IncidentStatus;
    idacct?: number | null;
    subject_empid?: string | null;
    subject_fullname?: string | null;
    subject_unit?: string | null;
    subject_position?: string | null;
    created_by?: number | null;
    idacct_reporter?: number | null;
    reported_by?: string | null;
    idacct_assignee?: number | null;
    assignee_fullname?: string | null;
    unit_id?: number | null;
    department?: string | null;
    location?: string | null;
    occurred_at?: string | null;
    reported_at?: string | null;
    description?: string | null;
    resolution?: string | null;
    resolved_at?: string | null;
    closed_by?: number | null;
    created_at?: string;
    updated_at?: string;
    parties?: IncidentParty[];
    actions?: IncidentAction[];
}

export interface IncidentStats {
    total: number;
    open: number;
    investigating: number;
    critical: number;
    resolved: number;
}

export interface Paginator<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
}

export interface FilterOption {
    id: string | number;
    text: string;
}

export interface IncidentFilterOptions {
    categories: FilterOption[];
    severities: FilterOption[];
    statuses: FilterOption[];
    departments: FilterOption[];
    employees: FilterOption[];
}

export interface IncidentForm {
    title: string;
    category: IncidentCategory | string;
    severity: IncidentSeverity;
    idacct?: number | string | null;
    unit_id?: number | null;
    occurred_at?: string;
    location?: string;
    description?: string;
    witnesses?: Array<{ idacct?: number | string | null; name?: string; remarks?: string }>;
}

export interface IncidentStatusPayload {
    status: IncidentStatus;
    resolution?: string;
}

export interface IncidentAssignPayload {
    idacct: number | string;
}

export interface IncidentActionPayload {
    action: string;
    notes?: string;
}

export interface ApiResponse<T = any> {
    message?: string;
    success?: boolean;
    data?: T;
    incidents?: Paginator<IncidentReportItem> | IncidentReportItem[];
    incident?: IncidentReportItem;
    stats?: IncidentStats;
    filter?: IncidentFilterOptions;
}
