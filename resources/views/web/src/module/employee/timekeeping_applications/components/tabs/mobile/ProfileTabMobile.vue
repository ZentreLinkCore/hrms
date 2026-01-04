<template>
    <div class="profile-tab-content" ref="profileContent">
        <!-- Profile Header -->
        <div class="profile-tab-header">
            <div class="profile-cover-bg"></div>
            <div class="profile-info-section">
                <div class="profile-avatar-wrapper">
                    <div class="profile-avatar-ring">
                        <img v-if="user.profile" :src="user.profile" :alt="user.name" />
                        <div v-else class="avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <div class="online-badge"></div>
                </div>
                <h2 class="profile-name">{{ user?.fullname || 'Employee Name' }}</h2>
                <p class="profile-employee-id">{{ user?.empid || '00000' }}</p>
                <p class="profile-position">{{ user?.position || 'Position' }}</p>
                <div class="profile-dept-badge">
                    <i class="fas fa-building"></i>
                    <span>{{ user?.unit || 'Department' }}</span>
                </div>
            </div>
        </div>

        <!-- Menu List -->
        <div class="profile-menu-list">
            <div class="menu-section-label">Account</div>
            <div class="menu-item" @click="handleAction('personal-info')">
                <div class="menu-item-icon blue"><i class="fas fa-user-circle"></i></div>
                <div class="menu-item-text">
                    <span class="menu-item-title">Personal Information</span>
                    <span class="menu-item-desc">View and edit your details</span>
                </div>
                <i class="fas fa-chevron-right menu-item-arrow"></i>
            </div>
            <div class="menu-item" @click="handleAction('employment')">
                <div class="menu-item-icon purple"><i class="fas fa-id-badge"></i></div>
                <div class="menu-item-text">
                    <span class="menu-item-title">Employment Details</span>
                    <span class="menu-item-desc">Job info and history</span>
                </div>
                <i class="fas fa-chevron-right menu-item-arrow"></i>
            </div>
            <div class="menu-item" @click="handleAction('documents')">
                <div class="menu-item-icon orange"><i class="fas fa-folder-open"></i></div>
                <div class="menu-item-text">
                    <span class="menu-item-title">My Documents</span>
                    <span class="menu-item-desc">Contracts, certificates</span>
                </div>
                <i class="fas fa-chevron-right menu-item-arrow"></i>
            </div>

            <div class="menu-section-label">Preferences</div>
            <div class="menu-item" @click="handleAction('notifications')">
                <div class="menu-item-icon green"><i class="fas fa-bell"></i></div>
                <div class="menu-item-text">
                    <span class="menu-item-title">Notifications</span>
                    <span class="menu-item-desc">Manage alerts and reminders</span>
                </div>
                <div class="menu-item-toggle on"><i class="fas fa-toggle-on"></i></div>
            </div>
            <div class="menu-item" @click="handleAction('appearance')">
                <div class="menu-item-icon pink"><i class="fas fa-palette"></i></div>
                <div class="menu-item-text">
                    <span class="menu-item-title">Appearance</span>
                    <span class="menu-item-desc">Theme and display</span>
                </div>
                <i class="fas fa-chevron-right menu-item-arrow"></i>
            </div>

            <div class="menu-section-label">Security</div>
            <div class="menu-item" @click="handleAction('password')">
                <div class="menu-item-icon red"><i class="fas fa-lock"></i></div>
                <div class="menu-item-text">
                    <span class="menu-item-title">Change Password</span>
                    <span class="menu-item-desc">Update your password</span>
                </div>
                <i class="fas fa-chevron-right menu-item-arrow"></i>
            </div>

            <div class="menu-section-label">Support</div>
            <div class="menu-item" @click="handleAction('help')">
                <div class="menu-item-icon cyan"><i class="fas fa-question-circle"></i></div>
                <div class="menu-item-text">
                    <span class="menu-item-title">Help Center</span>
                    <span class="menu-item-desc">FAQs and support</span>
                </div>
                <i class="fas fa-chevron-right menu-item-arrow"></i>
            </div>
        </div>

        <!-- Logout -->
        <div class="profile-logout">
            <button class="logout-button" @click="handleLogout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Sign Out</span>
            </button>
            <p class="version-text">HRMS Mobile v1.0.0</p>
        </div>
    </div>
</template>

<script setup>
import { inject, ref, onMounted, defineEmits } from 'vue';

const user = inject('user');

// Refs
const profileContent = ref(null);

// Scroll to top on mount
onMounted(() => {
    if (profileContent.value) {
        profileContent.value.scrollTop = 0;
    }
});

// Emits
const emit = defineEmits(['action', 'logout']);

// Methods
const handleAction = (action) => {
    emit('action', action);
};

const handleLogout = () => {
    emit('logout');
};
</script>