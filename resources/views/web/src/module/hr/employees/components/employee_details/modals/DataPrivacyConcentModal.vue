<template>
<Modal v-model:show="isPrivacyModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                    <i class="fa fa-shield-alt text-emerald-600 dark:text-emerald-400"></i>
                </div>
                Data Privacy Consent
            </h3>
            <button type="button" @click="isPrivacyModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>
        
        <div class="px-6 py-6 space-y-6 bg-white dark:bg-slate-900">
            <p class="text-xs text-slate-500 leading-relaxed">Update the employee's Data Privacy Act (DPA) consent status and upload their signed agreement document.</p>

            <div class="space-y-3">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Has Consented?</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all"
                        :class="editPrivacyForm.isprivacy ? 'border-emerald-500 bg-emerald-50/50 dark:bg-emerald-900/10' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                        <input type="radio" v-model="editPrivacyForm.isprivacy" :value="true" class="w-4 h-4 text-emerald-600 focus:ring-emerald-600 border-slate-300 bg-white">
                        <span class="text-sm font-semibold" :class="editPrivacyForm.isprivacy ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-700 dark:text-slate-300'">Yes, Consented</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all"
                        :class="!editPrivacyForm.isprivacy ? 'border-slate-400 bg-slate-50/50 dark:bg-slate-800' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                        <input type="radio" v-model="editPrivacyForm.isprivacy" :value="false" class="w-4 h-4 text-slate-600 focus:ring-slate-600 border-slate-300 bg-white">
                        <span class="text-sm font-semibold" :class="!editPrivacyForm.isprivacy ? 'text-slate-900 dark:text-white' : 'text-slate-700 dark:text-slate-300'">No Consent</span>
                    </label>
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Consent Document (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 dark:border-slate-600 border-dashed rounded-xl hover:border-emerald-500 dark:hover:border-emerald-500 transition-colors bg-slate-50 dark:bg-slate-800/30 cursor-pointer" @click="$refs.privacyFileInput.click()">
                    <div class="space-y-1 text-center">
                        <i class="fa fa-cloud-upload-alt px-3 py-2 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-full text-2xl mb-2 inline-block"></i>
                        <div class="flex text-sm text-slate-600 dark:text-slate-400 justify-center">
                            <span class="relative font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-emerald-500">
                                <span>{{ editPrivacyForm.file ? editPrivacyForm.file.name : 'Upload signed consent' }}</span>
                                <input id="privacy-file-upload" name="privacy-file-upload" type="file" class="sr-only" ref="privacyFileInput" @change="handlePrivacyFileChange" accept=".pdf,.png,.jpg,.jpeg">
                            </span>
                        </div>
                        <p class="text-[10px] text-slate-500">PDF, PNG, JPG up to 5MB</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isPrivacyModalVisible = false" class="px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">Cancel</button>
            <button type="button" @click="savePrivacyConsent" :disabled="isUpdatingPrivacy" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all flex items-center gap-2 disabled:opacity-70">
                <i v-if="isUpdatingPrivacy" class="fa fa-spinner animate-spin"></i>
                Save Consent
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, watch } from 'vue';
import Modal from "@/src/components/Modal.vue";
import Swal from 'sweetalert2';
import { useEmployeesApi } from '../../../api/employees.api';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    privacyData: {
        type: Object,
        default: () => ({
            isprivacy: false,
            fileName: null
        })
    },
    employeeId: {
        type: Number,
        default: null
    }
});

const emit = defineEmits(['update:show', 'success']);

const apiRequest = useEmployeesApi();
const isPrivacyModalVisible = ref(false);
const isUpdatingPrivacy = ref(false);
const privacyFileInput = ref(null);
const editPrivacyForm = ref({
    isprivacy: false,
    file: null
});

// Sync visibility with prop
watch(() => props.show, (newVal) => {
    isPrivacyModalVisible.value = newVal;
    if (newVal) {
        editPrivacyForm.value = {
            isprivacy: props.privacyData.isprivacy,
            file: null
        };
    }
});

// Sync prop with visibility
watch(isPrivacyModalVisible, (newVal) => {
    emit('update:show', newVal);
});

const handlePrivacyFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        editPrivacyForm.value.file = file;
    }
};

const savePrivacyConsent = async () => {
    isUpdatingPrivacy.value = true;
    try {
        const formData = new FormData();
        formData.append('id', props.employeeId);
        formData.append('isprivacy', editPrivacyForm.value.isprivacy);
        if (editPrivacyForm.value.file) {
            formData.append('file', editPrivacyForm.value.file);
        }

        const res = await apiRequest.updatePrivacyConsent(formData);
        
        Swal.fire({
            icon: 'success',
            title: 'Consent Updated',
            text: 'Data privacy consent applied successfully.',
            confirmButtonColor: '#059669' // emerald-600
        });
        
        emit('success', { 
            isprivacy: res.data.isprivacy,
            fileName: res.data.fileName
        });
        isPrivacyModalVisible.value = false;
    } catch (error) {
        Swal.fire("Error", "Failed to update consent.", "error");
    } finally {
        isUpdatingPrivacy.value = false;
    }
};
</script>