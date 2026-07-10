<template>
    <form @submit.prevent="onLoginSubmit" class="space-y-2.5 lg:space-y-3">
        <!-- Email Input -->
        <div>
            <label class="block text-xs lg:text-sm font-medium mb-1 lg:mb-1.5 text-white/80">
                Email Address
            </label>
            <div :class="[
                'relative rounded-xl h-11 lg:h-12 xl:h-14 transition-all duration-300',
                focusedField === 'email'
                    ? 'border-[#00E5FF] shadow-[0_0_12px_rgba(0,229,255,0.4)]'
                    : errors.email
                        ? 'border-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.3)]'
                        : 'border-[#1E2C44]'
            ]"
                :style="{ background: '#0F1B2E', border: focusedField === 'email' ? '1px solid #00E5FF' : errors.email ? '1px solid #f43f5e' : '1px solid #1E2C44' }">
                <div class="flex items-center h-full px-3 lg:px-4">
                    <Mail :class="[
                        'w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-2.5 transition-colors',
                        focusedField === 'email' ? 'text-cyan-400' : errors.email ? 'text-rose-400' : 'text-cyan-100/40'
                    ]" />
                    <input v-model="form.email" type="email" placeholder="you@company.com" required
                        @focus="focusedField = 'email'" @blur="focusedField = null"
                        class="flex-1 bg-transparent text-white placeholder-cyan-100/30 outline-none text-sm lg:text-base" />
                </div>
            </div>
            <p v-if="errors.email" class="text-rose-400 text-xs mt-1.5 pl-1 transition-all duration-300">
                {{ errors.email }}
            </p>
        </div>

        <!-- Password Input -->
        <div>
            <label class="block text-xs lg:text-sm font-medium mb-1 lg:mb-1.5 text-white/80">
                Password
            </label>
            <div :class="[
                'relative rounded-xl h-11 lg:h-12 xl:h-14 transition-all duration-300',
                focusedField === 'password'
                    ? 'border-[#00E5FF] shadow-[0_0_12px_rgba(0,229,255,0.4)]'
                    : errors.password
                        ? 'border-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.3)]'
                        : 'border-[#1E2C44]'
            ]"
                :style="{ background: '#0F1B2E', border: focusedField === 'password' ? '1px solid #00E5FF' : errors.password ? '1px solid #f43f5e' : '1px solid #1E2C44' }">
                <div class="flex items-center h-full px-3 lg:px-4">
                    <Lock :class="[
                        'w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-2.5 transition-colors',
                        focusedField === 'password' ? 'text-cyan-400' : errors.password ? 'text-rose-400' : 'text-cyan-100/40'
                    ]" />
                    <input v-model="form.password" :type="showPassword ? 'text' : 'password'"
                        placeholder="Enter your password" required @focus="focusedField = 'password'"
                        @blur="focusedField = null"
                        class="flex-1 bg-transparent text-white placeholder-cyan-100/30 outline-none text-sm lg:text-base" />
                    <button type="button" @click="showPassword = !showPassword"
                        class="ml-2 text-cyan-100/40 hover:text-cyan-400 transition-colors">
                        <Eye v-if="!showPassword" class="w-4 h-4 lg:w-5 lg:h-5" />
                        <EyeOff v-else class="w-4 h-4 lg:w-5 lg:h-5" />
                    </button>
                </div>
            </div>
            <p v-if="errors.password" class="text-rose-400 text-xs mt-1.5 pl-1 transition-all duration-300">
                {{ errors.password }}
            </p>
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-xs lg:text-sm">
            <label class="flex items-center gap-2 cursor-pointer group">
                <input v-model="form.rememberMe" type="checkbox"
                    class="w-4 h-4 rounded bg-[#0F1B2E] border-[#1E2C44] checked:bg-cyan-500 checked:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 cursor-pointer" />
                <span class="text-[#8FA3BF] group-hover:text-white transition-colors">Remember me</span>
            </label>
            <router-link to="/forgot-password" class="text-[#7DA8FF] hover:text-cyan-400 transition-colors">
                Forgot Password?
            </router-link>
        </div>

        <!-- Secure Login Button -->
        <button type="submit" :disabled="isLoading"
            class="w-full h-11 lg:h-12 xl:h-14 rounded-xl font-semibold text-sm lg:text-base shadow-lg transition-all duration-300 bg-gradient-to-r from-[#00E5FF] to-[#00A3FF] text-[#001018] hover:scale-[1.02] active:scale-[0.98] disabled:opacity-70 disabled:cursor-not-allowed"
            style="box-shadow: 0 8px 20px rgba(0, 229, 255, 0.3);">
            <span v-if="!isLoading">Secure Login</span>
            <span v-else class="flex items-center justify-center gap-2">
                <Loader2 class="w-5 h-5 animate-spin" />
                Authenticating...
            </span>
        </button>

        <!-- Divider -->
        <div class="flex items-center gap-3 py-0.5">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-[#00E5FF]/20 to-transparent"></div>
            <span class="text-xs text-[#6F85A5]">OR</span>
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-[#00E5FF]/20 to-transparent"></div>
        </div>

        <!-- Alternative Login Methods -->
        <div class="space-y-2">
            <!-- Microsoft SSO -->
            <button type="button" @click="handleSSOLogin"
                class="w-full h-10 lg:h-11 xl:h-12 rounded-lg lg:rounded-xl flex items-center justify-center gap-2 border border-[#00E5FF]/20 bg-[#0F1B2E]/50 text-[#00E5FF] hover:border-[#00E5FF]/40 transition-all duration-300 hover:scale-[1.02]">
                <Shield class="w-4 h-4" />
                <span class="text-xs lg:text-sm font-medium">Sign in with Microsoft 365</span>
            </button>

            <!-- Employee ID Login --> 
            <button type="button" @click="handleEmployeeIDLogin"
                class="w-full h-10 lg:h-11 xl:h-12 rounded-lg lg:rounded-xl flex items-center justify-center gap-2 border border-[#00E5FF]/20 bg-[#0F1B2E]/50 text-[#00E5FF] hover:border-[#00E5FF]/40 transition-all duration-300 hover:scale-[1.02]">
                <Mail class="w-4 h-4" />
                <span class="text-xs lg:text-sm font-medium">Login with Employee ID</span>
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Mail, Lock, Eye, EyeOff, Shield, Loader2 } from 'lucide-vue-next';
import { useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';

const router = useRouter();
const { login, isLoading } = useAuth();
const showPassword = ref(false);
const focusedField = ref<string | null>(null);

const form = reactive({
    email: '',
    password: '',
    rememberMe: false
});

const errors = reactive({
    email: '',
    password: '',
});

function validate(): boolean {
    let isValid = true;
    errors.email = '';
    errors.password = '';

    if (!form.email) {
        errors.email = 'Email address is required.';
        isValid = false;
    } else if (!/\S+@\S+\.\S+/.test(form.email)) {
        errors.email = 'Please enter a valid email address.';
        isValid = false;
    }

    if (!form.password) {
        errors.password = 'Password is required.';
        isValid = false;
    } else if (form.password.length < 8) {
        errors.password = 'Password must be at least 8 characters.';
        isValid = false;
    }

    return isValid;
}

const onLoginSubmit = async () => {
    if (validate()) {
        try {
            await login({
                email: form.email,
                password: form.password,
                remember_me: form.rememberMe
            });
        } catch (error: any) {
            if (error && error.validation) {
                if (error.validation.email) errors.email = error.validation.email;
                if (error.validation.password) errors.password = error.validation.password;
            }
        }
    }
};

const handleSSOLogin = () => {
    console.log('Microsoft SSO authentication requested');
    window.location.href = '/auth/microsoft';
};

const handleEmployeeIDLogin = () => {
    console.log('Employee ID authentication requested');
    setTimeout(() => {
        router.push('/dashboard');
    }, 1000);
};
</script>
