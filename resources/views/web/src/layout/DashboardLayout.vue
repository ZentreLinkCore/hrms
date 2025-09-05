<template>
    <loader-component :show="isLoader" />
    <main class="main" id="top">
        <div class="container-fluid" data-layout="container">
            <component v-if="sidebarComponent" :is="sidebarComponent" :user="user" />
            <div class="page-wrapper">
                <navbar-layout :user="user" />
                <router-view />
                <footer-layout />
            </div>
        </div>
    </main>
    <settings-offcanvas />
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import store from '@/app/store';
import LoaderComponent from '@/src/components/custom/LoaderComponent.vue';
import EmpSidebar from '@/src/module/employee/Sidebar.vue';
import HRSidebar from '@/src/module/hr/Sidebar.vue';
import AdminSidebar from '@/src/module/admin/Sidebar.vue';
import PayrollSidebar from '@/src/module/payroll/Sidebar.vue';
import ManagerSidebar from '@/src/module/manager/Sidebar.vue';
import TkSidebar from '@/src/module/timekeeping/Sidebar.vue';
import NavbarLayout from '@/src/layout/NavbarLayout.vue';
import FooterLayout from '@/src/layout/FooterLayout.vue';
import SettingsOffcanvas from '@/src/components/custom/SettingsOffcanvas.vue';
import router from '@/app/routes';

const user = ref({});
const isLoader = ref(true);

const sidebarMap = [
    { prefix: '/manager', component: ManagerSidebar, dashboard: '/manager/dashboard', role_id: 2 },
    { prefix: '/employee', component: EmpSidebar, dashboard: '/employee/dashboard', role_id: 3 },
    { prefix: '/hr', component: HRSidebar, dashboard: '/hr/dashboard', role_id: 4 },
    { prefix: '/timekeeping', component: TkSidebar, dashboard: '/timekeeping/dashboard', role_id: 5 },
    { prefix: '/payroll', component: PayrollSidebar, dashboard: '/payroll/dashboard', role_id: 6 },
    { prefix: '/admin', component: AdminSidebar, dashboard: '/admin/dashboard', role_id: 7 }
];

const routePath = computed(() => router.currentRoute.value.path);

const sidebar = computed(() =>
    sidebarMap.find(item => routePath.value.startsWith(item.prefix))
);

const sidebarComponent = computed(() => {
    if (sidebar.value) return sidebar.value.component;
    return null;
});

const redirectIfNeeded = () => {
    if (!sidebar.value) {
        router.replace({ name: '404' });
        return true;
    }
    
    if (routePath.value.startsWith(`${sidebar.value.prefix}/approvers-menu`) && 
        (!user.value.approver || user.value.access_type_id != sidebar.value.role_id)) 
    {
        router.replace(sidebar.value.dashboard);
    }
    if (store.getters.role !== user.value.access_type_id) {
        console.log(store.getters.role, user.value.access_type_id);
        router.replace({ name: '500' });
        return true;
    }
    return false;
};

onMounted(async () => {
    user.value = await store.dispatch("user");
    if (!redirectIfNeeded()) {
        setTimeout(() => {
            isLoader.value = false;
        }, 300);
    }
});
</script>