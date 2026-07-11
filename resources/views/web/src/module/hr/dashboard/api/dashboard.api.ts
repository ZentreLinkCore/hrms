import type { DashboardItem, DashboardFilters, ApiResponse } from '../types/types.dashboard';
/** Dashboard API — mock data layer; swap these with real http.get calls when the endpoint is ready */

export interface DashboardMetrics {
    totalEmployees: number;
    openPositions: number;
    pendingLeaves: number;
    attendanceRate: number;
    newHiresYtd: number;
    growthYoy: number;
}

export interface HeadcountPoint {
    month: string;
    value: number;
}

export interface Department {
    name: string;
    headcount: number;
    openRoles: number;
}

export interface PendingLeave {
    id: number;
    employeeName: string;
    department: string;
    leaveType: string;
    date: string;
    duration: string;
    status: number;
}

export interface Activity {
    id: number;
    type: string;
    user: { name: string; avatar: string; role: string };
    action: string;
    description: string;
    time: string;
    icon: string;
    color: string;
    category: string;
}

export interface UpcomingEvent {
    id: number;
    title: string;
    time: string;
    type: string;
}

export interface DashboardSummary {
    formattedPeriod: string;
    metrics: DashboardMetrics;
    headcountChart: HeadcountPoint[];
    departments: Department[];
    pendingLeaves: PendingLeave[];
    activities: Activity[];
    upcomingEvents: UpcomingEvent[];
}

export interface LeaveActionResult {
    success: boolean;
    message: string;
}

// ─── API ──────────────────────────────────────────────────────────────────────

export function useDashboardApi() {
    return {
        getDashboardSummary: async (): Promise<DashboardSummary> => ({
            formattedPeriod: 'Jun 16 – Jun 30, 2026',
            metrics: {
                totalEmployees: 1284,
                openPositions: 23,
                pendingLeaves: 18,
                attendanceRate: 94.2,
                newHiresYtd: 104,
                growthYoy: 8.8,
            },
            headcountChart: [
                { month: 'Jan', value: 1180 }, { month: 'Feb', value: 1195 },
                { month: 'Mar', value: 1210 }, { month: 'Apr', value: 1225 },
                { month: 'May', value: 1240 }, { month: 'Jun', value: 1255 },
                { month: 'Jul', value: 1248 }, { month: 'Aug', value: 1262 },
                { month: 'Sep', value: 1270 }, { month: 'Oct', value: 1280 },
                { month: 'Nov', value: 1278 }, { month: 'Dec', value: 1284 },
            ],
            departments: [
                { name: 'Engineering', headcount: 412, openRoles: 8 },
                { name: 'Operations', headcount: 286, openRoles: 5 },
                { name: 'Sales', headcount: 198, openRoles: 4 },
                { name: 'HR & Admin', headcount: 94, openRoles: 2 },
                { name: 'Finance', headcount: 72, openRoles: 1 },
            ],
            pendingLeaves: [
                { id: 1, employeeName: 'David Kim', department: 'Marketing', leaveType: 'Sick Leave', date: 'Jun 28, 2026', duration: '1 day', status: 0 },
                { id: 2, employeeName: 'Lisa Park', department: 'Sales', leaveType: 'Vacation Leave', date: 'Jun 27 – 29, 2026', duration: '3 days', status: 0 },
                { id: 3, employeeName: 'James Wilson', department: 'Engineering', leaveType: 'Emergency Leave', date: 'Jun 26, 2026', duration: '0.5 day', status: 0 },
                { id: 4, employeeName: 'Maria Santos', department: 'Operations', leaveType: 'Vacation Leave', date: 'Jul 1 – 3, 2026', duration: '3 days', status: 0 },
            ],
            activities: [
                { id: 1, type: 'leave_approved', user: { name: 'Michael Chen', avatar: 'MC', role: 'Software Engineer' }, action: 'Leave request approved', description: '3 days vacation from Jun 15–17', time: '2 minutes ago', icon: 'check', color: 'emerald', category: 'leaves' },
                { id: 2, type: 'new_hire', user: { name: 'Emily Rodriguez', avatar: 'ER', role: 'Product Designer' }, action: 'New employee onboarded', description: 'Joined the Design team', time: '45 minutes ago', icon: 'user-plus', color: 'violet', category: 'hiring' },
                { id: 3, type: 'leave_pending', user: { name: 'David Kim', avatar: 'DK', role: 'Marketing Manager' }, action: 'Leave request pending', description: 'Sick leave for Jun 28', time: '1 hour ago', icon: 'clock', color: 'amber', category: 'leaves' },
                { id: 4, type: 'profile_update', user: { name: 'Sarah Thompson', avatar: 'ST', role: 'HR Specialist' }, action: 'Profile updated', description: 'Emergency contact information changed', time: '2 hours ago', icon: 'edit', color: 'slate', category: 'updates' },
                { id: 5, type: 'promotion', user: { name: 'James Wilson', avatar: 'JW', role: 'Senior Developer' }, action: 'Promoted to Tech Lead', description: 'Engineering department', time: '3 hours ago', icon: 'star', color: 'violet', category: 'updates' },
                { id: 6, type: 'training', user: { name: 'Lisa Park', avatar: 'LP', role: 'Sales Representative' }, action: 'Completed training', description: 'Advanced Sales Techniques certification', time: '5 hours ago', icon: 'award', color: 'emerald', category: 'updates' },
            ],
            upcomingEvents: [
                { id: 1, title: 'Q3 Performance Review Kickoff', time: 'Today, 2:00 PM', type: 'review' },
                { id: 2, title: 'New Hire Orientation', time: 'Tomorrow, 9:00 AM', type: 'onboarding' },
                { id: 3, title: 'Benefits Enrollment Deadline', time: 'Jul 5, 2026', type: 'deadline' },
            ],
        }),

        approveLeave: async (id: number): Promise<LeaveActionResult> => ({
            success: true,
            message: `Leave #${id} approved.`,
        }),

        declineLeave: async (id: number): Promise<LeaveActionResult> => ({
            success: true,
            message: `Leave #${id} declined.`,
        }),
    };
}
