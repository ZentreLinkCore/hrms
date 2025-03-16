<template>
    <loader-component :show="isLoader"></loader-component>
    <div class="main-wrapper">
        <component :is="access" />
        <!-- partial -->

        <div class="page-wrapper">

            <!-- partial:partials/_navbar.html -->
            <Navigation :user="user" @logout="logout" />
            <!-- partial -->

            <router-view :user="user" />

            <!-- partial:partials/_footer.html -->
            <Footer />
            <!-- partial -->

        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, inject } from "vue"
import store from '@/app/store'
import LoaderComponent from '@/src/components/custom/LoaderComponent.vue';
import EmpSidebar from '@/src/pages/employee/Sidebar.vue';
import HRSidebar from '@/src/pages/hr/Sidebar.vue';
import AdminSidebar from '@/src/pages/admin/Sidebar.vue';
import PayrollSidebar from '@/src/pages/payroll/Sidebar.vue';
import ManagerSidebar from '@/src/pages/manager/Sidebar.vue';
import TkSidebar from '@/src/pages/timekeeping/Sidebar.vue';
import Navigation from '@/src/layout/Navigation.vue';
import Footer from '@/src/layout/Footer.vue';
import router from '@/app/routes'

const initializeTemplate = inject('initializeTemplate');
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
    if (initializeTemplate) {
        await initializeTemplate();
    }
    setTimeout(() => {
        isLoader.value = false
    }, 300)
});

function logout() {
    store.dispatch("logout");
}
</script>