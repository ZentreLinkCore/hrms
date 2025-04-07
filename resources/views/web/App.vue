<template>
  <div>
    <RouterView />
  </div>
</template>

<script setup>
import { useToggleMenu } from '@/src/utils/template.js';
useToggleMenu();
</script>