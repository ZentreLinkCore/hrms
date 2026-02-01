<style lang="scss">
// Global mobile styles - applies to all mobile views
@use '/resources/views/mobile/assets/scss/module/employee' as *;
</style>

<template>
    <!-- Dynamic Portal Layout Wrapper -->
    <component :is="currentPortalLayout" />
</template>

<script setup>
/**
 * MobileLayout.vue - Portal Layout Router
 * 
 * This component dynamically renders the appropriate portal-specific layout
 * based on the current route path. Each portal has its own dedicated layout:
 * 
 * - EmployeeMobileLayout.vue   - /employee/*
 * - ManagerMobileLayout.vue    - /manager/*
 * - HRMobileLayout.vue         - /hr/*
 * - TimekeepingMobileLayout.vue - /timekeeping/*
 * - PayrollMobileLayout.vue    - /payroll/*
 */
import { computed } from "vue";
import { useRoute } from "vue-router";

// Import portal-specific layouts
import EmployeeMobileLayout from './EmployeeMobileLayout.vue';
import ManagerMobileLayout from './ManagerMobileLayout.vue';
import HRMobileLayout from './HRMobileLayout.vue';
import TimekeepingMobileLayout from './TimekeepingMobileLayout.vue';
import PayrollMobileLayout from './PayrollMobileLayout.vue';

const route = useRoute();

// Map of portal paths to their layout components
const portalLayouts = {
    '/employee': EmployeeMobileLayout,
    '/manager': ManagerMobileLayout,
    '/hr': HRMobileLayout,
    '/timekeeping': TimekeepingMobileLayout,
    '/payroll': PayrollMobileLayout
};

// Determine the current portal layout based on route
const currentPortalLayout = computed(() => {
    const path = route.path;
    
    // Find matching portal layout
    for (const [portalPath, layout] of Object.entries(portalLayouts)) {
        if (path.startsWith(portalPath)) {
            return layout;
        }
    }
    
    // Default to Employee layout if no match found
    return EmployeeMobileLayout;
});
</script>
