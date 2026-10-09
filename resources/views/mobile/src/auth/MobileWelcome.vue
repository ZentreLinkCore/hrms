<style lang="scss">
@use '../../assets/scss/auth/mobile-welcome';
</style>

<template>
    <div class="mobile-welcome">
        <!-- Geometric Pattern Lines -->
        <div class="bg-pattern"></div>
        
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
                        <img src="/public/zentre-link.png" alt="ZentreLink Core" class="w-16 h-16 object-contain" />
                    </div>
                </div>

                <!-- Brand Text -->
                <div class="brand-text">
                    <p>Simplify HR operations and empower your workforce with <span class="highlight">ZentreLink Core</span> — your enterprise workforce cloud.</p>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="welcome-actions">
                <router-link to="/login" class="btn-gradient">
                    Sign In
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
// Welcome screen - no logic needed, just navigation
</script>