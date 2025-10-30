<style scoped>
</style>

<template>
  <modal v-model:show="showEducationalModal" :dialogClass="'modal-dialog-centered'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
                <span class="fas fa-graduation-cap me-2 fs-9"></span>Educational Background
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">View and manage employee educational records.</p>
        </div>
        <button type="button" class="btn-close" @click="showEducationalModal = false"></button>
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
                <label class="form-label">School Level<span class="text-danger"> *</span></label>
                <CSelect v-model="data.lvl"
                    :options="['Primary','Secondary','Tertiary']"
                    :placeholder="'Select School Level'"
                    :validate="error.lvl" />
            </div>
            <div class="col-md-12">
                <label class="form-label">School<span class="text-danger"> *</span></label>
                <div class="form-group">
                    <input type="text" 
                        v-model="data.school" 
                        placeholder="Enter School Name"
                        class="form-control"
                        :class="{'is-invalid-value': error.school, 'inline-bottom': true}" 
                        @input="clearError('school')" 
                    />
                    <span v-if="error.school" class="text-danger">{{ error.school }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleEducationalBackground('education', data, idacct)">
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
    showEducational: {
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

const showEducationalModal = computed({
  get: () => props.showEducational,
  set: (value) => emit('update:show', value)
});

const validateForm = (type, formData) => {
    const newErrors = {};
    if(type == 'education'){
        if (!formData.from) newErrors.from = 'From is required';
        if (!formData.to) newErrors.to = 'To is required';
        if (!formData.lvl) newErrors.lvl = 'School Level is required';
        if (!formData.school) newErrors.school = 'School is required';
    }
    return newErrors;
}

const handleEducationalBackground = (type, field, idacct) => {    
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