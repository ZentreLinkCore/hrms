<template>
    <div class="d-flex justify-content-center">
        <ul class="pagination mb-sm-0">
            <!-- First button -->
            <li :class="['page-item', { disabled: currentPage === 1 }]">
                <a href="#" class="page-link" @click.prevent="changePage(1)">
                    <i class="mdi mdi-chevron-double-left"></i>
                </a>
            </li>

            <!-- Previous button -->
            <li :class="['page-item', { disabled: currentPage === 1 }]">
                <a href="#" class="page-link" @click.prevent="changePage(currentPage - 1)">
                    <i class="mdi mdi-chevron-left"></i>
                </a>
            </li>

            <!-- Page numbers limited by props.limit -->
            <li v-for="(page, index) in pagesToShow" :key="index"
                :class="['page-item', { active: page === currentPage }]">
                <a href="#" class="page-link" @click.prevent="changePage(page)">{{ page }}</a>
            </li>

            <!-- Next button -->
            <li :class="['page-item', { disabled: currentPage === totalPages }]">
                <a href="#" class="page-link" @click.prevent="changePage(currentPage + 1)">
                    <i class="mdi mdi-chevron-right"></i>
                </a>
            </li>

            <!-- Last button -->
            <li :class="['page-item', { disabled: currentPage === totalPages }]">
                <a href="#" class="page-link" @click.prevent="changePage(totalPages)">
                    <i class="mdi mdi-chevron-double-right"></i>
                </a>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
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