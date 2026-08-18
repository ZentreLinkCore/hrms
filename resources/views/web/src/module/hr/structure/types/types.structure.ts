export interface OrgNodeItem {
    id: number | string;
    unit_id?: number;
    empid?: string;
    name: string;
    position?: string;
    department?: string;
    departmentColor?: string;
    level?: "executive" | "c-level" | "manager" | "staff" | string;
    avatar?: string | null;
    head_id?: number | null;
    head_name?: string | null;
    head_avatar?: string | null;
    pos_id?: number;
    children?: OrgNodeItem[];
}

export interface OrgStats {
    total_employees: number;
    total_units: number;
    top_level_units?: number;
}

export interface StructureUnitOption {
    unit_id: number;
    name: string;
}

export interface StructureFilters {
    search: string;
    department: string;
    viewMode: "tree" | "grid";
}

export interface ApiResponse<T> {
    data: T;
    stats?: OrgStats;
    message?: string;
}
