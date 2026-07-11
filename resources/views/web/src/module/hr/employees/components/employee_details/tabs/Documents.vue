<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/50">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                    <i class="fa fa-file-alt text-rose-600 dark:text-rose-400"></i>
                </div>
                Documents
            </h2>

            <button @click="isUploadModalVisible = true"
                class="inline-flex cursor-pointer items-center gap-1.5 px-2.5 py-1.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                <i class="far fa-plus w-4 h-4"></i>
                Upload
            </button>
        </div>

        <div class="space-y-3">
            <div v-for="doc in documents" :key="doc.id"
                class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-cyan-300 dark:hover:border-cyan-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-all group cursor-pointer">
                <div
                    class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
                    :class="getFileIconDetails(doc.filename).bgClass">
                    <i class="text-2xl" :class="[getFileIconDetails(doc.filename).icon, getFileIconDetails(doc.filename).iconClass]"></i>
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ doc.doc_type }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-mono truncate">
                        {{ doc.filename }} • {{ formatDate(doc.created_at) }}
                    </p>
                </div>

                <span
                    class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">
                    {{ doc.doc_type }}
                </span>

                <div class="flex items-center gap-1 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                    <button @click.stop="downloadFile(doc)"
                        class="p-2 text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-900/30 rounded-lg transition-colors"
                        title="Download Document">
                        <i class="fa fa-download"></i>
                    </button>
                    <button @click.stop="viewFile(doc)"
                        class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                        title="View Document">
                        <i class="fa fa-eye"></i>
                    </button>
                    <button @click.stop="deleteDoc(doc)"
                        class="p-2 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/30 rounded-lg transition-colors"
                        title="Delete Document">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="documents.length === 0" class="flex flex-col items-center justify-center py-12 text-slate-400">
                <div class="w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-800/50 flex items-center justify-center mb-4">
                    <i class="fa fa-folder-open text-2xl opacity-20"></i>
                </div>
                <p class="text-sm font-medium">No documents found</p>
                <p class="text-xs opacity-60">Upload files to get started</p>
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="currentAttachments?.last_page > 1" class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-700/50 mt-4">
            <p class="text-xs text-slate-500">
                Showing {{ currentAttachments.from }} to {{ currentAttachments.to }} of {{ currentAttachments.total }} documents
            </p>
            <div class="flex gap-2">
                <button 
                    @click="goToPage(currentAttachments.current_page - 1)"
                    :disabled="currentAttachments.current_page === 1"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                    Previous
                </button>
                <button 
                    @click="goToPage(currentAttachments.current_page + 1)"
                    :disabled="currentAttachments.current_page === currentAttachments.last_page"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                    Next
                </button>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <AttachmentModal 
        v-model:show="isUploadModalVisible"
        :data="uploadForm"
        :is-uploading="isUploading"
        :upload-progress="uploadProgress"
        @upload="saveUpload"
    />

    <!-- Preview Modal -->
    <Modal v-model:show="isPreviewModalVisible" dialogClass="max-w-4xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i :class="[getFileIconDetails(activeDoc?.filename).icon, getFileIconDetails(activeDoc?.filename).iconClass]"></i>
                {{ activeDoc?.doc_type }}
            </h3>
            <button type="button" @click="isPreviewModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="p-6 bg-slate-50 dark:bg-slate-900 flex items-center justify-center min-h-[400px]">
            <template v-if="activeDoc">
                <!-- PDF Preview -->
                <iframe v-if="getFileExtension(activeDoc.filename) === 'pdf'" 
                    :src="'/attachments/' + activeDoc.filename" 
                    class="w-full h-[75vh] border-0 rounded-2xl bg-white shadow-inner">
                </iframe>

                <!-- Image Preview -->
                <div v-else-if="['png', 'jpg', 'jpeg', 'gif', 'webp'].includes(getFileExtension(activeDoc.filename))" 
                    class="max-w-full max-h-[75vh] overflow-auto flex items-center justify-center p-2">
                    <img :src="'/attachments/' + activeDoc.filename" 
                        class="max-w-full max-h-[70vh] object-contain rounded-xl shadow-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950" 
                        alt="Document Preview" />
                </div>

                <!-- Fallback / Unsupported Preview -->
                <div v-else class="flex flex-col items-center justify-center py-10 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-cyan-50 dark:bg-cyan-950 flex items-center justify-center mb-4 border border-cyan-100 dark:border-cyan-900/50">
                        <i class="text-2xl" :class="[getFileIconDetails(activeDoc.filename).icon, getFileIconDetails(activeDoc.filename).iconClass]"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mb-1">Preview not supported for this format</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 max-w-sm mb-6 leading-relaxed">
                        To view this document, please download and open it using an appropriate viewer on your device.
                    </p>
                    <button @click="downloadFile(activeDoc)" 
                        class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-cyan-600/20">
                        Download File
                    </button>
                </div>
            </template>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useToast } from 'vue-toastification';
import { useEmployeesApi } from '../../../api/employees.api';
import { useEmployeesDetails } from '../../../composables/useEmployeesDetails';
import { confirmAlert } from '@/src/utils/confirmAlert';
import AttachmentModal from "../modals/AttachmentModal.vue";
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['success']);

const toast = useToast();
const apiRequest = useEmployeesApi();
const { changePage } = useEmployeesDetails();

// Document State & Pagination Overrides
const localAttachments = ref(null);

const currentAttachments = computed(() => {
    return localAttachments.value || props.data?.attachments;
});

const documents = computed(() => {
    return currentAttachments.value?.data || [];
});

const goToPage = async (page) => {
    try {
        const response = await changePage(page, 'attachment', props.data.employee.id);
        localAttachments.value = response;
    } catch (err) {
        console.error("Pagination error:", err);
        toast.error("Failed to load documents page");
    }
};

// Document Upload State
const isUploadModalVisible = ref(false);
const isUploading = ref(false);
const uploadProgress = ref(0);
const uploadForm = ref({
    file: null,
    doctype: ''
});

const saveUpload = async () => {
    if (!uploadForm.value.doctype || !uploadForm.value.file) {
        toast.warning("Please select a document type and a file to upload.");
        return;
    }

    const formData = new FormData();
    formData.append('id', props.data.employee.id);
    formData.append('empid', props.data.employee.empid);
    formData.append('doctype', uploadForm.value.doctype);
    formData.append('file', uploadForm.value.file);

    isUploading.value = true;
    uploadProgress.value = 30;

    try {
        const res = await apiRequest.uploadAttachment(formData);
        uploadProgress.value = 100;
        toast.success(res.message || 'Document uploaded successfully');
        
        // Reset form
        uploadForm.value = { file: null, doctype: '' };
        isUploadModalVisible.value = false;
        
        // Refresh documents list
        await goToPage(1);
        emit('success');
    } catch (err) {
        console.error("Upload error:", err);
        toast.error(err?.response?.data?.message || err?.message || 'Failed to upload document');
    } finally {
        isUploading.value = false;
        uploadProgress.value = 0;
    }
};

const deleteDoc = async (doc) => {
    const isConfirmed = await confirmAlert({
        type: 'danger',
        title: 'Delete Document',
        message: `Are you sure you want to delete the document <b>${doc.doc_type}</b>? This action cannot be undone.`,
        confirmText: 'Yes, delete it!',
        cancelText: 'Cancel'
    });

    if (isConfirmed) {
        try {
            const res = await apiRequest.deleteAttachment(doc.id);
            toast.success(res.message || 'Document deleted successfully');
            
            // Refresh documents list
            await goToPage(currentAttachments.value?.current_page || 1);
            emit('success');
        } catch (err) {
            console.error("Delete error:", err);
            toast.error(err?.response?.data?.message || err?.message || 'Failed to delete document');
        }
    }
};

const downloadFile = (doc) => {
    const link = document.createElement('a');
    link.href = '/attachments/' + doc.filename;
    link.download = doc.filename;
    link.click();
};

const isPreviewModalVisible = ref(false);
const activeDoc = ref(null);

const viewFile = (doc) => {
    activeDoc.value = doc;
    isPreviewModalVisible.value = true;
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

const getFileExtension = (filename) => {
    if (!filename) return '';
    return filename.split('.').pop().toLowerCase();
};

const getFileIconDetails = (filename) => {
    const ext = getFileExtension(filename);
    switch (ext) {
        case 'pdf':
            return {
                icon: 'fa fa-file-pdf',
                bgClass: 'bg-rose-100 dark:bg-rose-900/10 border border-rose-200/50 dark:border-rose-800/30',
                iconClass: 'text-rose-600 dark:text-rose-400'
            };
        case 'doc':
        case 'docx':
            return {
                icon: 'fa fa-file-word',
                bgClass: 'bg-blue-100 dark:bg-blue-900/10 border border-blue-200/50 dark:border-blue-800/30',
                iconClass: 'text-blue-600 dark:text-blue-400'
            };
        case 'xls':
        case 'xlsx':
            return {
                icon: 'fa fa-file-excel',
                bgClass: 'bg-emerald-100 dark:bg-emerald-900/10 border border-emerald-200/50 dark:border-emerald-800/30',
                iconClass: 'text-emerald-600 dark:text-emerald-400'
            };
        case 'png':
        case 'jpg':
        case 'jpeg':
        case 'gif':
        case 'webp':
            return {
                icon: 'fa fa-file-image',
                bgClass: 'bg-violet-100 dark:bg-violet-900/10 border border-violet-200/50 dark:border-violet-800/30',
                iconClass: 'text-violet-600 dark:text-violet-400'
            };
        default:
            return {
                icon: 'fa fa-file-alt',
                bgClass: 'bg-slate-100 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800/30',
                iconClass: 'text-slate-600 dark:text-slate-400'
            };
    }
};
</script>