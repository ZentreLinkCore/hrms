<template>
    <Modal v-model:show="isModalVisible" dialogClass="max-w-xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-graduation-cap text-emerald-500"></i>
                <span v-if="editingIndex === 'new'">Add: Education Record</span>
                <span v-else>
                    Edit: <span class="text-emerald-600">{{ tempData?.school || 'Education Record' }}</span>
                </span>
            </h3>
            <button type="button" @click="isModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">
            <!-- Validation Error -->
            <div v-if="validationError" class="px-4 py-2.5 rounded-xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800/50 text-xs font-bold text-rose-600 dark:text-rose-400 flex items-center gap-2">
                <i class="fa fa-exclamation-circle"></i>
                {{ validationError }}
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-emerald-100 dark:border-emerald-800/50">
                <div class="grid grid-cols-1 gap-5">
                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-7 space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Institution / School Name</label>
                            <input v-model="tempData.school" type="text" placeholder="e.g. University of the Philippines"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                        </div>
                        <div class="col-span-5 space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Education Level</label>
                            <select v-model="tempData.lvl" 
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                                <option value="" disabled>Select Level</option>
                                <option v-for="l in educationLevels" :key="l" :value="l">{{ l }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">From Year</label>
                            <input v-model.number="tempData.from" type="number" min="1950" max="2099" placeholder="e.g. 2012"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">To Year</label>
                            <input v-model.number="tempData.to" type="number" min="1950" max="2099" placeholder="e.g. 2016"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="handleSave" :disabled="isProcessing" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all flex items-center gap-2 disabled:opacity-70 disabled:cursor-wait">
                <i v-if="isProcessing" class="fa fa-spinner animate-spin"></i>
                {{ isProcessing ? 'Saving...' : 'Save Changes' }}
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';

const educationLevels = ['Elementary', 'Secondary', 'Tertiary', 'Vocational', 'Masteral', 'Doctorate'];

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    editingIndex: {
        type: [Number, String],
        default: null
    },
    tempData: {
        type: Object,
        default: () => ({})
    },
    isProcessing: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show', 'save']);

const validationError = ref('');

const isModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const handleSave = () => {
    validationError.value = '';
    
    if (!props.tempData?.school?.trim()) {
        validationError.value = 'Please enter the school/institution name.';
        return;
    }
    if (!props.tempData?.lvl) {
        validationError.value = 'Please select the education level.';
        return;
    }
    if (!props.tempData?.from || props.tempData.from < 1950 || props.tempData.from > 2099) {
        validationError.value = 'Please enter a valid start year (1950–2099).';
        return;
    }
    if (!props.tempData?.to || props.tempData.to < 1950 || props.tempData.to > 2099) {
        validationError.value = 'Please enter a valid end year (1950–2099).';
        return;
    }
    if (props.tempData.to < props.tempData.from) {
        validationError.value = 'End year cannot be earlier than start year.';
        return;
    }
    
    emit('save', props.tempData);
};
</script>