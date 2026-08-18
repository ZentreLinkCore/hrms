<template>
    <div
        v-if="total > 0"
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-1"
    >
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
            Showing
            <span class="font-bold text-slate-800 dark:text-slate-200">{{ from }}</span>
            to
            <span class="font-bold text-slate-800 dark:text-slate-200">{{ to }}</span>
            of
            <span class="font-bold text-slate-800 dark:text-slate-200">{{ total }}</span>
            entries
        </p>

        <nav v-if="totalPages > 1" class="flex items-center gap-1.5" aria-label="Pagination">
            <!-- Prev -->
            <button
                type="button"
                :disabled="currentPage <= 1 || isLoading"
                class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:border-emerald-300 dark:hover:border-emerald-700 disabled:opacity-35 disabled:pointer-events-none transition-all shadow-2xs cursor-pointer active:scale-95"
                @click="$emit('page-change', currentPage - 1)"
            >
                <i class="mdi mdi-chevron-left text-lg"></i>
            </button>

            <!-- Page numbers -->
            <button
                v-for="page in pageNumbers"
                :key="page"
                type="button"
                :disabled="isLoading"
                :class="[
                    'inline-flex items-center justify-center min-w-9 h-9 px-3 rounded-xl text-xs font-bold transition-all shadow-2xs cursor-pointer active:scale-95',
                    currentPage === page
                        ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-sm shadow-emerald-600/30 border border-transparent'
                        : 'border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:border-emerald-300 dark:hover:border-emerald-700',
                ]"
                @click="$emit('page-change', page)"
            >
                {{ page }}
            </button>

            <!-- Next -->
            <button
                type="button"
                :disabled="currentPage >= totalPages || isLoading"
                class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:border-emerald-300 dark:hover:border-emerald-700 disabled:opacity-35 disabled:pointer-events-none transition-all shadow-2xs cursor-pointer active:scale-95"
                @click="$emit('page-change', currentPage + 1)"
            >
                <i class="mdi mdi-chevron-right text-lg"></i>
            </button>
        </nav>
    </div>
</template>

<script setup>
defineProps({
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
    currentPage: { type: Number, default: 1 },
    totalPages: { type: Number, default: 1 },
    pageNumbers: { type: Array, default: () => [] },
    isLoading: { type: Boolean, default: false },
});

defineEmits(["page-change"]);
</script>

