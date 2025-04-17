<template>
    <footer class="footer d-flex flex-row align-items-center justify-content-between px-4 py-3 border-top small">
        <p class="text-secondary mb-1 mb-md-0">
            Copyright © 2024 <a href="https://www.darwinsumayang.com/" target="_blank">Start Up Builders</a>. All rights reserved.
        </p>
        <p class="text-secondary mb-1 mb-md-0">{{ formattedDateTime }}</p>
    </footer>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const currentDate = ref(new Date());

const formattedDateTime = computed(() => {
    const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const optionsTime = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
    const datePart = currentDate.value.toLocaleDateString(undefined, optionsDate);
    const timePart = currentDate.value.toLocaleTimeString(undefined, optionsTime);
    return `${datePart} ${timePart}`;
});

onMounted(() => {
    setInterval(() => {
        currentDate.value = new Date();
    }, 1000);
});
</script>
