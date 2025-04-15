<template>
    <div class="row g-0 align-items-center">
        <!-- Showing entries -->
        <div class="col-sm-6">
            <p class="mb-3 mb-sm-0 text-center text-sm-start">
                Showing {{ data.from }} to {{ data.to }} of {{ data.total }} entries
            </p>
        </div>

        <!-- Pagination controls -->
        <div class="col-sm-6 mb-sm-0">
            <div class="d-flex justify-content-center justify-content-sm-end">
                <button class="btn btn-falcon-default btn-sm me-2" 
                    :class="[{ 'disabled': currentPage === 1 }]" type="button" 
                    @click.prevent="changePage(1)">
                    <span class="fas fa-angle-double-left"></span>
                </button>
                <button class="btn btn-falcon-default btn-sm me-2" 
                    :class="[{ 'disabled': currentPage === 1 }]" type="button" 
                    @click.prevent="changePage(currentPage - 1)">
                    <span class="fas fa-angle-left"></span>
                </button>
                <a v-for="(page, index) in pagesToShow" :key="index" 
                    class="btn btn-sm btn-falcon-default me-2" 
                    :class="[{ 'text-primary': page === currentPage }]" 
                    type="button" @click.prevent="changePage(currentPage + 1)">
                    {{ page }}
                </a>
            <!-- <a class="btn btn-sm btn-falcon-default me-2" type="button">2</a>
            <a class="btn btn-sm btn-falcon-default me-2" type="button">
                <span class="fas fa-ellipsis-h"></span>
            </a> -->
            <!-- <a class="btn btn-sm btn-falcon-default me-2" type="button">35</a> -->
                <button :class="[{ disabled: currentPage === totalPages }]" 
                    class="btn btn-falcon-default btn-sm me-2" 
                    type="button" @click.prevent="changePage(currentPage + 1)">
                    <span class="fas fa-angle-right"></span>
                </button>
                <button :class="[{ disabled: currentPage === totalPages }]" 
                    class="btn btn-falcon-default btn-sm" 
                    type="button" @click.prevent="changePage(totalPages)">
                    <span class="fas fa-angle-double-right"></span>
                </button>
            </div>
        </div>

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
});

const emit = defineEmits(['page-changed']);

const lastClickedPage = ref(null);

const changePage = (page) => {
    if (page >= 1 && page <= props.totalPages) {
        if (lastClickedPage.value !== page) {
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
