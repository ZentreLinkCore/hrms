import type { RouteRecordRaw } from 'vue-router';
import timesheetAdjustmentRoutes from './timesheet_adjustment/route/timesheet_adjustment.routes';

const modules = import.meta.glob<{ default: RouteRecordRaw[] }>(
    './*/route/*.routes.ts',
    { eager: true }
) as Record<string, { default: RouteRecordRaw[] }>;

const globRoutes: RouteRecordRaw[] = Object.values(modules).flatMap((mod) =>
    Array.isArray(mod.default) ? mod.default : [mod.default]
);

const routesMap = new Map<string, RouteRecordRaw>();
[...globRoutes, ...timesheetAdjustmentRoutes].forEach((r) => {
    if (r && r.path) {
        routesMap.set((r.name as string) || r.path, r);
    }
});

export default Array.from(routesMap.values());
