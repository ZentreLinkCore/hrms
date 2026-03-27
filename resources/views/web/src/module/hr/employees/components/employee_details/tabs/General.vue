<template>
    <div class="space-y-6">
        <!-- Highlights/Quick Stats Row (SaaS Style) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Tenure Stat -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-teal-500/10 dark:bg-teal-500/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <h6 class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Tenure</h6>
                    <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 flex items-center justify-center">
                        <i class="mdi mdi-clock-outline text-lg"></i>
                    </div>
                </div>
                <div class="relative z-10">
                    <p class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ tenureYears }}<span class="text-lg font-bold text-slate-400">y</span> {{ tenureMonths }}<span class="text-lg font-bold text-slate-400">m</span></p>
                    <p class="text-xs font-semibold text-slate-500 mt-1">Since {{ data.employee?.hire_date || 'N/A' }}</p>
                </div>
            </div>

            <!-- Profile Completion -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-500/10 dark:bg-indigo-500/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <h6 class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Profile Check</h6>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <i class="mdi mdi-checkbox-marked-circle-outline text-lg"></i>
                    </div>
                </div>
                <div class="relative z-10 flex items-end gap-3">
                    <p class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ profileCompletion }}%</p>
                    <div class="flex-1 mb-2">
                        <div class="h-2 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-500 rounded-full transition-all duration-1000" :style="`width: ${profileCompletion}%`"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Balance Placeholder -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 dark:bg-emerald-500/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <h6 class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Pto Balance</h6>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <i class="mdi mdi-beach text-lg"></i>
                    </div>
                </div>
                <div class="relative z-10">
                    <p class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">14<span class="text-lg font-bold text-slate-400"> days</span></p>
                    <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 mt-1 flex items-center gap-1">
                        <i class="mdi mdi-trending-up"></i> +2 accrued this month
                    </p>
                </div>
            </div>
        </div>

        <!-- Bento Grid Main Content -->
        <!-- Bento Block 1: Personal Info -->
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white dark:bg-slate-800 shadow-sm border border-slate-200/50 dark:border-slate-700/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                        <i class="mdi mdi-card-account-details-outline text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight leading-none">Personal Directory</h3>
                        <p class="text-xs font-semibold text-slate-500 mt-1">Core employee demographics & IDs</p>
                    </div>
                </div>
                <!-- Premium Edit Button -->
                <button 
                    @click.prevent="showGeneralInformationModalFunc('personal')"
                    class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-300 shadow-sm hover:shadow hover:bg-slate-50 dark:hover:bg-slate-700 transition-all flex items-center gap-2"
                >
                    <i class="mdi mdi-pencil"></i>
                    <span class="hidden sm:inline">Edit Details</span>
                </button>
            </div>

            <!-- Bento Content Grid -->
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Group iteration using the computed general_form -->
                <template v-for="(section, sIndex) in general_form.personal" :key="`section-${sIndex}`">
                    <!-- A visual separator or sub-header could go here if needed, but for Bento we want dense data -->
                    <div 
                        v-for="(field, fIndex) in section.type" 
                        :key="`field-${sIndex}-${fIndex}`"
                        v-show="field.value"
                        class="group/field"
                    >
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1 flex items-center gap-1.5">
                            <i :class="[field.icon, 'text-slate-300 dark:text-slate-600 group-hover/field:text-indigo-400 transition-colors']"></i>
                            {{ field.label }}
                        </p>
                        <!-- Badge format for status/certain fields, plain text for others -->
                        <div v-if="field.label === 'Employee Status'" :class="[
                            'inline-flex px-2.5 py-1 rounded-lg text-xs font-bold shadow-sm border',
                            data.employee?.status == 1 ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20' : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                        ]">
                            {{ field.value }}
                        </div>
                        <div v-else-if="field.value === 'N/A'" class="inline-flex px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-400 font-mono">
                            Not Set
                        </div>
                        <p v-else class="text-sm font-semibold text-slate-800 dark:text-slate-200 break-words">
                            {{ field.value }}
                        </p>
                    </div>
                </template>
            </div>
            
            <!-- ID Numbers Sub-section (Distinct styling within the same block) -->
            <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                 <div class="space-y-1 group">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">TIN Number</p>
                    <p class="font-mono text-sm font-bold text-slate-800 dark:text-slate-200 bg-white dark:bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-200/60 dark:border-slate-700 shadow-sm inline-block group-hover:border-teal-400 transition-colors">{{ data.employee?.tin_no || '---' }}</p>
                </div>
                <div class="space-y-1 group">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">SSS Number</p>
                    <p class="font-mono text-sm font-bold text-slate-800 dark:text-slate-200 bg-white dark:bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-200/60 dark:border-slate-700 shadow-sm inline-block group-hover:border-indigo-400 transition-colors">{{ data.employee?.sss_no || '---' }}</p>
                </div>
                <div class="space-y-1 group">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">PAG-IBIG</p>
                    <p class="font-mono text-sm font-bold text-slate-800 dark:text-slate-200 bg-white dark:bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-200/60 dark:border-slate-700 shadow-sm inline-block group-hover:border-emerald-400 transition-colors">{{ data.employee?.hdmf_no || '---' }}</p>
                </div>
                <div class="space-y-1 group">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">PhilHealth</p>
                    <p class="font-mono text-sm font-bold text-slate-800 dark:text-slate-200 bg-white dark:bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-200/60 dark:border-slate-700 shadow-sm inline-block group-hover:border-rose-400 transition-colors">{{ data.employee?.philhealth_no || '---' }}</p>
                </div>
            </div>
        </div>

        <!-- Bento Block 2: Assignment & Organization -->
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white dark:bg-slate-800 shadow-sm border border-slate-200/50 dark:border-slate-700/50 flex items-center justify-center text-teal-600 dark:text-teal-400">
                        <i class="mdi mdi-office-building-outline text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight leading-none">Organizational Assignment</h3>
                        <p class="text-xs font-semibold text-slate-500 mt-1">Role, department, and location details</p>
                    </div>
                </div>
                <button 
                    @click.prevent="showGeneralInformationModalFunc('assignment')"
                    class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-300 shadow-sm hover:shadow hover:bg-slate-50 dark:hover:bg-slate-700 transition-all flex items-center gap-2"
                >
                    <i class="mdi mdi-pencil"></i>
                    <span class="hidden sm:inline">Edit Details</span>
                </button>
            </div>

            <!-- Content Grid -->
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template v-for="(section, sIndex) in general_form.assignment" :key="`assign-${sIndex}`">
                    <div 
                        v-for="(field, fIndex) in section.type" 
                        :key="`assign-field-${sIndex}-${fIndex}`"
                        class="group/field"
                    >
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1 flex items-center gap-1.5">
                            <i :class="[field.icon, 'text-slate-300 dark:text-slate-600 group-hover/field:text-teal-400 transition-colors']"></i>
                            {{ field.label }}
                        </p>
                        <div v-if="!field.value || field.value === 'N/A'" class="inline-flex px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-400 font-mono">
                            Not Assigned
                        </div>
                        <p v-else class="text-sm font-semibold text-slate-800 dark:text-slate-200 break-words">
                            {{ field.value }}
                        </p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <edit-general-information v-if="!isMobile" v-model:show="showEditGeneralInformationModal" :options="data.options" :employee-details="data.employee" :modal-type="modalType" @details-updated="onDetailsUpdated" />
    <general-information-drawer v-else v-model:show="showEditGeneralInformationModal" :options="data.options" :employee-details="data.employee" :modal-type="modalType" @details-updated="onDetailsUpdated" />
</template>

<script setup>
import { ref, computed } from 'vue';
import { isMobile } from '@/src/utils/useDevice';

import EditGeneralInformation from '../modals/EditGeneralInformation.vue';
import GeneralInformationDrawer from '../mobile/GeneralInformationDrawer.vue';

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    fetchEmployeeDetails: {
        type: Function,
        required: true
    }
});

const showEditGeneralInformationModal = ref(false);
const modalType = ref('personal');

function showGeneralInformationModalFunc(type) {
    showEditGeneralInformationModal.value = true;
    modalType.value = type;
}

// Stats computations
const tenureYears = computed(() => {
    if (!props.data.employee?.hire_date) return 0;
    const hire = new Date(props.data.employee.hire_date);
    const now = new Date();
    return Math.floor((now - hire) / (1000 * 60 * 60 * 24 * 365.25));
});

const tenureMonths = computed(() => {
    if (!props.data.employee?.hire_date) return 0;
    const hire = new Date(props.data.employee.hire_date);
    const now = new Date();
    const months = (now.getFullYear() - hire.getFullYear()) * 12 + (now.getMonth() - hire.getMonth());
    return months % 12;
});

const profileCompletion = computed(() => {
    // Mock logic: checks presence of key fields
    const emp = props.data.employee || {};
    const fields = ['fname', 'lname', 'address', 'bdate', 'contact_number', 'tin_no', 'sss_no', 'hdmf_no'];
    const filled = fields.filter(f => emp[f]).length;
    return Math.round((filled / fields.length) * 100) || 0;
});

const general_form = computed(() => {
    const employee = props.data.employee || {};

    const name = `${employee.fname} ${employee.mname ? employee.mname.charAt(0) + '.' : ''} ${employee.lname}`.trim();
    const genderIcon = employee.gender === 'Male' ? 'mdi mdi-gender-male' : employee.gender === 'Female' ? 'mdi mdi-gender-female' : 'mdi mdi-gender-non-binary';
    
    let age = 'N/A';
    if (employee.bdate) {
        const today = new Date();
        const birthDate = new Date(employee.bdate);
        age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
        age = age >= 0 ? age : 'N/A';
    }

    return {
        personal: [
            {
                header: 'Employment Type',
                type: [
                    { label: 'Employee Status', value: employee.status_str, icon: 'mdi mdi-account-check-outline' }, 
                    { label: 'Account Type', value: employee.access_type, icon: 'mdi mdi-shield-account-outline' }, 
                ],
            },
            {
                header: 'Personal Details',
                type: [
                    { label: 'Birth Place', value: employee.birth_place, icon: 'mdi mdi-map-marker-outline' },
                    { label: 'Birthday', value: employee.bdate, icon: 'mdi mdi-calendar-blank' },
                    { label: 'Age', value: age, icon: 'mdi mdi-cake-variant-outline' },
                    { label: 'Gender', value: employee.gender, icon: genderIcon },
                    { label: 'Civil Status', value: employee.civil_status, icon: 'mdi mdi-ring' },
                    { label: 'Dependents', value: employee.dependents, icon: 'mdi mdi-account-child-outline' },
                    { label: 'Nationality', value: employee.nationality_name, icon: 'mdi mdi-flag-outline' },
                    { label: 'Religion', value: employee.religion, icon: 'mdi mdi-church' },
                    { label: 'Blood Type', value: employee.bloodtype, icon: 'mdi mdi-water-outline' },
                ],
            },
            {
                header: 'Contact Information',
                type: [
                    { label: 'Current Address', value: employee.address, icon: 'mdi mdi-home-outline' },
                    { label: 'Emergency Contact', value: employee.emergency_name, icon: 'mdi mdi-account-alert-outline' },
                    { label: 'Emergency Phone', value: employee.emergency_number, icon: 'mdi mdi-phone-alert-outline' },
                ],
            },
        ],
        assignment: [
            {
                header: 'Job Information',
                type: [
                    { label: 'Classification', value: employee.unit, icon: 'mdi mdi-domain' },
                    { label: 'Position', value: employee.position, icon: 'mdi mdi-briefcase-outline' },
                    { label: 'Head/Manager', value: employee.head, icon: 'mdi mdi-account-tie-outline' },
                    { label: 'Employment Type', value: employee.emptype, icon: 'mdi mdi-file-sign' },
                    { label: 'Job Level', value: employee.joblvltype, icon: 'mdi mdi-stairs' },
                    { label: 'Work Shift', value: employee.wshift, icon: 'mdi mdi-clock-outline' },
                    { label: 'Hire Date', value: employee.hire_date, icon: 'mdi mdi-calendar-check-outline' },
                    { label: 'Regularization Date', value: employee.regular_date, icon: 'mdi mdi-star-circle-outline' },
                ],
            },
            {
                header: 'Company Location',
                type: [
                    { label: 'Company Name', value: employee.site_info?.name, icon: 'mdi mdi-office-building-outline' },
                    { label: 'Region', value: employee.site_info?.regDesc, icon: 'mdi mdi-map-outline' },
                    { label: 'Province', value: employee.site_info?.provDesc, icon: 'mdi mdi-map-marker-radius-outline' },
                    { label: 'City', value: employee.site_info?.citymunDesc, icon: 'mdi mdi-city-variant-outline' },
                ],
            },
        ]
    };
});

function onDetailsUpdated(newDetails) {
  props.fetchEmployeeDetails({ empid: newDetails.empid });
}
</script>