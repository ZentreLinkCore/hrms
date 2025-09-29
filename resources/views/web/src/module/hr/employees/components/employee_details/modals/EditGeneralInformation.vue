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
        <general-information-form />
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text">
            {{ buttonText }}
        </button>
    </div>
  </modal>
</template>

<script setup>
import { ref, computed } from 'vue';

import Modal from '@/src/components/Modal.vue';
import GeneralInformationForm from '../forms/GeneralInformationForm.vue';

const emit = defineEmits(['update:show']);

const props = defineProps({
    showEditGeneralInformation: {
        type: Boolean,
        default: false
    },
    buttonText: {
        type: String,
        default: 'Update'
    }
});

const showEditGeneralInformationModal = computed({
  get: () => props.showEditGeneralInformation,
  set: (value) => emit('update:show', value)
});

</script>