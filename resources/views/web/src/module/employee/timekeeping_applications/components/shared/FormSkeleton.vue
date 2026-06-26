<!-- Skeleton loader shown while Add Request form sections are loading -->
<template>
    <div class="space-y-6 animate-pulse">

        <!-- Skeleton: Section label -->
        <div class="space-y-3">
            <div class="flex items-center gap-2">
                <div class="h-3 w-3 rounded bg-indigo-200 dark:bg-indigo-800/60 shrink-0"></div>
                <div class="h-3 rounded-lg bg-slate-200 dark:bg-slate-700 w-24"></div>
            </div>
            <!-- Two-column date pickers -->
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <div class="h-2.5 rounded bg-slate-200 dark:bg-slate-700 w-10"></div>
                    <div class="h-9 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700/60"></div>
                </div>
                <div class="space-y-1.5">
                    <div class="h-2.5 rounded bg-slate-200 dark:bg-slate-700 w-10"></div>
                    <div class="h-9 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700/60"></div>
                </div>
            </div>
        </div>

        <!-- Skeleton: Table / Preview section -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="h-3 w-3 rounded bg-indigo-200 dark:bg-indigo-800/60 shrink-0"></div>
                    <div class="h-3 rounded-lg bg-slate-200 dark:bg-slate-700 w-32"></div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="h-7 w-16 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700"></div>
                    <div class="h-7 w-20 rounded-lg bg-indigo-100 dark:bg-indigo-900/40"></div>
                </div>
            </div>
            <!-- Table placeholder -->
            <div class="rounded-xl border border-slate-200 dark:border-slate-700/60 overflow-hidden">
                <!-- Header -->
                <div class="flex items-center gap-3 px-3 py-2.5 bg-slate-100 dark:bg-slate-800">
                    <div class="h-2.5 rounded bg-slate-200 dark:bg-slate-700 flex-1"></div>
                    <div class="h-2.5 rounded bg-slate-200 dark:bg-slate-700 flex-1"></div>
                    <div class="h-2.5 rounded bg-slate-200 dark:bg-slate-700 flex-1"></div>
                </div>
                <!-- Rows -->
                <div v-for="i in 3" :key="i"
                    class="flex items-center gap-3 px-3 py-3 border-t border-slate-100 dark:border-slate-700/40">
                    <div class="h-3 rounded bg-slate-200 dark:bg-slate-700 flex-1"></div>
                    <div class="h-3 rounded bg-slate-100 dark:bg-slate-800 flex-1"></div>
                    <div class="h-7 rounded-lg bg-slate-100 dark:bg-slate-800 flex-1"></div>
                </div>
            </div>
        </div>

        <!-- Skeleton: Remarks -->
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <div class="h-3 w-3 rounded bg-indigo-200 dark:bg-indigo-800/60 shrink-0"></div>
                <div class="h-3 rounded-lg bg-slate-200 dark:bg-slate-700 w-16"></div>
            </div>
            <div class="h-20 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700/60"></div>
        </div>

    </div>
</template>

<script setup>
// No props needed — purely presentational skeleton
</script>
