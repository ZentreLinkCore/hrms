<template>
    <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-3.5 sm:p-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100 dark:from-emerald-950/60 dark:to-teal-900/40 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center shrink-0 shadow-2xs">
                    <i class="mdi mdi-format-list-checks text-emerald-600 dark:text-emerald-400 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-sm font-black text-slate-900 dark:text-white tracking-tight">Approver Configurations</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Define multi-tier approval steps per job level</p>
                </div>
            </div>

            <button
                type="button"
                class="h-9.5 inline-flex items-center justify-center gap-1.5 px-4.5 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-sm shadow-emerald-600/25 hover:shadow-md hover:shadow-emerald-600/35 transition-all cursor-pointer active:scale-98 whitespace-nowrap"
                @click="$emit('add')"
            >
                <i class="mdi mdi-plus text-base leading-none"></i>
                <span>Add Approver Setup</span>
            </button>
        </div>
    </div>
</template>

<script setup>
defineEmits(["add"]);
</script>

