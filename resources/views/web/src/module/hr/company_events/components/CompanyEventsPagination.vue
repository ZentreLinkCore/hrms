<template>
    <div
        v-if="total > 0"
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-1"
    >
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Showing
            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ from }}</span>
            to
            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ to }}</span>
            of
            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ total }}</span>
            entries
        </p>

        <nav v-if="totalPages > 1" class="flex items-center gap-1" aria-label="Pagination">
            <button
                type="button"
                :disabled="currentPage <= 1 || isLoading"
                @click="$emit('page-change', currentPage - 1)"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-40 disabled:pointer-events-none transition-all"
            >
                <i class="mdi mdi-chevron-left text-lg"></i>
            </button>

            <button
                v-for="page in pageNumbers"
                :key="page"
                type="button"
                :disabled="isLoading"
                @click="$emit('page-change', page)"
                :class="[
                    'inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg text-sm font-semibold transition-all',
                    currentPage === page
                        ? 'bg-teal-600 text-white shadow-sm shadow-teal-500/20'
                        : 'border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800',
                ]"
            >
                {{ page }}
            </button>

            <button
                type="button"
                :disabled="currentPage >= totalPages || isLoading"
                @click="$emit('page-change', currentPage + 1)"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-40 disabled:pointer-events-none transition-all"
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
