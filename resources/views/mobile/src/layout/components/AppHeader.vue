<template>
    <header class="app-header">
        <div class="header-left">
            <div class="app-logo">
                <!-- SUBuilder Logo - Startup Builder -->
                <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="10" fill="url(#subuilder-gradient)"/>
                    <path d="M12 26C12 26 12 22 16 22C20 22 20 18 20 18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <path d="M20 18C20 18 20 22 24 22C28 22 28 26 28 26" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <path d="M20 10V18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="20" cy="30" r="3" fill="white"/>
                    <defs>
                        <linearGradient id="subuilder-gradient" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#6366f1"/>
                            <stop offset="1" stop-color="#8b5cf6"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <div class="app-brand">
                <span class="app-title">SUBuilder</span>
                <span class="portal-badge">Employee Portal</span>
            </div>
        </div>
        <div class="header-right">
            <button 
                class="header-action-btn theme-toggle-btn" 
                :class="{ 'is-animating': isThemeAnimating }"
                @click="$emit('toggle-theme')" 
                :title="isDarkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
            >
                <i class="fas fa-sun theme-icon sun-icon" :class="{ 'active': !isDarkMode }"></i>
                <i class="fas fa-moon theme-icon moon-icon" :class="{ 'active': isDarkMode }"></i>
            </button>
            <button 
                v-if="showPortalSwitch"
                class="header-action-btn"
                @click="$emit('show-portal-sheet')"
                title="Switch Portal"
            >
                <i class="fas fa-house-user"></i>
            </button>
            <button class="header-action-btn" @click="$emit('show-support')" title="Support Chat">
                <i class="fas fa-headset"></i>
            </button>
            <button class="header-action-btn" @click="$emit('show-notifications')">
                <i class="fas fa-bell"></i>
                <span v-if="unreadNotifications > 0" class="action-badge">{{ unreadNotifications }}</span>
            </button>
        </div>
    </header>
</template>

<script setup>
defineProps({
    isDarkMode: {
        type: Boolean,
        default: true
    },
    isThemeAnimating: {
        type: Boolean,
        default: false
    },
    showPortalSwitch: {
        type: Boolean,
        default: false
    },
    unreadNotifications: {
        type: Number,
        default: 0
    }
});

defineEmits(['toggle-theme', 'show-portal-sheet', 'show-support', 'show-notifications']);
</script>
