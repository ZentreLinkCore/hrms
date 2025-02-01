<script setup>
import { ref } from 'vue';
import { RouterView, useRouter } from 'vue-router';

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
    <Spinner v-if="loading" :isVisible="loading" />
    <RouterView v-else />
  </div>
</template>
