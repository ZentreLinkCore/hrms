<template>
    <div class="mobile-welcome">
        <!-- Background Effects -->
        <div class="bg-gradient"></div>
        <div class="bg-glow"></div>
        <div class="bg-glow-secondary"></div>
        
        <!-- Floating Particles -->
        <div class="particles">
            <div class="particle particle-1"></div>
            <div class="particle particle-2"></div>
            <div class="particle particle-3"></div>
            <div class="particle particle-4"></div>
            <div class="particle particle-5"></div>
        </div>

        <!-- Ambient Light Rays -->
        <div class="light-rays"></div>

        <!-- Welcome Content -->
        <div class="welcome-screen">
            <div class="welcome-content">
                <!-- Logo -->
                <div class="logo-wrapper">
                    <div class="logo-glow"></div>
                    <div class="logo-box">
                        <!-- SUBuilder Logo - Startup Builder -->
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="10" fill="url(#subuilder-gradient)"/>
                            <path d="M12 26C12 26 12 22 16 22C20 22 20 18 20 18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                            <path d="M20 18C20 18 20 22 24 22C28 22 28 26 28 26" stroke="white" stroke-width="3" stroke-linecap="round"/>
                            <path d="M20 10V18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="20" cy="30" r="3" fill="white"/>
                            <defs>
                                <linearGradient id="subuilder-gradient" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#f97316"/>
                                    <stop offset="1" stop-color="#eab308"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                </div>

                <!-- Brand Text -->
                <div class="brand-text">
                    <p>Simplify HR operations and empower your workforce with <span class="highlight">SUBuilder HRMS</span> — your all-in-one HR solution.</p>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="welcome-actions">
                <router-link to="/login" class="btn-gradient">
                    Sign up
                </router-link>
                <router-link to="/login" class="btn-dark">
                    I have an account
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
// Welcome screen - no logic needed, just navigation
</script>

<style lang="scss">
@use '/resources/views/web/assets/scss/mobile/_mobile-welcome.scss';
</style>
