<template>
    <Modal :show="show" dialog-class="max-w-md" @update:show="$emit('update:show', $event)">
        <div class="flex flex-col bg-white dark:bg-slate-800 rounded-2xl overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center">
                        <i class="mdi mdi-close-circle-outline text-rose-600 dark:text-rose-400 text-base leading-none"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Reason for Disapproval</h3>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">
                            {{ itemCount > 1 ? `${itemCount} requests selected` : 'Please provide a reason' }}
                        </p>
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

            <div class="p-5">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1.5">
                    Disapproval Reason <span class="text-rose-500">*</span>
                </label>
                <textarea
                    :value="reason"
                    rows="4"
                    placeholder="Enter reason for disapproval..."
                    class="w-full px-3 py-2.5 text-sm border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 transition-all outline-none resize-none"
                    @input="$emit('update:reason', $event.target.value)"
                ></textarea>
            </div>

            <div class="flex items-center justify-between gap-3 px-5 py-4 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20 shrink-0">
                <button
                    type="button"
                    class="px-4 py-2 text-xs font-semibold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                    @click="$emit('update:show', false)"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    class="px-4 py-2 text-xs font-semibold rounded-xl bg-rose-600 hover:bg-rose-700 text-white shadow-sm shadow-rose-500/20 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="!reason.trim()"
                    @click="$emit('confirm')"
                >
                    Confirm Disapproval
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from '@/src/components/Modal.vue';

defineProps({
    show:      { type: Boolean, default: false },
    reason:    { type: String, default: '' },
    itemCount: { type: Number, default: 1 },
});

defineEmits(['update:show', 'update:reason', 'confirm']);
</script>
