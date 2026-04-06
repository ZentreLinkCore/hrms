<template>
    <Modal v-model:show="isEducationModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-graduation-cap text-emerald-500"></i>
                Manage Educational Background
            </h3>
            <button type="button" @click="isEducationModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">
            <div v-for="(edu, index) in tempEducation" :key="index" 
                class="relative p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200/50 dark:hover:shadow-none">
                
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-7 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Institution / School Name</label>
                        <input v-model="edu.school" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                    </div>
                    <div class="col-span-5 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Education Level</label>
                        <select v-model="edu.lvl" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="" disabled>Select Level</option>
                            <option v-for="l in ['Elementary', 'Secondary', 'Tertiary', 'Vocational', 'Masteral', 'Doctorate']" :key="l" :value="l">{{ l }}</option>
                        </select>
                    </div>
                    <div class="col-span-11 grid grid-cols-2 gap-4 mt-2">
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">From Year</label>
                            <input v-model="edu.from" type="text" placeholder="e.g. 2012" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">To Year</label>
                            <input v-model="edu.to" type="text" placeholder="e.g. 2016" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                        </div>
                    </div>
                    <div class="col-span-1 pb-1 flex justify-center items-end">
                        <button type="button" @click="removeEducationRow(index)" class="p-2.5 text-slate-300 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-xl transition-all">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" @click="addEducationRow" class="w-full py-4 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-slate-400 hover:text-emerald-600 hover:border-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-all flex items-center justify-center gap-2">
                <i class="fa fa-plus"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Add Education Record</span>
            </button>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isEducationModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveEducation" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all">Save Changes</button>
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
    tempEducation: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['update:show', 'save', 'add-row', 'remove-row']);

const isEducationModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const addEducationRow = () => emit('add-row');
const removeEducationRow = (index) => emit('remove-row', index);
const saveEducation = () => emit('save');
</script>