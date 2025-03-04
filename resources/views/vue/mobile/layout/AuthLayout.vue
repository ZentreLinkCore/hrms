<template>
  <div class="main-wrapper">
    <div class="page-wrapper full-page">
      <div class="page-content d-flex align-items-center justify-content-center">
        <div class="container">
          <div class="page-header text-center">
            <a class="nobleui-logo d-block" style="font-size: 40px;">SU<span>Builders</span></a>
          </div>
          <div class="button-container">
            <img src="@/mobile/assets/image/img2.png">
            <router-view></router-view>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { getStoredTheme, setTheme } from '@/web/utils/theme';

const isDarkTheme = ref(false);

onMounted(() => {
  const storedTheme = getStoredTheme();
  const preferredTheme = storedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  isDarkTheme.value = preferredTheme === 'dark';
  setTheme(preferredTheme);
});
</script>