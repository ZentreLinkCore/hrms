<style lang="scss">
@use '/resources/views/mobile/assets/scss/auth/_mobile-login.scss';
</style>

<template>
    <div class="mobile-login">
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

        <!-- Header -->
        <div class="header">
            <router-link to="/welcome" class="back-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </router-link>
        </div>

        <div class="login-container">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo-wrapper">
                    <div class="logo-glow"></div>
                    <div class="logo-box">
                        <!-- SUBuilder Logo - Startup Builder -->
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="10" fill="url(#subuilder-gradient-login)"/>
                            <path d="M12 26C12 26 12 22 16 22C20 22 20 18 20 18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                            <path d="M20 18C20 18 20 22 24 22C28 22 28 26 28 26" stroke="white" stroke-width="3" stroke-linecap="round"/>
                            <path d="M20 10V18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="20" cy="30" r="3" fill="white"/>
                            <defs>
                                <linearGradient id="subuilder-gradient-login" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#f97316"/>
                                    <stop offset="1" stop-color="#eab308"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                </div>
                <h1 class="title">Sign In <span>SUBuilder</span></h1>
            </div>

            <!-- Login Form -->
            <form @submit.prevent="onSubmit" class="login-form">
                <!-- Email Input -->
                <div class="form-group">
                    <label class="form-label">Email address</label>
                    <div class="input-wrapper" :class="{ 'error': errors.email }">
                        <input 
                            type="email" 
                            class="form-input"
                            v-model="form.email"
                            placeholder="Enter your email"
                            @input="clearError('email')"
                            autocomplete="email"
                        />
                    </div>
                    <span v-if="errors.email" class="error-text">{{ errors.email }}</span>
                </div>

                <!-- Password Input -->
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper" :class="{ 'error': errors.password }">
                        <input 
                            :type="showPassword ? 'text' : 'password'" 
                            class="form-input"
                            v-model="form.password"
                            placeholder="Enter your password"
                            @input="clearError('password')"
                            autocomplete="current-password"
                        />
                        <button type="button" class="toggle-password" @click="showPassword = !showPassword">
                            <svg v-if="!showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                <line x1="2" x2="22" y1="2" y2="22"/>
                            </svg>
                        </button>
                    </div>
                    <span v-if="errors.password" class="error-text">{{ errors.password }}</span>
                </div>

                <!-- Forgot Password -->
                <div class="forgot-row">
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn-gradient login-btn" :disabled="isLoading">
                    <span v-if="!isLoading">Login</span>
                    <div class="loader" v-else></div>
                </button>

                <!-- Social Login -->
                <div class="social-section">
                    <div class="social-buttons">
                        <button type="button" class="social-btn" @click="handleSocialLogin('apple')">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                            </svg>
                            <span>Apple</span>
                        </button>
                        <button type="button" class="social-btn" @click="handleSocialLogin('google')">
                            <svg viewBox="0 0 24 24">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                            <span>Google</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import store from '@/app/store'

const showPassword = ref(false)
const isLoading = ref(false)

const form = reactive({
    email: '',
    password: ''
})

const errors = reactive({
    email: '',
    password: ''
})

function validate() {
    let isValid = true

    if (!form.email) {
        errors.email = 'Email is required'
        isValid = false
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
        errors.email = 'Please enter a valid email'
        isValid = false
    }

    if (!form.password) {
        errors.password = 'Password is required'
        isValid = false
    } else if (form.password.length < 8) {
        errors.password = 'Password must be at least 8 characters'
        isValid = false
    }

    return isValid
}

function clearError(field) {
    errors[field] = ''
}

const onSubmit = async () => {
    if (!validate()) return
    
    isLoading.value = true
    try {
        await store.dispatch('login', form)
    } catch (error) {
        console.error('Login failed:', error)
    } finally {
        isLoading.value = false
    }
}

function handleSocialLogin(provider) {
    console.log('Social login with:', provider)
}
</script>
