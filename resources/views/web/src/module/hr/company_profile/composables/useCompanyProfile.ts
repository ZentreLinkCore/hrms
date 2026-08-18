import { computed, onMounted, onUnmounted, ref } from 'vue';
import { useCompanyProfileApi } from '../api/company_profile.api';
import type {
    CompanyAttachmentItem,
    CompanyProfileFilters,
    CompanyProfileItem,
    CompanySummaryStat,
} from '../types/types.company_profile';

declare const Swal: any;

type TabKey = 'contact_gov' | 'address' | 'mission_vision' | 'emp_handbook';

export function useCompanyProfile() {
    const api = useCompanyProfileApi();

    const data = ref<CompanyProfileItem>({});
    const edit = ref<CompanyProfileItem>({});
    const originalData = ref<CompanyProfileItem>({});
    const add = ref<{ doctype: string }>({ doctype: '' });
    const errors = ref<Record<string, string>>({});
    const attachment = ref<Record<string, CompanyAttachmentItem>>({});
    const filterOptions = ref<CompanyProfileFilters>({ industry: [] });

    const isLoading = ref<boolean>(false);
    const isUploading = ref<boolean>(false);
    const isSavedAttachement = ref<boolean>(false);
    const canEdit = ref<boolean>(false);
    const isEditingProfile = ref<boolean>(false);

    const currentTab = ref<TabKey>('contact_gov');
    const handbookSubTab = ref<string>('documents');
    const activeRow = ref<number | null>(null);
    const attachmentError = ref<string>('');

    const fileInput = ref<HTMLInputElement | null>(null);
    const selectedFile = ref<File | null>(null);
    const editingAttachmentId = ref<number | string | null>(null);

    let saveTimer: ReturnType<typeof setTimeout> | undefined;
    let objectUrl: string | null = null;

    const inputClass =
        'w-full h-9.5 px-3 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs';

    const showAlert = (icon: string, title: string, text: string): void => {
        Swal.fire({
            icon,
            title,
            text,
            width: '250px',
            timer: 3000,
            didOpen: () =>
                Object.assign(Swal.getPopup().style, {
                    position: 'fixed',
                    top: '175px',
                    borderRadius: '8px',
                    fontSize: '12px',
                    zIndex: '9999',
                }),
        });
    };

    async function fetchCompany(params: Record<string, any> = {}): Promise<void> {
        isLoading.value = true;
        try {
            const res = await api.getCompanyProfile(params);
            data.value = res.company ?? {};
            attachment.value = res.attachment ?? {};
            filterOptions.value = res.filter ?? { industry: [] };
            edit.value = { ...data.value };
            originalData.value = { ...data.value };
        } catch (err) {
            console.error('Error fetching company profile:', err);
        } finally {
            isLoading.value = false;
        }
    }

    // ─── Statutory number formatting ──────────────────────────────────────────

    const formatTIN = (tin?: string): string =>
        tin ? tin.replace(/(\d{3})(\d{3})(\d{3})(\d{3})/, '$1-$2-$3-$4') : '';

    const formatSSS = (sss?: string): string =>
        sss ? sss.replace(/(\d{2})(\d{7})(\d{1})/, '$1-$2-$3') : '';

    const formatPhilhealth = (philhealth?: string): string =>
        philhealth ? philhealth.replace(/(\d{2})(\d{9})(\d{1})/, '$1-$2-$3') : '';

    const formatPagIbig = (pagibig?: string): string =>
        pagibig ? pagibig.replace(/(\d{4})(\d{4})(\d{4})/, '$1-$2-$3') : '';

    /** Digits-only mask helper shared by every statutory number input. */
    const maskInput = (
        event: Event,
        field: string,
        maxDigits: number,
        pattern: RegExp,
    ): void => {
        const input = (event.target as HTMLInputElement).value.replace(/\D/g, '');
        if (input.length > maxDigits) return;

        edit.value[field] = input.replace(pattern, (...groups: string[]) =>
            groups.slice(1, -2).filter(Boolean).join('-'),
        );
    };

    const formatInputTIN = (event: Event): void =>
        maskInput(event, 'idbir', 12, /(\d{3})(\d{0,3})(\d{0,3})(\d{0,3})/);

    const formatInputSSS = (event: Event): void =>
        maskInput(event, 'idsss', 10, /(\d{2})(\d{0,7})(\d{0,1})/);

    const formatInputPhilhealth = (event: Event): void =>
        maskInput(event, 'idhealth', 10, /(\d{2})(\d{0,9})(\d{0,1})/);

    const formatInputPagIbig = (event: Event): void =>
        maskInput(event, 'idibig', 10, /(\d{4})(\d{0,4})(\d{0,4})/);

    const formatPhoneNumber = (): void => {
        let number = String(edit.value.cnumber ?? '').trim();

        if (number.startsWith('+639')) {
            number = '09' + number.slice(4);
        }

        number = number.replace(/\D/g, '').slice(0, 11);

        edit.value.cnumber =
            number.length === 11
                ? `${number.slice(0, 4)}-${number.slice(4, 7)}-${number.slice(7)}`
                : number;
    };

    // ─── Validation ───────────────────────────────────────────────────────────

    /** Statutory IDs default to "N/A" when blank; otherwise they are length-capped. */
    const STATUTORY_RULES: Array<{ field: string; maxDigits: number; label: string }> = [
        { field: 'idbir', maxDigits: 12, label: 'TIN Number' },
        { field: 'idsss', maxDigits: 10, label: 'SSS Number' },
        { field: 'idhealth', maxDigits: 12, label: 'Philhealth Number' },
        { field: 'idibig', maxDigits: 12, label: 'Pag-IBIG Number' },
    ];

    const REQUIRED_FIELDS: Array<{ field: string; message: string }> = [
        { field: 'companyname', message: 'Company name is required.' },
        { field: 'idind', message: 'Industry is required.' },
        { field: 'unittype', message: 'Unit Type is required.' },
        { field: 'idsize', message: 'Company Size is required.' },
    ];

    const validate = (): boolean => {
        errors.value = {};

        for (const { field, message } of REQUIRED_FIELDS) {
            if (!edit.value[field] || String(edit.value[field]).trim() === '') {
                errors.value[field] = message;
            }
        }

        for (const { field, maxDigits, label } of STATUTORY_RULES) {
            const value = String(edit.value[field] ?? '').trim();
            if (value === '') {
                edit.value[field] = 'N/A';
            } else if (value.replace(/-/g, '').length > maxDigits) {
                errors.value[field] = `${label} cannot exceed ${maxDigits} digits.`;
            }
        }

        const cnumber = String(edit.value.cnumber ?? '').trim();
        if (cnumber === '') {
            edit.value.cnumber = 'N/A';
        } else if (!/^[\d-]+$/.test(cnumber) || cnumber.length > 13) {
            errors.value.cnumber =
                'Phone number must only contain numbers and hyphens, and cannot exceed 11 characters.';
        }

        const email = String(edit.value.email ?? '').trim();
        if (email === '') {
            edit.value.email = 'N/A';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            errors.value.email = 'Please enter a valid email address.';
        }

        const website = String(edit.value.website ?? '').trim();
        if (website === '') {
            edit.value.website = 'N/A';
        } else if (!/^(https?:\/\/)?(www\.)?[a-zA-Z0-9-]+\.[a-zA-Z]{2,}([\/\w .-]*)*\/?$/.test(website)) {
            errors.value.website = 'Please enter a valid website URL.';
        }

        return Object.keys(errors.value).length === 0;
    };

    // ─── Profile image ────────────────────────────────────────────────────────

    const profileImage = computed<string>(() => {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }

        if (selectedFile.value) {
            objectUrl = URL.createObjectURL(selectedFile.value);
            return objectUrl;
        }

        if (edit.value.profile) {
            if (edit.value.profile.startsWith('http') || edit.value.profile.startsWith('/')) {
                return edit.value.profile;
            }
            return `/assets/images/profile/${edit.value.profile}`;
        }

        return '/assets/images/profile/default.webp';
    });

    const handleFileChange = (event: Event): void => {
        const file = (event.target as HTMLInputElement).files?.[0];
        if (file) {
            selectedFile.value = file;
            isEditingProfile.value = true;
        }
    };

    const saveProfile = (): void => {
        if (!selectedFile.value) return;

        isUploading.value = true;

        api.uploadProfileImage(selectedFile.value)
            .then(async () => {
                showAlert('success', 'Update Image Successful', 'Company profile image updated!');
                await fetchCompany();
                isEditingProfile.value = false;
                selectedFile.value = null;
            })
            .catch((error: any) => {
                showAlert('error', 'Upload Failed', error?.response?.data?.message ?? 'An unexpected error occurred.');
            })
            .finally(() => {
                clearTimeout(saveTimer);
                saveTimer = setTimeout(() => {
                    isUploading.value = false;
                }, 800);
            });
    };

    // ─── Profile edit ─────────────────────────────────────────────────────────

    const changeTab = (tab: TabKey): void => {
        currentTab.value = tab;
        errors.value = {};
    };

    function toggleEdit(): void {
        if (!canEdit.value) {
            edit.value = { ...data.value };
        }
        canEdit.value = !canEdit.value;
    }

    function cancelEdit(): void {
        edit.value = { ...originalData.value };
        canEdit.value = false;
    }

    async function saveData(): Promise<void> {
        try {
            const res = await api.updateCompanyProfile(edit.value);
            if (res.success) {
                // Use the enriched server response (includes indname, unittype_desc, size)
                // so hero chips and sidebar display labels are immediately correct.
                const updated = res.company ?? edit.value;
                data.value = { ...updated };
                originalData.value = { ...updated };
                edit.value = { ...updated };
                canEdit.value = false;
                showAlert('success', 'Success', res.message);
            } else {
                showAlert('error', 'Error', res.message);
            }
        } catch (error: any) {
            showAlert('error', 'Error', error?.response?.data?.message ?? 'Update failed.');
        }
    }

    const handleSubmit = (): void => {
        if (validate()) {
            saveData();
        }
    };

    // ─── Employee handbook attachments ────────────────────────────────────────

    const getAttachmentPath = (filename: string): string =>
        `/assets/documents/emp_handbook/${filename}`;

    const isEditingAttachment = (id: number | string): boolean => editingAttachmentId.value === id;

    const editAttachment = (item: CompanyAttachmentItem): void => {
        editingAttachmentId.value = item.id;
    };

    const cancelEditAttachment = (): void => {
        editingAttachmentId.value = null;
    };

    const highlightRow = (index: number): void => {
        activeRow.value = index;
    };

    const handleFileUpload = (event: Event): void => {
        fileInput.value = event.target as HTMLInputElement;
    };

    const uploadAttachment = async (item: CompanyAttachmentItem): Promise<void> => {
        const file = fileInput.value?.files?.[0];
        if (!file) {
            showAlert('error', 'Upload Failed', 'Please choose a file first.');
            return;
        }

        try {
            const res = await api.uploadAttachment(file, item.id, item.doctype);
            if (res.success) {
                showAlert('success', 'Attachment Uploaded', `Attachment for ${item.doctype} uploaded!`);
                await fetchCompany();
                editingAttachmentId.value = null;
            } else {
                showAlert('error', 'Upload Failed', res.message ?? 'There was an issue with the upload.');
            }
        } catch (error: any) {
            showAlert(
                'error',
                'Upload Failed',
                error?.response?.data?.message ?? 'An unexpected error occurred.',
            );
        }
    };

    const handleAttachment = async (): Promise<void> => {
        attachmentError.value = '';

        if (!add.value.doctype?.trim()) {
            attachmentError.value = 'Document type is required.';
            showAlert('error', 'Validation Error', attachmentError.value);
            return;
        }

        try {
            const res = await api.addCompanyAttachment(add.value);
            if (res.success) {
                add.value = { doctype: '' };
                attachmentError.value = '';
                handbookSubTab.value = 'documents';
                await fetchCompany();
                showAlert('success', 'Success!', res.message);
            } else {
                showAlert('error', 'Error!', res.message);
            }
        } catch (error: any) {
            showAlert(
                'error',
                error?.response?.status === 422
                    ? 'Validation Error'
                    : error?.response
                      ? 'Server Error'
                      : 'Network Error',
                error?.response?.data?.message ??
                    'An error occurred while adding the attachment. Please try again.',
            );
        }
    };

    const cancelCreateStatement = (): void => {
        add.value = { doctype: '' };
        attachmentError.value = '';
        handbookSubTab.value = 'documents';
    };

    const deleteAttachment = async (item: CompanyAttachmentItem): Promise<void> => {
        const confirmDelete = await Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete the attachment for company employee's handbook?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
        });

        if (!confirmDelete.isConfirmed) return;

        try {
            const res = await api.deleteAttachment(item.id, item.doctype);
            if (res.success) {
                await fetchCompany();
                showAlert('success', 'Deleted!', res.message);
            } else {
                showAlert('error', 'Error!', res.message);
            }
        } catch (error: any) {
            console.error('Error deleting attachment:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the attachment.');
        }
    };

    const summaryStats = computed<CompanySummaryStat[]>(() => [
        { label: 'Industry', value: data.value.indname || '—', icon: 'mdi-factory', color: 'teal' },
        { label: 'Company Type', value: data.value.unittype_desc || '—', icon: 'mdi-domain', color: 'emerald' },
        { label: 'Company Size', value: data.value.size || '—', icon: 'mdi-account-group', color: 'purple' },
        { label: 'Location', value: data.value.addr_city || '—', icon: 'mdi-map-marker', color: 'orange' },
    ]);

    onMounted(() => {
        fetchCompany();
    });

    onUnmounted(() => {
        clearTimeout(saveTimer);
        if (objectUrl) URL.revokeObjectURL(objectUrl);
    });

    return {
        data,
        edit,
        add,
        errors,
        attachment,
        filterOptions,
        isLoading,
        isUploading,
        isSavedAttachement,
        canEdit,
        isEditingProfile,
        currentTab,
        activeRow,
        handbookSubTab,
        attachmentError,
        profileImage,
        inputClass,
        summaryStats,
        getAttachmentPath,
        isEditingAttachment,
        editAttachment,
        cancelEditAttachment,
        handleFileUpload,
        uploadAttachment,
        highlightRow,
        formatTIN,
        formatInputTIN,
        formatSSS,
        formatInputSSS,
        formatPhilhealth,
        formatInputPhilhealth,
        formatPagIbig,
        formatInputPagIbig,
        formatPhoneNumber,
        handleFileChange,
        saveProfile,
        changeTab,
        toggleEdit,
        cancelEdit,
        handleSubmit,
        handleAttachment,
        cancelCreateStatement,
        deleteAttachment,
    };
}
