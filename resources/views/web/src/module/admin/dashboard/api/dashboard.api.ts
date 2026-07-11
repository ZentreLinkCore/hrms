import type { DashboardSummary } from '../types/types.dashboard';

export function useDashboardApi() {
  return {
    getDashboardSummary: async (): Promise<DashboardSummary> => ({
      formattedPeriod: 'Jun 16 – Jun 30, 2026',
      metrics: {
        totalEmployees: 2847,
        activeEmployees: 2712,
        pendingApprovals: 47,
        payrollCost: 18456230,
        newHires: 48,
        attendanceRate: 94.2
      },
      headcountChart: [
        { month: 'Jan', value: 2650 },
        { month: 'Feb', value: 2680 },
        { month: 'Mar', value: 2705 },
        { month: 'Apr', value: 2720 },
        { month: 'May', value: 2755 },
        { month: 'Jun', value: 2780 },
        { month: 'Jul', value: 2795 },
        { month: 'Aug', value: 2810 },
        { month: 'Sep', value: 2822 },
        { month: 'Oct', value: 2835 },
        { month: 'Nov', value: 2840 },
        { month: 'Dec', value: 2847 }
      ],
      departments: [
        { name: 'Operations', headcount: 680, openRoles: 6 },
        { name: 'Engineering', headcount: 520, openRoles: 8 },
        { name: 'Sales', headcount: 410, openRoles: 4 },
        { name: 'Customer Support', headcount: 310, openRoles: 3 },
        { name: 'HR & Admin', headcount: 185, openRoles: 2 }
      ],
      pendingApprovals: [
        { id: 1, employeeName: 'John Dela Cruz', department: 'Operations', requestType: 'Overtime', date: 'Jun 28, 2026', detail: '4 hours OT Jun 27', status: 0 },
        { id: 2, employeeName: 'Alexander Wright', department: 'Engineering', requestType: 'Salary Adjustment', date: 'Jun 27, 2026', detail: 'Promotion increase', status: 0 },
        { id: 3, employeeName: 'Maria Santos', department: 'HR & Admin', requestType: 'Leave Request', date: 'Jun 27, 2026', detail: 'Vacation Jul 10–14', status: 0 },
        { id: 4, employeeName: 'Robert Kim', department: 'Finance', requestType: 'Final Pay', date: 'Jun 26, 2026', detail: 'Separation computation', status: 0 }
      ],
      activities: [
        { id: 1, type: 'config', user: { name: 'Admin User', avatar: 'AU', role: 'System Admin' }, action: 'Updated leave policy configuration', description: 'Company-wide settings changed', time: '5 minutes ago', icon: 'edit', color: 'slate', category: 'system' },
        { id: 2, type: 'leave', user: { name: 'Maria Santos', avatar: 'MS', role: 'HR Manager' }, action: 'Approved leave request', description: 'Alexander Wright — 3 days', time: '20 minutes ago', icon: 'check', color: 'emerald', category: 'approvals' },
        { id: 3, type: 'payroll', user: { name: 'System', avatar: 'SY', role: 'Automated' }, action: 'Payroll generated', description: 'Jun 16–30 period — 2,847 employees', time: '1 hour ago', icon: 'check', color: 'rose', category: 'payroll' },
        { id: 4, type: 'employee', user: { name: 'HR Team', avatar: 'HR', role: 'Human Resources' }, action: 'Created employee record', description: 'Jenny Park — UX Designer', time: '2 hours ago', icon: 'user-plus', color: 'rose', category: 'employees' },
        { id: 5, type: 'attendance', user: { name: 'John Dela Cruz', avatar: 'JD', role: 'Ops Supervisor' }, action: 'Corrected attendance', description: 'Team punch fixes for Jun 26', time: '3 hours ago', icon: 'edit', color: 'amber', category: 'approvals' },
        { id: 6, type: 'login', user: { name: 'Finance Team', avatar: 'FT', role: 'Finance' }, action: 'Generated government reports', description: 'SSS, PhilHealth, Pag-IBIG', time: 'Yesterday', icon: 'edit', color: 'slate', category: 'system' }
      ],
      upcomingEvents: [
        { id: 1, title: 'Q3 Town Hall', time: 'Jul 15, 2026', type: 'event' },
        { id: 2, title: 'Payroll Approval Deadline', time: 'Jul 3, 2026', type: 'deadline' },
        { id: 3, title: 'Leadership Training', time: 'Jul 10, 2026', type: 'training' },
        { id: 4, title: 'Independence Day', time: 'Jul 12, 2026', type: 'holiday' }
      ],
      insights: [
        { id: 1, severity: 'critical', confidence: 96, message: '12 employees have attendance compliance below 80% this month.', action: 'Review Attendance' },
        { id: 2, severity: 'high', confidence: 91, message: 'Engineering shows 18% overtime increase — potential burnout risk.', action: 'Analyze OT' },
        { id: 3, severity: 'medium', confidence: 85, message: 'Payroll cost up 3.2% — above budget by 1.1%.', action: 'Review Budget' }
      ]
    }),

    approveItem: async (id: number): Promise<any> => ({ success: true, message: `Item #${id} approved.` }),
    declineItem: async (id: number): Promise<any> => ({ success: true, message: `Item #${id} declined.` })
  };
}
