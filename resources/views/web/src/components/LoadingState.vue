<template>
    <div class="app-list" v-if="isVisible">
        <div class="text-center py-6">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">{{ message }}</p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    isVisible: {
        type: Boolean,
        default: false
    },
    message: {
        type: String,
        default: 'Loading applications...'
    }
});
</script>
