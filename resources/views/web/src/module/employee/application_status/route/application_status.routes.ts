export default [
  {
    path: 'employee/application-status',
    name: 'employee_application_status',
    component: () => import('@/src/module/employee/application_status/pages/ApplicationStatus.vue'),
    meta: { title: 'Application Status' }
  },
  {
    path: 'employee/application-status/log-sheet',
    name: 'employee_application_status_logsheet',
    component: () => import('@/src/module/employee/application_status/pages/log_sheet/LogSheet.vue'),
    meta: { title: 'Log Sheet Status' }
  },
  {
    path: 'employee/application-status/change-shift',
    name: 'employee_application_status_change_shift',
    component: () => import('@/src/module/employee/application_status/pages/change_shift/ChangeShift.vue'),
    meta: { title: 'Change Shift Status' }
  },
  {
    path: 'employee/application-status/overtime',
    name: 'employee_application_status_overtime',
    component: () => import('@/src/module/employee/application_status/pages/overtime/Overtime.vue'),
    meta: { title: 'Overtime Status' }
  },
  {
    path: 'employee/application-status/official-business-trip',
    name: 'employee_application_status_obtrip',
    component: () => import('@/src/module/employee/application_status/pages/obtrip/OfficialBusinessTrip.vue'),
    meta: { title: 'Official Business Trip Status' }
  },
  {
    path: 'employee/application-status/leaves',
    name: 'employee_application_status_leaves',
    component: () => import('@/src/module/employee/application_status/pages/leaves/Leaves.vue'),
    meta: { title: 'Leaves Status' }
  },
];