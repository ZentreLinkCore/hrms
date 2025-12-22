<template>
    <div class="mobile-app-menu bg-body text-body">
        <!-- User Profile Header -->
        <div class="offcanvas-header settings-panel-header mobile-profile-header p-3 d-flex align-items-center border-bottom bg-shape">
            <div class="profile-avatar flex-shrink-0 me-3 position-relative z-1">
                <img :src="`${ user.profile && user.profile !== undefined ? user.profile : '/assets/images/profile/default.webp' }`" 
                     alt="Profile" 
                     class="rounded-circle border border-3 border-white-50"
                     style="width: 60px; height: 60px; object-fit: cover;" />
            </div>
            <div class="profile-info overflow-hidden position-relative z-1">
                <h3 class="profile-name h5 mb-1 text-white text-truncate">{{ user.fullname }}</h3>
                <p class="profile-position small mb-0 text-white-50 text-truncate">{{ user.position }}</p>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="list-group list-group-flush">
            <button 
                v-for="item in menuItems"
                :key="item.key"
                class="list-group-item list-group-item-action d-flex align-items-center p-3 border-bottom"
                :class="{ [`bg-${item.color}-subtle text-${item.color} border-${item.color}-subtle`]: activeTab === item.key, 'bg-body text-body': activeTab !== item.key }"
                @click="changeTab(item.key, item.label)"
            >
                <div class="menu-item-icon me-3 d-flex align-items-center justify-content-center rounded-circle" 
                     style="width: 42px; height: 42px;"
                     :class="activeTab === item.key ? `bg-${item.color} text-white` : `bg-${item.color}-subtle text-${item.color}`">
                    <i :class="item.icon"></i>
                </div>
                <div class="menu-item-content flex-grow-1">
                    <span class="menu-item-title fw-medium">{{ item.label }}</span>
                </div>
                <i class="fas fa-chevron-right small" :class="activeTab === item.key ? `text-${item.color}` : 'text-muted'"></i>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, inject, onMounted } from 'vue';

const user = inject('user');

const props = defineProps({
    modelValue: {
        type: String,
        default: 'cs'
    }
});

const emit = defineEmits(['update:modelValue', 'resizable', 'tabChanged']);

// Emit the initial resizable value on mount
onMounted(() => {
    emit('resizable', false);
});

const activeTab = ref(props.modelValue);

const menuItems = [
    { key: 'cs', label: 'Change Shift', icon: 'fas fa-exchange-alt', color: 'primary' },
    { key: 'aa', label: 'Missed Logs', icon: 'fas fa-clock', color: 'warning' },
    { key: 'ot', label: 'Overtime', icon: 'fas fa-user-clock', color: 'success' },
    { key: 'obt', label: 'Official Business Trip', icon: 'fas fa-briefcase', color: 'info' },
    { key: 'leave', label: 'Leave Application', icon: 'fas fa-calendar-minus', color: 'danger' }
];

const changeTab = (tabKey, tabName) => {
    activeTab.value = tabKey;
    emit('update:modelValue', tabKey);
    emit('tabChanged', tabKey, tabName);
};
</script>