<template>
    <div class="side-menu">
        <ul class="nav" id="sidebarNav">
            <li :class="{ 'active': currentTab === 'general' }" @click="changeTab('general')">
                <a class="text-800 d-flex align-items-center" type="button">
                    <span class="icon-md bx bxs-user"></span>
                    <span class="d-none d-md-block ms-2">General Information</span>
                </a>
            </li>
            <li :class="{ 'active': currentTab === 'remuneration' }"
                @click="changeTab('remuneration')">
                <a class="text-800 d-flex align-items-center" type="button">
                    <span class="icon-md bx bx-dollar-circle"></span>
                    <span class="d-none d-md-block ms-2">Remuneration</span>
                </a>
            </li>
            <li :class="{ 'active': currentTab === 'documents' }" @click="changeTab('documents')">
                <a class="text-800 d-flex align-items-center" type="button">
                    <span class="icon-md bx bx-envelope"></span>
                    <span class="d-none d-md-block ms-2">Documents</span>
                </a>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const router = useRouter();
const route = useRoute();

const currentTab = ref(route.query.tab || 'general');

const changeTab = (tab) => {
    currentTab.value = tab;

    const routeParams = {
        empid: route.query.empid,
        tab: currentTab.value
    }

    router.push({
        path: "/hr/employees/details",
        query: routeParams
    });
};
</script>