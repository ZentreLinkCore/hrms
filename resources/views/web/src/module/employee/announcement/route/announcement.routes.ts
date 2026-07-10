export default [
  {
    path: 'employee/announcement',
    name: 'employee_announcement',
    component: () => import('@/src/module/employee/announcement/pages/Announcement.vue'),
    meta: { title: 'Announcement' }
  },
];