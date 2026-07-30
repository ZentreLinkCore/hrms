export type AgencyType = 'sss' | 'philhealth' | 'pagibig' | 'bir' | 'all';
export type RoutineCategory = 'all' | 'remittance' | 'tables' | 'loans' | 'tax';

export interface RoutineServiceCard {
  id: string;
  title: string;
  agency: AgencyType;
  category: RoutineCategory;
  agencyName: string;
  agencyBadgeClass: string;
  icon: string;
  accentColor: string;
  description: string;
  complianceTag: string;
  highlights: string[];
  route: string;
  query?: Record<string, string>;
  isNew?: boolean;
  applicableAgencies?: AgencyType[];
}

export interface AgencySummaryStats {
  totalAgencies: number;
  totalServices: number;
}
