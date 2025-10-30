<style scoped>
</style>

<template>
  <modal v-model:show="showAttachmentModal" :dialogClass="'modal-dialog-centered'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
            <span class="fas fa-paperclip me-2 fs-9"></span>Employee Attachment Upload
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Upload and manage employee attachments.</p>
        </div>
        <button type="button" class="btn-close" @click="showAttachmentModal = false"></button>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12 mb-2">
                <div class="form-group">
                    <label class="form-label">Document Type</label>
                    <c-select v-model="data.doctype" searchable :options="[
                        'Marriage Contract',
                        'Barangay Clearance',
                        'Birth Certificate',
                        'Community Tax Certificate',
                        'Diploma',
                        'Drug Test Result',
                        'Employment Contract',
                        'Laboratory Result',
                        'NBI Clearance',
                        'BIR 2316'
                    ]" :placeholder="'Select Document Type'"
                    :validate="error.doctype"
                    @clear-error="clearError('doctype')">
                    </c-select>
                </div>
            </div>
            <div class="col-md-12 mb-2">
                <div class="form-group">
                    <label class="form-label">File</label>
                    <input class="form-control" type="file" id="formFile" ref="fileInput"
                        accept="application/pdf" @change="handleFileUpload">
                    <span v-if="error.file" class="error-message text-danger">{{ error.file }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleAttachment('attachment', data, idacct)">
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

const showAttachmentModal = computed({
  get: () => props.showAllowance,
  set: (value) => emit('update:show', value)
});

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    props.data.file = file || null;
    if (file) {
        clearError('file');
    }
};

const validateForm = (type, formData) => {
    const newErrors = {};
    if(type == 'attachment'){
        if (!formData.doctype) newErrors.doctype = 'Document Type is required';
        if (!formData.file) newErrors.file = 'File is required';
    }
    return newErrors;
}

const handleAttachment = (type, field, idacct) => {    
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