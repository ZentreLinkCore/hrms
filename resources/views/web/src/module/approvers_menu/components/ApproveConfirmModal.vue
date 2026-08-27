<template>
    <Modal :show="show" dialog-class="max-w-sm" @update:show="$emit('update:show', $event)">
        <div class="flex flex-col bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-2xl border border-slate-200/70 dark:border-slate-700/80">
            <!-- Header Icon & Title -->
            <div class="px-6 pt-7 pb-5 text-center">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center mx-auto mb-4 text-emerald-600 dark:text-emerald-400 shadow-inner">
                    <i class="mdi mdi-check-decagram-outline text-3xl leading-none"></i>
                </div>
                <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight">
                    Confirm Approval
                </h3>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 leading-relaxed max-w-xs mx-auto">
                    Are you sure you want to approve {{ itemCount > 1 ? `these ${itemCount} requests` : 'this request' }}? This action will update the filing status.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3 px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30">
                <button
                    type="button"
                    class="flex-1 px-4 py-2.5 text-xs font-bold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all active:scale-[0.97] cursor-pointer"
                    @click="$emit('update:show', false)"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    class="flex-1 px-4 py-2.5 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-500/20 transition-all active:scale-[0.97] cursor-pointer"
                    @click="$emit('confirm')"
                >
                    Yes, Approve
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';

withDefaults(defineProps<{
    show?: boolean;
    itemCount?: number;
}>(), {
    show: false,
    itemCount: 1,
});

defineEmits<{
    (e: 'update:show', val: boolean): void;
    (e: 'confirm'): void;
}>();
</script>
