<template>
    <Modal :show="show" dialog-class="max-w-sm" @update:show="$emit('update:show', $event)">
        <div class="flex flex-col bg-white dark:bg-slate-800 rounded-2xl overflow-hidden">
            <div class="p-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center mx-auto mb-4">
                    <i class="mdi mdi-help-circle-outline text-amber-600 dark:text-amber-400 text-3xl leading-none"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-1">Are you sure?</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    You want to approve {{ itemCount > 1 ? `these ${itemCount} requests` : 'this request' }}?
                </p>
            </div>
            <div class="flex items-center gap-3 px-5 py-4 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20">
                <button
                    type="button"
                    class="flex-1 px-4 py-2 text-xs font-semibold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 transition-all"
                    @click="$emit('update:show', false)"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    class="flex-1 px-4 py-2 text-xs font-semibold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition-all"
                    @click="$emit('confirm')"
                >
                    Yes, Approve
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from '@/src/components/Modal.vue';

defineProps({
    show:      { type: Boolean, default: false },
    itemCount: { type: Number, default: 1 },
});

defineEmits(['update:show', 'confirm']);
</script>
