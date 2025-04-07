<template>
    <!-- <loader-component :show="isLoader"></loader-component> -->
    <main class="main" id="top">
        <div class="container-fluid" data-layout="container">
            <component :is="access" />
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
import { ref, computed, onMounted, inject } from "vue"
import store from '@/app/store'
// import LoaderComponent from '@/src/components/custom/LoaderComponent.vue';
import EmpSidebar from '@/src/pages/employee/Sidebar.vue';
// import HRSidebar from '@/src/pages/hr/Sidebar.vue';
// import AdminSidebar from '@/src/pages/admin/Sidebar.vue';
// import PayrollSidebar from '@/src/pages/payroll/Sidebar.vue';
// import ManagerSidebar from '@/src/pages/manager/Sidebar.vue';
// import TkSidebar from '@/src/pages/timekeeping/Sidebar.vue';
import NavbarLayout from '@/src/layout/NavbarLayout.vue';
import FooterLayout from '@/src/layout/FooterLayout.vue';
import SettingsOffcanvas from '@/src/components/custom/SettingsOffcanvas.vue';
import router from '@/app/routes'

const user = ref({})
const isLoader = ref(true);

const access = computed(() => {
    const routePath = router.currentRoute.value.path;
    
    if(routePath.startsWith('/manager')){
        return ManagerSidebar;
    }else if(routePath.startsWith('/employee')){
        return EmpSidebar;
    }else if(routePath.startsWith('/hr')){
        return HRSidebar;
    }else if(routePath.startsWith('/timekeeping')){
        return TkSidebar;
    }else if(routePath.startsWith('/payroll')){
        return PayrollSidebar;
    }else if(routePath.startsWith('/admin')){
        return AdminSidebar;
    }else {
        router.push({ name: '404' });
    }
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