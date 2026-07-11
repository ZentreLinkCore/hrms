import type { DashboardData, GenericActionResponse } from '../types/types.dashboard';

export function useDashboardApi() {
  return {
    getDashboardData: async (): Promise<DashboardData> => {
      // Return a complete set of mock dashboard data matching the Linear/Stripe flat aesthetics.
      return {
        formattedPeriod: 'Jun 16 – Jun 30, 2026',
        metrics: {
          pendingShifts: 14,
          attendanceAdjustments: 6,
          unresolvedDiscrepancies: 3
        },
        approvalQueue: [
          {
            id: 1,
            employeeName: "Alexander Wright",
            employeeTitle: "Lead Frontend Engineer",
            avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            requestType: "Shift Swap",
            details: "June 19: Shift Swap Request",
            description: "Requested to swap Morning Shift (08:00 - 17:00) with Sarah Jenkins' Afternoon Shift (13:00 - 22:00) on Friday, June 19.",
            status: "pending",
            date: "June 19, 2026"
          },
          {
            id: 2,
            employeeName: "Marcus Vance",
            employeeTitle: "DevOps Engineer",
            avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            requestType: "Missed Punch-In",
            details: "June 18: Attendance Adjustment",
            description: "Forgot to clock in due to site outage. Actual arrival time: 08:30 AM (Regular shift starts at 09:00 AM).",
            status: "pending",
            date: "June 18, 2026"
          },
          {
            id: 3,
            employeeName: "Clara Oswald",
            employeeTitle: "Technical Writer",
            avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            requestType: "Overtime Request",
            details: "June 17: Overtime (2.5 hrs)",
            description: "Extended hours worked for completing documentation release. 18:00 - 20:30 PM.",
            status: "pending",
            date: "June 17, 2026"
          },
          {
            id: 4,
            employeeName: "Sarah Jenkins",
            employeeTitle: "Senior QA Engineer",
            avatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            requestType: "Shift Swap Approval",
            details: "June 19: Shift Swap Request",
            description: "Awaiting mutual swap confirmation with Alexander Wright. Approved from Sarah's end.",
            status: "pending",
            date: "June 19, 2026"
          }
        ],
        clockedIn: [
          {
            id: 101,
            name: "Johnathan Doe",
            role: "Product Designer",
            avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            time: "07:54 AM",
            status: "active"
          },
          {
            id: 102,
            name: "Emily Watson",
            role: "Security Lead",
            avatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            time: "08:02 AM",
            status: "active"
          },
          {
            id: 103,
            name: "Carlos Rivera",
            role: "Database Admin",
            avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            time: "08:15 AM",
            status: "active"
          },
          {
            id: 104,
            name: "Sophia Chen",
            role: "Data Analyst",
            avatar: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            time: "08:42 AM",
            status: "active"
          }
        ],
        alerts: [
          {
            id: 201,
            employeeName: "David Miller",
            avatar: "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            message: "Missed punch-out on June 18",
            time: "14 hours ago",
            severity: "critical"
          },
          {
            id: 202,
            employeeName: "Tommy Vance",
            avatar: "https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            message: "Late arrival (45 min) today",
            time: "3 hours ago",
            severity: "warning"
          },
          {
            id: 203,
            employeeName: "Bruce Wayne",
            avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
            message: "Unscheduled absence today",
            time: "5 hours ago",
            severity: "warning"
          }
        ],
        // Mock team shifts calendar for June 2026.
        // We will mock the shift calendar starting on June 1st (Monday) through June 30th (Tuesday).
        shifts: [
          { date: "2026-06-01", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-01", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-02", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-02", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-03", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-03", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-04", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-04", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-05", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-05", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-08", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-08", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-09", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-09", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-10", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-10", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-11", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-11", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-12", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-12", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-15", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-15", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-16", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-16", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-17", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-17", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-18", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-18", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-19", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-19", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-22", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-22", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-23", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-23", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-24", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-24", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-25", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" },
          { date: "2026-06-25", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-26", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-26", name: "Clara Oswald", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-29", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-29", name: "Sarah Jenkins", shift: "Night (22:00 - 07:00)", color: "indigo" },
          { date: "2026-06-30", name: "Alexander Wright", shift: "Day (08:00 - 17:00)", color: "emerald" },
          { date: "2026-06-30", name: "Marcus Vance", shift: "Evening (13:00 - 22:00)", color: "blue" }
        ]
      };
    },
    approveRequest: async (id: number): Promise<GenericActionResponse> => {
      // Simulate API call to approve request
      return { success: true, message: `Request #${id} approved successfully.` };
    },
    rejectRequest: async (id: number): Promise<GenericActionResponse> => {
      // Simulate API call to reject request
      return { success: true, message: `Request #${id} rejected successfully.` };
    }
  };
}
