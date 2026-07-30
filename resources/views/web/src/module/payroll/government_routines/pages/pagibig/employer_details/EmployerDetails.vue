<template>
  <EmployerDetailsForm :agency="agency" />
</template>

<script setup lang="ts">
import EmployerDetailsForm from '../../employer_details/components/EmployerDetailsForm.vue';
import type { EmployerAgencyConfig } from '../../employer_details/types/types.employer_details';

const agency: EmployerAgencyConfig = {
  accent: 'amber',
  icon: 'mdi-home-city-outline',

  title: 'Pag-IBIG Employer Details',
  description:
    'Official Pag-IBIG Employer MID Number and statutory credentials used for Pag-IBIG MCRF monthly contribution returns and STLRF short-term loan remittance files.',
  complianceBadge: 'HDMF MCRF Compliant',
  breadcrumbs: [
    { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
    { label: 'Government Routines', link: '#' },
    { label: 'Pag-IBIG', link: '/payroll/pag-ibig' },
    { label: 'Employer Details', active: true },
  ],
  loadingMessage: 'Loading Pag-IBIG Employer Details...',

  cardTitle: 'Pag-IBIG MID Employer Credentials',
  cardSubtitle: 'Maintain the official 12-digit Pag-IBIG Employer MID used for MCRF & STLRF file uploads.',
  cardBadge: 'HDMF Portal Header',

  idField: 'idibig',
  idLabel: 'Pag-IBIG Employer MID Number',
  idPlaceholder: '0000-0000-0000',
  idHint:
    '12-digit Pag-IBIG Employer MID. Embedded in Pag-IBIG MCRF contribution files and STLRF loan remittance files.',
  missingIdLabel: 'Missing MID No.',

  companyNameLabel: 'Registered Employer Name',
  signatoryLabel: 'Authorized Pag-IBIG Signatory Name',
  signatoryPicker: true,
  showRdo: false,
  showTradeName: true,

  saveLabel: 'Save Pag-IBIG Details',
  footerNote: 'Pag-IBIG MID changes automatically update all MCRF and STLRF remittance exports.',
};
</script>
