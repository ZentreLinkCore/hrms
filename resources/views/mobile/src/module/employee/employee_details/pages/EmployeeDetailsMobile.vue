<style lang="scss">
@use '/resources/views/mobile/assets/scss/module/employee/profile-tab';
</style>

<template>
    <div class="employee-details-mobile">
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
                <div class="menu-item" @click="handleAction('application-status')">
                    <div class="menu-item-icon teal">
                        <i class="fas fa-list-check"></i>
                    </div>
                    <div class="menu-item-text">
                        <span class="menu-item-title">Application Status</span>
                        <span class="menu-item-desc">Track your pending requests</span>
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

                <div class="menu-section-label">Compensation</div>
                <div class="menu-item" @click="handleAction('payslip')">
                    <div class="menu-item-icon green"><i class="fas fa-money-check-alt"></i></div>
                    <div class="menu-item-text">
                        <span class="menu-item-title">Pay Slip</span>
                        <span class="menu-item-desc">View salary details</span>
                    </div>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
                <div class="menu-item" @click="handleAction('loans')">
                    <div class="menu-item-icon teal"><i class="fas fa-hand-holding-usd"></i></div>
                    <div class="menu-item-text">
                        <span class="menu-item-title">Loans</span>
                        <span class="menu-item-desc">Loan balances and history</span>
                    </div>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
                <div class="menu-item" @click="handleAction('benefits')">
                    <div class="menu-item-icon pink"><i class="fas fa-gift"></i></div>
                    <div class="menu-item-text">
                        <span class="menu-item-title">Compensation & Benefits</span>
                        <span class="menu-item-desc">Benefits and allowances</span>
                    </div>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>
                <div class="menu-item" @click="handleAction('ytd')">
                    <div class="menu-item-icon indigo"><i class="fas fa-calendar-check"></i></div>
                    <div class="menu-item-text">
                        <span class="menu-item-title">Year to Date</span>
                        <span class="menu-item-desc">Annual earnings summary</span>
                    </div>
                    <i class="fas fa-chevron-right menu-item-arrow"></i>
                </div>

                <!-- Approvers Menu (visible only for approvers) -->
                <template v-if="user?.approver && user.approver === true && user.access_type_id == 3">
                    <div class="menu-section-label">Approvals</div>
                    <div class="menu-item" @click="handleAction('app-requests')">
                        <div class="menu-item-icon purple"><i class="fas fa-check-circle"></i></div>
                        <div class="menu-item-text">
                            <span class="menu-item-title">Applications Request</span>
                            <span class="menu-item-desc">Pending approvals</span>
                        </div>
                        <i class="fas fa-chevron-right menu-item-arrow"></i>
                    </div>
                    <div class="menu-item" @click="handleAction('app-cancellation')">
                        <div class="menu-item-icon red"><i class="fas fa-times-circle"></i></div>
                        <div class="menu-item-text">
                            <span class="menu-item-title">Cancellation</span>
                            <span class="menu-item-desc">Cancellation requests</span>
                        </div>
                        <i class="fas fa-chevron-right menu-item-arrow"></i>
                    </div>
                </template>

                <div class="menu-section-label">Updates</div>
                <div class="menu-item" @click="handleAction('announcements')">
                    <div class="menu-item-icon yellow"><i class="fas fa-bullhorn"></i></div>
                    <div class="menu-item-text">
                        <span class="menu-item-title">Announcements</span>
                        <span class="menu-item-desc">Company news and updates</span>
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
                <div class="m-3">
                    <button class="logout-button" @click="handleLogout" :disabled="isLoggingOut">
                    <i :class="isLoggingOut ? 'fas fa-spinner fa-spin' : 'fas fa-sign-out-alt'"></i>
                    <span>{{ isLoggingOut ? 'Signing Out...' : 'Sign Out' }}</span>
                </button>
                </div>
                <p class="version-text text-center">HRMS Mobile v1.0.0</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { inject, ref, onMounted, defineEmits } from 'vue';
import { useRouter } from 'vue-router';
import store from '@/app/store';

const user = inject('user');
const router = useRouter();

// Refs
const profileContent = ref(null);
const isLoggingOut = ref(false);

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
    // Handle direct navigation for specific actions
    if (action === 'application-status') {
        router.push('/employee/application-status');
        return;
    }
    emit('action', action);
};

const handleLogout = async () => {
    if (isLoggingOut.value) return;
    
    isLoggingOut.value = true;
    try {
        await store.dispatch('logout');
    } catch (error) {
        console.error('Logout failed:', error);
        isLoggingOut.value = false;
    }
};
</script>
