<template>
    <simplebar class="app-sidebar-list" style="max-height: calc(100vh); overflow: auto;">
        <div class="nav nav-tabs border-0 flex-column" role="tablist" aria-orientation="vertical">
                <div class="hover-actions-trigger chat-contact nav-item" v-for="(item, index) in props.timesheetPeriod.employees" :key="index">
                <div class="d-flex">
                    <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                        <!-- <i class="fas fa-sync-alt me-2"></i> -->
                        <div class="avatar avatar-xl status-online">
                            <img class="rounded-circle" :src="`${ item.profile && item.profile !== undefined ? '/assets/images/profile/'+item.profile : '/assets/images/profile/default.webp' }`" alt="" />
                        </div>
                        
                        <div class="flex-1 chat-contact-body ms-2 d-md-none d-lg-block">
                            <div  class="min-w-0">
                                <span class="chat-contact-content pe-3">{{ item.empid }}</span>
                                <h6 class="mb-0 chat-contact-title">{{ item.fullname }}</h6>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </simplebar>
</template>

<script setup>
import simplebar from 'simplebar-vue';

const props = defineProps({
    timesheetPeriod: {
        type: Object,
        required: true
    }
});
</script>