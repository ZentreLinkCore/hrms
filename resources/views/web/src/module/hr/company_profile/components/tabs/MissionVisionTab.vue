<template>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Corporate Mission -->
        <article class="relative rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden flex flex-col">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center">
                    <i class="mdi mdi-bullseye-arrow text-emerald-600 dark:text-emerald-400 text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                        Corporate Mission Statement
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Core operational purpose, objectives, and institutional philosophy
                    </p>
                </div>
            </div>

            <div class="p-5 flex-1 flex flex-col justify-between">
                <!-- Edit Mode Textarea -->
                <div v-if="canEdit" class="flex-1 flex flex-col">
                    <textarea
                        v-model="edit.mission"
                        maxlength="1000"
                        rows="6"
                        placeholder="Enter corporate mission statement..."
                        class="w-full p-4 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs text-slate-700 dark:text-slate-300 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all leading-relaxed resize-y min-h-35 outline-none shadow-2xs"
                    ></textarea>
                    <p class="text-[10px] font-mono text-slate-400 dark:text-slate-500 mt-2.5 text-right">
                        {{ (edit.mission || "").length }} / 1000 characters
                    </p>
                </div>

                <!-- View Mode Display -->
                <div v-else class="flex-1 flex flex-col justify-between">
                    <div v-if="data.mission" class="p-4 bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/40 dark:border-emerald-800/30 rounded-xl">
                        <p class="text-xs font-medium text-slate-700 dark:text-slate-200 leading-relaxed italic">
                            "{{ data.mission }}"
                        </p>
                    </div>
                    <div v-else class="p-6 text-center rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-dashed border-slate-200 dark:border-slate-700">
                        <i class="mdi mdi-text-box-remove-outline text-3xl text-slate-300 dark:text-slate-600 block mb-1"></i>
                        <p class="text-xs font-semibold text-slate-400 dark:text-slate-500">No mission statement defined yet</p>
                    </div>
                </div>
            </div>
        </article>

        <!-- Corporate Vision -->
        <article class="relative rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden flex flex-col">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/60 border border-teal-200/60 dark:border-teal-800/40 flex items-center justify-center">
                    <i class="mdi mdi-eye-outline text-teal-600 dark:text-teal-400 text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                        Corporate Vision Statement
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Long-term aspirational goals and future organizational trajectory
                    </p>
                </div>
            </div>

            <div class="p-5 flex-1 flex flex-col justify-between">
                <!-- Edit Mode Textarea -->
                <div v-if="canEdit" class="flex-1 flex flex-col">
                    <textarea
                        v-model="edit.vision"
                        maxlength="1000"
                        rows="6"
                        placeholder="Enter corporate vision statement..."
                        class="w-full p-4 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs text-slate-700 dark:text-slate-300 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all leading-relaxed resize-y min-h-35 outline-none shadow-2xs"
                    ></textarea>
                    <p class="text-[10px] font-mono text-slate-400 dark:text-slate-500 mt-2.5 text-right">
                        {{ (edit.vision || "").length }} / 1000 characters
                    </p>
                </div>

                <!-- View Mode Display -->
                <div v-else class="flex-1 flex flex-col justify-between">
                    <div v-if="data.vision" class="p-4 bg-teal-50/50 dark:bg-teal-950/20 border border-teal-200/40 dark:border-teal-800/30 rounded-xl">
                        <p class="text-xs font-medium text-slate-700 dark:text-slate-200 leading-relaxed italic">
                            "{{ data.vision }}"
                        </p>
                    </div>
                    <div v-else class="p-6 text-center rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-dashed border-slate-200 dark:border-slate-700">
                        <i class="mdi mdi-text-box-remove-outline text-3xl text-slate-300 dark:text-slate-600 block mb-1"></i>
                        <p class="text-xs font-semibold text-slate-400 dark:text-slate-500">No vision statement defined yet</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    data: Record<string, any>;
    edit: Record<string, any>;
    canEdit?: boolean;
}>();
</script>
