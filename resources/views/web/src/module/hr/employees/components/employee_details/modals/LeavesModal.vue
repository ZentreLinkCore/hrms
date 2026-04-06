<template>
    <Modal v-model:show="isLeaveModalVisible" dialogClass="max-w-xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-calendar-alt text-indigo-500"></i>
                <span v-if="editingLeaveIndex === 'new'">Add: Leave Entry</span>
                <span v-else-if="editingLeaveIndex !== null">
                    Edit: <span class="text-indigo-600">{{ tempLeaves?.type || 'Leave Entry' }}</span>
                </span>
                <span v-else>Manage Leave Entitlements</span>
            </h3>
            <button type="button" @click="isLeaveModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">

            <!-- Single Edit Mode -->
            <template v-if="editingLeaveIndex !== null">
                <div class="p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-indigo-100 dark:border-indigo-800/50">
                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Leave Type</label>
                            <CSelect 
                                :options="data.options.leaves" 
                                v-model="tempLeaves.idleave" 
                                placeholder="Select Leave" 
                                clearable 
                            />
                        </div>
                        <div class="grid grid-cols-3 gap-4">    
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Entitlement</label>
                                <InputNumber v-model="tempLeaves.entitle" inputId="integeronly" :unstyled="true" placeholder="0"
                                    :pt="{ root: { class: 'w-full' } }"
                                    inputClass="w-full px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-indigo-500 outline-none transition-all text-center font-mono" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Used</label>
                                <div class="px-3 py-2.5 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-xs font-black text-rose-600 dark:text-rose-400 text-center font-mono">
                                    {{ tempLeaves?.used || 0 }}d
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Balance</label>
                                <div class="px-3 py-2.5 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-xs font-black text-emerald-600 dark:text-emerald-400 text-center font-mono">
                                    {{ Math.max(0, (tempLeaves?.entitle || 0) - (tempLeaves?.used || 0)) }}d
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Manage All Mode -->
            <template v-else>
                <div class="space-y-3">
                    <div v-for="(leave, idx) in tempLeaves" :key="idx" 
                        class="flex items-center justify-between p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900/50 hover:border-indigo-100 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center">
                                <i class="fa fa-calendar-alt text-indigo-500"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">{{ leave.type }}</h4>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Entitlement: {{ leave.entitlement }}d</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6">
                            <div class="text-right">
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-0.5">Balance</p>
                                <p class="text-xs font-black text-emerald-600 dark:text-emerald-400 font-mono">{{ leave.balance }}d</p>
                            </div>
                            <button type="button" @click="$emit('edit-single', idx)" class="p-2.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-xl transition-all">
                                <i class="fa fa-pencil-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isLeaveModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveLeaves(tempLeaves)" :disabled="isProcessing" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all flex items-center gap-2 disabled:opacity-70 disabled:cursor-wait">
                <i v-if="isProcessing" class="fa fa-spinner animate-spin"></i>
                {{ isProcessing ? 'Saving...' : 'Save Changes' }}
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { computed } from 'vue';
import Modal from "@/src/components/Modal.vue";
import InputNumber from 'primevue/inputnumber';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    editingLeaveIndex: {
        type: [Number, String],
        default: null
    },
    tempLeaves: {
        type: Object,
        default: () => ({})
    },
    data: {
        type: Object,
        default: () => ({})
    },
    isProcessing: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show', 'save']);

const isLeaveModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const saveLeaves = (value) => {
    emit('save', value);
};
</script>
