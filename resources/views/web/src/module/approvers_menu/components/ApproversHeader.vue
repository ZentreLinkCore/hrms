<template>
    <header>
        <nav class="mb-3" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                        <i class="mdi mdi-home text-base"></i>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
                        {{ portalName }}
                    </span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <router-link
                        v-if="showBackLink"
                        :to="backRoute"
                        class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase font-bold tracking-wider text-[10px]"
                    >
                        Approvers Menu
                    </router-link>
                    <span
                        v-else
                        class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]"
                    >
                        Approvers Menu
                    </span>
                </li>
                <template v-if="pageTitle">
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
                            {{ pageTitle }}
                        </span>
                    </li>
                </template>
            </ol>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div class="flex items-start gap-4">
                <div
                    v-if="icon"
                    class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm"
                    :class="iconBg"
                >
                    <i class="mdi text-2xl leading-none" :class="[icon, iconColor]"></i>
                </div>
                <div class="space-y-1">
                    <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        {{ title }}
                    </h1>
                    <p v-if="description" class="text-slate-500 dark:text-slate-400 text-sm font-medium max-w-xl">
                        {{ description }}
                    </p>
                </div>
            </div>
            <slot name="actions" />
        </div>

        <div
            v-if="stats"
            class="grid grid-cols-2 gap-4 md:gap-6 mt-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm"
            :class="statGridClass"
        >
            <div v-for="stat in statItems" :key="stat.label" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0" :class="stat.bg">
                    <i class="mdi text-xl leading-none" :class="[stat.icon, stat.color]"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">
                        {{ stat.value }}
                    </p>
                    <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                        {{ stat.label }}
                    </p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const portalPrefix = computed(() => {
    const match = route.path.match(/^\/[^\/]+/);
    return match ? match[0] : '/manager';
});

const portalName = computed(() => {
    const prefix = portalPrefix.value;
    if (prefix === '/employee') return 'Employee';
    if (prefix === '/hr') return 'HR';
    if (prefix === '/timekeeping') return 'Timekeeping';
    if (prefix === '/payroll') return 'Payroll';
    return 'Manager';
});

const backRoute = computed(() => {
    return `${portalPrefix.value}/approvers-menu`;
});

const props = defineProps({
    title:        { type: String, required: true },
    description:  { type: String, default: '' },
    pageTitle:    { type: String, default: '' },
    showBackLink: { type: Boolean, default: false },
    icon:         { type: String, default: '' },
    iconBg:       { type: String, default: 'bg-teal-50 dark:bg-teal-900/30' },
    iconColor:    { type: String, default: 'text-teal-600 dark:text-teal-400' },
    stats:        { type: Object, default: null },
    statConfig:   { type: Array, default: () => [] },
});

const statItems = computed(() => {
    if (!props.stats) return [];
    if (props.statConfig.length) {
        return props.statConfig.map((c) => ({
            ...c,
            value: props.stats[c.key] ?? 0,
        }));
    }
    return [
        { key: 'total',   label: 'Total',   value: props.stats.total ?? 0,   icon: 'mdi-file-document-multiple', bg: 'bg-teal-50 dark:bg-teal-900/40',     color: 'text-teal-600 dark:text-teal-400' },
        { key: 'pending', label: 'Pending', value: props.stats.pending ?? 0, icon: 'mdi-clock-outline',          bg: 'bg-amber-50 dark:bg-amber-900/40',   color: 'text-amber-600 dark:text-amber-400' },
        { key: 'locked',  label: 'Locked',  value: props.stats.locked ?? 0,  icon: 'mdi-lock-outline',           bg: 'bg-slate-100 dark:bg-slate-700/60',    color: 'text-slate-600 dark:text-slate-400' },
        { key: 'done',    label: 'Done',    value: props.stats.done ?? 0,    icon: 'mdi-check-circle-outline',   bg: 'bg-emerald-50 dark:bg-emerald-900/40', color: 'text-emerald-600 dark:text-emerald-400' },
    ];
});

const statGridClass = computed(() => {
    const n = statItems.value.length;
    if (n <= 2) return 'md:grid-cols-2';
    if (n === 3) return 'md:grid-cols-3';
    return 'md:grid-cols-4';
});
</script>
