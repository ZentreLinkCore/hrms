<template>
    <div class="mobile-app-menu bg-body text-body">
        <!-- User Profile Header -->
        <div class="mobile-profile-header p-3 position-relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="decorative-circle decorative-circle--top position-absolute"></div>
            <div class="decorative-circle decorative-circle--bottom position-absolute"></div>
            
            <div class="position-relative z-1">
                <!-- Top Row: Avatar + Name -->
                <div class="d-flex align-items-center mb-3">
                    <img :src="`${ user.profile && user.profile !== undefined ? user.profile : '/assets/images/profile/default.webp' }`" 
                         alt="Profile" 
                         class="profile-avatar rounded-circle shadow" />
                    <div class="ms-3 text-white flex-grow-1 min-w-0">
                        <div class="fw-semibold text-truncate">{{ user.fullname }}</div>
                        <div class="small opacity-75">{{ user.position }}</div>
                    </div>
                </div>
                
                <!-- Bottom Row: Info Cards -->
                <div class="d-flex gap-2">
                    <div class="info-card flex-fill rounded-3 px-3 py-2 text-white text-center">
                        <div class="small opacity-75 mb-1">Employee ID</div>
                        <div class="fw-bold small">{{ user.empid }}</div>
                    </div>
                    <div class="info-card flex-fill rounded-3 px-3 py-2 text-white text-center">
                        <div class="small opacity-75 mb-1">Status</div>
                        <div class="fw-bold small">
                            <span class="status-dot bg-success rounded-circle d-inline-block me-1"></span>
                            Active
                        </div>
                    </div>
                </div>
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