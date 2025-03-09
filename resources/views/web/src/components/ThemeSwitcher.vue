<template>
    <div class="theme-switcher-wrapper nav-item">
      <input type="checkbox" v-model="isDarkTheme" id="theme-switcher">
      <label for="theme-switcher">
        <div class="box">
          <div class="ball"></div>
          <div class="icons">
            <i class="mdi mdi-white-balance-sunny"></i>
            <i class="mdi mdi-weather-night"></i>
          </div>
        </div>
      </label>
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted, watch } from 'vue';
  
  const isDarkTheme = ref(false);
  
  const getStoredTheme = () => localStorage.getItem('theme');
  const setStoredTheme = (theme) => localStorage.setItem('theme', theme);
  
  const setTheme = (theme) => {
    document.documentElement.setAttribute('data-bs-theme', theme);
    const box = document.querySelector('.box');
    if (theme === 'dark') {
      box.classList.remove('light');
      box.classList.add('dark');
    } else if (theme === 'light') {
      box.classList.remove('dark');
      box.classList.add('light');
    }
  };
  
  onMounted(() => {
    const storedTheme = getStoredTheme();
    if (storedTheme) {
      isDarkTheme.value = storedTheme === 'dark';
      setTheme(storedTheme);
    } else {
      const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      isDarkTheme.value = preferredTheme === 'dark';
      setTheme(preferredTheme);
      setStoredTheme(preferredTheme);
    }
  });
  
  watch(isDarkTheme, (newValue) => {
    const theme = newValue ? 'dark' : 'light';
    setStoredTheme(theme);
    setTheme(theme);
  });
  </script>
  