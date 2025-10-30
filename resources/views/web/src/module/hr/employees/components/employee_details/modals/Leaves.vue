<style scoped>
</style>

<template>
  <modal v-model:show="showLeaveModal" :dialogClass="'modal-dialog-centered'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
                <span class="fas fa-calendar-alt me-2 fs-9"></span>Employee Leave Management
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">View and manage employee leave records.</p>
        </div>
        <button type="button" class="btn-close" @click="showLeaveModal = false"></button>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-8 mb-3">
                <div class="form-group">
                    <span>Leave types</span>
                    <CSelect
                        v-model="data.idleave"
                        :options="options.leaves"
                        :placeholder="'Select Leaves'"
                        :validate="error.idleave"
                        @clear-error="clearError('idleave')"
                        searchable />
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <span>Entitlement(Day/s)</span>
                    <InputText v-keyfilter.int 
                        v-model="data.entitle"
                        :class="[`form-control text-end inline-bottom ${error.entitle ? 'is-invalid-value' :'' }`]"
                        @input="clearError('entitle')"
                    />
                    <span v-if="error.entitle" class="error-message text-danger">{{ error.entitle }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleLeaves('leaves', data, idacct)">
            {{ buttonText }}
        </button>
    </div>
  </modal>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useToast } from "primevue/usetoast";

// components
import Modal from '@/src/components/Modal.vue';

const toast = useToast();

const props = defineProps({
    idacct: {
        type: Number,
        required: true,
        default: 0
    },
    showAllowance: {
        type: Boolean,
        default: false
    },
    data: {
        type: Object,
        default: () => ({
            entitle: 0,
        })
    },
    options: {
        type: Object,
        default: () => ({})
    },
    buttonText: {
        type: String,
        default: 'Submit'
    }
});

const error = ref({});
const emit = defineEmits(['update:show', 'submit']);

const showLeaveModal = computed({
  get: () => props.showAllowance,
  set: (value) => emit('update:show', value)
});

const validateForm = (type, formData) => {
    const newErrors = {};
    if(type == 'leave'){
        if (!formData.idleave) newErrors.idleave = 'Leave type is required';
        if (!formData.entitle) newErrors.entitle = 'Entitlement is required';   
    }
    return newErrors;
}

const handleLeaves = (type, field, idacct) => {    
    const validationErrors = validateForm(type, field);
    const isUpdating = props.buttonText == 'Update';
    if (Object.keys(validationErrors).length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before ' + (isUpdating ? 'Updating...' : 'Submitting...'), 
            life: 3000 
        });
        error.value = validationErrors;
        return;
    }
    emit('submit', type, field, idacct);
}

function clearError(field) {
    if(error.value[field]){
        delete error.value[field]
    }
}

</script>
