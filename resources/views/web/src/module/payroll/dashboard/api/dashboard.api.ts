import type { DashboardSummary } from '../types/types.dashboard';

export function useDashboardApi() {
  return {
    getDashboardSummary: async (): Promise<DashboardSummary> => ({
      formattedPeriod: 'Jun 16 – Jun 30, 2026',
      payrollStatus: 'in_review',
      metrics: {
        employeesIncluded: 1284,
        grossPayroll: 18456230,
        netPayroll: 14231890,
        pendingApprovals: 7,
        payrollProgress: 78,
        costChangeMoM: 3.2,
        employeesExcluded: 12
      },
      payrollChart: [
        { month: 'Jan', value: 16.2 },
        { month: 'Feb', value: 16.8 },
        { month: 'Mar', value: 17.1 },
        { month: 'Apr', value: 17.4 },
        { month: 'May', value: 17.9 },
        { month: 'Jun', value: 18.5 },
        { month: 'Jul', value: 18.1 },
        { month: 'Aug', value: 18.3 },
        { month: 'Sep', value: 18.0 },
        { month: 'Oct', value: 18.4 },
        { month: 'Nov', value: 18.2 },
        { month: 'Dec', value: 18.5 }
      ],
      departments: [
        { name: 'Engineering', amount: 5.2, employees: 412 },
        { name: 'Operations', amount: 6.8, employees: 286 },
        { name: 'Sales', amount: 3.9, employees: 198 },
        { name: 'HR & Admin', amount: 1.4, employees: 94 },
        { name: 'Finance', amount: 1.1, employees: 72 }
      ],
      pendingApprovals: [
        { id: 1, employeeName: 'John Dela Cruz', department: 'Operations', requestType: 'Overtime Approval', date: 'Jun 28, 2026', detail: '4 hours OT', status: 0 },
        { id: 2, employeeName: 'Alexander Wright', department: 'Engineering', requestType: 'Salary Adjustment', date: 'Jun 27, 2026', detail: 'Promotion increase', status: 0 },
        { id: 3, employeeName: 'Carlos Lim', department: 'Sales', requestType: 'Attendance Fix', date: 'Jun 27, 2026', detail: 'Missing punch Jun 26', status: 0 },
        { id: 4, employeeName: 'Maria Santos', department: 'HR & Admin', requestType: 'Payroll Review', date: 'Jun 26, 2026', detail: 'Final pay computation', status: 0 }
      ],
      activities: [
        { id: 1, type: 'payroll_run', user: { name: 'Maria Santos', avatar: 'MS', role: 'Payroll Officer' }, action: 'Payroll calculated', description: 'Jun 16–30 cutoff — 1,284 employees', time: '10 minutes ago', icon: 'check', color: 'sky', category: 'payroll' },
        { id: 2, type: 'ot_approved', user: { name: 'John Dela Cruz', avatar: 'JD', role: 'Ops Supervisor' }, action: 'Overtime batch approved', description: 'Engineering department — 12 requests', time: '45 minutes ago', icon: 'clock', color: 'emerald', category: 'approvals' },
        { id: 3, type: 'import', user: { name: 'System', avatar: 'SY', role: 'Automated' }, action: 'Attendance import completed', description: '1,284 records processed', time: '2 hours ago', icon: 'upload', color: 'sky', category: 'payroll' },
        { id: 4, type: 'export', user: { name: 'Finance Team', avatar: 'FT', role: 'Finance' }, action: 'Payroll register exported', description: 'Excel format — Jun period', time: 'Yesterday', icon: 'download', color: 'slate', category: 'reports' },
        { id: 5, type: 'alert', user: { name: 'System', avatar: 'SY', role: 'Validation' }, action: 'Payroll validation warning', description: '1 employee with negative net pay', time: 'Yesterday', icon: 'alert', color: 'amber', category: 'approvals' },
        { id: 6, type: 'payslip', user: { name: 'Maria Santos', avatar: 'MS', role: 'Payroll Officer' }, action: 'Payslips generated', description: '1,283 of 1,284 employees', time: '2 days ago', icon: 'document', color: 'sky', category: 'payroll' }
      ],
      upcomingDates: [
        { id: 1, title: 'Payroll Approval Deadline', time: 'Jul 3, 2026', type: 'deadline' },
        { id: 2, title: 'Payslip Release', time: 'Jul 5, 2026', type: 'release' },
        { id: 3, title: 'Salary Disbursement', time: 'Jul 7, 2026', type: 'release' },
        { id: 4, title: 'SSS Filing Deadline', time: 'Jul 10, 2026', type: 'government' }
      ]
    }),

    approveItem: async (id: number): Promise<any> => ({ success: true, message: `Item #${id} approved.` }),
    declineItem: async (id: number): Promise<any> => ({ success: true, message: `Item #${id} declined.` })
  };
}
