<script setup>
import { ref } from 'vue';
import { RouterView, useRouter } from 'vue-router';
import Spinner from "@/src/components/Spinner.vue";

const loading = ref(false);
const router = useRouter();

router.beforeEach((to, from, next) => {
  
  const dashboardRoutes = ['/employee/dashboard', '/manager/dashboard', '/hr/dashboard', '/timekeeping/dashboard', '/payroll/dashboard', '/admin/dashboard'];
  if (dashboardRoutes.includes(to.path)) {
    loading.value = true;
  }
  next();
});

router.afterEach(() => {
  loading.value = false;
});
</script>

<template>
  <div>
    <Spinner :isVisible="loading" />
    <RouterView />
  </div>
</template>
