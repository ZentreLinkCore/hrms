export default [
  {
    path: 'hr/device-management',
    name: 'hr_device_management',
    component: () => import('@/src/module/hr/device_management/pages/DeviceManagement.vue'),
    meta: { title: 'Device Management' }
  },
];