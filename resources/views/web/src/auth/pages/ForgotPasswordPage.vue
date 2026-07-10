<template>
    <form @submit.prevent="handleSubmit" class="space-y-4">
        <div class="text-center mb-6">
            <h5 class="text-white font-semibold text-lg lg:text-xl mb-1.5">Reset Your Password</h5>
            <p class="text-[#8FA3BF] text-xs lg:text-sm">
                Enter your email address and we'll send you instructions to reset your password.
            </p>
        </div>

        <!-- Email Input -->
        <div>
            <label class="block text-xs lg:text-sm font-medium mb-1 lg:mb-1.5 text-white/80">
                Email Address
            </label>
            <div :class="[
                'relative rounded-xl h-11 lg:h-12 xl:h-14 transition-all duration-300',
                emailFocused
                    ? 'border-[#00E5FF] shadow-[0_0_12px_rgba(0,229,255,0.4)]'
                    : emailError
                        ? 'border-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.3)]'
                        : 'border-[#1E2C44]'
            ]"
                :style="{ background: '#0F1B2E', border: emailFocused ? '1px solid #00E5FF' : emailError ? '1px solid #f43f5e' : '1px solid #1E2C44' }">
                <div class="flex items-center h-full px-3 lg:px-4">
                    <Mail :class="[
                        'w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-2.5 transition-colors',
                        emailFocused ? 'text-cyan-400' : emailError ? 'text-rose-400' : 'text-cyan-100/40'
                    ]" />
                    <input v-model="email" type="email" placeholder="you@company.com" required
                        @focus="emailFocused = true" @blur="emailFocused = false"
                        class="flex-1 bg-transparent text-white placeholder-cyan-100/30 outline-none text-sm lg:text-base" />
                </div>
            </div>
            <p v-if="emailError" class="text-rose-400 text-xs mt-1.5 pl-1 transition-all duration-300">
                {{ emailError }}
            </p>
        </div>

        <!-- Submit Button -->
        <button type="submit" :disabled="isLoading"
            class="w-full h-11 lg:h-12 xl:h-14 rounded-xl font-semibold text-sm lg:text-base shadow-lg transition-all duration-300 bg-gradient-to-r from-[#00E5FF] to-[#00A3FF] text-[#001018] hover:scale-[1.02] active:scale-[0.98] disabled:opacity-70 disabled:cursor-not-allowed"
            style="box-shadow: 0 8px 20px rgba(0, 229, 255, 0.3);">
            <span v-if="!isLoading">Send Reset Link</span>
            <span v-else class="flex items-center justify-center gap-2">
                <Loader2 class="w-5 h-5 animate-spin" />
                Sending...
            </span>
        </button>

        <!-- Success Message -->
        <div v-if="successMessage" class="mt-4 p-3 bg-green-500/10 border border-green-500/30 rounded-xl text-center">
            <p class="text-green-400 text-xs lg:text-sm font-medium">{{ successMessage }}</p>
        </div>

        <!-- Back to Login -->
        <div class="text-center mt-4">
            <router-link to="/login" class="text-[#7DA8FF] hover:text-cyan-400 text-xs lg:text-sm transition-colors font-medium">
                Back to Login
            </router-link>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Mail, Loader2 } from 'lucide-vue-next';
import { useAuth, useAuthValidation } from '../composables/useAuth';

// Swal is registered globally
declare const Swal: typeof import('sweetalert2').default;

const { forgotPassword } = useAuth();
const { validateEmail } = useAuthValidation();

const email = ref('');
const emailFocused = ref(false);
const emailError = ref('');
const isLoading = ref(false);
const successMessage = ref('');

async function handleSubmit() {
    if (isLoading.value) return;

    emailError.value = '';
    successMessage.value = '';

    const emailValidation = validateEmail(email.value);
    if (emailValidation) {
        emailError.value = emailValidation;
        return;
    }

    isLoading.value = true;

    try {
        await forgotPassword(email.value);
        successMessage.value = 'Password reset instructions have been sent to your email.';
        email.value = '';
        
        Swal.fire({
            icon: 'success',
            title: 'Email Sent',
            text: 'Password reset instructions have been sent to your email.',
            background: '#0F1B2E',
            color: '#fff',
            confirmButtonColor: '#00E5FF',
        });
    } catch (error: any) {
        Swal.fire({
            icon: 'error',
            title: 'Request Failed',
            text: error.message || 'Failed to send reset email. Please try again.',
            background: '#0F1B2E',
            color: '#fff',
            confirmButtonColor: '#00E5FF',
        });
    } finally {
        isLoading.value = false;
    }
}
</script>
