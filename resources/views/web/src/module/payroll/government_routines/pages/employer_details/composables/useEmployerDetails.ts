import { computed, onMounted, onUnmounted, reactive, ref } from 'vue';
import { useEmployerDetailsApi } from '../api/employer_details.api';
import type {
  EmployerCompany,
  EmployerLookups,
  SignatoryOption,
  UpdateEmployerPayload,
} from '../types/types.employer_details';

/** Columns the employer-details pages are allowed to write back. */
const EDITABLE_FIELDS = [
  'companyname',
  'trade_name',
  'employername',
  'signatory_position',
  'signatory_pos_id',
  'rdo',
  'idbir',
  'idsss',
  'idhealth',
  'idibig',
] as const;

/**
 * Shared state for the BIR / SSS / PhilHealth / Pag-IBIG employer-details pages.
 * All four read and write the same `company` record, so they share one composable.
 */
export function useEmployerDetails() {
  const api = useEmployerDetailsApi();

  const isLoading = ref<boolean>(false);
  const isSaving = ref<boolean>(false);
  const toastMessage = ref<{ text: string; type: string } | null>(null);

  const company = reactive<EmployerCompany>({
    id: 0,
    companyname: '',
    trade_name: '',
    employername: '',
    signatory_position: '',
    signatory_pos_id: null,
    rdo: '',
    unittype: null,
    profile: '',
    logo_url: null,
    cnumber: '',
    fnumber: '',
    email: '',
    website: '',
    idbir: '',
    idsss: '',
    idhealth: '',
    idibig: '',
    address: { bldg: '', street: '', brgy: '', city: '', prov: '', zip: '', full_address: '' },
    idind: null,
    idsize: null,
    mission: '',
    vision: '',
    status: 1,
  });

  const lookups = reactive<EmployerLookups>({ employees: [] });

  let toastTimer: ReturnType<typeof setTimeout> | undefined;

  function showToast(text: string, type: string = 'success'): void {
    clearTimeout(toastTimer);
    toastMessage.value = { text, type };
    toastTimer = setTimeout(() => {
      toastMessage.value = null;
    }, 3500);
  }

  /**
   * Signatory picker options. The saved `employername` is prepended when it is
   * no longer in the roster (e.g. the signatory has since been separated) so an
   * existing record never silently loses its signatory on save.
   */
  const signatoryOptions = computed<SignatoryOption[]>(() => {
    const options: SignatoryOption[] = lookups.employees.map((employee) => {
      const empId = employee.empid ? ` (${employee.empid})` : '';
      const position = employee.position ? ` - ${employee.position}` : '';

      return {
        value: employee.name,
        label: `${employee.name}${empId}${position}`,
        id: employee.id,
        pos_id: employee.pos_id,
        position: employee.position,
      };
    });

    const saved = company.employername;
    if (saved && !options.some((option) => option.value === saved)) {
      const position = company.signatory_position ? ` - ${company.signatory_position}` : '';
      options.unshift({
        value: saved,
        label: `${saved}${position}`,
        id: null,
        pos_id: company.signatory_pos_id,
        position: company.signatory_position,
      });
    }

    return options;
  });

  /**
   * Auto-fills the signatory's official position from the roster already held in
   * `lookups.employees` — no extra request needed.
   */
  function selectSignatory(selected: SignatoryOption | string | null): void {
    if (!selected) return;

    const option = typeof selected === 'object' ? selected : null;
    const name = option ? option.value : selected;
    const match = lookups.employees.find(
      (employee) => employee.name === name || (option?.id !== null && employee.id === option?.id)
    );

    company.employername = match ? match.name : name;
    company.signatory_pos_id = match?.pos_id ?? option?.pos_id ?? null;
    company.signatory_position = match?.position ?? option?.position ?? '';
  }

  async function fetchDetails(): Promise<void> {
    isLoading.value = true;
    try {
      const res = await api.getDetails();
      if (res.company) Object.assign(company, res.company);
      lookups.employees = res.lookups?.employees ?? [];
    } catch (err) {
      console.error('Failed to load employer details:', err);
      showToast('Failed to load employer details', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  async function saveDetails(): Promise<void> {
    isSaving.value = true;
    try {
      const payload = EDITABLE_FIELDS.reduce<UpdateEmployerPayload>((acc, field) => {
        (acc as Record<string, unknown>)[field] = company[field];
        return acc;
      }, {});

      await api.updateDetails(payload);
      showToast('Employer details saved successfully.', 'success');
    } catch (err) {
      console.error('Failed to save employer details:', err);
      showToast('Failed to save changes', 'error');
    } finally {
      isSaving.value = false;
    }
  }

  onMounted(fetchDetails);
  onUnmounted(() => clearTimeout(toastTimer));

  return {
    isLoading,
    isSaving,
    toastMessage,
    company,
    signatoryOptions,
    selectSignatory,
    saveDetails,
  };
}
