export interface TimesheetParams {
    empid?: string | number;
    from?: string | null;
    to?: string | null;
}

export interface EmployeeApplication {
    id: string;
    type: string;
    typeName: any;
    date: any;
    info: any;
    status: any;
    statusStr: any;
    statusClass: string;
}

export interface TimesheetRecord {
    date: string;
    dayName: string;
    dayNum: string;
    monthStr: string;
    status: any;
    shift: any;
    shiftHours: any;
    timeIn: string | null;
    timeOut: string | null;
    actualHours: any;
    excess: any;
    late: any;
    undertime: any;
    nightPremium: any;
    nightPremiumOT: any;
    overtime: any;
    absent: any;
    application: any;
}

