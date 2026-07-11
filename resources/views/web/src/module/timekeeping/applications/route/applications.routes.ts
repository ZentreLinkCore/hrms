import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/applications',
    name: 'tk_applications',
    component: () => import('@/src/module/timekeeping/applications/pages/Applications.vue'),
    meta: { title: 'Timekeeping Applications' }
  },
  {
    path: 'timekeeping/applications/change-shift',
    name: 'tk_applications_change_shift',
    component: () => import('@/src/module/timekeeping/applications/pages/change_shift/ChangeShift.vue'),
    meta: { title: 'Change Shift' }
  },
  {
    path: 'timekeeping/applications/logsheet',
    name: 'tk_applications_logsheet',
    component: () => import('@/src/module/timekeeping/applications/pages/logsheet/Logsheet.vue'),
    meta: { title: 'Logsheet' }
  },
  {
    path: 'timekeeping/applications/overtime',
    name: 'tk_applications_overtime',
    component: () => import('@/src/module/timekeeping/applications/pages/overtime/Overtime.vue'),
    meta: { title: 'Overtime' }
  },
  {
    path: 'timekeeping/applications/official-business-trip',
    name: 'tk_applications_official_business_trip',
    component: () => import('@/src/module/timekeeping/applications/pages/official_business_trip/OfficialBusinessTrip.vue'),
    meta: { title: 'Official Business Trip' }
  },
  {
    path: 'timekeeping/applications/leaves',
    name: 'tk_applications_leaves',
    component: () => import('@/src/module/timekeeping/applications/pages/leaves/Leaves.vue'),
    meta: { title: 'Leaves' }
  },
  {
    path: 'timekeeping/applications/cancelled-applications',
    name: 'tk_applications_cancelled_applications',
    component: () => import('@/src/module/timekeeping/applications/pages/cancelled_applications/CancelledApplications.vue'),
    meta: { title: 'Cancelled Applications' }
  },
  {
    path: 'timekeeping/applications/duty-roster',
    name: 'tk_applications_duty_roster',
    component: () => import('@/src/module/timekeeping/applications/pages/duty_roster/DutyRoster.vue'),
    meta: { title: 'Duty Roster' }
  },
];

export default routes;
