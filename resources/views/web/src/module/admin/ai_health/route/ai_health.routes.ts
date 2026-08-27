import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'admin/ai-health',
    name: 'admin_ai_health',
    component: () => import('@/src/module/admin/ai_health/pages/AiHealth.vue'),
    // chatbot: true — the audit.logs tool reads the same aggregate this page shows.
    meta: { title: 'AI Assistant Health', chatbot: true },
  },
];

export default routes;
