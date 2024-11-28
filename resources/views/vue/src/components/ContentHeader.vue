<style>
.iq-navbar-header {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.iq-navbar-header .iq-header-img {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
    z-index: -1;
    -webkit-border-radius: 1rem;
    border-radius: 1rem;
}

.iq-navbar-header .iq-header-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.iq-navbar-header.navs-bg-color .iq-header-img img {
    display: none;
}

.iq-navbar-header .iq-welcome-message {
    position: absolute;
    height: 100%;
    top: 0;
    left: 0;
    width: 100%;
    padding: 25px;
    z-index: 1;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.iq-navbar-header .iq-welcome-message .text-left {
    max-width: 60%; /* Adjust as needed */
}

.iq-navbar-header .iq-welcome-message .text-right {
    max-width: 35%; /* Adjust as needed */
    text-align: right;
}

.iq-navbar-header .iq-welcome-message .header-right-img {
    width: 100px; /* Adjust size */
    height: auto;
    object-fit: contain;
}

/* Adjust padding if needed */
.iq-navbar-header .iq-container {
    padding: 1rem; /* Adjust as needed */
}

/* Add a custom background color */
.header-bg-color {
    background-color: #008080; /* Replace with your desired background color */
}
</style>

<template>
    <div class="iq-navbar-header">
        <div class="iq-header-img" :style="{ backgroundColor: header.bgColor ?? '#008080' }">
            <div class="iq-welcome-message d-flex align-items-center justify-content-between">
                <div class="text-left">
                    <h1 class="fw-bold">{{ header.title }}</h1>
                    <p>{{ header.description }}</p>
                </div>
                <div class="text-right">
                    <img src="/public/assets/images/header/calendar.png" alt="header" class="header-right-img">
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    header: {
        type: Object,
        default: () => ({
            title: '',
            description: '',
            bgColor: '#008080',
        }),
    },
});
</script>