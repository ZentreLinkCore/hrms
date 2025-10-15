<template>
  <drawer v-model:show="showGeneralInfoDrawer" :dialogClass="'modal-dialog-centered'">
    <template #header>
      <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h5 class="text-white mb-0 me-2">
                    <span class="fas fa-user-edit me-2 fs-9"></span>Edit General Information
                </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Update and manage the employee's general information.</p>
        </div>
    </template>
    <template #body>
      <div class="form-group p-3">
        <personal-information-form v-if="modalType === 'personal'" ref="generalFormRef" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
        <assignment-form v-if="modalType === 'assignment'" ref="generalFormRef" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
        <div class="d-grid">
          <button class="btn btn-primary" type="button" @click="handleUpdate">{{ buttonText }}</button>
        </div>
      </div>
    </template>
  </drawer>
</template>
  
<script setup>
import { ref, computed } from 'vue';
import { useToast } from "primevue/usetoast";
import { useApiRequest } from '../../../script/useApiRequest';
import { useRoute, useRouter } from "vue-router";

import Drawer from '@/src/components/Drawer.vue'
import PersonalInformationForm from '../forms/PersonalInformationForm.vue';
import AssignmentForm from '../forms/AssignmentForm.vue';

const emit = defineEmits(['update:show', 'details-updated']);

const props = defineProps({
    showGeneralInfo: {
        type: Boolean,
        default: false
    },
    modalType: {
        type: String,
        default: 'personal'
    },
    options: {
        type: Object,
        default: () => ({})
    },
    employeeDetails: {
        type: Object,
        default: () => ({})
    },
    buttonText: {
        type: String,
        default: 'Update'
    }
});

const toast = useToast();
const apiRequest = useApiRequest();
const route = useRoute();
const router = useRouter();

const updatedDetails = ref(props.employeeDetails);
const error = ref({});
const generalFormRef = ref();
  
const showGeneralInfoDrawer = computed({
  get: () => props.showGeneralInfo,
  set: (value) => emit('update:show', value)
});

function onFormUpdate(details) {
  updatedDetails.value = details;
}

async function handleUpdate() {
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
    
    const res = await Swal.fire({
        title: "Are you sure",
        text: 'You really want to update the employee details?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, update it!',
        cancelButtonText: 'Cancel',
    });
    
    if (res.isConfirmed) {
        const params = { ...updatedDetails.value, type: props.modalType };
        await apiRequest.updateEmployeeDetails(params).then((res) => {
            toast.add({ severity: 'success', summary: 'Success', detail: res.message, life: 3000 });
            showEditGeneralInformationModal.value = false;
            if (route.query.empid && route.query.empid !== updatedDetails.value.empid) {
                router.push({ name: 'hr_employee_details', query: { empid: updatedDetails.value.empid } });
            }
            emit('details-updated', updatedDetails.value);
        }).catch((err) => {
            toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to update employee details', life: 3000 });
        });
    }
}

</script>
