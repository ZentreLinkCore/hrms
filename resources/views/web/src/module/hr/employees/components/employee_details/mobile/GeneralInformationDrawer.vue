<template>
  <drawer v-model:show="showGeneralInfoDrawer" :dialogClass="'modal-dialog-centered'">
    <template #header>
      <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h5 class="text-white mb-0 me-2">
                    <span class="fas fa-user-edit me-2 fs-9"></span>Edit General Information
                </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75 pb-3">Update and manage the employee's general information.</p>
        </div>
    </template>
    <template #body>
      <div class="form-group p-3">
        <personal-information-form v-if="modalType === 'personal'" ref="generalFormRef" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
        <assignment-form v-if="modalType === 'assignment'" ref="generalFormRef" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
      </div>
    </template>
    <template #footer>
        <div class="d-grid p-3">
            <button class="btn btn-primary" type="button" @click="handleUpdate">{{ buttonText }}</button>
        </div>
    </template>
  </drawer>
</template>
  
<script setup>
import { ref, computed } from 'vue';
import { useEmployeesDetails } from '../../../composables/useEmployeesDetails';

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

const employeeDetailsStore = useEmployeesDetails();

const updatedDetails = ref(props.employeeDetails);
const generalFormRef = ref();
  
const showGeneralInfoDrawer = computed({
  get: () => props.showGeneralInfo,
  set: (value) => emit('update:show', value)
});

function onFormUpdate(details) {
  updatedDetails.value = details;
}

function handleUpdate() {
    const params = { ...updatedDetails.value, type: props.modalType };
    employeeDetailsStore.handleUpdateDetails(generalFormRef.value, params).then((res) => {
        if (res && res.errors) {
            return;
        }
        showGeneralInfoDrawer.value = false;
        emit('details-updated', updatedDetails.value);
    });
}

</script>
