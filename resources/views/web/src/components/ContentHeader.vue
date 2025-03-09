<style>
.iq-navbar-header {
    position: relative;
    overflow: hidden;
    height: 250px;
    border-radius: 1rem; /* Ensure consistent rounding */
}

.iq-navbar-header .iq-header-img {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
    z-index: -1;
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
    max-width: 60%;
}

.iq-navbar-header .iq-welcome-message .text-right {
    max-width: 35%;
    text-align: right;
}

.iq-navbar-header .iq-welcome-message .header-right-img {
    width: 100px;
    height: auto;
    object-fit: contain;
}

.header-bg-color {
    background-color: #008080;
}

@media (max-width: 768px) {
    .iq-navbar-header .iq-welcome-message {
        flex-direction: column;
        text-align: center;
    }

    .iq-navbar-header .iq-welcome-message .text-left,
    .iq-navbar-header .iq-welcome-message .text-right {
        max-width: 100%;
    }
}
</style>

<template>
    <div class="iq-navbar-header">
        <div
            class="iq-header-img"
            :style="{ backgroundColor: header.bgColor || '#008080' }"
        >
            <div class="iq-welcome-message d-flex align-items-center justify-content-between">
                <div class="text-left">
                    <h1 class="fw-bold">{{ header.title }}</h1>
                    <p>{{ header.description }}</p>
                </div>
                <div class="text-right" v-if="header.image">
                    <img :src="header.image"
                        alt="header"
                        class="header-right-img"
                    />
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
            bgColor: '',
            image: '',
        }),
    },
});
</script>