<style scoped>
.stretched-link.active:after {
  background-color: var(--falcon-success);
  width: 0.25rem;
}

.search-box {
  position: sticky;
  width: auto;
  top: 0; /* stick to the top */
  z-index: 1020; /* higher than content so it stays above */
  background: var(--falcon-offcanvas-bg); /* background to cover content scrolling behind */
  display: flex;
  justify-content: space-between;
}
</style>

<template>
    <drawer v-model:show="showTimesheetDetailsDrawer">
        <template #header>
            <div class="z-1 py-1">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="text-white mb-0 me-2">
                        <span class="fas fa-user-tag me-2 fs-9"></span>Select Employee
                    </h5>
                </div>
                <p class="mb-0 fs-10 text-white opacity-75">Choose an employee to view their timesheet details</p>
            </div>
        </template>
        <template #body>
            <div class="search-box p-3">
                <form class="position-relative w-100">
                    <input class="form-control search-input fuzzy-search" v-model="timesheet.searchQuery.value" type="search" placeholder="Search..." aria-label="Search">
                    <span class="fas fa-search search-box-icon"></span>
                </form>
                <button class="btn btn-falcon-default btn-sm ms-2"
                    type="button"
                    @click="emits('showFilterModal')">
                    <span class="fas fa-filter" data-fa-transform="shrink-3 down-2"></span>
                </button>
            </div>
            <div class="btn-group d-block w-100 btn-group-navbar-style">
                <div class="d-flex align-items-center position-relative p-3" v-for="(item, index) in timesheet.filteredEmployees.value" :key="index" @click.prevent="selectEmployee(item)">
                    <div class="avatar avatar-2xl status-online">
                        <img class="rounded-circle" :src="`${ item.profile && item.profile !== undefined ? item.profile : '/assets/images/profile/default.webp' }`" alt="">
                    </div>
                    <div class="flex-1 ms-3">
                        <h6 class="mb-0 fw-semi-bold">
                            <a type="button" class="stretched-link text-900 text-decoration-none" :class="{ active: selectedEmpid === item.empid }" data-bs-dismiss="offcanvas">{{ item.empid }} {{ item.fullname }}</a>
                        </h6>
                        <p class="text-500 fs-11 mb-0">{{ item.position }}</p>
                    </div>
                </div>
            </div>
        </template>
    </drawer>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRoute } from "vue-router";

import Drawer from '@/src/components/Drawer.vue';

const emits = defineEmits(['update:show', 'selectEmployee', 'showFilterModal']);

const props = defineProps({
    showTimesheetDetails: {
        type: Boolean,
        default: false
    },
    timesheet: {
        type: Object,
        required: true
    }
});

const route = useRoute();
const selectedEmpid = computed(() => route.query.empid || null);

const showTimesheetDetailsDrawer = computed({
  get: () => props.showTimesheetDetails,
  set: (value) => emits('update:show', value)
});

function selectEmployee(item) {
    emits('selectEmployee', item);
}
</script>