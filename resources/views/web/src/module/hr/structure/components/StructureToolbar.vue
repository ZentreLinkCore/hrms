<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm p-3 md:p-4 space-y-3">
        <!-- Main Controls Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <!-- Left Controls: Search + Department Filter -->
            <div class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[200px] max-w-xs sm:w-64">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search employee, position, unit..."
                        class="w-full h-9.5 pl-8.5 pr-7.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs"
                        @input="onSearchInput"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                        @click="$emit('clear-search')"
                    >
                        <i class="mdi mdi-close-circle text-sm"></i>
                    </button>
                </div>

                <!-- Department / Unit Filter -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <i class="mdi mdi-office-building-outline text-slate-400 dark:text-slate-500 text-sm"></i>
                    <select
                        :value="selectedDept"
                        class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer max-w-[150px] truncate"
                        @change="$emit('update:selectedDept', ($event.target as HTMLSelectElement).value)"
                    >
                        <option value="">All Units / Depts</option>
                        <option v-for="dept in departments" :key="dept" :value="dept">
                            {{ dept }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Right Controls: View Toggle, Zoom Controls & Refresh -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- View Mode Toggle (Tree vs Directory Grid) -->
                <div class="h-9.5 inline-flex items-center bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl p-0.5 shadow-2xs">
                    <button
                        type="button"
                        :class="[
                            'h-8 px-2.5 rounded-lg text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-1.5',
                            viewMode === 'tree'
                                ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs'
                                : 'text-slate-500 hover:text-slate-800 dark:text-slate-400'
                        ]"
                        @click="$emit('update:viewMode', 'tree')"
                    >
                        <i class="mdi mdi-sitemap text-sm"></i>
                        <span class="hidden sm:inline">Org Chart</span>
                    </button>
                    <button
                        type="button"
                        :class="[
                            'h-8 px-2.5 rounded-lg text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-1.5',
                            viewMode === 'grid'
                                ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs'
                                : 'text-slate-500 hover:text-slate-800 dark:text-slate-400'
                        ]"
                        @click="$emit('update:viewMode', 'grid')"
                    >
                        <i class="mdi mdi-view-grid-outline text-sm"></i>
                        <span class="hidden sm:inline">Directory Grid</span>
                    </button>
                </div>

                <!-- Zoom Controls (Tree Mode Only) -->
                <div
                    v-if="viewMode === 'tree'"
                    class="h-9.5 inline-flex items-center bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl px-1.5 gap-1 shadow-2xs"
                >
                    <button
                        type="button"
                        class="h-7 w-7 rounded-lg text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 flex items-center justify-center transition-all cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed"
                        :disabled="zoomLevel <= 0.5"
                        title="Zoom out"
                        @click="$emit('zoom-out')"
                    >
                        <i class="mdi mdi-minus text-sm"></i>
                    </button>
                    <span class="font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 min-w-[36px] text-center">
                        {{ Math.round(zoomLevel * 100) }}%
                    </span>
                    <button
                        type="button"
                        class="h-7 w-7 rounded-lg text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 flex items-center justify-center transition-all cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed"
                        :disabled="zoomLevel >= 1.5"
                        title="Zoom in"
                        @click="$emit('zoom-in')"
                    >
                        <i class="mdi mdi-plus text-sm"></i>
                    </button>
                    <div class="w-px h-4 bg-slate-200 dark:bg-slate-700 mx-0.5"></div>
                    <button
                        type="button"
                        class="h-7 w-7 rounded-lg text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 flex items-center justify-center transition-all cursor-pointer"
                        title="Reset zoom"
                        @click="$emit('reset-zoom')"
                    >
                        <i class="mdi mdi-fit-to-screen-outline text-sm"></i>
                    </button>
                </div>

                <!-- Refresh Button -->
                <button
                    type="button"
                    class="h-9.5 w-9.5 inline-flex items-center justify-center rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer shadow-2xs disabled:opacity-50"
                    :disabled="isLoading"
                    title="Refresh hierarchy"
                    @click="$emit('refresh')"
                >
                    <i class="mdi mdi-refresh text-base" :class="{ 'animate-spin': isLoading }"></i>
                </button>
            </div>
        </div>

        <!-- Sub-row: Hierarchy Legend -->
        <div class="flex flex-wrap items-center justify-between gap-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider mr-1">Hierarchy Levels:</span>
                <div
                    v-for="l in legend"
                    :key="l.label"
                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200/60 dark:border-slate-700/60 text-[11px] font-semibold text-slate-600 dark:text-slate-300"
                >
                    <span class="h-2 w-2 rounded-full" :style="{ backgroundColor: l.color }"></span>
                    <span>{{ l.label }}</span>
                </div>
            </div>

            <div class="text-[11px] text-slate-400 dark:text-slate-500 font-medium hidden sm:flex items-center gap-1.5">
                <i class="mdi mdi-cursor-move text-slate-400"></i>
                <span>Click &amp; drag canvas to pan &bull; Drag nodes to reassign</span>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
const props = defineProps<{
    searchQuery: string;
    selectedDept: string;
    departments: string[];
    viewMode: "tree" | "grid";
    zoomLevel: number;
    isLoading: boolean;
}>();

const emit = defineEmits<{
    (e: "update:searchQuery", val: string): void;
    (e: "clear-search"): void;
    (e: "update:selectedDept", val: string): void;
    (e: "update:viewMode", val: "tree" | "grid"): void;
    (e: "zoom-in"): void;
    (e: "zoom-out"): void;
    (e: "reset-zoom"): void;
    (e: "refresh"): void;
}>();

let debounceTimer: ReturnType<typeof setTimeout> | null = null;
function onSearchInput(e: Event) {
    const val = (e.target as HTMLInputElement).value;
    if (debounceTimer) clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        emit("update:searchQuery", val);
    }, 300);
}

const legend = [
    { label: "Executive", color: "#10b981" },
    { label: "C-Level", color: "#0ea5e9" },
    { label: "Management", color: "#6366f1" },
    { label: "Staff", color: "#64748b" },
];
</script>
