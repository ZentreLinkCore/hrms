<style lang="scss" scoped>
.nav-item.theme-switcher-wrapper {
  input#theme-switcher {
    display: none;
  }

  label {
    display: inline-block;
    margin-bottom: 0;
  }

  .box {
    width: 48px;
    height: 24px;
    background-color: #dee2e6;
    border-radius: 12px;
    cursor: pointer;
    position: relative;
    display: flex;
    align-items: center;

    &.dark {
      background-color: #212a3a;

      .ball {
        border-color: #212a3a;
        transform: translate(100%);
      }

      i {
        color: #fbbc06 !important;
      }
    }

    .ball {
      width: 24px;
      height: 24px;
      background-color: #7987a1;
      border-radius: 50%;
      border: 3px solid #dee2e6;
      position: absolute;
      transition: transform 0.1s ease;
    }

    .icons {
      display: flex;
      align-items: center;
      justify-content: space-around;
      flex-grow: 1;
      padding: 0 3px;

      i {
        color: #060c17;
        font-size: 17.1428571429px;
      }
    }
  }
}
</style>

<template>
  <li class="theme-switcher-wrapper nav-item px-2">
    <input type="checkbox" id="theme-switcher" v-model="isDarkTheme">
    <label for="theme-switcher">
      <div class="box dark">
        <div class="ball"></div>
        <div class="icons">
          <i class='icon-md bx bx-sun'></i>
          <i class='icon-md bx bx-moon'></i>
        </div>
      </div>
    </label>
  </li>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';

const isDarkTheme = ref(false);

const getStoredTheme = () => localStorage.getItem('theme');
const setStoredTheme = (theme) => localStorage.setItem('theme', theme);

const setTheme = (theme) => {
  document.documentElement.setAttribute('data-bs-theme', theme);
  document.documentElement.classList.toggle('dark', theme === 'dark');
  const box = document.querySelector('.box');
  if (box) {
    if (theme === 'dark') {
      box.classList.remove('light');
      box.classList.add('dark');
    } else if (theme === 'light') {
      box.classList.remove('dark');
      box.classList.add('light');
    }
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