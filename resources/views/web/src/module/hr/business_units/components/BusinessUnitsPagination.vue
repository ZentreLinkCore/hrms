<template>
    <div
        v-if="total > 0"
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-1"
    >
        <p class="text-xs text-slate-500 dark:text-slate-400">
            Showing
            <span class="font-bold text-slate-700 dark:text-slate-300">{{ from }}</span>
            to
            <span class="font-bold text-slate-700 dark:text-slate-300">{{ to }}</span>
            of
            <span class="font-bold text-slate-700 dark:text-slate-300">{{ total }}</span>
            entries
        </p>

        <nav v-if="totalPages > 1" class="flex items-center gap-1" aria-label="Pagination">
            <!-- Prev -->
            <button
                type="button"
                :disabled="currentPage <= 1 || isLoading"
                class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:border-teal-300 dark:hover:border-teal-700 disabled:opacity-35 disabled:pointer-events-none transition-all"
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
                    'inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2.5 rounded-xl text-sm font-bold transition-all',
                    currentPage === page
                        ? 'bg-gradient-to-r from-teal-500 to-teal-600 text-white shadow-md shadow-teal-500/30 border border-transparent'
                        : 'border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:border-teal-300 dark:hover:border-teal-700',
                ]"
                @click="$emit('page-change', page)"
            >
                {{ page }}
            </button>

            <!-- Next -->
            <button
                type="button"
                :disabled="currentPage >= totalPages || isLoading"
                class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:border-teal-300 dark:hover:border-teal-700 disabled:opacity-35 disabled:pointer-events-none transition-all"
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
