<template>
    <Modal v-model:show="isWorkHistoryModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-building text-indigo-500"></i>
                Manage Work History
            </h3>
            <button type="button" @click="isWorkHistoryModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">
            <div v-for="(job, index) in tempWorkHistory" :key="index" 
                class="relative p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200/50 dark:hover:shadow-none">
                
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-6 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Company Name</label>
                        <input v-model="job.company" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                    </div>
                    <div class="col-span-6 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Position / Title</label>
                        <input v-model="job.position" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                    </div>
                    <div class="col-span-11 grid grid-cols-2 gap-4 mt-2">
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">From (e.g. June 2018)</label>
                            <input v-model="job.from" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">To (e.g. Present)</label>
                            <input v-model="job.to" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                        </div>
                    </div>
                    <div class="col-span-1 pb-1 flex justify-center items-end">
                        <button type="button" @click="removeWorkHistoryRow(index)" class="p-2.5 text-slate-300 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-xl transition-all">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" @click="addWorkHistoryRow" class="w-full py-4 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-slate-400 hover:text-indigo-600 hover:border-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/10 transition-all flex items-center justify-center gap-2">
                <i class="fa fa-plus"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Add Work Experience</span>
            </button>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isWorkHistoryModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveWorkHistory" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>
</template>

<script setup>
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    tempWorkHistory: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['update:show', 'save', 'add-row', 'remove-row']);

const isWorkHistoryModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const addWorkHistoryRow = () => emit('add-row');
const removeWorkHistoryRow = (index) => emit('remove-row', index);
const saveWorkHistory = () => emit('save');
</script>