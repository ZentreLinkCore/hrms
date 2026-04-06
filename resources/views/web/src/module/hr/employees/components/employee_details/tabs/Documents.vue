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
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                <i class="far fa-plus w-4 h-4"></i>
                Upload
            </button>
        </div>

        <div class="space-y-3">
            <div v-for="doc in documents" :key="doc.name"
                class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-cyan-300 dark:hover:border-cyan-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-all group cursor-pointer">
                <div
                    class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-file-pdf text-2xl text-red-500"></i>
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ doc.name }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        {{ doc.size }} • {{ doc.date }}
                    </p>
                </div>

                <span
                    class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">
                    {{ doc.category }}
                </span>

                <div class="flex items-center gap-1 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                    <button
                        class="p-2 text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-900/30 rounded-lg transition-colors">
                        <i class="fa fa-download"></i>
                    </button>
                    <button
                        class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
                        <i class="fa fa-eye"></i>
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
    </div>

    <!-- Upload Modal -->
    <AttachmentModal 
        v-model:show="isUploadModalVisible"
        :data="uploadForm"
        @upload="saveUpload"
    />
</template>

<script setup>
import { ref } from 'vue';
import AttachmentModal from "../modals/AttachmentModal.vue";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    }
});

// Document Upload State
const isUploadModalVisible = ref(false);
const uploadForm = ref({
    file: null,
    category: '',
    name: ''
});

// Mockup Data (Ideally should come from data prop in the future)
const documents = ref([
    { name: 'Employment Contract', type: 'PDF', size: '2.4 MB', date: 'Mar 15, 2022', category: 'Contract' },
    { name: 'NDA Agreement', type: 'PDF', size: '1.1 MB', date: 'Mar 15, 2022', category: 'Legal' },
    { name: 'Performance Review 2025', type: 'PDF', size: '856 KB', date: 'Jan 20, 2025', category: 'Review' },
    { name: 'Benefits Enrollment Form', type: 'PDF', size: '1.8 MB', date: 'Jan 5, 2025', category: 'Benefits' },
    { name: 'Tax Form 2316', type: 'PDF', size: '245 KB', date: 'Feb 1, 2025', category: 'Tax' },
]);

const saveUpload = () => {
    // Simulated upload logic
    console.log("Uploading file:", uploadForm.value);
    
    // Reset form
    uploadForm.value = { file: null, category: '', name: '' };
    isUploadModalVisible.value = false;
    
    // In a real app, you'd trigger an API call and then update the 'documents' list
};
</script>