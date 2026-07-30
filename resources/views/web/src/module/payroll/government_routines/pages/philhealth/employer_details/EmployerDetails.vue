<template>
  <EmployerDetailsForm :agency="agency" />
</template>

<script setup lang="ts">
import EmployerDetailsForm from '../../employer_details/components/EmployerDetailsForm.vue';
import type { EmployerAgencyConfig } from '../../employer_details/types/types.employer_details';

const agency: EmployerAgencyConfig = {
  accent: 'emerald',
  icon: 'mdi-hospital-building',

  title: 'PhilHealth Employer Details',
  description:
    'Official PhilHealth Employer Number (PEN) and statutory credentials used for EPRS electronic monthly contribution uploads.',
  complianceBadge: 'EPRS Compliant',
  breadcrumbs: [
    { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
    { label: 'Government Routines', link: '#' },
    { label: 'PhilHealth', link: '/payroll/phil-health' },
    { label: 'Employer Details', active: true },
  ],
  loadingMessage: 'Loading PhilHealth Employer Details...',

  cardTitle: 'PhilHealth PEN Employer Credentials',
  cardSubtitle: 'Maintain the official 12-digit PhilHealth PEN used for monthly EPRS remittances.',
  cardBadge: 'PhilHealth EPRS Header',

  idField: 'idhealth',
  idLabel: 'PhilHealth Employer Number (PEN)',
  idPlaceholder: '00-000000000-0',
  idHint:
    '12-digit PhilHealth PEN. Embedded in PhilHealth EPRS text upload files and monthly remittance reports.',
  missingIdLabel: 'Missing PEN No.',

  companyNameLabel: 'Registered Employer Name',
  signatoryLabel: 'Authorized PhilHealth Signatory Name',
  signatoryPicker: true,
  showRdo: false,
  showTradeName: true,

  saveLabel: 'Save PhilHealth Details',
  footerNote: 'PhilHealth PEN changes automatically update all EPRS remittance exports.',
};
</script>
