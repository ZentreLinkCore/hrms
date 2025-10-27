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
        <personal-information-form v-if="modalType === 'personal'" ref="generalFormRef" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
        <assignment-form v-if="modalType === 'assignment'" ref="generalFormRef" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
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
import { useEmployeesDetails } from '../../../script/useEmployeesDetails';

import Modal from '@/src/components/Modal.vue';
import PersonalInformationForm from '../forms/PersonalInformationForm.vue';
import AssignmentForm from '../forms/AssignmentForm.vue';

const emit = defineEmits(['update:show', 'details-updated']);

const props = defineProps({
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
    showEditGeneralInformation: {
        type: Boolean,
        default: false
    },
    buttonText: {
        type: String,
        default: 'Update'
    }
});

const employeeDetailsStore = useEmployeesDetails();

const updatedDetails = ref(props.employeeDetails);
const generalFormRef = ref();

const showEditGeneralInformationModal = computed({
  get: () => props.showEditGeneralInformation,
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
        showEditGeneralInformationModal.value = false;
        emit('details-updated', updatedDetails.value);
    });
}

</script>