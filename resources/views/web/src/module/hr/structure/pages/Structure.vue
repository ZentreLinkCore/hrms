<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading organizational hierarchy..." />

        <!-- Global Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Organization Structure"
            description="Interactive corporate hierarchy and department directory for mapping reporting relationships, structural units, and personnel lines."
            icon-class="mdi-sitemap"
            :breadcrumbs="breadcrumbs"
        >
            <template #actions>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white/10 rounded-xl border border-white/15 backdrop-blur-md text-xs font-bold text-white shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>{{ stats.total_employees ?? allNodes.length }} Active Employees</span>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white/10 rounded-xl border border-white/15 backdrop-blur-md text-xs font-bold text-white shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-teal-300"></span>
                        <span>{{ stats.total_units ?? departments.length }} Structural Units</span>
                    </div>
                </div>
            </template>
        </HeaderBanner>

        <!-- Structure Toolbar (Search, Filter, View Toggle, Zoom, Legend) -->
        <StructureToolbar
            :search-query="searchQuery"
            :selected-dept="selectedDept"
            :departments="departments"
            :view-mode="viewMode"
            :zoom-level="zoomLevel"
            :is-loading="isLoading"
            @update:search-query="searchQuery = $event"
            @clear-search="searchQuery = ''"
            @update:selected-dept="selectedDept = $event"
            @update:view-mode="viewMode = $event"
            @zoom-in="zoomIn"
            @zoom-out="zoomOut"
            @reset-zoom="resetZoom"
            @refresh="fetchOrgStructure"
        />

        <!-- Main Chart & Directory Content Area -->
        <div
            ref="canvasEl"
            class="flex-1 relative min-h-[560px] rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-slate-50/90 dark:bg-slate-900/60 overflow-hidden shadow-sm flex flex-col"
        >
            <!-- Tree Chart Mode (Active when viewMode === 'tree' and not searching) -->
            <template v-if="viewMode === 'tree' && !isFiltered">
                <!-- Pan & Zoom Scrollable Area -->
                <div
                    ref="scrollEl"
                    class="w-full h-full flex-1 overflow-auto p-8 pb-24 select-none scrollbar-thin"
                    :class="isPanning ? 'cursor-grabbing' : 'cursor-grab'"
                    @mousedown="onPanStart"
                    @mousemove="onPanMove"
                    @mouseup="onPanEnd"
                    @mouseleave="onPanEnd"
                >
                    <!-- Zoom Transform Container -->
                    <div
                        class="inline-block min-w-full transition-transform duration-150 ease-out"
                        :style="{ transform: `scale(${zoomLevel})`, transformOrigin: 'top center' }"
                    >
                        <div class="flex gap-10 items-start justify-center">
                            <OrgNode
                                v-for="root in orgData"
                                :key="root.id"
                                :node="root"
                                :depth="0"
                                :dragged-id="draggedNode?.id ?? null"
                                :drag-over-id="dragOverNode?.id ?? null"
                                @dragstart="onDragStart"
                                @dragover="onDragOver"
                                @dragleave="onDragLeave"
                                @drop="onDrop"
                                @dragend="onDragEnd"
                                @click="openEmployee"
                            />
                        </div>
                    </div>
                </div>

                <!-- Pan Hint Overlay (briefly shown) -->
                <Transition
                    enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-400 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-if="showPanHint && !isDragging"
                        class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-2 px-4 py-2 bg-slate-900/90 dark:bg-slate-950/90 text-white text-xs font-semibold rounded-full shadow-xl pointer-events-none backdrop-blur-md z-20 border border-slate-700/60"
                    >
                        <i class="mdi mdi-cursor-move text-emerald-400 text-sm"></i>
                        <span>Click &amp; drag canvas to pan across the organizational chart</span>
                    </div>
                </Transition>

                <!-- Node Drag Reassign Notification Hint -->
                <Transition
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-if="isDragging"
                        class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-2 px-4 py-2 bg-emerald-700/95 text-white text-xs font-bold rounded-full shadow-2xl pointer-events-none animate-pulse z-30"
                    >
                        <i class="mdi mdi-drag text-sm"></i>
                        <span>Drop onto a target unit or manager node to reassign</span>
                    </div>
                </Transition>
            </template>

            <!-- Directory Grid Mode or Filtered Search View -->
            <div v-else class="p-6">
                <div
                    v-if="isFiltered"
                    class="flex items-center justify-between gap-3 mb-5 px-4 py-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/80 dark:border-emerald-800/40 rounded-xl text-xs text-emerald-900 dark:text-emerald-300 font-medium shadow-2xs"
                >
                    <div class="flex items-center gap-2">
                        <i class="mdi mdi-filter-check-outline text-emerald-600 dark:text-emerald-400 text-base"></i>
                        <span>
                            Displaying <strong>{{ filteredOrgData.length }}</strong> match{{ filteredOrgData.length !== 1 ? 'es' : '' }} for active search/filters
                        </span>
                    </div>
                    <button
                        type="button"
                        class="font-bold underline hover:text-emerald-700 dark:hover:text-emerald-200 transition-colors cursor-pointer"
                        @click="clearFilters"
                    >
                        Clear Filters
                    </button>
                </div>

                <FlatList :nodes="filteredOrgData" @click="openEmployee" />
            </div>
        </div>

        <!-- Employee Detail Modal -->
        <EmployeeModal
            :is-open="isModalOpen"
            :employee="selectedEmployee"
            :units="allUnits"
            @close="closeModal"
            @change-department="changeDepartment"
            @open-child="openEmployee"
        />
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import Toast from "primevue/toast";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import StructureToolbar from "../components/StructureToolbar.vue";
import OrgNode from "../components/OrgNode.vue";
import FlatList from "../components/FlatList.vue";
import EmployeeModal from "../components/EmployeeModal.vue";
import { useOrgStructure } from "../composables/useOrgStructure";
import type { OrgNodeItem } from "../types/types.structure";

const breadcrumbs = [
    { label: "HR Access", to: "/hr/dashboard" },
    { label: "Organization Structure" },
];

const viewMode = ref<"tree" | "grid">("tree");

const {
    isLoading,
    orgData,
    stats,
    searchQuery,
    selectedDept,
    zoomLevel,
    departments,
    allNodes,
    allUnits,
    filteredOrgData,
    isFiltered,
    selectedEmployee,
    isModalOpen,
    draggedNode,
    dragOverNode,
    isDragging,
    fetchOrgStructure,
    onDragStart,
    onDragOver,
    onDragLeave,
    onDrop,
    onDragEnd,
    openEmployee,
    closeModal,
    zoomIn,
    zoomOut,
    resetZoom,
    changeDepartment,
} = useOrgStructure();

function clearFilters() {
    searchQuery.value = "";
    selectedDept.value = "";
}

// ── Mouse Pan Support ────────────────────────────────────────────────────────
const scrollEl = ref<HTMLElement | null>(null);
const isPanning = ref(false);
let panAnchorX = 0;
let panAnchorY = 0;
let panScrollX = 0;
let panScrollY = 0;

function onPanStart(e: MouseEvent) {
    if (e.button !== 0) return;
    if ((e.target as HTMLElement).closest('[draggable="true"]') || (e.target as HTMLElement).closest('button')) return;

    isPanning.value = true;
    panAnchorX = e.clientX;
    panAnchorY = e.clientY;
    if (scrollEl.value) {
        panScrollX = scrollEl.value.scrollLeft;
        panScrollY = scrollEl.value.scrollTop;
    }
    e.preventDefault();
}

function onPanMove(e: MouseEvent) {
    if (!isPanning.value || !scrollEl.value) return;
    const dx = e.clientX - panAnchorX;
    const dy = e.clientY - panAnchorY;
    scrollEl.value.scrollLeft = panScrollX - dx;
    scrollEl.value.scrollTop = panScrollY - dy;
}

function onPanEnd() {
    isPanning.value = false;
}

// ── Ctrl + Wheel Zoom Interception ──────────────────────────────────────────
const canvasEl = ref<HTMLElement | null>(null);
function onWheel(e: WheelEvent) {
    if (!e.ctrlKey) return;
    if (!canvasEl.value?.contains(e.target as Node)) return;
    e.preventDefault();
    if (e.deltaY < 0) {
        zoomIn();
    } else {
        zoomOut();
    }
}

// ── Pan Hint Timer ──────────────────────────────────────────────────────────
const showPanHint = ref(false);

onMounted(() => {
    fetchOrgStructure();
    showPanHint.value = true;
    setTimeout(() => {
        showPanHint.value = false;
    }, 3500);
    window.addEventListener("wheel", onWheel, { passive: false });
});

onUnmounted(() => {
    window.removeEventListener("wheel", onWheel);
});
</script>
