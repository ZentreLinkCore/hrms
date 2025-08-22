export default [
  {
    path: 'hr/employment-record',
    name: 'hr_employment_record',
    component: () => import('@/src/module/hr/employment_record/pages/EmploymentRecord.vue'),
    meta: { title: 'Employment Record' }
  },
  {
    path: 'hr/employment-record/educational-attainment',
    name: 'hr_employment_record_educational_attainment',
    component: () => import('@/src/module/hr/employment_record/pages/educational_attainment/EducationalAttainment.vue'),
    meta: { title: 'Educational Attainment' }
  },
  {
    path: 'hr/employment-record/employment-history',
    name: 'hr_employment_record_employment_history',
    component: () => import('@/src/module/hr/employment_record/pages/employment_history/EmploymentHistory.vue'),
    meta: { title: 'Employment History' }
  },
  {
    path: 'hr/employment-record/employees-movement',
    name: 'hr_employment_record_employees_movement',
    component: () => import('@/src/module/hr/employment_record/pages/employees_movement/EmployeesMovement.vue'),
    meta: { title: 'Employee Movement' }
  },
  {
    path: 'hr/employment-record/examinations-taken',
    name: 'hr_employment_record_examinations_taken',
    component: () => import('@/src/module/hr/employment_record/pages/examinations_taken/ExaminationsTaken.vue'),
    meta: { title: 'Examinations Taken' }
  },
  {
    path: 'hr/employment-record/licences',
    name: 'hr_employment_record_licences',
    component: () => import('@/src/module/hr/employment_record/pages/licences/Licences.vue'),
    meta: { title: 'Licences' }
  },
  {
    path: 'hr/employment-record/training-taken',
    name: 'hr_employment_record_training',
    component: () => import('@/src/module/hr/employment_record/pages/training/Training.vue'),
    meta: { title: 'Training' }
  },
  {
    path: 'hr/employment-record/disciplinary-action',
    name: 'hr_employment_record_disciplinary_action',
    component: () => import('@/src/module/hr/employment_record/pages/disciplinary_action/DisciplinaryAction.vue'),
    meta: { title: 'Disciplinary Action' }
  },
  {
    path: 'hr/employment-record/awards',
    name: 'hr_employment_record_awards',
    component: () => import('@/src/module/hr/employment_record/pages/awards/Awards.vue'),
    meta: { title: 'Awards' }
  },
];