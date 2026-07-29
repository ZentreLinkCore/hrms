<template>
    <Modal v-model:show="isModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-upload text-cyan-600 dark:text-cyan-400 text-sm"></i>
                </div>
                Upload Overtime Rates
            </h3>
            <button type="button" @click="isModalVisible = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <i class="fa fa-times text-sm"></i>
            </button>
        </div>

        <div class="px-6 py-6 space-y-4 text-left">
            <div
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false"
                @drop.prevent="handleDrop"
                :class="[
                    'border-2 border-dashed rounded-2xl p-8 text-center transition-all cursor-pointer',
                    isDragging ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-900/20' : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 hover:border-cyan-400'
                ]"
                @click="triggerFileInput"
            >
                <input
                    type="file"
                    ref="fileInputRef"
                    accept=".csv, .xls, .xlsx"
                    class="hidden"
                    @change="handleFileSelect"
                />

                <div class="w-12 h-12 rounded-full bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 flex items-center justify-center mx-auto mb-3">
                    <i class="fa fa-cloud-upload-alt text-xl"></i>
                </div>
                
                <p class="text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    {{ selectedFile ? selectedFile.name : 'Click to upload or drag & drop' }}
                </p>
                <p class="text-[10px] text-slate-400">
                    Supports .CSV, .XLS, .XLSX files up to 10MB
                </p>
            </div>

            <div v-if="selectedFile" class="flex items-center justify-between p-3 rounded-xl bg-slate-100 dark:bg-slate-700/50 text-xs">
                <div class="flex items-center gap-2 truncate">
                    <i class="fa fa-file-excel text-emerald-500"></i>
                    <span class="font-medium text-slate-700 dark:text-slate-200 truncate">{{ selectedFile.name }}</span>
                </div>
                <button @click.stop="selectedFile = null" class="text-slate-400 hover:text-rose-500 transition-colors">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <button
                type="button"
                @click="downloadTemplate"
                class="px-3.5 py-2 rounded-xl text-xs font-bold text-cyan-600 dark:text-cyan-400 bg-cyan-50 dark:bg-cyan-900/20 hover:bg-cyan-100 dark:hover:bg-cyan-900/40 transition-all flex items-center gap-1.5 cursor-pointer"
            >
                <i class="fa fa-download"></i>
                Template
            </button>

            <div class="flex items-center gap-2">
                <button type="button" @click="isModalVisible = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                    Cancel
                </button>
                <button
                    type="button"
                    :disabled="!selectedFile || isUploading"
                    @click="handleUpload"
                    class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 shadow-md shadow-cyan-600/20 transition-all flex items-center gap-2 disabled:opacity-60 cursor-pointer"
                >
                    <i v-if="isUploading" class="fa fa-spinner animate-spin"></i>
                    <span>{{ isUploading ? 'Uploading...' : 'Upload File' }}</span>
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import { useOvertimeRatesApi } from '../api/overtime_rates.api';
import * as XLSX from 'xlsx';

const props = defineProps<{
    show: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:show', val: boolean): void;
    (e: 'uploaded'): void;
}>();

const isModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const isDragging = ref(false);
const isUploading = ref(false);
const selectedFile = ref<File | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);

function triggerFileInput() {
    fileInputRef.value?.click();
}

function handleFileSelect(event: Event) {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        selectedFile.value = target.files[0];
    }
}

function handleDrop(event: DragEvent) {
    isDragging.value = false;
    if (event.dataTransfer?.files && event.dataTransfer.files.length > 0) {
        selectedFile.value = event.dataTransfer.files[0];
    }
}

function downloadTemplate() {
    const templateData = [
        {
            'Code': 'OT01',
            'Description': 'Regular Overtime 125%',
            'Rate': 1.25,
            'Transaction Class': 'Regular Overtime',
            'Chart of Account': '5010-01 Overtime Expense',
            'Status': 'Active'
        }
    ];

    const worksheet = XLSX.utils.json_to_sheet(templateData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Overtime Rates Template');
    XLSX.writeFile(workbook, 'Overtime_Rates_Template.xlsx');
}

async function handleUpload() {
    if (!selectedFile.value) return;
    isUploading.value = true;
    try {
        const api = useOvertimeRatesApi();
        await api.uploadOvertimeRates(selectedFile.value);
        selectedFile.value = null;
        isModalVisible.value = false;
        emit('uploaded');
    } catch (error) {
        console.error('Failed to upload file:', error);
    } finally {
        isUploading.value = false;
    }
}
</script>
