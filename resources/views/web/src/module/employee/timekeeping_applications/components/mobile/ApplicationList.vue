<template>
    <div class="app-sidebar show">
        <div class="app-sidebar-list">
            <div class="nav nav-tabs border-0 flex-column" role="tablist" aria-orientation="vertical">
                <div class="d-flex p-3 border-bottom">
                    <div class="avatar avatar-xl status-online">
                        <img class="rounded-circle" :src="`${ user.profile && user.profile !== undefined ? user.profile : '/assets/images/profile/default.webp' }`" alt="" />
                    </div>
                    <div class="flex-1 chat-contact-body ms-2 d-md-none d-lg-block">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0 chat-contact-title">{{ user.fullname }}</h6>
                        </div>
                        <div class="min-w-0">
                            <div class="chat-contact-content pe-3">{{ user.position }}</div>
                            <div class="position-absolute bottom-0 end-0 hover-hide"></div>
                        </div>
                    </div>
                </div>
                
                <div class="hover-actions-trigger chat-contact nav-item" @click="changeTab('cs', 'Change Shift')">
                    <div class="d-flex ms-2">
                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                            <i class="fas fa-exchange-alt me-2"></i>
                            <span class="d-md-none d-lg-block">Change Shift</span>
                        </a>
                    </div>
                </div>
                <div class="hover-actions-trigger chat-contact nav-item" @click="changeTab('aa', 'Missed Logs')">
                    <div class="d-flex ms-2">
                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                            <i class="fas fa-clock me-2"></i>
                            <span class="d-md-none d-lg-block">Missed Logs</span>
                        </a>
                    </div>
                </div>
                <div class="hover-actions-trigger chat-contact nav-item" @click="changeTab('ot', 'Overtime')">
                    <div class="d-flex ms-2">
                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                            <i class="fas fa-user-clock me-2"></i>
                            <span class="d-md-none d-lg-block">Overtime</span>
                        </a>
                    </div>
                </div>
                <div class="hover-actions-trigger chat-contact nav-item" @click="changeTab('obt', 'Official Business Trip')">
                    <div class="d-flex ms-2">
                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                            <i class="fas fa-briefcase me-2"></i>
                            <span class="d-md-none d-lg-block">OBT</span>
                        </a>
                    </div>
                </div>
                <div class="hover-actions-trigger chat-contact nav-item" @click="changeTab('leave', 'Leaves Application')">
                    <div class="d-flex ms-2">
                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                            <i class="fas fa-calendar-minus me-2"></i>
                            <span class="d-md-none d-lg-block">Leave</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, inject } from 'vue';

const user = inject('user');

// const props = defineProps({
//     modelValue: {
//         type: String,
//         default: 'cs'
//     }
// });

const changeTab = (tabKey, tabName) => {
    // emits('update:modelValue', tabKey);
    // emits('tabChanged', tabKey, tabName);
};
</script>