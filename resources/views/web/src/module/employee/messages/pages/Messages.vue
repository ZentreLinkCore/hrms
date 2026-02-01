<template>
    <!-- Mobile View -->
    <MessagesMobile v-if="isMobile" />

    <!-- Desktop View -->
    <div v-else class="page-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">Messages</h4>
            </div>
        </div>
        
        <!-- Desktop Messages UI - You can expand this later -->
        <div class="card">
            <div class="card-body">
                <p class="text-muted">Messages feature is optimized for mobile. Please use the mobile view for the best experience.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { inject, computed } from 'vue';
import MessagesMobile from '@mobile/src/module/employee/messages/pages/MessagesMobile.vue';

// Inject isMobile from DashboardLayout
const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);
</script>
