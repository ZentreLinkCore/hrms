<template>
    <simplebar class="app-sidebar-list" style="height: 550px; overflow: auto;">
        <div class="nav nav-tabs border-0 flex-column" role="tablist" aria-orientation="vertical">
            <div 
                class="hover-actions-trigger chat-contact nav-item" 
                :class="{ active: selectedEmpid === item.empid }"
                v-for="(item, index) in props.timesheet.value.employees" :key="index" 
                @click.prevent="selectEmployee(item)">
                <div class="d-flex">
                    <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" href="#" type="button">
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
import { ref, computed } from 'vue';
import { useRoute } from "vue-router";
import simplebar from 'simplebar-vue';

const emits = defineEmits([ 'selectEmployee' ]);

const props = defineProps({
    timesheet: {
        type: Object,
        required: true
    }
});

const route = useRoute();
const selectedEmpid = computed(() => route.query.empid || null);

function selectEmployee(item) {
    emits('selectEmployee', item);
}
</script>