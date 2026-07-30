export interface EmployerAddress {
  bldg: string;
  street: string;
  brgy: string;
  city: string;
  prov: string;
  zip: string;
  full_address?: string;
}

export interface EmployerCompany {
  id: number;
  companyname: string;
  trade_name: string;
  employername: string; // Authorized Signatory Name
  signatory_position: string; // Authorized Signatory Title
  signatory_pos_id: number | null; // positions.id of the signatory
  rdo: string; // BIR Revenue District Office code
  unittype: number | null; // 1=Public, 2=Private, 3=Non-Profit
  profile: string; // Logo filename
  logo_url: string | null;
  cnumber: string;
  fnumber: string;
  email: string;
  website: string;
  idbir: string; // BIR TIN
  idsss: string; // SSS Employer Registration No.
  idhealth: string; // PhilHealth PEN
  idibig: string; // Pag-IBIG MID
  address: EmployerAddress;
  idind: number | null;
  idsize: number | null;
  mission: string;
  vision: string;
  status: number; // 1=Active, 0=Inactive
}

/** Officer/head-level employee eligible to sign statutory returns. */
export interface EmployerEmployeeLookup {
  id: number;
  empid: string;
  name: string;
  pos_id: number | null;
  position: string;
}

export interface EmployerLookups {
  employees: EmployerEmployeeLookup[];
}

export interface EmployerDetailsResponse {
  company: EmployerCompany | null;
  lookups: EmployerLookups;
}

export type UpdateEmployerPayload = Partial<EmployerCompany>;

/** Option shape consumed by the shared <CSelect> signatory picker. */
export interface SignatoryOption {
  value: string;
  label: string;
  id: number | null;
  pos_id: number | null;
  position: string;
}

/**
 * Accent palette key. Must stay a fixed union — the shared form maps each key to
 * literal Tailwind class strings so the JIT compiler can see them.
 */
export type EmployerAccent = 'blue' | 'cyan' | 'emerald' | 'amber';

export interface EmployerBreadcrumb {
  label: string;
  link?: string;
  active?: boolean;
}

/** Per-agency presentation config for the shared EmployerDetailsForm. */
export interface EmployerAgencyConfig {
  accent: EmployerAccent;
  icon: string;

  // Header banner
  title: string;
  description: string;
  complianceBadge: string;
  breadcrumbs: EmployerBreadcrumb[];
  loadingMessage: string;

  // Form card header
  cardTitle: string;
  cardSubtitle: string;
  cardBadge: string;

  // Statutory registration number
  /** Statutory ID column on the company record, e.g. 'idsss'. */
  idField: 'idbir' | 'idsss' | 'idhealth' | 'idibig';
  idLabel: string;
  idPlaceholder: string;
  idHint: string;
  missingIdLabel: string;

  // Optional fields
  companyNameLabel: string;
  signatoryLabel: string;
  /** Render the searchable employee picker instead of a free-text signatory. */
  signatoryPicker: boolean;
  /** Render the BIR Revenue District Office field. */
  showRdo: boolean;
  /** Render the Trade Name / DBA field. */
  showTradeName: boolean;

  // Save bar
  saveLabel: string;
  footerNote: string;
}
