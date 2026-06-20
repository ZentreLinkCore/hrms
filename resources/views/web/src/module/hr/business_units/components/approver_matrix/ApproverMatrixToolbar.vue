<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center shrink-0 shadow shadow-indigo-500/25">
                    <i class="mdi mdi-format-list-checks text-white text-base"></i>
                </div>
                <div>
                    <h2 class="text-sm font-black text-slate-900 dark:text-white tracking-tight">Setup List</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Configure approval flows per job level</p>
                </div>
            </div>

            <button
                type="button"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-bold rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white shadow-md shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all active:scale-[0.97] whitespace-nowrap"
                @click="$emit('add')"
            >
                <i class="mdi mdi-plus text-lg leading-none"></i>
                Add Approver
            </button>
        </div>
    </div>
</template>

<script setup>
defineEmits(["add"]);
</script>
