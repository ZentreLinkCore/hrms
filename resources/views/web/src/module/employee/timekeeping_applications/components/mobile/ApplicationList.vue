<style lang="scss">
    @use '../../scss/application-list-style.scss'
</style>

<template>
    <div class="mobile-app-menu">
        <!-- User Profile Header -->
        <div class="mobile-profile-header">
            <div class="profile-avatar">
                <img :src="`${ user.profile && user.profile !== undefined ? user.profile : '/assets/images/profile/default.webp' }`" alt="Profile" />
            </div>
            <div class="profile-info">
                <h3 class="profile-name">{{ user.fullname }}</h3>
                <p class="profile-position">{{ user.position }}</p>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="mobile-menu-list">
            <button 
                class="mobile-menu-item" 
                :class="{ active: activeTab === 'cs' }"
                @click="changeTab('cs', 'Change Shift')"
            >
                <div class="menu-item-icon">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="menu-item-content">
                    <span class="menu-item-title">Change Shift</span>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
            </button>

            <button 
                class="mobile-menu-item" 
                :class="{ active: activeTab === 'aa' }"
                @click="changeTab('aa', 'Missed Logs')"
            >
                <div class="menu-item-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="menu-item-content">
                    <span class="menu-item-title">Missed Logs</span>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
            </button>

            <button 
                class="mobile-menu-item" 
                :class="{ active: activeTab === 'ot' }"
                @click="changeTab('ot', 'Overtime')"
            >
                <div class="menu-item-icon">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="menu-item-content">
                    <span class="menu-item-title">Overtime</span>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
            </button>

            <button 
                class="mobile-menu-item" 
                :class="{ active: activeTab === 'obt' }"
                @click="changeTab('obt', 'Official Business Trip')"
            >
                <div class="menu-item-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="menu-item-content">
                    <span class="menu-item-title">Official Business Trip</span>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
            </button>

            <button 
                class="mobile-menu-item" 
                :class="{ active: activeTab === 'leave' }"
                @click="changeTab('leave', 'Leaves Application')"
            >
                <div class="menu-item-icon">
                    <i class="fas fa-calendar-minus"></i>
                </div>
                <div class="menu-item-content">
                    <span class="menu-item-title">Leave Application</span>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, inject } from 'vue';

const user = inject('user');

const props = defineProps({
    modelValue: {
        type: String,
        default: 'cs'
    }
});

const emit = defineEmits(['update:modelValue', 'tabChanged']);

const activeTab = ref(props.modelValue);

const changeTab = (tabKey, tabName) => {
    activeTab.value = tabKey;
    emit('update:modelValue', tabKey);
    emit('tabChanged', tabKey, tabName);
};
</script>