<template>
    <form @submit.prevent="handleSubmit" class="space-y-4">
        <div class="text-center mb-6">
            <h5 class="text-white font-semibold text-lg lg:text-xl mb-1.5">Create New Password</h5>
            <p class="text-[#8FA3BF] text-xs lg:text-sm">
                Enter your new password below.
            </p>
        </div>

        <!-- Password Input -->
        <div>
            <label class="block text-xs lg:text-sm font-medium mb-1 lg:mb-1.5 text-white/80">
                New Password
            </label>
            <div :class="[
                'relative rounded-xl h-11 lg:h-12 xl:h-14 transition-all duration-300',
                passwordFocused
                    ? 'border-[#00E5FF] shadow-[0_0_12px_rgba(0,229,255,0.4)]'
                    : passwordError
                        ? 'border-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.3)]'
                        : 'border-[#1E2C44]'
            ]"
                :style="{ background: '#0F1B2E', border: passwordFocused ? '1px solid #00E5FF' : passwordError ? '1px solid #f43f5e' : '1px solid #1E2C44' }">
                <div class="flex items-center h-full px-3 lg:px-4">
                    <Lock :class="[
                        'w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-2.5 transition-colors',
                        passwordFocused ? 'text-cyan-400' : passwordError ? 'text-rose-400' : 'text-cyan-100/40'
                    ]" />
                    <input v-model="password" :type="showPassword ? 'text' : 'password'" placeholder="New Password" required
                        @focus="passwordFocused = true" @blur="passwordFocused = false"
                        class="flex-1 bg-transparent text-white placeholder-cyan-100/30 outline-none text-sm lg:text-base" />
                    <button type="button" @click="showPassword = !showPassword"
                        class="ml-2 text-cyan-100/40 hover:text-cyan-400 transition-colors">
                        <Eye v-if="!showPassword" class="w-4 h-4 lg:w-5 lg:h-5" />
                        <EyeOff v-else class="w-4 h-4 lg:w-5 lg:h-5" />
                    </button>
                </div>
            </div>
            <p v-if="passwordError" class="text-rose-400 text-xs mt-1.5 pl-1 transition-all duration-300">
                {{ passwordError }}
            </p>
        </div>

        <!-- Confirm Password Input -->
        <div>
            <label class="block text-xs lg:text-sm font-medium mb-1 lg:mb-1.5 text-white/80">
                Confirm New Password
            </label>
            <div :class="[
                'relative rounded-xl h-11 lg:h-12 xl:h-14 transition-all duration-300',
                confirmFocused
                    ? 'border-[#00E5FF] shadow-[0_0_12px_rgba(0,229,255,0.4)]'
                    : confirmError
                        ? 'border-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.3)]'
                        : 'border-[#1E2C44]'
            ]"
                :style="{ background: '#0F1B2E', border: confirmFocused ? '1px solid #00E5FF' : confirmError ? '1px solid #f43f5e' : '1px solid #1E2C44' }">
                <div class="flex items-center h-full px-3 lg:px-4">
                    <Lock :class="[
                        'w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-2.5 transition-colors',
                        confirmFocused ? 'text-cyan-400' : confirmError ? 'text-rose-400' : 'text-cyan-100/40'
                    ]" />
                    <input v-model="confirmPassword" :type="showConfirmPassword ? 'text' : 'password'" placeholder="Confirm Password" required
                        @focus="confirmFocused = true" @blur="confirmFocused = false"
                        class="flex-1 bg-transparent text-white placeholder-cyan-100/30 outline-none text-sm lg:text-base" />
                    <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                        class="ml-2 text-cyan-100/40 hover:text-cyan-400 transition-colors">
                        <Eye v-if="!showConfirmPassword" class="w-4 h-4 lg:w-5 lg:h-5" />
                        <EyeOff v-else class="w-4 h-4 lg:w-5 lg:h-5" />
                    </button>
                </div>
            </div>
            <p v-if="confirmError" class="text-rose-400 text-xs mt-1.5 pl-1 transition-all duration-300">
                {{ confirmError }}
            </p>
        </div>

        <!-- Submit Button -->
        <button type="submit" :disabled="isLoading"
            class="w-full h-11 lg:h-12 xl:h-14 rounded-xl font-semibold text-sm lg:text-base shadow-lg transition-all duration-300 bg-gradient-to-r from-[#00E5FF] to-[#00A3FF] text-[#001018] hover:scale-[1.02] active:scale-[0.98] disabled:opacity-70 disabled:cursor-not-allowed"
            style="box-shadow: 0 8px 20px rgba(0, 229, 255, 0.3);">
            <span v-if="!isLoading">Reset Password</span>
            <span v-else class="flex items-center justify-center gap-2">
                <Loader2 class="w-5 h-5 animate-spin" />
                Resetting...
            </span>
        </button>

        <!-- Back to Login -->
        <div class="text-center mt-4">
            <router-link to="/login" class="text-[#7DA8FF] hover:text-cyan-400 text-xs lg:text-sm transition-colors font-medium">
                Back to Login
            </router-link>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Lock, Eye, EyeOff, Loader2 } from 'lucide-vue-next';
import { useAuthApi } from '../api/auth.api';
import { useAuthValidation } from '../composables/useAuth';

// Swal is registered globally
declare const Swal: typeof import('sweetalert2').default;

const route = useRoute();
const router = useRouter();
const authApi = useAuthApi();
const { validatePassword, validatePasswordMatch } = useAuthValidation();

const token = ref('');
const email = ref('');
const password = ref('');
const confirmPassword = ref('');
const showPassword = ref(false);
const showConfirmPassword = ref(false);
const passwordFocused = ref(false);
const confirmFocused = ref(false);
const passwordError = ref('');
const confirmError = ref('');
const isLoading = ref(false);

onMounted(() => {
    token.value = (route.query.token as string) || '';
    email.value = (route.query.email as string) || '';

    if (!token.value || !email.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Link',
            text: 'Invalid reset link. Please request a new one.',
            background: '#0F1B2E',
            color: '#fff',
            confirmButtonColor: '#00E5FF',
        });
        router.push('/forgot-password');
    }
});

async function handleSubmit() {
    if (isLoading.value) return;

    passwordError.value = '';
    confirmError.value = '';

    const passwordValidation = validatePassword(password.value, 8);
    if (passwordValidation) {
        passwordError.value = passwordValidation;
        return;
    }

    const matchValidation = validatePasswordMatch(password.value, confirmPassword.value);
    if (matchValidation) {
        confirmError.value = matchValidation;
        return;
    }

    isLoading.value = true;

    try {
        await authApi.resetPassword({
            token: token.value,
            email: email.value,
            password: password.value,
            password_confirmation: confirmPassword.value,
        });

        Swal.fire({
            icon: 'success',
            title: 'Reset Success',
            text: 'Password reset successfully! Please login with your new password.',
            background: '#0F1B2E',
            color: '#fff',
            confirmButtonColor: '#00E5FF',
        });
        
        router.push('/login');
    } catch (error: any) {
        Swal.fire({
            icon: 'error',
            title: 'Reset Failed',
            text: error.message || 'Failed to reset password. Please try again.',
            background: '#0F1B2E',
            color: '#fff',
            confirmButtonColor: '#00E5FF',
        });
    } finally {
        isLoading.value = false;
    }
}
</script>
