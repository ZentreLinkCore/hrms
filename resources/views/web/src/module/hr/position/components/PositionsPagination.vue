<template>
    <div
        v-if="total > 0"
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-3"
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
            <button
                type="button"
                :disabled="currentPage <= 1 || isLoading"
                class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-300 dark:hover:border-emerald-700 disabled:opacity-30 disabled:pointer-events-none transition-all cursor-pointer shadow-2xs"
                @click="$emit('page-change', currentPage - 1)"
            >
                <i class="mdi mdi-chevron-left text-lg"></i>
            </button>

            <button
                v-for="page in pageNumbers"
                :key="page"
                type="button"
                :disabled="isLoading"
                :class="[
                    'inline-flex items-center justify-center min-w-[2rem] h-8 px-2 rounded-xl text-xs font-bold transition-all cursor-pointer shadow-2xs',
                    currentPage === page
                        ? 'bg-gradient-to-r from-emerald-600 to-teal-700 text-white shadow-xs shadow-emerald-600/25 border border-transparent'
                        : 'border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-300 dark:hover:border-emerald-700',
                ]"
                @click="$emit('page-change', page)"
            >
                {{ page }}
            </button>

            <button
                type="button"
                :disabled="currentPage >= totalPages || isLoading"
                class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-300 dark:hover:border-emerald-700 disabled:opacity-30 disabled:pointer-events-none transition-all cursor-pointer shadow-2xs"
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
