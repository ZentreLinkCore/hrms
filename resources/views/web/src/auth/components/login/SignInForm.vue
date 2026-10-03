<template>
    <div class="auth-content" aria-label="Sign in to ZentreLink Core">
        <!-- Success State -->
        <div v-if="status === 'success'" class="success-view" role="status">
            <span class="success-symbol">
                <svg
                    class="icon"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="m5 12 4 4L19 6" />
                </svg>
            </span>
            <div class="eyebrow">YOU’RE IN GOOD COMPANY</div>
            <h2>You’re all set.</h2>
            <p>
                Welcome to a better workday,
                <strong>{{ (email.split('@')[0] || email) }}</strong>.
            </p>
            <div class="demo-notice">
                <svg
                    class="icon"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z" />
                    <path d="m8.5 12 2.5 2.5 4.5-5" />
                </svg>
                <p>Signed in securely. Opening your workspace…</p>
            </div>
        </div>

        <!-- Normal Sign-in Form -->
        <template v-else>
            <div class="welcome-heading">
                <span class="welcome-eyebrow">
                    YOUR PEOPLE. YOUR WORKSPACE.
                </span>
                <h1>
                    {{ t.welcome }}<span class="heading-dot">.</span>
                </h1>
                <p>{{ t.intro }}</p>
                <p class="desktop-login-context">
                    Your attendance, leave requests, payslips, and company updates. All in one secure workspace.
                </p>
            </div>

            <!-- Server alert notice if any -->
            <div v-if="serverError" class="server-error-notice" role="alert">
                <svg
                    class="icon"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v6m0 3h.01" />
                </svg>
                <span>{{ serverError }}</span>
            </div>

            <form @submit.prevent="submit" noValidate :aria-busy="status === 'loading'">
                <fieldset :disabled="status === 'loading'">
                    <div class="field">
                        <label for="email">{{ t.email }}</label>
                        <div
                            class="input-wrap"
                            :class="{ 'has-error': errors.email }"
                        >
                            <input
                                id="email"
                                name="username"
                                type="text"
                                autocomplete="username"
                                :placeholder="t.placeholder"
                                v-model="email"
                                @input="onEmailInput"
                                @blur="onEmailBlur"
                                :aria-invalid="!!errors.email"
                                :aria-describedby="errors.email ? 'email-error' : undefined"
                            />
                        </div>
                        <p v-if="errors.email" class="field-error" id="email-error">
                            <svg
                                class="icon"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.65"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v6m0 3h.01" />
                            </svg>
                            {{ errors.email }}
                        </p>
                    </div>

                    <div class="field password-field">
                        <label for="password">{{ t.password }}</label>
                        <div
                            class="input-wrap"
                            :class="{ 'has-error': errors.password }"
                        >
                            <input
                                id="password"
                                name="password"
                                :type="visible ? 'text' : 'password'"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                v-model="password"
                                @input="onPasswordInput"
                                @blur="onPasswordBlur"
                                @keydown="checkCapsLock"
                                @keyup="checkCapsLock"
                                :aria-invalid="!!errors.password"
                                :aria-describedby="errors.password ? 'password-error' : undefined"
                            />
                            <button
                                class="password-toggle"
                                type="button"
                                :aria-label="visible ? 'Hide password' : 'Show password'"
                                :aria-pressed="visible"
                                @click="visible = !visible"
                            >
                                <svg
                                    v-if="visible"
                                    class="icon"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.65"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="m3 3 18 18M10.5 5.1 12 5c6.5 0 10 7 10 7a19 19 0 0 1-3 3.8M6.3 6.3A20 20 0 0 0 2 12s3.5 7 10 7a12 12 0 0 0 5.7-1.4M10 10a3 3 0 0 0 4 4" />
                                </svg>
                                <svg
                                    v-else
                                    class="icon"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.65"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                        <p v-if="capsLockOn" class="caps-warning">
                            Caps Lock is ON
                        </p>
                        <p v-if="errors.password" class="field-error" id="password-error">
                            <svg
                                class="icon"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.65"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v6m0 3h.01" />
                            </svg>
                            {{ errors.password }}
                        </p>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input
                                type="checkbox"
                                v-model="remember"
                            />
                            <span>{{ t.remember }}</span>
                        </label>
                        <button
                            type="button"
                            class="text-link"
                            @click="$emit('open-modal', 'forgot')"
                        >
                            {{ t.forgot }}
                        </button>
                    </div>

                    <button class="primary-button" type="submit" :disabled="status === 'loading'">
                        <template v-if="status === 'loading'">
                            <Spinner color="var(--on-gold)" size="15px" />
                            {{ t.signing }}
                        </template>
                        <template v-else>
                            {{ t.signin }}
                            <svg
                                class="icon"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.65"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M4 12h15M13 6l6 6-6 6" />
                            </svg>
                        </template>
                    </button>
                </fieldset>
                <p class="sr-only" role="status">
                    {{ status === 'loading' ? t.signing : '' }}
                </p>
            </form>

            <div class="or-divider">
                <span />
                {{ t.or }}
                <span />
            </div>

            <div class="provider-buttons">
                <button
                    type="button"
                    class="secondary-button"
                    :disabled="status === 'loading'"
                    @click="$emit('open-modal', 'microsoft')"
                    aria-label="Continue with Microsoft"
                >
                    <svg width="17" height="17" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill="#f35325" d="M0 0h9v9H0z" />
                        <path fill="#81bc06" d="M11 0h9v9h-9z" />
                        <path fill="#05a6f0" d="M0 11h9v9H0z" />
                        <path fill="#ffba08" d="M11 11h9v9h-9z" />
                    </svg>
                    Microsoft
                </button>
                <button
                    type="button"
                    class="secondary-button"
                    :disabled="status === 'loading'"
                    @click="$emit('open-modal', 'google')"
                    aria-label="Continue with Google Workspace"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            fill="#4285F4"
                            d="M22 12.2c0-.7-.1-1.4-.2-2.2H12v4.2h5.6a4.8 4.8 0 0 1-2.1 3.1v2.8H19c2-1.8 3-4.4 3-7.9Z"
                        />
                        <path
                            fill="#34A853"
                            d="M12 22c2.8 0 5.2-.9 7-2.5l-3.5-2.8c-.9.6-2.1.9-3.5.9-2.7 0-5-1.8-5.8-4.2H2.6v2.8A10.5 10.5 0 0 0 12 22Z"
                        />
                        <path
                            fill="#FBBC05"
                            d="M6.2 13.4a6.2 6.2 0 0 1 0-3.8V6.8H2.6a10.5 10.5 0 0 0 0 9.4l3.6-2.8Z"
                        />
                        <path
                            fill="#EA4335"
                            d="M12 5.4c1.6 0 3 .6 4.1 1.6l3.1-3A10 10 0 0 0 12 1a10.5 10.5 0 0 0-9.4 5.8l3.6 2.8C7 7.2 9.3 5.4 12 5.4Z"
                        />
                    </svg>
                    Google Workspace
                </button>
            </div>

            <button
                type="button"
                class="secondary-button sso-button"
                :disabled="status === 'loading'"
                @click="$emit('open-modal', 'sso')"
            >
                <svg
                    class="icon"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <rect x="5" y="10" width="14" height="11" rx="2" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
                </svg>
                {{ t.sso }}
                <svg
                    class="icon"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M4 12h15M13 6l6 6-6 6" />
                </svg>
            </button>

            <div class="security-note">
                <svg
                    class="icon"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z" />
                    <path d="m8.5 12 2.5 2.5 4.5-5" />
                </svg>
                <span>{{ t.secured }}</span>
            </div>
        </template>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import type { AxiosError } from 'axios';
import type { ApiError } from '@/app/axios/axiosApiErrors';
import { useAuth } from '../../composables/useAuth';

defineEmits<{
    (e: 'open-modal', type: string): void;
}>();

const { login } = useAuth();

const t = {
    welcome: 'Welcome back',
    intro: 'A good day at work starts here.',
    email: 'Work email or employee ID',
    placeholder: 'you@company.com',
    password: 'Password',
    remember: 'Remember me',
    forgot: 'Forgot password?',
    signin: 'Sign in',
    signing: 'Signing you in…',
    or: 'or continue with',
    sso: 'Sign in with SSO',
    secured: 'Your connection is secure and encrypted.',
    emailError: 'Please enter your work email or employee ID.',
    invalidEmail: 'Please enter a valid work email address.',
    passwordError: 'Please enter your password.',
    passwordShort: 'Your password should have at least 8 characters.',
    help: 'Need a hand?',
    contact: 'Contact your HR team',
    privacy: 'Privacy',
    terms: 'Terms',
};

const email = ref('');
const password = ref('');
const visible = ref(false);
const remember = ref(false);
const capsLockOn = ref(false);
const serverError = ref('');

const errors = ref({
    email: '',
    password: '',
});

const status = ref<'idle' | 'loading' | 'success'>('idle');

function validateEmail(value: string) {
    if (!value.trim()) return t.emailError;
    if (value.includes('@') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim())) {
        return t.invalidEmail;
    }
    return '';
}

function validatePassword(value: string) {
    if (!value) return t.passwordError;
    if (value.length < 8) return t.passwordShort;
    return '';
}

function onEmailInput() {
    if (errors.value.email) errors.value.email = '';
    serverError.value = '';
}

function onEmailBlur() {
    if (email.value) {
        errors.value.email = validateEmail(email.value);
    }
}

function onPasswordInput() {
    if (errors.value.password) errors.value.password = '';
    serverError.value = '';
}

function onPasswordBlur() {
    if (password.value) {
        errors.value.password = validatePassword(password.value);
    }
}

function checkCapsLock(event: KeyboardEvent) {
    capsLockOn.value = event.getModifierState && event.getModifierState('CapsLock');
}

async function submit() {
    serverError.value = '';
    const next = {
        email: validateEmail(email.value),
        password: validatePassword(password.value),
    };
    errors.value = next;
    if (next.email || next.password) {
        const targetId = next.email ? 'email' : 'password';
        document.getElementById(targetId)?.focus();
        return;
    }

    status.value = 'loading';
    try {
        // The auth store redirects to the role dashboard itself; the success view shows until this page unmounts.
        await login(
            { email: email.value.trim(), password: password.value, remember_me: remember.value },
            { showErrorAlert: false },
        );
        status.value = 'success';
        password.value = '';
    } catch (err) {
        serverError.value = toServerMessage(err as ApiError);
        status.value = 'idle';
    }
}

function toServerMessage(err: ApiError): string {
    if (err?.validation?.email || err?.validation?.password) {
        return err.validation.email || err.validation.password;
    }
    if (err?.status === 401) {
        // The axios interceptor rewrites every 401 into a session-expiry message; read the server's own text instead.
        const serverMessage = (err.original as AxiosError<{ message?: string }>)?.response?.data?.message;
        return serverMessage && serverMessage !== 'Invalid Credentials'
            ? serverMessage
            : "That email or employee ID and password don't match. Please try again.";
    }
    if (err?.status === 429) return 'Too many sign-in attempts. Please wait a minute and try again.';
    return err?.message || 'Something went wrong. Please try again in a moment.';
}

</script>

<style scoped>
.server-error-notice {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    background: color-mix(in srgb, var(--error) 10%, transparent);
    border: 1px solid color-mix(in srgb, var(--error) 30%, transparent);
    border-radius: var(--radius);
    color: var(--error);
    font-size: 13px;
    /* Follows the page's fit-to-window spacing on desktop; 18px on phones, where the variable is unset. */
    margin-bottom: var(--viewport-gap, 18px);
}

.caps-warning {
    color: var(--warning);
    font-size: 12px;
    margin: 5px 0 0;
    font-weight: 550;
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border-width: 0;
}
</style>
