<template>
    <Modal v-model:show="isUploadModalVisible" dialogClass="max-w-xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-cloud-upload-alt text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Upload Document
            </h3>
            <button type="button" @click="isUploadModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 space-y-6">
            <!-- Drag & Drop Zone -->
            <div 
                class="relative border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-3xl p-10 text-center transition-all group hover:border-cyan-500 hover:bg-cyan-50/30 dark:hover:bg-cyan-900/10 cursor-pointer overflow-hidden"
                @click="$refs.fileInput.click()">
                
                <input type="file" ref="fileInput" class="hidden" @change="handleFileUpload" accept=".pdf,.doc,.docx,.jpg,.png">
                
                <div class="space-y-4">
                    <div class="w-16 h-16 bg-cyan-50 dark:bg-cyan-900/20 rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110 group-hover:rotate-3">
                        <i class="fa fa-file-upload text-2xl text-cyan-500"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700 dark:text-white">
                            {{ data.file ? data.file.name : 'Click to upload or drag and drop' }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">PDF, DOC, JPG or PNG (max. 10MB)</p>
                    </div>
                </div>

                <!-- Progress Overlay (Optional) -->
                <div v-if="isUploading" class="absolute inset-0 bg-white/80 dark:bg-slate-900/80 backdrop-blur-sm flex flex-col items-center justify-center p-6 transition-all animate-in fade-in">
                    <div class="w-full max-w-[200px] h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden mb-3">
                        <div class="h-full bg-cyan-500 transition-all duration-300" :style="{ width: uploadProgress + '%' }"></div>
                    </div>
                    <p class="text-[10px] font-bold text-cyan-600 animate-pulse tracking-widest uppercase">Uploading... {{ uploadProgress }}%</p>
                </div>
            </div>

            <!-- Meta Information -->
            <div class="grid grid-cols-1 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Document Type</label>
                    <CSelect 
                        v-model="data.doctype" 
                        :options="[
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
                        ]" 
                        placeholder="Select Document Type" 
                        clearable 
                    />
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" :disabled="isUploading" @click="isUploadModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all disabled:opacity-50 disabled:cursor-not-allowed">Cancel</button>
            <button type="button" :disabled="isUploading" @click="handleUpload" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/20 transition-all flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <i v-if="isUploading" class="fa fa-spinner fa-spin"></i>
                <i v-else class="fa fa-cloud-upload-alt"></i>
                {{ isUploading ? 'Uploading...' : 'Start Upload' }}
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { computed, ref } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    data: {
        type: Object,
        default: () => ({})
    },
    isUploading: {
        type: Boolean,
        default: false
    },
    uploadProgress: {
        type: Number,
        default: 0
    }
});

const emit = defineEmits(['update:show', 'upload']);

const isUploadModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        props.data.file = file;
    }
};

const handleUpload = () => {
    emit('upload');
};
</script>