import type { RouteRecordRaw } from 'vue-router';

const modules = import.meta.glob<{ default: RouteRecordRaw[] }>(
    './*/route/*.routes.ts',
    { eager: true }
);

const routes: RouteRecordRaw[] = Object.values(modules).flatMap((mod) =>
    Array.isArray(mod.default) ? mod.default : [mod.default]
);

export default routes;
