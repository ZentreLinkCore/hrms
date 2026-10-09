<style lang="scss">
// Global mobile styles - applies to all mobile views
@use '/resources/views/mobile/assets/scss/module/employee' as *;
</style>

<template>
    <div class="mobile-layout">
        <!-- Pull to Refresh Indicator -->
        <div v-if="isRefreshing" class="pull-indicator">
            <div class="spinner"></div>
            <span>Refreshing...</span>
        </div>

        <!-- Top Header - Manager Portal -->
        <header class="app-header">
            <div class="header-left">
                <div class="app-logo">
                    <img src="/public/zentre-link.png" alt="ZentreLink Core" class="w-8 h-8 object-contain" />
                </div>
                <div class="app-brand">
                    <span class="app-title">ZentreLink</span>
                    <span class="portal-badge portal-badge-manager">Manager Portal</span>
                </div>
            </div>
            <div class="header-right">
                <button 
                    class="header-action-btn theme-toggle-btn" 
                    :class="{ 'is-animating': isThemeAnimating }"
                    @click="toggleTheme" 
                    :title="isDarkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                >
                    <i class="fas fa-sun theme-icon sun-icon" :class="{ 'active': !isDarkMode }"></i>
                    <i class="fas fa-moon theme-icon moon-icon" :class="{ 'active': isDarkMode }"></i>
                </button>
                <button 
                    v-if="Array.isArray(user.portal_access) && Number(user.portal_access.length) > 1"
                    class="header-action-btn"
                    @click="showPortalSheet = true"
                    title="Switch Portal"
                >
                    <i class="fas fa-house-user"></i>
                </button>
                <button class="header-action-btn" @click="showNotifications">
                    <i class="fas fa-bell"></i>
                    <span v-if="unreadNotifications > 0" class="action-badge">{{ unreadNotifications }}</span>
                </button>
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="mobile-content has-header">
            <router-view />
        </div>

        <!-- Bottom Navigation - Manager Portal -->
        <nav class="bottom-nav-ios">
            <router-link 
                to="/manager/dashboard" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/manager/dashboard') }"
            >
                <i class="fas fa-home"></i>
                <span>Home</span>
            </router-link>

            <router-link 
                to="/manager/pending-approvals" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/manager/pending-approvals') }"
            >
                <i class="fas fa-clock"></i>
                <span>Pending</span>
                <span v-if="pendingCount > 0" class="nav-badge">{{ pendingCount }}</span>
            </router-link>

            <router-link 
                to="/manager/approved" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/manager/approved') }"
            >
                <i class="fas fa-check-circle"></i>
                <span>Approved</span>
            </router-link>

            <router-link 
                to="/manager/rejected" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/manager/rejected') }"
            >
                <i class="fas fa-times-circle"></i>
                <span>Rejected</span>
            </router-link>

            <router-link 
                to="/manager/team" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/manager/team') }"
            >
                <i class="fas fa-users"></i>
                <span>Team</span>
            </router-link>
        </nav>

        <!-- Portal Access Sheet -->
        <MobileSheetModal 
            v-model:show="showPortalSheet" 
            title="Portal Access"
            :show-close="false"
        >
            <template #header>
                <div class="apply-sheet-header">
                    <h3>Portal Access</h3>
                    <p>Switch to another portal</p>
                </div>
            </template>
            
            <div class="sheet-options">
                <button 
                    v-for="(portal, index) in user.portal_access" 
                    :key="index"
                    class="sheet-option"
                    @click="goToDashboard(portal.dashboardPath)"
                >
                    <div class="option-icon" :class="`bg-${portal.color}-subtle`">
                        <i :class="`${portal.icon} text-${portal.color}`"></i>
                    </div>
                    <div class="option-info">
                        <span class="option-name">{{ portal.text }}</span>
                    </div>
                    <i class="fas fa-chevron-right option-arrow"></i>
                </button>
            </div>
        </MobileSheetModal>
    </div>
</template>

<script setup>
import { ref, onMounted, inject } from "vue";
import { useRoute, useRouter } from "vue-router";
import { getStoredTheme, setTheme } from '@/src/utils/theme.js';
import MobileSheetModal from '@mobile/src/components/MobileSheetModal.vue';

const route = useRoute();
const router = useRouter();

// Inject user from parent layout
const user = inject('user', ref({}));

// State
const isRefreshing = ref(false);
const showPortalSheet = ref(false);
const unreadNotifications = ref(0);
const pendingCount = ref(0);
const isDarkMode = ref(true);
const isThemeAnimating = ref(false);

// Check if current route matches or starts with the given path
const isActiveRoute = (path) => {
    return route.path === path || route.path.startsWith(path + '/');
};

// Header navigation
const toggleTheme = () => {
    isThemeAnimating.value = true;
    
    setTimeout(() => {
        isDarkMode.value = !isDarkMode.value;
        const theme = isDarkMode.value ? 'dark' : 'light';
        setTheme(theme);
    }, 150);
    
    setTimeout(() => {
        isThemeAnimating.value = false;
    }, 500);
};

const showNotifications = () => {
    router.push('/manager/notifications');
};

// Navigate to portal dashboard
const goToDashboard = (path) => {
    showPortalSheet.value = false;
    window.location.href = path;
};

// Load pending approvals count
const loadPendingCount = async () => {
    try {
        // TODO: Connect to API to get pending approvals count
        // const response = await apiRequest.getPendingCount();
        // pendingCount.value = response.count || 0;
    } catch (error) {
        console.error('Failed to load pending count:', error);
    }
};

onMounted(() => {
    const savedTheme = getStoredTheme();
    if (savedTheme) {
        isDarkMode.value = savedTheme === 'dark';
        setTheme(savedTheme);
    }
    
    loadPendingCount();
});
</script>
