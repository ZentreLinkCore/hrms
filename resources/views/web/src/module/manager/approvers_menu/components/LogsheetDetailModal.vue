<template>
    <Modal :show="show" dialog-class="max-w-lg" @update:show="$emit('update:show', $event)">
        <div v-if="item" class="flex flex-col max-h-[85vh] rounded-2xl overflow-hidden bg-white dark:bg-slate-800">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-violet-50 dark:bg-violet-900/30 flex items-center justify-center">
                        <i class="mdi mdi-clock-check-outline text-violet-600 dark:text-violet-400 text-base leading-none"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Log Sheet Details</h3>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ item.docnumber }}</p>
                    </div>
                </div>
                <button
                    type="button"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all"
                    @click="$emit('update:show', false)"
                >
                    <i class="mdi mdi-close text-lg leading-none"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-5 space-y-4 scrollbar">
                <div class="flex items-center gap-3 px-4 py-3 rounded-xl border" :class="statusBannerClass(item.status)">
                    <i class="mdi text-xl leading-none" :class="statusIconClass(item.status)"></i>
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider">{{ statusLabel(item.status) }}</p>
                        <p class="text-[10px] mt-0.5 opacity-75">Awaiting manager review</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider mb-0.5">Employee</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ item.employee }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider mb-0.5">Date</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ item.date }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider mb-0.5">Actual Time Logs</p>
                        <p class="text-sm font-mono font-semibold text-slate-700 dark:text-slate-200">{{ item.actuallogs }}</p>
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider mb-1.5">Reason</p>
                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ item.remarks }}</p>
                </div>
            </div>

            <div
                v-if="item.pending === 1"
                class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/60 flex justify-end gap-2 bg-slate-50/50 dark:bg-slate-900/20 shrink-0"
            >
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800/50 text-rose-600 dark:text-rose-400 text-xs font-semibold rounded-xl hover:bg-rose-100 transition-all"
                    @click="$emit('disapprove', item.id)"
                >
                    <i class="mdi mdi-close text-sm leading-none"></i>Disapprove
                </button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-all"
                    @click="$emit('approve', item.id)"
                >
                    <i class="mdi mdi-check text-sm leading-none"></i>Approve
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from '@/src/components/Modal.vue';

defineProps({
    show: { type: Boolean, default: false },
    item: { type: Object, default: null },
});

defineEmits(['update:show', 'approve', 'disapprove']);

const statusLabel = (s) => (s === 1 ? 'Approved' : s === 2 ? 'Disapproved' : 'Pending');
const statusBannerClass = (s) =>
    s === 1
        ? 'bg-emerald-50 border-emerald-200 text-emerald-700 dark:bg-emerald-900/20 dark:border-emerald-700/50'
        : s === 2
            ? 'bg-rose-50 border-rose-200 text-rose-700 dark:bg-rose-900/20 dark:border-rose-700/50'
            : 'bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-900/20 dark:border-amber-700/50';
const statusIconClass = (s) =>
    s === 1 ? 'mdi-check-circle text-emerald-600' : s === 2 ? 'mdi-close-circle text-rose-600' : 'mdi-clock-outline text-amber-600';
</script>

<style scoped>
.scrollbar { scrollbar-width: thin; scrollbar-color: rgba(99,102,241,0.2) transparent; }
.scrollbar::-webkit-scrollbar { width: 4px; }
</style>
