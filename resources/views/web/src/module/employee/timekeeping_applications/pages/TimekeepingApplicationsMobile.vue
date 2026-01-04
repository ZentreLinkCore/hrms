<style lang="scss">
// All mobile + timekeeping styles in one import
@use '../scss' as *;
</style>

<template>
    <div class="tk-mobile">
        <!-- Pull to Refresh Indicator -->
        <div v-if="isRefreshing" class="pull-indicator">
            <div class="spinner"></div>
            <span>Refreshing...</span>
        </div>

        <!-- HOME TAB CONTENT -->
        <HomeTabMobile v-if="activeNav === 'home'" />

        <!-- PROFILE TAB CONTENT -->
        <ProfileTabMobile 
            v-else-if="activeNav === 'profile'"
            @action="handleProfileAction"
            @logout="handleLogout"
        />

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <div class="nav-item" :class="{ active: activeNav === 'home' }" @click="setActiveNav('home')">
                <i class="fas fa-home nav-icon"></i>
                <span class="nav-label">Home</span>
            </div>
            <div class="nav-item" :class="{ active: activeNav === 'calendar' }" @click="setActiveNav('calendar')">
                <i class="fas fa-calendar-alt nav-icon"></i>
                <span class="nav-label">Calendar</span>
            </div>
            <div class="nav-item" :class="{ active: activeNav === 'apps' }" @click="setActiveNav('apps')">
                <i class="fas fa-file-alt nav-icon"></i>
                <span class="nav-label">Applications</span>
            </div>
            <div class="nav-item" :class="{ active: activeNav === 'profile' }" @click="setActiveNav('profile')">
                <i class="fas fa-user nav-icon"></i>
                <span class="nav-label">Profile</span>
            </div>
        </nav>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { useToast } from "vue-toastification";
import ProfileTabMobile from '../components/tabs/mobile/ProfileTabMobile.vue';
import HomeTabMobile from '../components/tabs/mobile/HomeTabMobile.vue';

// Toast
const toast = useToast();

// Constants
const TOAST_TIMEOUT = 3000;

// Mobile-specific State
const isRefreshing = ref(false);
const activeNav = ref('home');

// Navigation
const setActiveNav = (nav) => {
    activeNav.value = nav;
};

// Profile action handlers
const handleProfileAction = (action) => {
    const messages = {
        'personal-info': 'Opening personal information...',
        'employment': 'Opening employment details...',
        'documents': 'Opening documents...',
        'notifications': 'Managing notifications...',
        'appearance': 'Opening appearance settings...',
        'language': 'Opening language settings...',
        'password': 'Opening password settings...',
        'sessions': 'Opening active sessions...',
        'help': 'Opening help center...',
        'feedback': 'Opening feedback form...'
    };
    toast.info(messages[action] || 'Coming soon...', { timeout: TOAST_TIMEOUT });
};

const handleLogout = () => {
    toast.warning('Signing out...', { timeout: TOAST_TIMEOUT });
    // Add actual logout logic here
    // window.location.href = '/logout';
};
</script>
