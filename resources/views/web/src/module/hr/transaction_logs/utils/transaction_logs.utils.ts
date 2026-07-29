export function actionTypeClass(type: string | number) {
    const val = Number(type);
    if (val === 0) {
        // Insert
        return "bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30";
    } else if (val === 1) {
        // Update
        return "bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 border-amber-100/50 dark:border-amber-900/30";
    } else {
        // Delete
        return "bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border-rose-100/50 dark:border-rose-900/30";
    }
}

export function actionTypeLabel(type: string | number) {
    const val = Number(type);
    return val === 0 ? "Insert" : val === 1 ? "Update" : "Delete";
}

export function moduleBadgeClass(moduleName: string) {
    if (!moduleName) return "bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300";
    const name = moduleName.toLowerCase();
    if (name.includes("hr")) {
        return "bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 border border-indigo-100/50 dark:border-indigo-900/30";
    } else if (name.includes("payroll")) {
        return "bg-sky-50 dark:bg-sky-950/30 text-sky-600 dark:text-sky-400 border border-sky-100/50 dark:border-sky-900/30";
    } else if (name.includes("timekeeping")) {
        return "bg-teal-50 dark:bg-teal-950/30 text-teal-600 dark:text-teal-400 border border-teal-100/50 dark:border-teal-900/30";
    }
    return "bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800";
}

export function userInitials(fullname: string) {
    if (!fullname) return "?";
    return fullname
        .split(" ")
        .map((n) => n[0])
        .slice(0, 2)
        .join("")
        .toUpperCase();
}

export function avatarColorClass(fullname: string) {
    if (!fullname) return "bg-slate-200 text-slate-600";
    const charCode = fullname.charCodeAt(0) + (fullname.charCodeAt(1) || 0);
    const colors = [
        "bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300",
        "bg-teal-100 text-teal-700 dark:bg-teal-900/50 dark:text-teal-300",
        "bg-sky-100 text-sky-700 dark:bg-sky-900/50 dark:text-sky-300",
        "bg-violet-100 text-violet-700 dark:bg-violet-900/50 dark:text-violet-300",
        "bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300",
        "bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-300",
    ];
    return colors[charCode % colors.length];
}

const FIELD_LABEL_MAP: Record<string, string> = {
    idacct: 'Employee / Account',
    idpayperiod: 'Pay Period ID',
    idtranstype: 'Transaction Type',
    idclass: 'Transaction Class',
    idtclass: 'Transaction Class',
    coaids: 'Chart of Account',
    idcoa: 'Chart of Account',
    ttype_desc: 'Description',
    tclass_desc: 'Description',
    desc: 'Description',
    ttype_code: 'Code',
    code: 'Code',
    createdby: 'Created By',
    isdef: 'Default Setting',
    entrytype: 'Entry Type',
    status: 'Status',
    flags: 'Status Flag',
    monthly_salary: 'Monthly Salary',
    empid: 'Employee ID',
    emp_code: 'Employee Code',
    fname: 'First Name',
    lname: 'Last Name',
    mname: 'Middle Name',
    bdate: 'Birth Date',
    cnumber: 'Contact Number',
    pnumber: 'Phone Number',
    rule_code: 'Rule Code',
    multiplier: 'Multiplier Rate',
    bank_name: 'Bank Name',
    bankid: 'Bank ID',
    account_number: 'Account Number',
    account_type: 'Account Type',
    cost_center: 'Cost Center',
    department: 'Department',
    position: 'Position',
    time_in: 'Time In',
    time_out: 'Time Out',
    late_minutes: 'Late (Minutes)',
    under_time: 'Undertime (Minutes)',
    overtime_hours: 'Overtime (Hours)',
    leave_type: 'Leave Type',
    gross_pay: 'Gross Pay',
    net_pay: 'Net Pay',
    philhealth_rate: 'PhilHealth Rate',
    sss_rate: 'SSS Rate',
    pag_ibig_rate: 'Pag-IBIG Rate',
    ip_address: 'IP Address',
    mac_address: 'MAC Address',
    value: 'Modified Value',
};

export const EXCLUDED_AUDIT_FIELDS = new Set([
    'created_at',
    'updated_at',
    'deleted_at',
    'remember_token',
    'password',
    '_token',
]);

export function humanizeFieldKey(rawKey: string): string {
    if (!rawKey) return '';
    const key = rawKey.trim();

    if (FIELD_LABEL_MAP[key]) {
        return FIELD_LABEL_MAP[key];
    }

    const formatted = key
        .replace(/^id([a-z])/i, '$1')
        .replace(/([a-z])([A-Z])/g, '$1 $2')
        .replace(/_/g, ' ')
        .trim();

    return formatted
        .split(' ')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
}

export function formatAuditValue(val: any, rawKey: string = ''): string {
    if (val === null || val === undefined || val === '') return '—';
    if (typeof val === 'object') return JSON.stringify(val);

    const key = rawKey.toLowerCase().trim();

    // Status & Flags
    if (key === 'status' || key === 'flags') {
        const s = String(val);
        if (s === '1') return 'Active';
        if (s === '0' || s === '2') return 'Disabled';
        if (s === '3') return 'Resigned / Suspended';
    }

    // Booleans & Default Flags
    if (key === 'isdef' || key === 'is_active' || key === 'iscorp' || key === 'isprivacy') {
        const b = String(val);
        if (b === '1' || b === 'true') return 'Yes (Default)';
        if (b === '0' || b === 'false') return 'No';
    }

    // Entry Types
    if (key === 'entrytype') {
        const etMap: Record<string, string> = {
            B: 'Batch Entry',
            R: 'Recurring Entry',
            BN: 'Bonus Entry',
        };
        if (etMap[String(val).toUpperCase()]) {
            return etMap[String(val).toUpperCase()];
        }
    }

    // ISO or Standard Date String formatting (e.g. 2026-07-15)
    if (typeof val === 'string' && /^\d{4}-\d{2}-\d{2}/.test(val)) {
        try {
            const d = new Date(val);
            if (!isNaN(d.getTime())) {
                return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            }
        } catch {
            // keep raw if parse fails
        }
    }

    // Foreign Key IDs (e.g. idpayperiod: 4 -> Record #4)
    if ((key.startsWith('id') || key.endsWith('id')) && typeof val === 'number') {
        return `Record #${val}`;
    }

    return String(val);
}

export function formatAuditDateTime(dateStr: string | null | undefined): string {
    if (!dateStr) return '—';
    try {
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return String(dateStr);

        return d.toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    } catch {
        return String(dateStr);
    }
}
