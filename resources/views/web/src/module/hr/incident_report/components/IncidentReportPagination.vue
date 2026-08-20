<template>
    <div v-if="total > 0" class="px-1">
        <Pagination
            :data="{ from, to, total }"
            :current-page="currentPage"
            :total-pages="totalPages"
            :is-loading="isLoading"
            @page-changed="$emit('page-change', $event)"
        />
    </div>
</template>

<script setup lang="ts">
import Pagination from "@/src/components/Pagination.vue";

defineProps({
    total: { type: Number, default: 0 },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    currentPage: { type: Number, default: 1 },
    totalPages: { type: Number, default: 1 },
    isLoading: { type: Boolean, default: false },
});

defineEmits(["page-change"]);
</script>
