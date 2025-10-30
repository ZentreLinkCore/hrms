<style scoped>
</style>

<template>
  <modal v-model:show="showAllowanceModal" :dialogClass="'modal-dialog-centered'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
            <span class="fas fa-coins me-2 fs-9"></span>Employee Allowance Details
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Manage employee allowances.</p>
        </div>
        <button type="button" class="btn-close" @click="showAllowanceModal = false"></button>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <span>Non-Taxable</span>
                    <CSelect
                        v-model="data.idtype"
                        :options="options.allowances ?? []"
                        :placeholder="'Select Allowance'"
                        :validate="error.idtype"
                        @clear-error="clearError('idtype')"
                        searchable />
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <span>Method</span>
                    <CSelect
                        v-model="data.idmethod"
                        :options="options.allowance_method || []"
                        :placeholder="'Select Method'"
                        :validate="error.idmethod"
                        @clear-error="clearError('idmethod')" 
                        searchable />
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <span>Amount</span>
                    <InputNumber
                        v-model="data.amount"
                        :inputClass="[`form-control text-end inline-bottom ${error.amount ? 'is-invalid-value' :'' }`]"
                        :minFractionDigits="2" 
                        :maxFractionDigits="5" fluid
                        @input="clearError('amount')"
                    />
                    <span v-if="error.amount" class="error-message text-danger">{{ error.amount }}</span>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <p>Period</p>
                <div class="d-flex gap-3 mt-3">
                    <div class="form-check">
                        <input type="checkbox" v-model="data.period_arr" class="form-check-input" id="check1H" value="1" @change="clearError('period_arr')">
                        <label class="form-check-label" for="check1HIR">1H</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" v-model="data.period_arr" class="form-check-input" id="check2H" value="2" @change="clearError('period_arr')">
                        <label class="form-check-label" for="check2HIR">2H</label>
                    </div>
                </div>
                <span v-if="error.period_arr" class="error-message text-danger">{{ error.period_arr }}</span>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleAllowance('allowances', data, idacct)">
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
    options: {
        type: Object,
        default: () => ({})
    },
    data: {
        type: Object,
        default: () => ({
            amount: 0.00, period_arr: []
        })
    },
    buttonText: {
        type: String,
        default: 'Submit'
    }
});

const error = ref({});
const emit = defineEmits(['update:show', 'submit']);

const showAllowanceModal = computed({
  get: () => props.showAllowance,
  set: (value) => emit('update:show', value)
});

const validateForm = (type, formData) => {
    const newErrors = {};
    if(type == 'allowances'){
        if (!formData.idtype) newErrors.idtype = 'Non-Taxable is required';
        if (!formData.idmethod) newErrors.idmethod = 'Method is required';
        if (!formData.amount) newErrors.amount = 'Amount is required';
        if (formData.period_arr.length == 0) newErrors.period_arr = 'Period is required';   
    }
    return newErrors;
}

const handleAllowance = (type, field, idacct) => {    
    const validationErrors = validateForm(type, field);
    const isUpdating = props.buttonText == 'Update';
    if (Object.keys(validationErrors).length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before ' + (isUpdating ? 'updating.' : 'submitting.'), 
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