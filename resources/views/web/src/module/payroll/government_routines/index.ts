export { default as government_routinesRoutes } from './route/government_routines.routes';

// Government Routines Portal Landing Hub
export { useGovernmentRoutines } from './composables/useGovernmentRoutines';
export { useGovernmentRoutinesApi } from './api/government_routines.api';
export type {
  AgencyType,
  RoutineCategory,
  RoutineServiceCard,
  AgencySummaryStats,
} from './types/types.government_routines';

// BIR Form 2316 — Certificate of Compensation Payment / Tax Withheld
export { useBirForm2316 } from './pages/bir/bir_form_2316/composables/useBirForm2316';
export { useBirForm2316Api } from './pages/bir/bir_form_2316/api/bir_form_2316.api';
export type {
  Bir2316Employee,
  Bir2316RosterResponse,
  Bir2316Certificate,
  EmployerHeader,
  EmployeeHeader,
  ThirteenthMonthLine,
  PreviousEmployerBlock,
} from './pages/bir/bir_form_2316/types/types.bir_form_2316';

// BIR Periodic Tax Table & Statutory Bracket Reference
export { useBirPeriodicTaxTable } from './pages/bir/periodic_tax_table/composables/useBirPeriodicTaxTable';
export { useBirPeriodicTaxTableApi } from './pages/bir/periodic_tax_table/api/bir_periodic_tax_table.api';
export type {
  PayrollFrequency,
  BirPeriodicTaxBracket,
  TaxLookupPayload,
  TaxLookupResult,
  BirPeriodicTaxFilter,
  BirPeriodicTaxSummaryStats,
  BirPeriodicTaxFormData,
} from './pages/bir/periodic_tax_table/types/bir_periodic_tax_table.types';

// BIR Annual Tax Table & Tax Annualization Reference
export { useBirAnnualTaxTable } from './pages/bir/annual_tax_table/composables/useBirAnnualTaxTable';
export { useBirAnnualTaxTableApi } from './pages/bir/annual_tax_table/api/bir_annual_tax_table.api';
export type {
  BirAnnualTaxBracket,
  AnnualTaxLookupPayload,
  AnnualTaxLookupResult,
  BirAnnualTaxSummaryStats,
  BirAnnualTaxFormData,
} from './pages/bir/annual_tax_table/types/bir_annual_tax_table.types';

// SSS Contribution Table & Schedule Reference
export { useSssContributionTable } from './pages/sss/table/composables/useSssContributionTable';
export { useSssContributionTableApi } from './pages/sss/table/api/sss_contribution_table.api';
export type {
  SssContributionBracket,
  SssContributionTableFilter,
  SssContributionSummaryStats,
  SssBracketLookupResult,
  SssBracketFormData,
} from './pages/sss/table/types/types.sss_contribution_table';

// PhilHealth Contribution Table & Statutory Reference
export { usePhilhealthContributionTable } from './pages/philhealth/table/composables/usePhilhealthContributionTable';
export { usePhilhealthContributionTableApi } from './pages/philhealth/table/api/philhealth_table.api';
export type {
  PhilhealthContributionSchedule,
  PhilhealthTableFilter,
  PhilhealthSummaryStats,
  PhilhealthCalculationResult,
  PhilhealthCalculationInput,
} from './pages/philhealth/table/types/types.philhealth_contribution';

// Monthly Contribution Compliance Report (SSS, PhilHealth, Pag-IBIG)
export { useMonthlyContribution } from './composables/useMonthlyContribution';
export { useMonthlyContributionApi } from './api/monthly_contribution.api';
export type {
  GovernmentAgencyType,
  PeriodFilterMode,
  MonthlyContributionEmployee,
  MonthlyContributionSummaryStats,
  MonthlyContributionResponse,
  MonthlyContributionParams,
} from './types/types.monthly_contribution';

// Loan Remittance Consolidation Report (Statutory & Company Loans)
export { useLoanRemittance } from './composables/useLoanRemittance';
export { useLoanRemittanceApi } from './api/loan_remittance.api';
export type {
  LoanCategory,
  PeriodMode,
  LoanRemittanceItem,
  LoanRemittanceSummary,
  LoanRemittanceParams,
  LoanRemittanceResponse,
} from './types/types.loan_remittance';
