<template>
  <modal v-model:show="showEditRemunerationModal" :dialogClass="'modal-lg modal-dialog-centered modal-dialog-scrollable'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
                <span class="fa-solid fa-circle-dollar-to-slot me-2 fs-9"></span>Edit Renumeration
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Update and manage the employee's renumeration information.</p>
        </div>
        <button type="button" class="btn-close" @click="showEditRemunerationModal = false"></button>
    </div>
    <div class="modal-body scrollbar">
        <remuneration-form ref="remunerationFormRef" v-if="modalType === 'remuneration'" :employee-details="employeeDetails" :options="options" @updateDetails="onFormUpdate" />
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
import RemunerationForm from '../forms/RemunerationForm.vue';

const emit = defineEmits(['update:show', 'details-updated']);

const props = defineProps({
    modalType: {
        type: String,
        default: 'document'
    },
    options: {
        type: Object,
        default: () => ({})
    },
    employeeDetails: {
        type: Object,
        default: () => ({})
    },
    showEditRemuneration: {
        type: Boolean,
        default: false
    },
    buttonText: {
        type: String,
        default: 'Update'
    }
});

const employeeDetailsStore = useEmployeesDetails();

const remunerationFormRef = ref();
const updatedDetails = ref(props.employeeDetails);

const showEditRemunerationModal = computed({
  get: () => props.showEditRemuneration,
  set: (value) => emit('update:show', value)
});

function onFormUpdate(details) {
  updatedDetails.value = details;
}

function handleUpdate() {
    const params = { ...updatedDetails.value, type: props.modalType };
    employeeDetailsStore.handleUpdateDetails(remunerationFormRef.value, params).then((res) => {
        if (res && res.errors) {
            return;
        }
        showEditRemunerationModal.value = false;
        emit('details-updated', updatedDetails.value);
    });
}

</script>