<template>
    <loader-component :show="isLoader"></loader-component>
    <main class="main" id="top">
        <div class="container-fluid" data-layout="container">
            <component :is="access" :user="user" />
            <div class="page-wrapper">
                <navbar-layout :user="user"></navbar-layout>
                <router-view></router-view>
                <footer-layout></footer-layout>
            </div>
        </div>
    </main>
    <settings-offcanvas></settings-offcanvas>
</template>

<script setup>
import { ref, computed, onMounted } from "vue"
import store from '@/app/store'
import LoaderComponent from '@/src/components/custom/LoaderComponent.vue';
import EmpSidebar from '@/src/pages/employee/Sidebar.vue';
import HRSidebar from '@/src/pages/hr/Sidebar.vue';
import AdminSidebar from '@/src/pages/admin/Sidebar.vue';
import PayrollSidebar from '@/src/pages/payroll/Sidebar.vue';
import ManagerSidebar from '@/src/pages/manager/Sidebar.vue';
import TkSidebar from '@/src/pages/timekeeping/Sidebar.vue';
import NavbarLayout from '@/src/layout/NavbarLayout.vue';
import FooterLayout from '@/src/layout/FooterLayout.vue';
import SettingsOffcanvas from '@/src/components/custom/SettingsOffcanvas.vue';
import router from '@/app/routes'

const user = ref({})
const isLoader = ref(true);

const sidebarMap = [
    { prefix: '/approvers-menu', component: EmpSidebar },
    { prefix: '/manager', component: ManagerSidebar, dashboard: '/manager/dashboard' },
    { prefix: '/employee', component: EmpSidebar, dashboard: '/employee/dashboard' },
    { prefix: '/hr', component: HRSidebar, dashboard: '/hr/dashboard' },
    { prefix: '/timekeeping', component: TkSidebar, dashboard: '/timekeeping/dashboard' },
    { prefix: '/payroll', component: PayrollSidebar, dashboard: '/payroll/dashboard' },
    { prefix: '/admin', component: AdminSidebar, dashboard: '/admin/dashboard' }
];

const access = computed(() => {
    const routePath = router.currentRoute.value.path;

    const approverSidebar = sidebarMap.find(item => item.dashboard &&
        routePath.startsWith(`/approvers-menu/`) && (!user.value.approver || user.value.approver === null)
    );
    
    if (approverSidebar) {
        router.push({ path: approverSidebar.dashboard });
        return approverSidebar.component;
    }

    const sidebar = sidebarMap.find(item => routePath.startsWith(item.prefix));
    if (sidebar) {
        return sidebar.component;
    }

    router.push({ name: '404' });
    return null;
});

onMounted(async () => {
    const res = await store.dispatch("user");
    user.value = res;
    if (store.getters.role !== res.access_type_id) {
        router.push({ name: '500' });
    }
    setTimeout(() => {
        isLoader.value = false
    }, 300)
});
</script>