export { default as government_routinesRoutes } from './route/government_routines.routes';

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
