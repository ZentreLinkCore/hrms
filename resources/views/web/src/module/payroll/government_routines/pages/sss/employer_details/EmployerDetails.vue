<template>
  <EmployerDetailsForm :agency="agency" />
</template>

<script setup lang="ts">
import EmployerDetailsForm from '../../employer_details/components/EmployerDetailsForm.vue';
import type { EmployerAgencyConfig } from '../../employer_details/types/types.employer_details';

const agency: EmployerAgencyConfig = {
  accent: 'cyan',
  icon: 'mdi-shield-account',

  title: 'SSS Employer Details',
  description:
    'Official SSS Employer Registration Number and statutory credentials used for SSS R-3 contribution returns, R-5 payment vouchers, WISP reporting, and SSS ML2 Loan Remittances.',
  complianceBadge: 'SSS RA 11199 Compliant',
  breadcrumbs: [
    { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
    { label: 'Government Routines', link: '#' },
    { label: 'SSS', link: '/payroll/sss' },
    { label: 'Employer Details', active: true },
  ],
  loadingMessage: 'Loading SSS Employer Details...',

  cardTitle: 'SSS Employer Profile & Statutory Credentials',
  cardSubtitle: 'Maintain the official 10-digit SSS Employer ID and SSS authorized signatory details.',
  cardBadge: 'Official SSS Portal Header',

  idField: 'idsss',
  idLabel: 'SSS Employer Registration Number',
  idPlaceholder: '00-0000000-0',
  idHint:
    '10-digit SSS Employer Registration ID. This ID is embedded directly in generated SSS R-3 electronic contribution files and SSS ML2 loan remittance files.',
  missingIdLabel: 'Missing SSS No.',

  companyNameLabel: 'Registered Employer Name',
  signatoryLabel: 'Authorized SSS Signatory Name',
  signatoryPicker: true,
  showRdo: false,
  showTradeName: true,

  saveLabel: 'Save SSS Details',
  footerNote: 'SSS Employer ID changes automatically update all SSS R-3 contribution and ML2 loan remittance exports.',
};
</script>
