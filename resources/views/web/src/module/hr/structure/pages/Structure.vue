<template>
    <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-6">

        <!-- Page Header -->
        <header>
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <!-- Icon -->
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 shrink-0">
                        <i class="mdi mdi-sitemap text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                            Organization Structure
                        </h1>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">
                            Visualize and manage your company hierarchy
                        </p>
                    </div>
                </div>

                <!-- Header Stats & Actions -->
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-violet-500"></span>
                        <span class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ stats.total_employees ?? allNodes.length }} employees</span>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                        <span class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ stats.total_units ?? departments.length }} units</span>
                    </div>
                    <button
                        @click="fetchOrgStructure"
                        :disabled="isLoading"
                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-slate-700 dark:hover:text-white transition-all shadow-sm disabled:opacity-50"
                        title="Refresh"
                    >
                        <i class="mdi mdi-refresh text-base" :class="{ 'animate-spin': isLoading }"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 p-3 md:p-4 bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm">
            <!-- Search -->
            <div class="relative flex-1 min-w-0 max-w-sm">
                <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg pointer-events-none"></i>
                <input
                    id="org-search"
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search by name or position…"
                    class="w-full pl-10 pr-9 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all shadow-sm"
                />
                <button
                    v-if="searchQuery"
                    @click="searchQuery = ''"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center rounded-full text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors"
                >
                    <i class="mdi mdi-close text-sm"></i>
                </button>
            </div>

            <!-- Department Filter -->
            <div class="flex items-center gap-2 shrink-0">
                <i class="mdi mdi-filter-variant text-slate-400 dark:text-slate-500 text-base"></i>
                <select
                    id="dept-filter"
                    v-model="selectedDept"
                    class="pl-3 pr-8 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 font-medium focus:bg-white dark:focus:bg-slate-800 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all shadow-sm appearance-none cursor-pointer"
                >
                    <option value="">All Departments</option>
                    <option v-for="dept in departments" :key="dept" :value="dept">{{ dept }}</option>
                </select>
            </div>

            <!-- Legend -->
            <div class="hidden md:flex items-center gap-4 ml-auto pl-4 border-l border-slate-200 dark:border-slate-700">
                <div v-for="l in legend" :key="l.label" class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-sm" :style="{ background: l.color }"></span>
                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">{{ l.label }}</span>
                </div>
            </div>
        </div>

        <!-- Chart Canvas -->
        <div ref="canvasEl" class="flex-1 relative min-h-[540px] rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/80 dark:bg-slate-900/60 overflow-hidden shadow-sm">

            <!-- Loading Skeleton -->
            <div v-if="isLoading" class="flex flex-wrap gap-4 p-10 justify-center">
                <div
                    v-for="i in 7" :key="i"
                    class="w-44 h-36 rounded-2xl bg-slate-200 dark:bg-slate-700 animate-pulse"
                    :style="{ animationDelay: `${i * 80}ms` }"
                ></div>
            </div>

            <!-- Tree View -->
            <template v-else-if="!isFiltered">
                <!--
                  Scroll container with mouse-pan support.
                  - mousedown on the BACKGROUND starts panning (not on nodes)
                  - mousemove scrolls the container based on delta
                  - mouseup / mouseleave stops panning
                -->
                <div
                    ref="scrollEl"
                    class="w-full h-full overflow-auto p-10 pb-20 select-none"
                    :class="isPanning ? 'cursor-grabbing' : 'cursor-grab'"
                    @mousedown="onPanStart"
                    @mousemove="onPanMove"
                    @mouseup="onPanEnd"
                    @mouseleave="onPanEnd"
                >
                    <!-- Zoom wrapper -->
                    <div
                        class="inline-block min-w-full transition-[transform] duration-150 ease-out"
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

                <!-- Pan hint (shown briefly on first render) -->
                <Transition
                    enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 translate-y-1"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-500 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-if="showPanHint && !isDragging"
                        class="absolute bottom-14 left-1/2 -translate-x-1/2 flex items-center gap-2 px-4 py-2 bg-slate-800/80 dark:bg-slate-950/80 text-white text-xs font-semibold rounded-full shadow-xl pointer-events-none"
                    >
                        <i class="mdi mdi-cursor-move text-sm"></i>
                        Click &amp; drag to pan the chart
                    </div>
                </Transition>

                <!-- Zoom Controls -->
                <div class="absolute bottom-4 right-4 flex items-center gap-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-1.5 shadow-md z-10">
                    <button
                        @click="zoomIn"
                        :disabled="zoomLevel >= 1.5"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-700 dark:hover:text-white transition-all disabled:opacity-30 disabled:cursor-not-allowed"
                        title="Zoom in"
                    >
                        <i class="mdi mdi-magnify-plus-outline text-base"></i>
                    </button>
                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400 w-9 text-center">{{ Math.round(zoomLevel * 100) }}%</span>
                    <button
                        @click="zoomOut"
                        :disabled="zoomLevel <= 0.5"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-700 dark:hover:text-white transition-all disabled:opacity-30 disabled:cursor-not-allowed"
                        title="Zoom out"
                    >
                        <i class="mdi mdi-magnify-minus-outline text-base"></i>
                    </button>
                    <div class="w-px h-5 bg-slate-200 dark:bg-slate-700 mx-1"></div>
                    <button
                        @click="resetZoom"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-700 dark:hover:text-white transition-all"
                        title="Reset zoom"
                    >
                        <i class="mdi mdi-refresh text-base"></i>
                    </button>
                </div>

                <!-- Node Drag Hint (while dragging a node) -->
                <Transition
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-if="isDragging" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2 px-4 py-2 bg-indigo-700/90 dark:bg-indigo-900/90 text-white text-xs font-semibold rounded-full shadow-xl pointer-events-none animate-pulse z-10">
                        <i class="mdi mdi-drag text-sm"></i>
                        Drop on a node to reassign
                    </div>
                </Transition>
            </template>

            <!-- Flat / Filtered View -->
            <template v-else>
                <div class="p-5">
                    <!-- Filter notice -->
                    <div class="flex items-center gap-2 mb-4 px-4 py-2.5 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800/40 rounded-lg text-sm text-indigo-700 dark:text-indigo-300">
                        <i class="mdi mdi-information-outline text-base"></i>
                        Showing <strong class="mx-1">{{ filteredOrgData.length }}</strong> result{{ filteredOrgData.length !== 1 ? 's' : '' }}
                        &nbsp;—
                        <button @click="clearFilters" class="font-bold underline hover:text-indigo-900 dark:hover:text-indigo-100 transition-colors ml-1">Clear filters</button>
                    </div>
                    <FlatList :nodes="filteredOrgData" @click="openEmployee" />
                </div>
            </template>
        </div>

        <!-- Employee Detail Modal -->
        <EmployeeModal
            :is-open="isModalOpen"
            :employee="selectedEmployee"
            :units="allUnits"
            @close="closeModal"
            @change-department="changeDepartment"
        />
    </main>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import OrgNode       from '../components/OrgNode.vue';
import FlatList      from '../components/FlatList.vue';
import EmployeeModal from '../components/EmployeeModal.vue';
import { useOrgStructure } from '../composables/useOrgStructure';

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
    searchQuery.value  = '';
    selectedDept.value = '';
}

const legend = [
    { label: 'Executive', color: '#7c3aed' },
    { label: 'C-Level',   color: '#2563eb' },
    { label: 'Manager',   color: '#0891b2' },
    { label: 'Staff',     color: '#6b7280' },
];

// ── Mouse Pan ──────────────────────────────────────────────────────────────────
const scrollEl   = ref(null);
const isPanning  = ref(false);

// Tracks starting positions for pan gesture
let panAnchorX   = 0;
let panAnchorY   = 0;
let panScrollX   = 0;
let panScrollY   = 0;

/**
 * Start a pan only when the user clicks directly on the scroll canvas background,
 * NOT when clicking on an org node card (those have their own drag-and-drop).
 */
function onPanStart(e) {
    // Only primary mouse button
    if (e.button !== 0) return;

    // If the click target is an org-node card or any of its children, skip pan.
    // We detect this by checking if the element (or ancestor) has [draggable=true].
    if (e.target.closest('[draggable="true"]')) return;

    isPanning.value = true;
    panAnchorX      = e.clientX;
    panAnchorY      = e.clientY;
    panScrollX      = scrollEl.value.scrollLeft;
    panScrollY      = scrollEl.value.scrollTop;

    // Prevent text selection while panning
    e.preventDefault();
}

function onPanMove(e) {
    if (!isPanning.value || !scrollEl.value) return;

    const dx = e.clientX - panAnchorX;
    const dy = e.clientY - panAnchorY;

    scrollEl.value.scrollLeft = panScrollX - dx;
    scrollEl.value.scrollTop  = panScrollY - dy;
}

function onPanEnd() {
    isPanning.value = false;
}

// ── Ctrl + Scroll to Zoom ─────────────────────────────────────────────────────
// Listen at WINDOW level with { passive: false } so e.preventDefault() fires
// BEFORE the browser processes its native Ctrl+scroll page-zoom.
// We only intercept if the pointer is inside our chart canvas (canvasEl).
const canvasEl = ref(null);

function onWheel(e) {
    if (!e.ctrlKey) return;                           // plain scroll — ignore
    if (!canvasEl.value?.contains(e.target)) return;  // pointer outside canvas — ignore
    e.preventDefault();                               // block browser page zoom
    e.deltaY < 0 ? zoomIn() : zoomOut();
}

// ── Pan hint (show for 3 s on first mount) ─────────────────────────────────────
const showPanHint = ref(false);
onMounted(() => {
    showPanHint.value = true;
    setTimeout(() => { showPanHint.value = false; }, 3000);
    // Non-passive listener must be on window so it runs before the browser zoom
    window.addEventListener('wheel', onWheel, { passive: false });
});

onUnmounted(() => {
    window.removeEventListener('wheel', onWheel);
});
</script>
