import type { ProfileDataShape, ProfileQuickStat } from "../types/types.profile";

export function normalizeProfileResponse(response: any): ProfileDataShape {
    return {
        employee: response.user ?? {},
        leaves: response.leave?.data ? response.leave : { data: response.leave || [] },
        applications: { data: [] },
        documents: { data: [] },
        background: response.background ?? {},
        allowance: response.allowance ?? [],
        dependents: response.dependents ?? [],
    };
}

export function buildProfileQuickStats(data: ProfileDataShape): ProfileQuickStat[] {
    const statusMap: Record<number, string> = { 1: "Active", 2: "Inactive", 3: "Resigned" };
    const statusColorMap: Record<number, string> = { 1: "emerald", 2: "amber", 3: "red" };
    const statusBgMap: Record<number, string> = {
        1: "bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800/30",
        2: "bg-amber-50 dark:bg-amber-900/10 border-amber-100 dark:border-amber-800/30",
        3: "bg-red-50 dark:bg-red-900/10 border-red-100 dark:border-red-800/30",
    };

    const status = Number(data.employee?.status || 1);

    return [
        {
            label: "Years of Service",
            value: String(data.employee?.years_of_service || "0"),
            suffix: "yrs",
            color: "cyan",
            bgClass: "bg-cyan-50 dark:bg-cyan-900/10 border-cyan-100 dark:border-cyan-800/30",
        },
        {
            label: "Leave Balance",
            value: (data.leaves?.data || []).reduce((sum, item) => sum + (Number(item.balance) || 0), 0).toString(),
            suffix: "days",
            color: "emerald",
            bgClass: "bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800/30",
        },
        {
            label: "Employment Status",
            value: statusMap[status] ?? "Active",
            suffix: "",
            color: statusColorMap[status] ?? "emerald",
            bgClass: statusBgMap[status] ?? statusBgMap[1],
        },
        {
            label: "Account Type",
            value: data.employee?.access_type || "—",
            suffix: "",
            color: "violet",
            bgClass: "bg-violet-50 dark:bg-violet-900/10 border-violet-100 dark:border-violet-800/30",
        },
    ];
}