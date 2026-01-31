<template>
    <!-- Mobile View -->
    <DashboardMobile v-if="isMobile" />

    <!-- Desktop View -->
    <div v-else class="page-content">
         <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
             <div>
                 <h4 class="mb-3 mb-md-0">Dashboard</h4>
             </div>
         </div>
    </div>
 </template>

<script setup>
import { inject, computed } from 'vue';
import DashboardMobile from '@mobile/src/module/employee/dashboard/pages/DashboardMobile.vue';

// Inject isMobile from DashboardLayout
const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);
</script>