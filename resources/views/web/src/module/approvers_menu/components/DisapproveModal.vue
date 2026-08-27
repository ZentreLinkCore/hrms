<template>
    <Modal :show="show" dialog-class="max-w-md" @update:show="$emit('update:show', $event)">
        <div class="flex flex-col bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-2xl border border-slate-200/70 dark:border-slate-700/80">
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700/80 bg-rose-50/40 dark:bg-rose-950/20 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/60 border border-rose-200/60 dark:border-rose-800/40 flex items-center justify-center text-rose-600 dark:text-rose-400">
                        <i class="mdi mdi-close-circle-outline text-xl leading-none"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                            Reason for Disapproval
                        </h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            {{ itemCount > 1 ? `${itemCount} requests selected` : 'Provide remarks for the applicant' }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all cursor-pointer"
                    @click="$emit('update:show', false)"
                >
                    <i class="mdi mdi-close text-lg leading-none"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-3">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                    Disapproval Reason <span class="text-rose-500">*</span>
                </label>
                <textarea
                    :value="reason"
                    rows="4"
                    placeholder="State the reason why this application is being disapproved..."
                    class="w-full px-3.5 py-3 text-xs sm:text-sm border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900/60 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 transition-all outline-none resize-none"
                    @input="$emit('update:reason', ($event.target as HTMLTextAreaElement).value)"
                ></textarea>
                <div class="flex items-center justify-between text-[11px] text-slate-400 dark:text-slate-500">
                    <span>A clear explanation helps the employee rectify their filing.</span>
                    <span>{{ reason.length }} chars</span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 shrink-0">
                <button
                    type="button"
                    class="px-4 py-2.5 text-xs font-bold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all active:scale-[0.97] cursor-pointer"
                    @click="$emit('update:show', false)"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    class="px-4 py-2.5 text-xs font-bold rounded-xl bg-rose-600 hover:bg-rose-700 text-white shadow-md shadow-rose-500/20 transition-all disabled:opacity-40 disabled:cursor-not-allowed active:scale-[0.97] cursor-pointer"
                    :disabled="!reason.trim()"
                    @click="$emit('confirm')"
                >
                    Confirm Disapproval
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';

withDefaults(defineProps<{
    show?: boolean;
    reason?: string;
    itemCount?: number;
}>(), {
    show: false,
    reason: '',
    itemCount: 1,
});

defineEmits<{
    (e: 'update:show', val: boolean): void;
    (e: 'update:reason', val: string): void;
    (e: 'confirm'): void;
}>();
</script>
