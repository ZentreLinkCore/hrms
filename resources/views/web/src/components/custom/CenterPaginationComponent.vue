<template>
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 py-3 w-full">
        <!-- Showing entries info -->
        <div class="text-sm text-slate-500 dark:text-slate-400 order-2 sm:order-1">
            Showing 
            <span class="font-semibold text-slate-900 dark:text-white">{{ data.from }}</span> 
            to 
            <span class="font-semibold text-slate-900 dark:text-white">{{ data.to }}</span> 
            of 
            <span class="font-semibold text-slate-900 dark:text-white">{{ data.total }}</span> 
            entries
        </div>

        <!-- Pagination Controls -->
        <nav class="flex items-center gap-1 order-1 sm:order-2" :class="{ 'opacity-50 pointer-events-none': isLoading }" aria-label="Pagination">
            <!-- First Page -->
            <button 
                @click.prevent="changePage(1)"
                :disabled="currentPage === 1"
                class="inline-flex items-center justify-center cursor-pointer w-9 h-9 text-slate-500 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-900/20 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-200 rounded-lg"
                title="First Page">
                <i class="mdi mdi-chevron-double-left text-xl"></i>
            </button>

            <!-- Previous Page -->
            <button 
                @click.prevent="changePage(currentPage - 1)"
                :disabled="currentPage === 1"
                class="inline-flex items-center justify-center cursor-pointer w-9 h-9 text-slate-500 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-900/20 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-200 rounded-lg"
                title="Previous Page">
                <i class="mdi mdi-chevron-left text-xl"></i>
            </button>

            <!-- Page Numbers -->
            <div class="flex items-center mx-1 gap-1">
                <button 
                    v-for="page in pagesToShow" 
                    :key="page"
                    @click.prevent="changePage(page)"
                    :class="[
                        'inline-flex items-center justify-center cursor-pointer w-9 h-9 text-sm font-semibold rounded-lg transition-all duration-200',
                        page === currentPage 
                            ? 'bg-teal-600 text-white pointer-events-none' 
                            : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'
                    ]">
                    {{ page }}
                </button>
            </div>

            <!-- Next Page -->
            <button 
                @click.prevent="changePage(currentPage + 1)"
                :disabled="currentPage === totalPages"
                class="inline-flex items-center justify-center cursor-pointer w-9 h-9 text-slate-500 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-900/20 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-200 rounded-lg"
                title="Next Page">
                <i class="mdi mdi-chevron-right text-xl"></i>
            </button>

            <!-- Last Page -->
            <button 
                @click.prevent="changePage(totalPages)"
                :disabled="currentPage === totalPages"
                class="inline-flex items-center justify-center cursor-pointer w-9 h-9 text-slate-500 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-900/20 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-200 rounded-lg"
                title="Last Page">
                <i class="mdi mdi-chevron-double-right text-xl"></i>
            </button>
        </nav>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    currentPage: {
        type: Number,
        required: true,
    },
    totalPages: {
        type: Number,
        required: true,
    },
    limit: {
        type: Number,
        default: 3,
    },
    isLoading: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['page-changed']);

const lastClickedPage = ref(1);

const changePage = (page) => {
    if (page >= 1 && page <= props.totalPages) {
        if (props.currentPage !== page) {
            emit('page-changed', page);
            lastClickedPage.value = page;
        }
    }
};

const pagesToShow = computed(() => {
    const maxVisiblePages = props.limit;
    const current = props.currentPage;
    const total = props.totalPages;
    const pages = [];

    let start = Math.max(1, current - Math.floor(maxVisiblePages / 2));
    let end = Math.min(total, start + maxVisiblePages - 1);

    if (end - start < maxVisiblePages - 1) {
        start = Math.max(1, end - maxVisiblePages + 1);
    }

    for (let i = start; i <= end; i++) {
        pages.push(i);
    }

    return pages;
});

</script>