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
    }

    /* Adjust padding if needed */
    .iq-navbar-header .iq-container {
        padding: 1rem; /* Adjust as needed */
    }
</style>

<template>
    <div>
        <div class="iq-navbar-header">
            <div class="iq-header-img">
                <img src="/public/assets/images/dashboard/top-header.png" alt="header"
                    class="theme-color-default-img img-fluid animated-scaleX">
            </div>
            <div class="iq-welcome-message d-flex align-items-center justify-content-between">
                <div class="text-left">
                    <h1 class="fw-bold">Hello Devs!</h1>
                    <p>We are on a mission to help developers like you build successful projects for FREE.</p>
                </div>
            </div>
        </div>
    </div>
</template>
