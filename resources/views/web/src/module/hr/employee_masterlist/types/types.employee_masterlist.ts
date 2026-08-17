export interface EmployeeMasterlistItem {
    id?: number;
    empid: string;
    fullname?: string;
    lname: string;
    fname: string;
    mname?: string;
    joblvl?: string;
    gender?: string;
    position?: string;
    paygroup?: string;
    hire_date?: string;
    bdate?: string;
    regular_date?: string;
    separation_date?: string;
    years_of_service?: number | string;
    unit?: string;
    unitid?: number;
    head_name?: string;
    sss_no?: string;
    philhealth_no?: string;
    hdmf_no?: string;
    tin_no?: string;
    bank_acc_no?: string;
    salary?: number | string;
    emp_stat?: string;
    status: number;
    status_name?: string;
    contact_number?: string;
    email?: string;
    address?: string;
}

export interface MasterlistPaginationData {
    data: EmployeeMasterlistItem[];
    current_page?: number;
    last_page?: number;
    from?: number;
    to?: number;
    total?: number;
    per_page?: number;
}

export interface MasterlistStats {
    total: number;
    active: number;
    inactive: number;
    departments: number;
}
