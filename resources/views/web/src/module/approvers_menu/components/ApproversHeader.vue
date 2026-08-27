<template>
    <div class="space-y-6">
        <!-- Global HeaderBanner -->
        <HeaderBanner
            :portal="portalKey"
            :breadcrumbs="breadcrumbsList"
            :title="title"
            :description="description"
            :icon-class="iconClass"
        >
            <template #actions>
                <div class="flex items-center gap-3">
                    <slot name="actions">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-black uppercase tracking-wider backdrop-blur-md border shadow-sm"
                                :class="portalBadgeClass"
                            >
                                <i class="mdi mdi-shield-account-outline text-sm"></i>
                                {{ portalName }} Portal
                            </span>
                            <router-link
                                v-if="showBackLink"
                                :to="backRoute"
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 hover:bg-white/25 text-white text-[11px] font-bold uppercase tracking-wider backdrop-blur-md border border-white/20 transition-all duration-200"
                            >
                                <i class="mdi mdi-arrow-left text-sm"></i>
                                Approvers Menu
                            </router-link>
                        </div>
                    </slot>
                </div>
            </template>
        </HeaderBanner>

        <!-- KPI / Metrics Grid if stats provided -->
        <div
            v-if="stats && statItems.length"
            class="grid grid-cols-2 gap-4"
            :class="statGridClass"
        >
            <div
                v-for="stat in statItems"
                :key="stat.label"
                class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-4 shadow-xs hover:shadow-md transition-all duration-300 flex items-center justify-between group"
            >
                <div>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        {{ stat.label }}
                    </p>
                    <h3 class="mt-1 text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        {{ stat.value }}
                    </h3>
                </div>
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-2xl border shadow-inner transition-transform group-hover:scale-105 shrink-0"
                    :class="[stat.bg, stat.color, stat.border || 'border-transparent']"
                >
                    <i class="mdi text-2xl leading-none" :class="stat.icon"></i>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { resolvePortal } from '../composables/useApprovers';
import type { ApproverStatItem } from '../types/types.approvers_menu';

const route = useRoute();
const portalInfo = computed(() => resolvePortal(route));

const portalKey = computed(() => portalInfo.value.key);
const portalName = computed(() => portalInfo.value.name);
const backRoute = computed(() => `${portalInfo.value.prefix}/approvers-menu`);

const props = defineProps({
    title:        { type: String, required: true },
    description:  { type: String, default: '' },
    pageTitle:    { type: String, default: '' },
    showBackLink: { type: Boolean, default: false },
    iconClass:    { type: String, default: 'mdi-clipboard-check-outline' },
    stats:        { type: Object, default: null },
    statConfig:   { type: Array as () => ApproverStatItem[], default: () => [] },
});

const portalBadgeClass = computed(() => {
    const map: Record<string, string> = {
        manager: 'bg-red-500/20 text-red-100 border-red-400/30',
        hr: 'bg-emerald-500/20 text-emerald-100 border-emerald-400/30',
        employee: 'bg-amber-500/20 text-amber-100 border-amber-400/30',
        timekeeping: 'bg-blue-500/20 text-blue-100 border-blue-400/30',
        payroll: 'bg-cyan-500/20 text-cyan-100 border-cyan-400/30',
        admin: 'bg-indigo-500/20 text-indigo-100 border-indigo-400/30',
    };
    return map[portalKey.value] || 'bg-white/20 text-white border-white/30';
});

const breadcrumbsList = computed(() => {
    const list: Array<{ label: string; link?: string }> = [
        { label: portalName.value, link: portalInfo.value.homeLink },
    ];

    if (props.showBackLink) {
        list.push({ label: 'Approvers Menu', link: backRoute.value });
    }

    if (props.pageTitle) {
        list.push({ label: props.pageTitle });
    } else if (!props.showBackLink) {
        list.push({ label: 'Approvers Menu' });
    }

    return list;
});

const statItems = computed(() => {
    if (!props.stats) return [];
    if (props.statConfig && props.statConfig.length) {
        return props.statConfig.map((c) => ({
            ...c,
            value: props.stats[c.key] ?? 0,
        }));
    }
    return [
        {
            key: 'total',
            label: 'Total Requests',
            value: props.stats.total ?? 0,
            icon: 'mdi-file-document-multiple-outline',
            bg: 'bg-blue-50 dark:bg-blue-950/40',
            color: 'text-blue-600 dark:text-blue-400',
            border: 'border-blue-200/50 dark:border-blue-800/40',
        },
        {
            key: 'pending',
            label: 'Pending Review',
            value: props.stats.pending ?? 0,
            icon: 'mdi-clock-outline',
            bg: 'bg-amber-50 dark:bg-amber-950/40',
            color: 'text-amber-600 dark:text-amber-400',
            border: 'border-amber-200/50 dark:border-amber-800/40',
        },
        {
            key: 'locked',
            label: 'Locked Period',
            value: props.stats.locked ?? 0,
            icon: 'mdi-lock-outline',
            bg: 'bg-slate-100 dark:bg-slate-800',
            color: 'text-slate-600 dark:text-slate-400',
            border: 'border-slate-200/60 dark:border-slate-700/60',
        },
        {
            key: 'done',
            label: 'Processed',
            value: props.stats.done ?? 0,
            icon: 'mdi-check-circle-outline',
            bg: 'bg-emerald-50 dark:bg-emerald-950/40',
            color: 'text-emerald-600 dark:text-emerald-400',
            border: 'border-emerald-200/50 dark:border-emerald-800/40',
        },
    ];
});

const statGridClass = computed(() => {
    const n = statItems.value.length;
    if (n === 2) return 'sm:grid-cols-2';
    if (n === 3) return 'sm:grid-cols-3';
    return 'sm:grid-cols-2 lg:grid-cols-4';
});
</script>
