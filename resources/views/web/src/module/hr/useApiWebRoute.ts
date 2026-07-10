import type { RouteRecordRaw } from 'vue-router';

// Eagerly import all *.routes.ts files from each module's route/ subdirectory
const modules = import.meta.glob<{ default: RouteRecordRaw[] }>(
    './*/route/*.routes.ts',
    { eager: true }
);

const routes: RouteRecordRaw[] = Object.values(modules).flatMap((m) =>
    Array.isArray(m.default) ? m.default : [m.default]
);

export default routes;
