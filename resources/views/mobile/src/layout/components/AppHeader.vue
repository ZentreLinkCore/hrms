<template>
    <header class="app-header">
        <div class="header-left">
            <div class="app-logo">
                <img src="/public/zentre-link.png" alt="ZentreLink Core" class="w-8 h-8 object-contain" />
            </div>
            <div class="app-brand">
                <span class="app-title">ZentreLink</span>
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
