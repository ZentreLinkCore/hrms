<template>
    <div class="mobile-layout">
        <!-- Pull to Refresh Indicator -->
        <div v-if="isRefreshing" class="pull-indicator">
            <div class="spinner"></div>
            <span>Refreshing...</span>
        </div>

        <!-- HOME TAB CONTENT -->
        <HomeTabMobile v-if="activeNav === 'home'" />

        <!-- TIMESHEET TAB CONTENT -->
        <TimesheetTabMobile v-else-if="activeNav === 'timesheet'" />

        <!-- CALENDAR TAB CONTENT -->
        <CalendarTabMobile v-else-if="activeNav === 'calendar'" />

        <!-- PROFILE TAB CONTENT -->
        <ProfileTabMobile 
            v-else-if="activeNav === 'profile'"
            @action="handleProfileAction"
            @logout="handleLogout"
        />

        <!-- Bottom Navigation is provided by MobileLayout.vue -->
    </div>
</template>

<script setup>
import { ref } from "vue";
import { useToast } from "vue-toastification";
import ProfileTabMobile from '../../employee_details/pages/mobile/ProfileTabMobile.vue';
import HomeTabMobile from '../components/tabs/mobile/HomeTabMobile.vue';
import TimesheetTabMobile from '../../timesheet_details/pages/mobile/TimesheetTabMobile.vue';
import CalendarTabMobile from '../components/tabs/mobile/CalendarTabMobile.vue';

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
        'feedback': 'Opening feedback form...',
        'payslip': 'Opening pay slip...',
        'loans': 'Opening loans...',
        'benefits': 'Opening compensation & benefits...',
        'ytd': 'Opening year to date...',
        'app-requests': 'Opening applications request...',
        'app-cancellation': 'Opening cancellation requests...',
        'announcements': 'Opening announcements...'
    };
    toast.info(messages[action] || 'Coming soon...', { timeout: TOAST_TIMEOUT });
};

const handleLogout = () => {
    toast.warning('Signing out...', { timeout: TOAST_TIMEOUT });
    // Add actual logout logic here
    // window.location.href = '/logout';
};
</script>
