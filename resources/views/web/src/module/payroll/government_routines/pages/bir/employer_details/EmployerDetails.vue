<template>
  <EmployerDetailsForm :agency="agency" />
</template>

<script setup lang="ts">
import EmployerDetailsForm from '../../employer_details/components/EmployerDetailsForm.vue';
import type { EmployerAgencyConfig } from '../../employer_details/types/types.employer_details';

const agency: EmployerAgencyConfig = {
  accent: 'blue',
  icon: 'mdi-file-document-outline',

  title: 'BIR Tax Employer Details & RDO Setup',
  description:
    'Official BIR Tax Identification Number (TIN), Branch Code, Revenue District Office (RDO), and Authorized Signatory credentials used for BIR Forms 1601-C, 2316, 1604-C, and Alphalists.',
  complianceBadge: 'NIRC Tax Compliant',
  breadcrumbs: [
    { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
    { label: 'Government Routines', link: '#' },
    { label: 'BIR', link: '/payroll/bir' },
    { label: 'Employer Details', active: true },
  ],
  loadingMessage: 'Loading BIR Tax & Employer Details...',

  cardTitle: 'BIR Tax Identification & RDO Credentials',
  cardSubtitle: 'Maintain the official 9-digit TIN + 4-digit Branch Code and RDO Office.',
  cardBadge: 'BIR Portal Header',

  idField: 'idbir',
  idLabel: 'BIR Tax Identification Number (TIN)',
  idPlaceholder: '000-000-000-0000',
  idHint:
    'Format: 9-digit TIN + 4-digit Branch Code (e.g. 008-123-456-0000). Embedded in all BIR withholding tax forms and tax certificates.',
  missingIdLabel: 'Missing TIN',

  companyNameLabel: 'Registered Corporate Name',
  signatoryLabel: 'Authorized Tax Signatory Name',
  signatoryPicker: true,
  showRdo: true,
  showTradeName: true,

  saveLabel: 'Save BIR Details',
  footerNote: 'BIR TIN and RDO changes automatically update BIR 1601-C, BIR 2316, and Alphalists.',
};
</script>
