<template>
    <div class="card overflow-hidden mb-2">
        <div class="card-header pb-0 m-0 pt-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">Personal Information</h5>
                </div>
                <div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm" type="button" @click.prevent="showGeneralInformationModalFunc('personal')">
                            <span class="far fa-edit" data-fa-transform="shrink-3"></span>
                            <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Edit</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane active" id="employment-type" role="tabpanel" aria-labelledby="employment-type-tab">
                    <div class="row mx-0 border-bottom p-3">
                        <div class="col-md-12 mb-3" v-for="(row, index) in general_form.personal" :key="index">
                            <h4 class="fs-9 fw-bold mb-2">{{ row.header }}</h4>
                            <div class="row">
                                <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                    <div class="text-muted fw-medium mb-max-2">
                                        <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label }}:</div>
                                        <span :class="field.spanClass">
                                            <i v-if="field.label === 'Employee Status'" class="me-1"
                                                :class="['mdi', 'mdi-circle', data.employee?.status == 1 ? 'text-success' : data.employee?.status == 2 ? 'text-secondary' : 'text-danger']"></i>
                                            {{ field.value ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <h6 class="fs-10 mb-2">ID Numbers</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>TIN:
                                        <span class="text-secondary">{{ data.employee?.tin_no ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.tin_date ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>SSS:
                                        <span class="text-secondary">{{ data.employee?.sss_no ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.sss_date ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PAG-IBIG:
                                        <span class="text-secondary">{{ data.employee?.hdmf_no ?? 'N/A' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.pag_ibig_date ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Philhealth:
                                        <span class="text-secondary">{{ data.employee?.philhealth_no ?? 'N/A' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.philhealth_date ?? 'N/A' }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-max-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PRC
                                        License: <span class="text-secondary">{{ data.employee?.prc_licence ?? 'N/A'
                                        }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Driver's
                                        License: <span class="text-secondary">{{ data.employee?.driver_licence ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Passport
                                        Number.: <span class="text-secondary">{{ data.employee?.passport ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bxs-bank me-2"></i>Bank:
                                        <span class="text-secondary">{{ data.employee?.banktype ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Bank
                                        Account No.: <span class="text-secondary">{{ data.employee?.bank_acc_no ?? 'N/A'
                                        }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="id-numbers" role="tabpanel" aria-labelledby="id-numbers-tab">
                    <div class="row mx-0 border-bottom p-3">
                        <div class="col-md-12 mb-3">
                            <h6 class="fs-10 mb-2">ID Numbers</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>TIN:
                                        <span class="text-secondary">{{ data.employee?.tin_no ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.tin_date ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>SSS:
                                        <span class="text-secondary">{{ data.employee?.sss_no ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.sss_date ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PAG-IBIG:
                                        <span class="text-secondary">{{ data.employee?.hdmf_no ?? 'N/A' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.pag_ibig_date ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Philhealth:
                                        <span class="text-secondary">{{ data.employee?.philhealth_no ?? 'N/A' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Member Since: <span
                                            class="text-secondary">{{ data.employee?.philhealth_date ?? 'N/A' }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-max-3">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PRC
                                        License: <span class="text-secondary">{{ data.employee?.prc_licence ?? 'N/A'
                                        }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Driver's
                                        License: <span class="text-secondary">{{ data.employee?.driver_licence ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Passport
                                        Number.: <span class="text-secondary">{{ data.employee?.passport ?? 'N/A' }}</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bxs-bank me-2"></i>Bank:
                                        <span class="text-secondary">{{ data.employee?.banktype ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Bank
                                        Account No.: <span class="text-secondary">{{ data.employee?.bank_acc_no ?? 'N/A'
                                        }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card overflow-hidden">
        <div class="card-header pb-0 m-0 pt-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">Assignment</h5>
                </div>
                <div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm me-2" type="button" @click.prevent="showGeneralInformationModalFunc('assignment')">
                            <span class="far fa-edit" data-fa-transform="shrink-3"></span>
                            <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Edit</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane active" id="employment-type" role="tabpanel" aria-labelledby="employment-type-tab">
                    <div class="row mx-0 border-bottom p-3">
                        <div :class="`col-md-12 ${row.header === 'Job Information' ? 'mb-3' : ''}`"
                            v-for="(row, index) in general_form.assignment" :key="index">
                            <h4 class="fs-9 fw-bold mb-2">{{ row.header }}</h4>
                            <div class="row">
                                <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                    <div class="text-muted fw-medium mb-max-2">
                                        <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label
                                        }}:</div>
                                        <span :class="field.spanClass">{{ field.value ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-md-2"
                                    v-if="data.employee?.status == 3 && row.header === 'Job Information'">
                                    <div class="text-muted fw-medium mb-max-2">
                                        <div class="me-2"><i class="mdi mdi-calendar-blank me-2 me-2"></i>Separation
                                            Date:
                                        </div>
                                        <span class="text-secondary">{{ data.employee?.separation_date ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit General Information Modal -->
    <edit-general-information v-if="!isMobile" v-model:show="showEditGeneralInformationModal" :options="data.options" :employee-details="data.employee" :modal-type="modalType" @details-updated="onDetailsUpdated" />
    <!-- General Information Drawer for Mobile -->
    <general-information-drawer v-else v-model:show="showEditGeneralInformationModal" :options="data.options" :employee-details="data.employee" :modal-type="modalType" @details-updated="onDetailsUpdated" />
</template>

<script setup>
import { ref, computed } from 'vue';

// components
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
const isMobile = ref(window.innerWidth <= 768);

window.addEventListener('resize', () => {
  isMobile.value = window.innerWidth <= 768
});

function showGeneralInformationModalFunc(type) {
    showEditGeneralInformationModal.value = true;
    modalType.value = type;
}

const general_form = computed(() => {
    const employee = props.data.employee || {};

    // Compute full name
    const name = employee.fname+' '+(employee.mname ? employee.mname.charAt(0)+'.' : '')+' '+employee.lname;
    // Compute gender icon
    const genderIcon = employee.gender === 'Male' ? 'mdi mdi-gender-male' : employee.gender === 'Female' ? 'mdi mdi-gender-female' : 'mdi mdi-gender-non-binary';
    // Compute age
    let age = 'N/A';
    if (employee.bdate) {
        const today = new Date();
        const birthDate = new Date(employee.bdate);
        age = today.getFullYear() - birthDate.getFullYear();
        const monthDifference = today.getMonth() - birthDate.getMonth();

        // Adjust age if the birthday hasn't happened yet this year
        if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        age = age >= 0 ? age : 'N/A';
    }

    const details = {
        personal: [
            {
                header: 'Employment Type',
                type: [
                    { 'label': 'Employee Status', 'col': 'col-md-3', 'value': employee.status_str, 'icon': 'bx bx-user', 'spanClass': 'text-secondary text-capitalize' }, 
                    { 'label': 'Account Type', 'col': 'col-md-3', 'value': employee.access_type, 'icon': 'bx bx-user', 'spanClass': 'text-secondary' }, 
                    { 'label': 'Account Restriction', 'col': 'col-md-3', 'value': 'Yes', 'icon': 'bx bx-user', 'spanClass': 'text-secondary' }, 
                    { 'label': 'Data Privacy Concent', 'col': 'col-md-3', 'value': 'Yes', 'icon': 'bx bx-user', 'spanClass': 'text-secondary'}
                ],
            },
            {
                header: 'Personal Details',
                type: [
                    {'label': 'Empid', 'col': 'col-md-3', 'value': employee.empid, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Name', 'col': 'col-md-3', 'value': name, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Salutation', 'col': 'col-md-3', 'value': employee.salutation, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Nickname', 'col': 'col-md-3', 'value': employee.nickname, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Gender', 'col': 'col-md-3', 'value': employee.gender, 'icon': genderIcon, 'spanClass': 'text-secondary'},
                    {'label': 'Birth Place', 'col': 'col-md-3', 'value': employee.birth_place, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Birthday', 'col': 'col-md-3', 'value': employee.bdate, 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                    {'label': 'Age', 'col': 'col-md-3', 'value': age, 'icon': 'bx bx-user-plus', 'spanClass': 'text-secondary'},
                    {'label': 'Civil Status', 'col': 'col-md-3', 'value': employee.civil_status, 'icon': 'bx bx-unite', 'spanClass': 'text-secondary'},
                    {'label': 'Dependents', 'col': 'col-md-3', 'value': employee.dependents, 'icon': 'bx bx-group', 'spanClass': 'text-secondary'},
                    {'label': 'Spouse', 'col': 'col-md-3', 'value': employee.spouse, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Nationality', 'col': 'col-md-3', 'value': employee.nationality_name, 'icon': 'bx bx-flag', 'spanClass': 'text-secondary'},
                    {'label': 'Religion', 'col': 'col-md-3', 'value': employee.religion, 'icon': 'bx bx-group', 'spanClass': 'text-secondary'},
                    {'label': 'Blood Type', 'col': 'col-md-3', 'value': employee.bloodtype, 'icon': 'bx bx-plus-medical', 'spanClass': 'text-secondary'},
                    {'label': 'Height', 'col': 'col-md-3', 'value': employee.height, 'icon': 'bx bx-move-vertical', 'spanClass': 'text-secondary'},
                    {'label': 'Weight', 'col': 'col-md-3', 'value': employee.weight, 'icon': 'mdi mdi-weight', 'spanClass': 'text-secondary'},
                ],
            },
            {
                header: 'Contact Information',
                type: [
                    {'label': 'Current Address', 'col': 'col-md-12', 'value': employee.address, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Email', 'col': 'col-md-6', 'value': employee.email, 'icon': 'bx bx-envelope', 'spanClass': 'text-secondary'},
                    {'label': 'Contact #', 'col': 'col-md-6', 'value': employee.contact_number, 'icon': 'bx bx-phone', 'spanClass': 'text-secondary'},
                    {'label': 'Contact Person', 'col': 'col-md-6', 'value': employee.emergency_name, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Emergency Contact #', 'col': 'col-md-6', 'value': employee.emergency_number, 'icon': 'bx bx-phone', 'spanClass': 'text-secondary'},
                ],
            },
        ],
        assignment: [
            {
                header: 'Job Information',
                type: [
                    {'label': 'Classification', 'col': 'col-md-3', 'value': employee.unit, 'icon': 'bx bx-building', 'spanClass': 'text-secondary'},
                    {'label': 'Position', 'col': 'col-md-3', 'value': employee.position, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Head', 'col': 'col-md-3', 'value': employee.head, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Employment Type', 'col': 'col-md-3', 'value': employee.emptype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Job Level', 'col': 'col-md-3', 'value': employee.joblvltype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Work Shift', 'col': 'col-md-3', 'value': employee.wshift, 'icon': 'mdi mdi-sync', 'spanClass': 'text-secondary'},
                    {'label': 'Labor Type', 'col': 'col-md-3', 'value': employee.labortype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Shift Type', 'col': 'col-md-3', 'value': employee.wshifttype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Hire Date', 'col': 'col-md-3', 'value': employee.hire_date, 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                    {'label': 'Regularization Date', 'col': 'col-md-3', 'value': employee.regular_date, 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                ],
            },
            {
                header: 'Company Location',
                type: [
                    {'label': 'Company', 'col': 'col-md-6', 'value': employee.site_info?.name, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Region', 'col': 'col-md-6', 'value': employee.site_info?.regDesc, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Province', 'col': 'col-md-6', 'value': employee.site_info?.provDesc, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'City/Municipality', 'col': 'col-md-6', 'value': employee.site_info?.citymunDesc, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                ],
            },
        ]
    };
    return details;
});

function onDetailsUpdated(newDetails) {
  props.fetchEmployeeDetails({ empid: newDetails.empid });
}

</script>