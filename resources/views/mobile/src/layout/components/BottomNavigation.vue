<template>
    <nav class="bottom-nav-ios">
        <router-link 
            to="/employee/dashboard" 
            class="nav-item" 
            :class="{ active: isActiveRoute('/employee/dashboard') }"
        >
            <div class="icon-wrapper">
                <i class="fas fa-home"></i>
            </div>
            <span>Home</span>
        </router-link>

        <router-link 
            to="/employee/timesheet-details" 
            class="nav-item" 
            :class="{ active: isActiveRoute('/employee/timesheet-details') }"
        >
            <div class="icon-wrapper">
                <i class="fas fa-clock"></i>
            </div>
            <span>Timesheet</span>
        </router-link>

        <button 
            type="button"
            class="nav-item nav-item-center" 
            @click="$emit('show-apply')"
        >
            <div class="nav-fab">
                <i class="fas fa-plus"></i>
            </div>
            <span>Apply</span>
        </button>

        <router-link 
            to="/employee/messages" 
            class="nav-item" 
            :class="{ active: isActiveRoute('/employee/messages') }"
        >
            <div class="icon-wrapper">
                <i class="fas fa-comments"></i>
                <span v-if="unreadMessages > 0" class="nav-badge">{{ unreadMessages }}</span>
            </div>
            <span>Messages</span>
        </router-link>

        <router-link 
            to="/employee/employee-details" 
            class="nav-item" 
            :class="{ active: isActiveRoute('/employee/employee-details') }"
        >
            <div class="icon-wrapper">
                <i class="fas fa-user"></i>
            </div>
            <span>Profile</span>
        </router-link>
    </nav>
</template>

<script setup>
import { useRoute } from 'vue-router';

const route = useRoute();

defineProps({
    unreadMessages: {
        type: Number,
        default: 0
    }
});

defineEmits(['show-apply']);

const isActiveRoute = (path) => {
    return route.path === path || route.path.startsWith(path + '/');
};
</script>
