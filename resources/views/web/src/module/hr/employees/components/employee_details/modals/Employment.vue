<style scoped>
</style>

<template>
  <modal v-model:show="showEmploymentModal" :dialogClass="'modal-dialog-centered'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
                <span class="fas fa-briefcase me-2 fs-9"></span>Employment History
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">View and manage employee employment records.</p>
        </div>
        <button type="button" class="btn-close" @click="showEmploymentModal = false"></button>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6 mb-2">
                <label class="form-label">From</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="data.from"
                    type="year"
                    format="YYYY"
                    valueType="format"
                    placeholder="Select From"
                    :inputClass="[`form-control inline-bottom ${error.from ? 'is-invalid-value' :'' }`]"
                    @change="clearError('from')"
                />
                <span v-if="error.from" class="text-danger">{{ error.from }}</span>
            </div>
            <div class="col-md-6 mb-2">
                <label class="form-label">To</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="data.to"
                    type="year"
                    format="YYYY"
                    valueType="format"
                    placeholder="Select To"
                    :inputClass="[`form-control inline-bottom ${error.to ? 'is-invalid-value' :'' }`]"
                    @change="clearError('to')"
                />
                <span v-if="error.to" class="text-danger">{{ error.to }}</span>
            </div>
            <div class="col-md-12 mb-2">
                <label class="form-label">Company<span class="text-danger"> *</span></label>
                <input type="text" 
                    v-model="data.company" 
                    placeholder="Enter Company Name" 
                    class="form-control" 
                    :class="{'is-invalid-value': error.company, 'inline-bottom': true}" 
                    @input="clearError('company')" 
                />
                <span v-if="error.company" class="text-danger">{{ error.company }}</span>
            </div>
            <div class="col-md-12 mb-2">
                <label class="form-label">Address<span class="text-danger"> *</span></label>
                <input
                    type="text" 
                    v-model="data.address" 
                    placeholder="Enter Address"
                    class="form-control" 
                    :class="{'is-invalid-value': error.address, 'inline-bottom': true}" 
                    @input="clearError('address')" 
                />
                <span v-if="error.address" class="text-danger">{{ error.address }}</span>
            </div>
            <div class="col-md-12 mb-2">
                <label class="form-label">Position<span class="text-danger"> *</span></label>
                <input
                    type="text" 
                    v-model="data.position"
                    placeholder="Enter position"  
                    class="form-control" 
                    :class="{'is-invalid-value': error.position, 'inline-bottom': true}" 
                    @input="clearError('position')" 
                />
                <span v-if="error.position" class="text-danger">{{ error.position }}</span>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleEmploymentHistory('employment', data, idacct)">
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
    showEmployment: {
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

const showEmploymentModal = computed({
  get: () => props.showEmployment,
  set: (value) => emit('update:show', value)
});

const validateForm = (type, formData) => {
    const newErrors = {};
    if(type == 'employment'){
        if (!formData.from) newErrors.from = "From is required";
        if (!formData.to) newErrors.to = "To is required";
        if (!formData.company) newErrors.company = "Company is required";
        if (!formData.address) newErrors.address = "Address is required";
        if (!formData.position) newErrors.position = "Position is required";
    }
    return newErrors;
}

const handleEmploymentHistory = (type, field, idacct) => {    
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