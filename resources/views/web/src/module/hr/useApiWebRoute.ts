import type { RouteRecordRaw } from 'vue-router';

// Eagerly import all *.routes.ts files from each module's route/ subdirectory
const modules = import.meta.glob<{ default: RouteRecordRaw[] }>(
    './*/route/*.routes.ts',
    { eager: true }
) as Record<string, { default: RouteRecordRaw[] }>;

const routes: RouteRecordRaw[] = Object.values(modules).flatMap((m) => m.default);

export default routes;
