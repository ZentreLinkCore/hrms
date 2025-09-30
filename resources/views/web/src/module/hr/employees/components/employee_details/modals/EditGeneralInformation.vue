<template>
  <modal v-model:show="showEditGeneralInformationModal" :dialogClass="'modal-lg modal-dialog-centered modal-dialog-scrollable'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
                <span class="fas fa-user-edit me-2 fs-9"></span>Edit General Information
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Update and manage the employee's general information.</p>
        </div>
        <button type="button" class="btn-close" @click="showEditGeneralInformationModal = false"></button>
    </div>
    <div class="modal-body scrollbar">
        <general-information-form ref="generalFormRef" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text" @click="handleUpdate">
            {{ buttonText }}
        </button>
    </div>
  </modal>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useToast } from "primevue/usetoast";

import Modal from '@/src/components/Modal.vue';
import GeneralInformationForm from '../forms/GeneralInformationForm.vue';

const emit = defineEmits(['update:show']);

const props = defineProps({
    options: {
        type: Object,
        default: () => ({})
    },
    employeeDetails: {
        type: Object,
        default: () => ({})
    },
    showEditGeneralInformation: {
        type: Boolean,
        default: false
    },
    buttonText: {
        type: String,
        default: 'Update'
    }
});

const toast = useToast();

const updatedDetails = ref(props.employeeDetails);
const error = ref({});
const generalFormRef = ref();

const showEditGeneralInformationModal = computed({
  get: () => props.showEditGeneralInformation,
  set: (value) => emit('update:show', value)
});

function onFormUpdate(details) {
  updatedDetails.value = details;
}

const validateForm = (type, formData) => {
    const newErrors = {};
    if(type == 'general'){
        if (!formData.empid) newErrors.empid = true;
        if (!formData.fname) newErrors.fname = true;
        if (!formData.lname) newErrors.lname = true;
        if (!formData.bdate) newErrors.bdate = true;
        if (!formData.addr_street) newErrors.addr_street = true;
        if (!formData.addr_area) newErrors.addr_area = true;
        if (!formData.addr_city) newErrors.addr_city = true;
        if (!formData.addr_prov) newErrors.addr_prov = true;
        if (!formData.addr_code) newErrors.addr_code = true;
        if (!formData.contact_number) newErrors.contact_number = true;
        if (!updatedDetails.value.addr_flag) {
            if (!formData.per_street) newErrors.per_street = true;
            if (!formData.per_area) newErrors.per_area = true;
            if (!formData.per_city) newErrors.per_city = true;
            if (!formData.per_prov) newErrors.per_prov = true;
            if (!formData.per_code) newErrors.per_code = true;
        }

        if (!formData.email) newErrors.email = 'Email is required';
        else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(formData.email)) newErrors.email = 'Email is invalid';

        if (!formData.status) newErrors.status = 'Employee Status is required';
        if (!formData.salutation) newErrors.salutation = 'Salutation is required';
        if (!formData.access_type_id) newErrors.access_type_id = 'Account Type is required';
        if (!formData.gender) newErrors.gender = 'Gender is required';
        if (!formData.civil_status) newErrors.civil_status = 'Civil Status is required';
        if (!formData.nationality) newErrors.nationality = 'Nationality is required';
        if (!formData.religion) newErrors.religion = 'Religion is required';
    }
    return newErrors;
}

function handleUpdate() {
    const result = generalFormRef.value.validateForm();
    if (result !== true) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before updating', 
            life: 3000 
        });
        error.value = result;
        return;
    }
}

defineExpose({ validateForm, error });

</script>