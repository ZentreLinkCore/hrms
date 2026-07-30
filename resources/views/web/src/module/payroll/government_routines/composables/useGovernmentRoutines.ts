import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import type { AgencySummaryStats, AgencyType, RoutineCategory, RoutineServiceCard } from '../types/types.government_routines';
import { debounce } from '@/src/utils/debounce';

export function useGovernmentRoutines() {
  const route = useRoute();

  const isLoading = ref<boolean>(false);
  const searchQuery = ref<string>('');
  const activeCategory = ref<RoutineCategory>('all');
  const selectedAgency = ref<AgencyType>('all');

  const services: RoutineServiceCard[] = [
    {
      id: 'monthly_contribution',
      title: 'Monthly Statutory Remittances',
      agency: 'all',
      category: 'remittance',
      agencyName: 'Multi-Agency',
      agencyBadgeClass: 'bg-cyan-100 dark:bg-cyan-950/80 text-cyan-700 dark:text-cyan-300 border-cyan-200 dark:border-cyan-800',
      icon: 'mdi-file-document-multiple-outline',
      accentColor: 'cyan',
      description: 'Unified monthly statutory remittance report for SSS (R-5/R-3), PhilHealth (RF-1/EPRiS), Pag-IBIG (MCRF), and BIR (Monthly ITW).',
      complianceTag: 'SSS, PHIC, HDMF & BIR',
      highlights: [
        'SSS R-5 Payment Vouchers & R-3 Electronic Upload',
        'PhilHealth RF-1 & EPRiS Roster Export',
        'Pag-IBIG MCRF Statutory Remittance Roster',
        'BIR Monthly Income Tax Withheld Summary',
      ],
      route: '/payroll/government-routines/monthly-contribution',
    },
    {
      id: 'sss_table',
      title: 'SSS Contribution Table',
      agency: 'sss',
      category: 'tables',
      agencyName: 'SSS',
      agencyBadgeClass: 'bg-blue-100 dark:bg-blue-950/80 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800',
      icon: 'mdi-shield-account-outline',
      accentColor: 'blue',
      description: 'Official SSS Monthly Salary Credit (MSC) bracket schedule, employer/employee share ratios, WISP contributions, and EC rates under RA 11199.',
      complianceTag: 'RA 11199 Compliant',
      highlights: [
        'Mandatory Salary Credit (MSC) Brackets (₱4,000 - ₱30,000)',
        'Mandatory WISP Escalation Share Matrix',
        'Employer (ER), Employee (EE), and EC Breakdown',
      ],
      route: '/payroll/sss/table',
    },
    {
      id: 'philhealth_table',
      title: 'PhilHealth Contribution Table',
      agency: 'philhealth',
      category: 'tables',
      agencyName: 'PhilHealth',
      agencyBadgeClass: 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
      icon: 'mdi-hospital-building',
      accentColor: 'emerald',
      description: 'Universal Health Care (RA 11223) statutory premium rate table, income floor/ceiling brackets, and equal employer-employee split.',
      complianceTag: 'RA 11223 5.0% Rate',
      highlights: [
        '5.0% Universal Health Care Premium Rate',
        '₱10,000 Income Floor & ₱100,000 Income Ceiling',
        '50/50 Equal Employer and Employee Sharing Ratio',
      ],
      route: '/payroll/phil-health/table',
    },
    {
      id: 'pagibig_table',
      title: 'Pag-IBIG Contribution Table',
      agency: 'pagibig',
      category: 'tables',
      agencyName: 'Pag-IBIG',
      agencyBadgeClass: 'bg-amber-100 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800',
      icon: 'mdi-home-city-outline',
      accentColor: 'amber',
      description: 'HDMF statutory contribution ceiling rules, 2.0% employer and employee share caps, and voluntary MP2 savings configuration.',
      complianceTag: 'HDMF Circular 460',
      highlights: [
        'Mandatory 2.0% Employee & Employer Contribution Rates',
        'Statutory ₱10,000 Maximum Salary Cap (₱200/mo ER & EE)',
        'Voluntary MP2 Top-Up Contribution Integration',
      ],
      route: '/payroll/pag-ibig/table',
    },
    {
      id: 'loan_remittance',
      title: 'Statutory Loan Remittances',
      agency: 'all',
      applicableAgencies: ['sss', 'pagibig'],
      category: 'loans',
      agencyName: 'SSS & Pag-IBIG',
      agencyBadgeClass: 'bg-purple-100 dark:bg-purple-950/80 text-purple-700 dark:text-purple-300 border-purple-200 dark:border-purple-800',
      icon: 'mdi-credit-card-refund-outline',
      accentColor: 'purple',
      description: 'Consolidated statutory loan deduction reports for SSS Salary/Calamity loans and Pag-IBIG Multi-Purpose/Housing loan remittances.',
      complianceTag: 'SSS ML2 & Pag-IBIG STLRF',
      highlights: [
        'SSS Salary, Calamity & Emergency Loan Deductions',
        'Pag-IBIG Multi-Purpose (MPL) & Housing Loans',
        'Monthly Payroll Amortization Reconciliation Roster',
      ],
      route: '/payroll/government-routines/loan-remittance',
    },
    {
      id: 'bir_2316',
      title: 'BIR Form 2316 (Annual Tax Certificate)',
      agency: 'bir',
      category: 'tax',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-certificate-outline',
      accentColor: 'rose',
      description: 'Certificate of Compensation Payment / Tax Withheld for employees under substituted filing or year-end annualization.',
      complianceTag: 'BIR Form 2316 Compliance',
      highlights: [
        'Annual Certificate of Compensation Payment',
        'Substituted Filing Eligibility Roster & Signatures',
        'Batch PDF Generation & Digital Signatory Export',
      ],
      route: '/payroll/bir/bir-form-2316',
    },
    {
      id: 'bir_1601c',
      title: 'BIR Form 1601-C',
      agency: 'bir',
      category: 'tax',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-receipt-text-outline',
      accentColor: 'rose',
      description: 'Monthly Remittance Return of Income Taxes Withheld on Compensation for eFPS/eBIRForms electronic tax filing.',
      complianceTag: 'Monthly Tax Return',
      highlights: [
        'Monthly Gross Compensation & Taxable Income Base',
        'Non-Taxable 13th Month & Statutory Exemptions',
        'eFPS & eBIRForms Electronic Data Roster',
      ],
      route: '/payroll/bir/bir-1601C',
    },
    {
      id: 'bir_1604c',
      title: 'BIR Form 1604-C',
      agency: 'bir',
      category: 'tax',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-file-chart-outline',
      accentColor: 'rose',
      description: 'Annual Information Return of Income Taxes Withheld on Compensation submitted to the BIR at year-end.',
      complianceTag: 'Annual Tax Return',
      highlights: [
        'Annual Summary of Compensation & Taxes Withheld',
        'Year-End Annualization Audit Breakdown',
        'Attachments for Alphalist Schedules 1 & 2',
      ],
      route: '/payroll/bir/bir-1604C',
    },
    {
      id: 'bir_alphalist_1',
      title: 'BIR Alphalist - Schedule 1',
      agency: 'bir',
      category: 'tax',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-account-group-outline',
      accentColor: 'rose',
      description: 'Annual Alphalist of Regular Employees receiving compensation subject to withholding tax.',
      complianceTag: 'BIR DAT File Export',
      highlights: [
        'Regular Employees Taxable Compensation Roster',
        'Tax Withheld vs Tax Due Annualization Balances',
        'BIR Standard DAT File Generator & Validation',
      ],
      route: '/payroll/bir/schedule-1-alphalist-of-employees',
    },
    {
      id: 'bir_alphalist_2',
      title: 'BIR Alphalist - Schedule 2',
      agency: 'bir',
      category: 'tax',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-account-star-outline',
      accentColor: 'rose',
      description: 'Annual Alphalist of Minimum Wage Earners (MWE) exempt from withholding tax under statutory regulations.',
      complianceTag: 'MWE Statutory Exemption',
      highlights: [
        'Minimum Wage Earners Exemption Verification',
        'Hazard Pay, Holiday Pay & Night Shift Differential Roster',
        'BIR Audit Trail & Statutory Exemption Proof',
      ],
      route: '/payroll/bir/schedule-2-alphalist-of-minimum-wage-earners',
    },
    {
      id: 'bir_monthly_itw',
      title: 'BIR Monthly ITW Summary',
      agency: 'bir',
      category: 'tax',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-calculator-variant-outline',
      accentColor: 'rose',
      description: 'Monthly Income Tax Withheld Audit summary mapping individual payroll run tax deductions to monthly BIR returns.',
      complianceTag: 'Monthly Tax Audit',
      highlights: [
        'Per-Period Income Tax Withholding Roster',
        'TRAIN Revised Tax Bracket Multipliers',
        'Payroll Run Tax Deduction Reconciliation',
      ],
      route: '/payroll/bir/monthly-ITW',
    },
    {
      id: 'bir_periodic_tax_table',
      title: 'BIR Periodic Tax Table',
      agency: 'bir',
      category: 'tables',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-table-clock',
      accentColor: 'rose',
      description: 'TRAIN Law periodic withholding tax tables for Daily, Weekly, Semi-Monthly, and Monthly payroll frequencies.',
      complianceTag: 'TRAIN Revised Rates',
      highlights: [
        'Daily, Weekly, Semi-Monthly & Monthly Tax Brackets',
        'Base Tax & Percentage Escalation Multipliers',
        'Overtime & Variable Compensation Tax Calculator',
      ],
      route: '/payroll/bir/periodic-tax-table',
    },
    {
      id: 'bir_annual_tax_table',
      title: 'BIR Annual Tax Table',
      agency: 'bir',
      category: 'tables',
      agencyName: 'BIR',
      agencyBadgeClass: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
      icon: 'mdi-calendar-range-outline',
      accentColor: 'rose',
      description: 'Annualized income tax rate table used for December tax adjustments, year-end refunds, and BIR 2316 processing.',
      complianceTag: 'Year-End Tax Table',
      highlights: [
        'Year-End Cumulative Taxable Income Brackets',
        '₱250,000 Annual Exemption Floor',
        'Tax Over-Withheld Refund & Under-Withheld Payables Matrix',
      ],
      route: '/payroll/bir/annual-tax-table',
    },
  ];

  const debouncedSearch = debounce((_val: string) => {
    // Search is reactive via searchQuery ref
  }, 300);

  watch(searchQuery, (newVal) => {
    debouncedSearch(newVal);
  });

  const filteredServices = computed<RoutineServiceCard[]>(() => {
    const query = searchQuery.value.trim().toLowerCase();
    const cat = activeCategory.value;
    const agency = selectedAgency.value;

    return services.filter((item) => {
      // Category filter
      if (cat !== 'all' && item.category !== cat) {
        return false;
      }

      // Agency filter
      if (agency !== 'all') {
        if (item.applicableAgencies) {
          if (!item.applicableAgencies.includes(agency)) {
            return false;
          }
        } else if (item.agency !== agency && item.agency !== 'all') {
          return false;
        }
      }

      // Search query filter
      if (query) {
        const titleMatch = item.title.toLowerCase().includes(query);
        const descMatch = item.description.toLowerCase().includes(query);
        const tagMatch = item.complianceTag.toLowerCase().includes(query);
        const highlightMatch = item.highlights.some((h) => h.toLowerCase().includes(query));
        return titleMatch || descMatch || tagMatch || highlightMatch;
      }

      return true;
    });
  });

  const stats = computed<AgencySummaryStats>(() => {
    return {
      totalAgencies: 4,
      totalServices: services.length,
    };
  });

  function applyRouteQuery(): void {
    const qAgency = route.query.agency as string;
    const qCategory = route.query.category as string;
    const qTab = route.query.tab as string;

    if (qAgency) {
      const mapped = qAgency.toLowerCase();
      if (['sss', 'philhealth', 'pagibig', 'bir'].includes(mapped)) {
        selectedAgency.value = mapped as AgencyType;
      }
    }

    if (qCategory) {
      const mapped = qCategory.toLowerCase();
      if (['remittance', 'tables', 'loans', 'tax'].includes(mapped)) {
        activeCategory.value = mapped as RoutineCategory;
      }
    } else if (qTab) {
      const mapped = qTab.toLowerCase();
      if (['remittance', 'tables', 'loans', 'tax'].includes(mapped)) {
        activeCategory.value = mapped as RoutineCategory;
      }
    }
  }

  onMounted(() => {
    applyRouteQuery();
  });

  onUnmounted(() => {
    debouncedSearch.cancel();
  });

  return {
    isLoading,
    searchQuery,
    activeCategory,
    selectedAgency,
    services,
    filteredServices,
    stats,
  };
}
