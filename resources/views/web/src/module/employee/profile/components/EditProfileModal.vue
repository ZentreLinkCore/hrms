<template>
    <Modal :show="show" @update:show="close" dialog-class="max-w-3xl w-full">
        <div class="flex flex-col max-h-[90vh]">

            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-800 bg-linear-to-r from-indigo-600 to-violet-600 rounded-t-2xl">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                        <i class="fa fa-user-edit text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white">Edit Profile</h3>
                        <p class="text-xs text-indigo-200">Changes require HR approval</p>
                    </div>
                </div>
                <button @click="close" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors cursor-pointer">
                    <i class="fa fa-times text-sm"></i>
                </button>
            </div>

            <!-- Notice Banner -->
            <div class="mx-6 mt-4 flex items-start gap-2 px-3 py-2.5 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800/50 text-xs text-amber-700 dark:text-amber-400">
                <i class="fa fa-info-circle mt-0.5 shrink-0"></i>
                <p>Your changes will be submitted as a <strong>Change Request</strong> and reviewed by HR before taking effect. Only one pending request is allowed at a time.</p>
            </div>

            <!-- Tabs -->
            <div class="flex gap-1 px-6 mt-4 border-b border-slate-200 dark:border-slate-800">
                <button
                    v-for="tab in tabs"
                    :key="tab.key"
                    @click="activeTab = tab.key"
                    class="flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-t-lg transition-all cursor-pointer border-b-2 -mb-px"
                    :class="activeTab === tab.key
                        ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 bg-indigo-50/50 dark:bg-indigo-900/10'
                        : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'"
                >
                    <i :class="['fa', tab.icon, 'text-[11px]']"></i>
                    {{ tab.label }}
                </button>
            </div>

            <!-- Scrollable Body -->
            <div class="overflow-y-auto flex-1 px-6 py-5">

                <!-- Personal Tab -->
                <div v-show="activeTab === 'personal'" class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="field-label">Nickname</label>
                        <input v-model="form.nickname" type="text" placeholder="e.g. Alex" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Civil Status</label>
                        <CSelect
                            v-model="form.civil_status"
                            :options="civilStatusOptions"
                            placeholder="Select status"
                            :searchable="false"
                        />
                    </div>
                    <div>
                        <label class="field-label">Religion</label>
                        <input v-model="form.religion" type="text" placeholder="e.g. Roman Catholic" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Blood Type</label>
                        <CSelect
                            v-model="form.bloodtype"
                            :options="bloodTypeOptions"
                            placeholder="Select blood type"
                            :searchable="false"
                        />
                    </div>
                    <div>
                        <label class="field-label">Spouse Name</label>
                        <input v-model="form.spouse" type="text" placeholder="Full name of spouse" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Height (cm)</label>
                        <input v-model="form.height" type="number" min="0" step="0.1" placeholder="e.g. 165" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Weight (kg)</label>
                        <input v-model="form.weight" type="number" min="0" step="0.1" placeholder="e.g. 70" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">No. of Dependents</label>
                        <input v-model.number="form.dependents" type="number" min="0" placeholder="e.g. 2" class="field-input" />
                    </div>
                </div>

                <!-- Contact Tab -->
                <div v-show="activeTab === 'contact'" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="field-label">Email Address</label>
                        <input v-model="form.email_add" type="email" placeholder="employee@company.com" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Contact Number</label>
                        <input v-model="form.contact_number" type="tel" placeholder="+63 900 000 0000" class="field-input" />
                    </div>
                    <div class="col-span-2">
                        <label class="field-label">Street / Barangay</label>
                        <input v-model="form.street" type="text" placeholder="House No., Street, Barangay" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">City / Municipality</label>
                        <input v-model="form.city" type="text" placeholder="City or Municipality" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Province</label>
                        <input v-model="form.province" type="text" placeholder="Province" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Zip Code</label>
                        <input v-model="form.code" type="text" placeholder="e.g. 4000" class="field-input" />
                    </div>
                </div>

                <!-- Emergency Tab -->
                <div v-show="activeTab === 'emergency'" class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="field-label">Emergency Contact Name</label>
                        <input v-model="form.emer_cont_name" type="text" placeholder="Full name" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Emergency Contact Number</label>
                        <input v-model="form.emer_cont_num" type="tel" placeholder="+63 900 000 0000" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Relationship</label>
                        <CSelect
                            v-model="form.relationship"
                            :options="relationshipOptions"
                            placeholder="Select relationship"
                            :searchable="false"
                        />
                    </div>
                </div>

                <!-- Government IDs Tab -->
                <div v-show="activeTab === 'ids'" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="field-label">SSS No.</label>
                        <input v-model="form.sss" type="text" placeholder="xx-xxxxxxx-x" class="field-input font-mono" />
                    </div>
                    <div>
                        <label class="field-label">PhilHealth No.</label>
                        <input v-model="form.philhealth" type="text" placeholder="xx-xxxxxxxxx-x" class="field-input font-mono" />
                    </div>
                    <div>
                        <label class="field-label">Pag-IBIG (HDMF) No.</label>
                        <input v-model="form.pag_ibig" type="text" placeholder="xxxx-xxxx-xxxx" class="field-input font-mono" />
                    </div>
                    <div>
                        <label class="field-label">TIN No.</label>
                        <input v-model="form.tin" type="text" placeholder="xxx-xxx-xxx-xxx" class="field-input font-mono" />
                    </div>
                    <div>
                        <label class="field-label">Bank Account No.</label>
                        <input v-model="form.bank_account" type="text" placeholder="Account number" class="field-input font-mono" />
                    </div>
                    <div>
                        <label class="field-label">Driver's License No.</label>
                        <input v-model="form.driver_licence" type="text" placeholder="License number" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">Passport No.</label>
                        <input v-model="form.passport" type="text" placeholder="Passport number" class="field-input" />
                    </div>
                    <div>
                        <label class="field-label">PRC License No.</label>
                        <input v-model="form.prc_licence" type="text" placeholder="PRC number" class="field-input" />
                    </div>
                </div>

            </div>

            <!-- Attachment & Remarks (always visible) -->
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 space-y-3">
                <!-- Changed Fields Preview -->
                <div v-if="changedFields.length > 0" class="flex flex-wrap gap-1.5">
                    <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider self-center">Changed:</span>
                    <span
                        v-for="f in changedFields"
                        :key="f.field"
                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300"
                    >
                        <i class="fa fa-circle-dot text-[8px]"></i>
                        {{ f.label }}
                    </span>
                </div>

                <!-- Supporting Document -->
                <div>
                    <label class="field-label">Supporting Document <span class="text-slate-400 font-normal">(optional)</span></label>
                    <div
                        class="relative flex items-center gap-3 px-4 py-3 rounded-xl border-2 border-dashed border-slate-200 dark:border-slate-700 hover:border-indigo-400 dark:hover:border-indigo-600 transition-colors cursor-pointer bg-white dark:bg-slate-900"
                        @click="$refs.fileInput.click()"
                        @dragover.prevent
                        @drop.prevent="handleFileDrop"
                    >
                        <i class="fa fa-cloud-upload-alt text-slate-400 text-lg"></i>
                        <div class="flex-1 min-w-0">
                            <p v-if="attachedFile" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 truncate">{{ attachedFile.name }}</p>
                            <p v-else class="text-sm text-slate-400">Click to attach a file or drag and drop</p>
                            <p class="text-[10px] text-slate-400">PDF, JPG, PNG, DOCX — max 5MB</p>
                        </div>
                        <button v-if="attachedFile" @click.stop="attachedFile = null" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer">
                            <i class="fa fa-times"></i>
                        </button>
                        <input ref="fileInput" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.docx" @change="handleFileSelect" />
                    </div>
                </div>

                <!-- Remarks -->
                <div>
                    <label class="field-label">Remarks <span class="text-red-500">*</span></label>
                    <textarea
                        v-model="remarks"
                        rows="2"
                        maxlength="500"
                        placeholder="Briefly explain why you're requesting these changes..."
                        class="field-input resize-none"
                    ></textarea>
                    <p class="text-right text-[10px] text-slate-400 mt-0.5">{{ remarks.length }}/500</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-between px-6 py-3 border-t border-slate-200 dark:border-slate-800">
                <p v-if="changedFields.length === 0" class="text-xs text-slate-400 italic">No fields have been modified.</p>
                <p v-else class="text-xs text-slate-500 dark:text-slate-400"><strong>{{ changedFields.length }}</strong> field(s) changed</p>
                <div class="flex items-center gap-2">
                    <button @click="close" :disabled="isSubmitting" class="px-4 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button
                        @click="submit"
                        :disabled="isSubmitting || changedFields.length === 0 || !remarks.trim()"
                        class="px-5 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-lg transition-all flex items-center gap-2 cursor-pointer"
                    >
                        <i v-if="isSubmitting" class="fa fa-spinner fa-spin text-xs"></i>
                        <i v-else class="fa fa-paper-plane text-xs"></i>
                        {{ isSubmitting ? 'Submitting...' : 'Submit Request' }}
                    </button>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import CSelect from '@/src/components/select/CSelect.vue';
import { useApiRequest } from '../script/useApiRequest';

const props = defineProps({
    show: { type: Boolean, required: true },
    employee: { type: Object, default: () => ({}) },
});

const emit = defineEmits(['update:show', 'submitted']);

const apiRequest = useApiRequest();

// ─── Tabs ─────────────────────────────────────────────────────────────────────
const tabs = [
    { key: 'personal',  label: 'Personal',      icon: 'fa-user'          },
    { key: 'contact',   label: 'Contact',        icon: 'fa-address-card'  },
    { key: 'emergency', label: 'Emergency',      icon: 'fa-heartbeat'     },
    { key: 'ids',       label: 'Government IDs', icon: 'fa-id-card'       },
];
const activeTab = ref('personal');

// ─── Options ──────────────────────────────────────────────────────────────────
const civilStatusOptions = [
    { value: 'Single',   label: 'Single'   },
    { value: 'Married',  label: 'Married'  },
    { value: 'Widowed',  label: 'Widowed'  },
    { value: 'Divorced', label: 'Divorced' },
    { value: 'Separated',label: 'Separated'},
];

const bloodTypeOptions = ['A+','A-','B+','B-','AB+','AB-','O+','O-'].map(v => ({ value: v, label: v }));

const relationshipOptions = [
    { value: 'Spouse',   label: 'Spouse'   },
    { value: 'Parent',   label: 'Parent'   },
    { value: 'Sibling',  label: 'Sibling'  },
    { value: 'Child',    label: 'Child'    },
    { value: 'Relative', label: 'Relative' },
    { value: 'Friend',   label: 'Friend'   },
];

// ─── Field definitions (field key → { formKey, label, originalKey }) ──────────
// originalKey: key in the `employee` prop from the backend
const fieldDefs = [
    // Personal
    { field: 'nickname',        formKey: 'nickname',       label: 'Nickname',                 originalKey: 'nickname'          },
    { field: 'mstatus',         formKey: 'civil_status',   label: 'Civil Status',             originalKey: 'civil_status'      },
    { field: 'religion',        formKey: 'religion',       label: 'Religion',                 originalKey: 'religion'          },
    { field: 'bloodtype',       formKey: 'bloodtype',      label: 'Blood Type',               originalKey: 'bloodtype'         },
    { field: 'spouse',          formKey: 'spouse',         label: 'Spouse',                   originalKey: 'spouse'            },
    { field: 'height',          formKey: 'height',         label: 'Height (cm)',              originalKey: 'height'            },
    { field: 'weight',          formKey: 'weight',         label: 'Weight (kg)',              originalKey: 'weight'            },
    { field: 'dependents',      formKey: 'dependents',     label: 'No. of Dependents',        originalKey: 'dependents'        },
    // Contact
    { field: 'email_add',       formKey: 'email_add',      label: 'Email Address',            originalKey: 'email'             },
    { field: 'contact_number',  formKey: 'contact_number', label: 'Contact Number',           originalKey: 'contact_number'    },
    { field: 'street',          formKey: 'street',         label: 'Street',                   originalKey: 'addr_street'       },
    { field: 'city',            formKey: 'city',           label: 'City',                     originalKey: 'addr_city'         },
    { field: 'province',        formKey: 'province',       label: 'Province',                 originalKey: 'addr_prov'         },
    { field: 'code',            formKey: 'code',           label: 'Zip Code',                 originalKey: 'addr_code'         },
    // Emergency
    { field: 'emer_cont_name',  formKey: 'emer_cont_name', label: 'Emergency Contact Name',   originalKey: 'emergency_name'    },
    { field: 'emer_cont_num',   formKey: 'emer_cont_num',  label: 'Emergency Contact Number', originalKey: 'emergency_number'  },
    { field: 'relationship',    formKey: 'relationship',   label: 'Relationship',             originalKey: 'relationship'      },
    // IDs
    { field: 'sss',             formKey: 'sss',            label: 'SSS No.',                  originalKey: 'sss_no'            },
    { field: 'philhealth',      formKey: 'philhealth',     label: 'PhilHealth No.',           originalKey: 'philhealth_no'     },
    { field: 'pag_ibig',        formKey: 'pag_ibig',       label: 'Pag-IBIG No.',             originalKey: 'hdmf_no'           },
    { field: 'tin',             formKey: 'tin',            label: 'TIN No.',                  originalKey: 'tin_no'            },
    { field: 'bank_account',    formKey: 'bank_account',   label: 'Bank Account No.',         originalKey: 'bank_acc_no'       },
    { field: 'driver_licence',  formKey: 'driver_licence', label: "Driver's License No.",     originalKey: 'driver_licence'    },
    { field: 'passport',        formKey: 'passport',       label: 'Passport No.',             originalKey: 'passport'          },
    { field: 'prc_licence',     formKey: 'prc_licence',    label: 'PRC License No.',          originalKey: 'prc_licence'       },
];

// ─── Form state (mirrors fieldDefs) ──────────────────────────────────────────
const form = reactive({});
const original = reactive({});

function initForm() {
    const emp = props.employee || {};
    fieldDefs.forEach(({ formKey, originalKey }) => {
        const val = emp[originalKey] ?? '';
        form[formKey] = val === null ? '' : String(val);
        original[formKey] = val === null ? '' : String(val);
    });
}

// ─── Computed: which fields changed ──────────────────────────────────────────
const changedFields = computed(() => {
    return fieldDefs.filter(({ formKey }) => {
        const cur = String(form[formKey] ?? '').trim();
        const orig = String(original[formKey] ?? '').trim();
        return cur !== orig && cur !== '';
    }).map(({ field, formKey, label }) => ({
        field,
        label,
        change_request: String(form[formKey]),
    }));
});

// ─── Attachment & remarks ────────────────────────────────────────────────────
const attachedFile = ref(null);
const remarks = ref('');
const isSubmitting = ref(false);

function handleFileSelect(e) {
    const file = e.target.files?.[0];
    if (file && file.size <= 5 * 1024 * 1024) {
        attachedFile.value = file;
    } else if (file) {
        Swal.fire('File Too Large', 'Please upload a file smaller than 5MB.', 'warning');
    }
}

function handleFileDrop(e) {
    const file = e.dataTransfer.files?.[0];
    if (file && file.size <= 5 * 1024 * 1024) {
        attachedFile.value = file;
    }
}

// ─── Submit ──────────────────────────────────────────────────────────────────
async function submit() {
    if (changedFields.value.length === 0) {
        Swal.fire('No Changes', 'Please modify at least one field before submitting.', 'info');
        return;
    }
    if (!remarks.value.trim()) {
        Swal.fire('Remarks Required', 'Please add a remark explaining your change request.', 'warning');
        return;
    }

    isSubmitting.value = true;
    try {
        const fd = new FormData();
        fd.append('changes', JSON.stringify(changedFields.value));
        fd.append('remarks', remarks.value);
        if (attachedFile.value) {
            fd.append('file', attachedFile.value);
        }

        const res = await apiRequest.submitChangeRequest(fd);

        if (res?.success) {
            Swal.fire({
                icon: 'success',
                title: 'Request Submitted!',
                text: res.message || 'Your change request has been submitted and is pending HR review.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#4f46e5',
            });
            emit('submitted');
            close();
        } else {
            Swal.fire('Submission Failed', res?.message || 'An error occurred. Please try again.', 'error');
        }
    } catch (err) {
        const msg = err?.response?.data?.message || err?.message || 'Unexpected error occurred.';
        Swal.fire('Error', msg, 'error');
    } finally {
        isSubmitting.value = false;
    }
}

// ─── Modal lifecycle ─────────────────────────────────────────────────────────
function close() {
    emit('update:show', false);
}

function resetForm() {
    activeTab.value = 'personal';
    attachedFile.value = null;
    remarks.value = '';
    isSubmitting.value = false;
    initForm();
}

watch(() => props.show, (val) => {
    if (val) resetForm();
});

watch(() => props.employee, () => {
    if (props.show) initForm();
}, { deep: true });
</script>

<style scoped>
@reference "tailwindcss";

.field-label {
    @apply block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1.5;
}

.field-input {
    @apply w-full px-3 py-2 text-sm text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900
           border border-slate-200 dark:border-slate-700 rounded-lg
           focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500
           placeholder:text-slate-400 dark:placeholder:text-slate-600
           transition-all;
}
</style>
