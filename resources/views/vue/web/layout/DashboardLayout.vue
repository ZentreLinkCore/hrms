<template>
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
import EmpSidebar from '@/web/pages/employee/Sidebar.vue';
import HRSidebar from '@/web/pages/hr/Sidebar.vue';
import AdminSidebar from '@/web/pages/admin/Sidebar.vue';
import PayrollSidebar from '@/web/pages/payroll/Sidebar.vue';
import ManagerSidebar from '@/web/pages/manager/Sidebar.vue';
import TkSidebar from '@/web/pages/timekeeping/Sidebar.vue';
import Navigation from '@/web/layout/Navigation.vue';
import Footer from '@/web/layout/Footer.vue';
import router from '@/app/route'

const initializeTemplate = inject('initializeTemplate');
const user = ref({})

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
});

function logout() {
    store.dispatch("logout");
}
</script>