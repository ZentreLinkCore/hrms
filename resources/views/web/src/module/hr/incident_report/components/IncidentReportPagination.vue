<template>
    <div v-if="total > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-1">
        <p class="text-sm text-slate-500">
            Page <span class="font-semibold text-slate-700 dark:text-slate-300">{{ currentPage }}</span> of
            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ totalPages }}</span>
        </p>
        <nav v-if="totalPages > 1" class="flex items-center gap-1">
            <button
                type="button"
                :disabled="currentPage <= 1"
                class="w-9 h-9 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center disabled:opacity-40"
                @click="$emit('page-change', currentPage - 1)"
            >
                <i class="mdi mdi-chevron-left"></i>
            </button>
            <button
                v-for="page in pageNumbers"
                :key="page"
                type="button"
                :class="[
                    'min-w-9 h-9 px-2 rounded-lg text-sm font-semibold',
                    currentPage === page ? 'bg-teal-600 text-white' : 'border border-slate-200 dark:border-slate-700 text-slate-600',
                ]"
                @click="$emit('page-change', page)"
            >
                {{ page }}
            </button>
            <button
                type="button"
                :disabled="currentPage >= totalPages"
                class="w-9 h-9 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center disabled:opacity-40"
                @click="$emit('page-change', currentPage + 1)"
            >
                <i class="mdi mdi-chevron-right"></i>
            </button>
        </nav>
    </div>
</template>

<script setup>
defineProps({
    total: { type: Number, default: 0 },
    currentPage: { type: Number, default: 1 },
    totalPages: { type: Number, default: 1 },
    pageNumbers: { type: Array, default: () => [] },
});

defineEmits(["page-change"]);
</script>
