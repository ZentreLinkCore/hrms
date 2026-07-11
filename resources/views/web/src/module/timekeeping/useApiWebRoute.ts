import type { RouteRecordRaw } from 'vue-router';

const modules = import.meta.glob<{ default: RouteRecordRaw[] }>(
    './*/route/*.routes.ts',
    { eager: true }
) as Record<string, { default: RouteRecordRaw[] }>;

const routes: RouteRecordRaw[] = Object.values(modules).flatMap((mod) => mod.default);

export default routes;
