<template>
    <div class="flex flex-col items-center" :class="{ 'opacity-40 pointer-events-none': draggedId === node.id }">
        <!-- Node Card -->
        <div
            class="group relative flex flex-col items-center gap-2 p-3.5 w-48 rounded-2xl cursor-grab active:cursor-grabbing transition-all duration-200 bg-white dark:bg-slate-800 border-2 shadow-xs hover:shadow-lg hover:-translate-y-1 select-none"
            :class="[
                isDragOver
                    ? 'border-emerald-500 dark:border-emerald-400 ring-4 ring-emerald-500/20 scale-105 shadow-emerald-500/20'
                    : 'border-slate-200/80 dark:border-slate-700/80',
                topAccent
            ]"
            draggable="true"
            @dragstart="emit('dragstart', node, $event)"
            @dragover.prevent="emit('dragover', node, $event)"
            @dragleave="emit('dragleave', $event)"
            @drop.prevent="emit('drop', node, $event)"
            @dragend="emit('dragend', $event)"
            @click="emit('click', node)"
        >
            <!-- Drag Handle Indicator -->
            <div class="absolute top-2.5 right-2.5 opacity-0 group-hover:opacity-100 transition-opacity text-slate-300 dark:text-slate-600 pointer-events-none">
                <i class="mdi mdi-drag text-sm"></i>
            </div>

            <!-- Avatar / Icon -->
            <div
                class="w-12 h-12 rounded-xl flex items-center justify-center font-black text-sm text-white shadow-xs overflow-hidden shrink-0 ring-2 ring-white dark:ring-slate-800"
                :class="avatarGradient"
            >
                <img
                    v-if="node.avatar"
                    :src="node.avatar.startsWith('http') || node.avatar.startsWith('/') ? node.avatar : `/assets/images/profile/${node.avatar}`"
                    :alt="node.name"
                    class="w-full h-full object-cover"
                />
                <span v-else class="text-sm font-black tracking-tight">{{ initials }}</span>
            </div>

            <!-- Info Container -->
            <div class="text-center w-full min-w-0">
                <!-- Emp ID (if employee) -->
                <span
                    v-if="node.empid"
                    class="inline-block font-mono text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/60 px-1.5 py-0.5 rounded border border-slate-200/60 dark:border-slate-600 mb-1"
                >
                    {{ node.empid }}
                </span>

                <!-- Name / Unit Title -->
                <p class="text-xs font-black text-slate-900 dark:text-white truncate tracking-tight">
                    {{ node.name }}
                </p>

                <!-- Position -->
                <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 truncate mt-0.5">
                    {{ node.position || 'Employee' }}
                </p>

                <!-- Unit Head Indicator (if unit node) -->
                <p
                    v-if="isUnitNode"
                    class="text-[10px] font-semibold truncate mt-1 leading-tight"
                    :class="node.head_name ? 'text-slate-700 dark:text-slate-300' : 'text-slate-400 dark:text-slate-500 italic'"
                >
                    <i class="mdi mdi-account-star text-[11px] text-amber-500"></i>
                    {{ node.head_name ? node.head_name : 'No head assigned' }}
                </p>

                <!-- Department / Level Badge -->
                <div class="mt-1.5 flex items-center justify-center gap-1">
                    <span
                        class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider"
                        :class="deptBadge"
                    >
                        {{ node.department || 'General' }}
                    </span>
                </div>
            </div>

            <!-- Reports Count Pill (Bottom Center) -->
            <div
                v-if="node.children?.length"
                class="absolute -bottom-2.5 left-1/2 -translate-x-1/2 flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-black text-white border-2 border-white dark:border-slate-800 shadow-xs"
                :class="countBadge"
            >
                <i class="mdi mdi-account-multiple text-[10px]"></i>
                <span>{{ node.children.length }}</span>
            </div>
        </div>

        <!-- Expand / Collapse Toggle Button -->
        <button
            v-if="node.children?.length"
            type="button"
            class="mt-3.5 w-5 h-5 rounded-full flex items-center justify-center border-2 border-white dark:border-slate-800 shadow-xs z-10 transition-transform hover:scale-115 cursor-pointer bg-slate-700 dark:bg-slate-600 text-white"
            :title="isExpanded ? 'Collapse branch' : 'Expand branch'"
            @click.stop="isExpanded = !isExpanded"
        >
            <i class="mdi text-[10px]" :class="isExpanded ? 'mdi-chevron-up' : 'mdi-chevron-down'"></i>
        </button>

        <!-- Child Branches (Tree Rendering) -->
        <template v-if="node.children?.length && isExpanded">
            <!-- Vertical stem connector down from toggle button -->
            <div class="w-0.5 h-4 bg-slate-300 dark:bg-slate-600"></div>

            <!-- Horizontal bar and children container -->
            <div class="relative flex items-start" :class="node.children.length > 1 ? 'gap-6' : ''">
                <!-- Horizontal spanning connector for multiple children -->
                <div
                    v-if="node.children.length > 1"
                    class="absolute top-0 left-1/2 -translate-x-1/2 h-0.5 bg-slate-300 dark:bg-slate-600"
                    :style="{ width: `calc(100% - 96px)` }"
                ></div>

                <!-- Child node branch item -->
                <div v-for="child in node.children" :key="child.id" class="flex flex-col items-center">
                    <!-- Stub line from horizontal line down to child node -->
                    <div class="w-0.5 h-4 bg-slate-300 dark:bg-slate-600"></div>
                    <OrgNode
                        :node="child"
                        :depth="depth + 1"
                        :dragged-id="draggedId"
                        :drag-over-id="dragOverId"
                        @dragstart="(n, e) => emit('dragstart', n, e)"
                        @dragover="(n, e) => emit('dragover', n, e)"
                        @dragleave="emit('dragleave', $event)"
                        @drop="(n, e) => emit('drop', n, e)"
                        @dragend="emit('dragend', $event)"
                        @click="n => emit('click', n)"
                    />
                </div>
            </div>
        </template>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import type { OrgNodeItem } from "../types/types.structure";

const props = defineProps<{
    node: OrgNodeItem;
    depth?: number;
    draggedId?: number | string | null;
    dragOverId?: number | string | null;
}>();

const emit = defineEmits<{
    (e: "dragstart", node: OrgNodeItem, event: DragEvent): void;
    (e: "dragover", node: OrgNodeItem, event: DragEvent): void;
    (e: "dragleave", event: DragEvent): void;
    (e: "drop", node: OrgNodeItem, event: DragEvent): void;
    (e: "dragend", event: DragEvent): void;
    (e: "click", node: OrgNodeItem): void;
}>();

const isExpanded = ref(true);

const initials = computed(() => {
    const p = (props.node.name || "").trim().split(" ");
    return ((p[0]?.[0] ?? "") + (p[1]?.[0] ?? "")).toUpperCase();
});

const isDragOver = computed(() => props.dragOverId === props.node.id);

const isUnitNode = computed(() => {
    const id = props.node.id;
    return typeof id === "string" && id.startsWith("unit_");
});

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

const counts: Record<string, string> = {
    emerald: "bg-emerald-600",
    teal: "bg-teal-600",
    indigo: "bg-indigo-600",
    blue: "bg-blue-600",
    cyan: "bg-cyan-600",
    purple: "bg-purple-600",
    orange: "bg-amber-600",
    slate: "bg-slate-600",
};

const accents: Record<string, string> = {
    executive: "border-t-emerald-500",
    "c-level": "border-t-teal-500",
    manager: "border-t-indigo-500",
    staff: "border-t-slate-400 dark:border-t-slate-500",
};

const colorKey = computed(() => {
    return props.node.departmentColor || (isUnitNode.value ? "emerald" : "slate");
});

const avatarGradient = computed(() => gradients[colorKey.value] ?? gradients.slate);
const deptBadge = computed(() => badges[colorKey.value] ?? badges.slate);
const countBadge = computed(() => counts[colorKey.value] ?? counts.slate);
const topAccent = computed(() => accents[props.node.level || "staff"] ?? accents.staff);
</script>
