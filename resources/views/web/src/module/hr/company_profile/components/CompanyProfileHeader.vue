<template>
    <header class="mb-6">
        <!-- Breadcrumbs -->
        <nav class="mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                        <i class="mdi mdi-home text-base"></i>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
                        HR Access
                    </span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
                        Organizational Data
                    </span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
                        Company
                    </span>
                </li>
            </ol>
        </nav>

        <!-- Title row -->
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                    Company Profile
                </h1>
                <p class="text-slate-500 dark:text-slate-400 max-w-xl text-sm font-medium">
                    Manage organizational identity, government registrations, addresses, and employee handbook documents.
                </p>
            </div>

            <button
                @click="$emit('toggle-edit')"
                :class="[
                    'inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl transition-all shadow-sm whitespace-nowrap',
                    canEdit
                        ? 'bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 border border-teal-200 dark:border-teal-800'
                        : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700',
                ]"
            >
                <i :class="canEdit ? 'mdi mdi-eye-outline' : 'mdi mdi-pencil-outline'" class="text-base"></i>
                <span>{{ canEdit ? "Viewing Mode" : "Edit Profile" }}</span>
            </button>
        </div>

        <!-- Summary stats -->
        <div
            class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mt-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm"
        >
            <div v-for="stat in stats" :key="stat.label" class="flex items-center gap-3 min-w-0">
                <div
                    :class="[
                        'w-10 h-10 rounded-lg flex items-center justify-center shrink-0',
                        stat.color === 'teal' && 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400',
                        stat.color === 'emerald' && 'bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400',
                        stat.color === 'purple' && 'bg-purple-50 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400',
                        stat.color === 'orange' && 'bg-orange-50 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400',
                    ]"
                >
                    <i :class="['mdi', stat.icon, 'text-xl']"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-sm md:text-base font-bold text-slate-900 dark:text-white leading-tight truncate">
                        {{ stat.value }}
                    </p>
                    <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider truncate">
                        {{ stat.label }}
                    </p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
defineProps({
    canEdit: { type: Boolean, default: false },
    stats: { type: Array, default: () => [] },
});

defineEmits(["toggle-edit"]);
</script>
