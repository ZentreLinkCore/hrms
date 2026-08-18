<template>
    <!-- Directory Card Grid View -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        <div
            v-for="node in nodes"
            :key="node.id"
            class="group flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 hover:shadow-md hover:border-emerald-500/50 dark:hover:border-emerald-500/50 hover:-translate-y-0.5 cursor-pointer transition-all duration-200 relative overflow-hidden"
            :class="leftBorder(node.departmentColor)"
            @click="emit('click', node)"
        >
            <!-- Avatar -->
            <div
                class="w-12 h-12 rounded-xl flex items-center justify-center font-black text-sm text-white shrink-0 shadow-xs overflow-hidden"
                :class="avatarGradient(node.departmentColor)"
            >
                <img
                    v-if="node.avatar"
                    :src="node.avatar.startsWith('http') || node.avatar.startsWith('/') ? node.avatar : `/assets/images/profile/${node.avatar}`"
                    :alt="node.name"
                    class="w-full h-full object-cover"
                />
                <span v-else>{{ initials(node.name) }}</span>
            </div>

            <!-- Info Container -->
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-1.5">
                    <span
                        v-if="node.empid"
                        class="font-mono text-[9px] font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/60 px-1.5 py-0.5 rounded border border-slate-200/60 dark:border-slate-600"
                    >
                        {{ node.empid }}
                    </span>
                    <p class="text-xs font-black text-slate-900 dark:text-white truncate tracking-tight">
                        {{ node.name }}
                    </p>
                </div>

                <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 truncate mt-0.5">
                    {{ node.position || 'Employee' }}
                </p>

                <p
                    v-if="isUnitNode(node)"
                    class="text-[10px] truncate mt-0.5"
                    :class="node.head_name ? 'font-semibold text-slate-700 dark:text-slate-300' : 'font-medium text-slate-400 dark:text-slate-500 italic'"
                >
                    <i class="mdi mdi-account-star text-[11px] text-amber-500"></i>
                    {{ node.head_name || 'No head assigned' }}
                </p>

                <div class="flex items-center gap-1.5 mt-1.5">
                    <span
                        class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider"
                        :class="deptBadge(node.departmentColor)"
                    >
                        {{ node.department || 'General' }}
                    </span>
                    <span
                        v-if="node.children?.length"
                        class="flex items-center gap-0.5 text-[10px] font-bold text-slate-400 dark:text-slate-500"
                    >
                        <i class="mdi mdi-account-multiple text-xs"></i>
                        {{ node.children.length }}
                    </span>
                </div>
            </div>

            <!-- Chevron Arrow -->
            <i class="mdi mdi-chevron-right text-slate-300 dark:text-slate-600 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors shrink-0"></i>
        </div>

        <!-- Empty State -->
        <div v-if="!nodes.length" class="col-span-full flex flex-col items-center justify-center py-16 gap-3 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center">
                <i class="mdi mdi-account-search-outline text-2xl text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <p class="text-sm font-bold text-slate-700 dark:text-slate-300">No organizational members found</p>
            <p class="text-xs text-slate-400 dark:text-slate-500">Try adjusting your search keywords or unit filters</p>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { OrgNodeItem } from "../types/types.structure";

defineProps<{
    nodes: OrgNodeItem[];
}>();

const emit = defineEmits<{
    (e: "click", node: OrgNodeItem): void;
}>();

function initials(name: string) {
    const p = (name || "").trim().split(" ");
    return ((p[0]?.[0] ?? "") + (p[1]?.[0] ?? "")).toUpperCase();
}

function isUnitNode(node: OrgNodeItem) {
    const id = node.id;
    return typeof id === "string" && id.startsWith("unit_");
}

const gradients: Record<string, string> = {
    emerald: "bg-emerald-600",
    teal: "bg-teal-600",
    indigo: "bg-indigo-600",
    blue: "bg-blue-600",
    cyan: "bg-cyan-600",
    purple: "bg-purple-600",
    orange: "bg-amber-600",
    slate: "bg-slate-600",
};

const badges: Record<string, string> = {
    emerald: "bg-emerald-100 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-300",
    teal: "bg-teal-100 dark:bg-teal-950/50 text-teal-800 dark:text-teal-300",
    indigo: "bg-indigo-100 dark:bg-indigo-950/50 text-indigo-800 dark:text-indigo-300",
    blue: "bg-blue-100 dark:bg-blue-950/50 text-blue-800 dark:text-blue-300",
    cyan: "bg-cyan-100 dark:bg-cyan-950/50 text-cyan-800 dark:text-cyan-300",
    purple: "bg-purple-100 dark:bg-purple-950/50 text-purple-800 dark:text-purple-300",
    orange: "bg-amber-100 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300",
    slate: "bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300",
};

const borders: Record<string, string> = {
    emerald: "border-l-4 border-l-emerald-500",
    teal: "border-l-4 border-l-teal-500",
    indigo: "border-l-4 border-l-indigo-500",
    blue: "border-l-4 border-l-blue-500",
    cyan: "border-l-4 border-l-cyan-500",
    purple: "border-l-4 border-l-purple-500",
    orange: "border-l-4 border-l-amber-500",
    slate: "border-l-4 border-l-slate-400",
};

const avatarGradient = (c?: string) => gradients[c || "slate"] ?? gradients.slate;
const deptBadge = (c?: string) => badges[c || "slate"] ?? badges.slate;
const leftBorder = (c?: string) => borders[c || "slate"] ?? borders.slate;
</script>
