<template>
    <div class="enterprise-login" :data-theme="dark ? 'dark' : 'light'">
        <!-- inert while a modal is open: the shared Modal has no focus trap of its own. -->
        <div class="app-shell" :inert="!!modal">
            <!-- Brand Panel (Left) -->
            <BrandPanel />

            <!-- Login / Auth Side (Right) -->
            <main class="login-side">
                <header class="utility-bar">
                    <div class="mobile-brand">
                        <BrandMark :size="34" />
                    </div>
                    <div class="utilities">
                        <button
                            type="button"
                            class="theme-button"
                            @click="cycleTheme"
                            :aria-label="themeButtonLabel"
                            :title="themeButtonTitle"
                        >
                            <!-- Sun icon for Light -->
                            <svg
                                v-if="themePreference === 'light'"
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
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5" />
                            </svg>
                            <!-- Moon icon for Dark -->
                            <svg
                                v-else-if="themePreference === 'dark'"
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
                                <path d="M20.5 14A8.5 8.5 0 0 1 10 3.5 8.5 8.5 0 1 0 20.5 14Z" />
                            </svg>
                            <!-- System / Auto monitor icon for System Default -->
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
                                <rect x="2" y="3" width="20" height="14" rx="2" />
                                <line x1="8" y1="21" x2="16" y2="21" />
                                <line x1="12" y1="17" x2="12" y2="21" />
                            </svg>
                        </button>
                    </div>
                </header>

                <div class="auth-area">
                    <SignInForm @open-modal="openModal" />

                    <p class="help-line">
                        Need a hand?
                        <button type="button" class="text-link" @click="openModal('help')">
                            Contact your HR team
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
                                <path d="M14 3h7v7m0-7L10 14M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5" />
                            </svg>
                        </button>
                    </p>
                </div>

                <footer class="page-footer">
                    <span>
                        © {{ currentYear }} Zentre Link Technologies. All rights reserved.
                    </span>
                    <div>
                        <button type="button" @click="openModal('privacy')">
                            Privacy
                        </button>
                        <span>·</span>
                        <button type="button" @click="openModal('terms')">
                            Terms
                        </button>
                    </div>
                </footer>
            </main>
        </div>

        <!-- Shared Modal (components/Modal.vue): it teleports to <body>, so the content re-enters the page's scope —
             .enterprise-login brings the tokens and styles, .login-modal cancels the page-root rules. -->
        <Modal :show="!!modal" dialog-class="max-w-md login-modal-panel" @close="closeModal">
            <div
                class="enterprise-login login-modal"
                :data-theme="dark ? 'dark' : 'light'"
                role="dialog"
                aria-modal="true"
                aria-labelledby="modal-title"
            >
                <div class="modal-content">
                    <button
                        type="button"
                        class="modal-close theme-button"
                        @click="closeModal"
                        aria-label="Close dialog"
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
                            <path d="m6 6 12 12M6 18 18 6" />
                        </svg>
                    </button>

                    <span class="modal-icon">
                        <svg
                            v-if="modalContent === 'forgot'"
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
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 6 9 7 9-7" />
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
                            <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z" />
                            <path d="m8.5 12 2.5 2.5 4.5-5" />
                        </svg>
                    </span>

                    <h2 id="modal-title">{{ modalTitle }}</h2>

                    <!-- Form-based Modals (Forgot Password, SSO, Microsoft, Google) -->
                    <template v-if="['forgot', 'sso', 'microsoft', 'google'].includes(modalContent)">
                        <p>
                            {{
                                modalContent === 'forgot'
                                    ? 'Enter your work email and we’ll help you reset your password.'
                                    : 'Use your company domain to find your organization’s secure sign-in.'
                            }}
                        </p>

                        <div v-if="modalMessage" class="modal-message" role="status">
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
                            <p>{{ modalMessage }}</p>
                        </div>

                        <form v-else @submit.prevent="submitModal" noValidate>
                            <label for="modal-input">
                                {{ modalContent === 'forgot' ? 'Work email' : 'Company domain' }}
                            </label>
                            <div class="input-wrap" :class="{ 'has-error': modalError }">
                                <input
                                    id="modal-input"
                                    :type="modalContent === 'forgot' ? 'email' : 'text'"
                                    :autocomplete="modalContent === 'forgot' ? 'email' : 'off'"
                                    :aria-invalid="!!modalError"
                                    :aria-describedby="modalError ? 'modal-error' : undefined"
                                    :placeholder="modalContent === 'forgot' ? 'you@company.com' : 'company.com'"
                                    v-model="modalValue"
                                    @input="modalError = ''"
                                />
                            </div>
                            <p v-if="modalError" id="modal-error" class="field-error">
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
                                {{ modalError }}
                            </p>
                            <button class="primary-button" type="submit">
                                {{ modalContent === 'forgot' ? 'Send reset link' : 'Find my workspace' }}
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
                        </form>
                        <p class="modal-footnote">
                            Interactive preview · Authentication services are not connected.
                        </p>
                    </template>

                    <!-- Help Modal -->
                    <template v-else-if="modalContent === 'help'">
                        <p>
                            Your HR team can help with your employee ID, workspace access, and account questions.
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
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="m3 6 9 7 9-7" />
                            </svg>
                            <p>
                                Contact your company’s HR administrator through your internal directory or employee help desk. Support contact details are configured by your organization.
                            </p>
                        </div>
                    </template>

                    <!-- Privacy & Terms -->
                    <template v-else>
                        <p>
                            {{
                                modalContent === 'privacy'
                                    ? 'Your people data belongs to your organization. ZentreLink Core is designed around secure access, careful permissions, and respect for personal information.'
                                    : 'ZentreLink Core brings your people and workplace together. Access is managed by your organization and should only be used by authorized employees.'
                            }}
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
                            <p>
                                Access to this workspace is managed by your organization and limited to authorized employees. Your theme preference is saved locally in your browser.
                            </p>
                        </div>
                        <p class="modal-footnote">
                            Your organization’s policies will apply in a connected workspace.
                        </p>
                    </template>
                </div>
            </div>
        </Modal>
    </div>
</template>

<script setup lang="ts">
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import BrandMark from '../components/login/BrandMark.vue';
import BrandPanel from '../components/login/BrandPanel.vue';
import SignInForm from '../components/login/SignInForm.vue';
import Modal from '@/src/components/Modal.vue';
import { setTheme } from '@/src/utils/theme';

type ModalType =
    | 'forgot'
    | 'sso'
    | 'microsoft'
    | 'google'
    | 'privacy'
    | 'terms'
    | 'help'
    | null;

type ThemePreference = 'light' | 'dark' | 'system';

const systemIsDark = ref(
    typeof window !== 'undefined' && window.matchMedia
        ? window.matchMedia('(prefers-color-scheme: dark)').matches
        : false
);

function getInitialPreference(): ThemePreference {
    if (typeof localStorage === 'undefined') return 'system';
    const storedPref = localStorage.getItem('theme_preference');
    if (storedPref === 'light' || storedPref === 'dark' || storedPref === 'system') {
        return storedPref;
    }
    const legacyTheme = localStorage.getItem('theme');
    if (legacyTheme === 'light' || legacyTheme === 'dark') {
        return legacyTheme;
    }
    return 'system';
}

const themePreference = ref<ThemePreference>(getInitialPreference());

// Effective theme: if preference is 'system', follow systemIsDark; otherwise follow explicit choice
const dark = computed(() => {
    if (themePreference.value === 'system') {
        return systemIsDark.value;
    }
    return themePreference.value === 'dark';
});

const currentYear = new Date().getFullYear();

const modal = ref<ModalType>(null);
// What the modal shows: kept after `modal` clears so the content stays put through Modal's leave transition.
const modalContent = ref<Exclude<ModalType, null>>('help');
const modalValue = ref('');
const modalMessage = ref('');
const modalError = ref('');
let modalTrigger: HTMLElement | null = null;

let mediaQuery: MediaQueryList | null = null;
const handleMediaChange = (e: MediaQueryListEvent) => {
    systemIsDark.value = e.matches;
};

onMounted(() => {
    if (typeof window !== 'undefined' && window.matchMedia) {
        mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        systemIsDark.value = mediaQuery.matches;
        mediaQuery.addEventListener('change', handleMediaChange);
    }
});

onUnmounted(() => {
    if (mediaQuery) {
        mediaQuery.removeEventListener('change', handleMediaChange);
    }
});

// One source of truth: synchronize data-bs-theme and .dark class with effective theme
watch(
    dark,
    (isDark) => {
        setTheme(isDark ? 'dark' : 'light');
    },
    { immediate: true }
);

function cycleTheme() {
    if (themePreference.value === 'light') {
        themePreference.value = 'dark';
    } else if (themePreference.value === 'dark') {
        themePreference.value = 'system';
    } else {
        themePreference.value = 'light';
    }
    localStorage.setItem('theme_preference', themePreference.value);
}

const themeButtonLabel = computed(() => {
    if (themePreference.value === 'light') return 'Theme: Light mode. Click to switch to Dark mode.';
    if (themePreference.value === 'dark') return 'Theme: Dark mode. Click to switch to System Default.';
    return `Theme: System Default (${systemIsDark.value ? 'Dark' : 'Light'}). Click to switch to Light mode.`;
});

const themeButtonTitle = computed(() => {
    if (themePreference.value === 'light') return 'Theme: Light (switch to Dark)';
    if (themePreference.value === 'dark') return 'Theme: Dark (switch to System Default)';
    return `Theme: System Default [Auto: ${systemIsDark.value ? 'Dark' : 'Light'}] (switch to Light)`;
});


// The shared Modal handles Esc, the backdrop and scroll lock; focus is ours: move it in on open (the field, else
// the close button) and hand it back to the trigger on close, once the page is no longer inert.
watch(modal, async (val) => {
    if (val) {
        modalContent.value = val;
        modalValue.value = '';
        modalMessage.value = '';
        modalError.value = '';
        modalTrigger = document.activeElement as HTMLElement | null;
        await nextTick();
        (document.querySelector<HTMLElement>('.login-modal #modal-input')
            ?? document.querySelector<HTMLElement>('.login-modal .modal-close'))?.focus();
    } else {
        await nextTick();
        modalTrigger?.focus();
        modalTrigger = null;
    }
});

function openModal(type: string) {
    modal.value = type as ModalType;
}

function closeModal() {
    modal.value = null;
}

function submitModal() {
    if (modalContent.value === 'forgot') {
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(modalValue.value.trim())) {
            modalError.value = 'Please enter a valid work email address.';
            return;
        }
        modalMessage.value =
            'Reset request previewed. In a connected workspace, you would receive a password reset email. No email has been sent.';
    } else {
        if (!/^[a-zA-Z0-9][a-zA-Z0-9.-]*\.[a-zA-Z]{2,}$/.test(modalValue.value.trim())) {
            modalError.value = 'Enter your company domain, such as company.com.';
            return;
        }
        modalMessage.value =
            'Your workspace is ready to connect. This preview is not connected to an identity provider; no sign-in request has been sent.';
    }
}

const modalTitle = computed(() => {
    switch (modalContent.value) {
        case 'forgot':
            return 'Let’s get you back in.';
        case 'sso':
            return 'Sign in to your workspace';
        case 'microsoft':
            return 'Continue with Microsoft';
        case 'google':
            return 'Continue with Google Workspace';
        case 'privacy':
            return 'Your privacy matters';
        case 'terms':
            return 'A workspace built on trust';
        default:
            return 'A little help from your team';
    }
});
</script>

<style>
/* DM Sans, self-hosted (was a render-blocking Google Fonts @import): the same variable woff2 files Google served,
   one per subset, covering weights 400–700 including the 450/550/650 in-betweens. Licence: OFL.txt beside them. */
@font-face {
    font-family: 'DM Sans';
    font-style: normal;
    font-weight: 400 700;
    font-display: swap;
    src: url('/public/assets/fonts/dm-sans/dm-sans-latin-ext.woff2') format('woff2');
    unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
@font-face {
    font-family: 'DM Sans';
    font-style: normal;
    font-weight: 400 700;
    font-display: swap;
    src: url('/public/assets/fonts/dm-sans/dm-sans-latin.woff2') format('woff2');
    unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* Arial scaled to DM Sans's metrics (ascent 992 / descent 310 per 1000), so text barely moves when the web
   font swaps in. Two faces because font-synthesis is off: Arial for 400–500 (DM Sans is 3.52% wider at 400) and
   Arial Bold for 550–700 (0.60% wider at 600). Where Arial is missing, local() fails and sans-serif takes over. */
@font-face {
    font-family: 'DM Sans Fallback';
    font-weight: 400;
    src: local('Arial'), local('ArialMT');
    size-adjust: 103.52%;
    ascent-override: 95.83%;
    descent-override: 29.95%;
    line-gap-override: 0%;
}
@font-face {
    font-family: 'DM Sans Fallback';
    font-weight: 700;
    src: local('Arial Bold'), local('Arial-BoldMT');
    size-adjust: 100.60%;
    ascent-override: 98.61%;
    descent-override: 30.82%;
    line-gap-override: 0%;
}

/* Ported 1:1 from "Enterprise HRMS Login Design/src/index.css" (Figma Make export); every selector is
   scoped under .enterprise-login so nothing leaks into the rest of the app, and dark mode keys off the
   root data-theme attribute (driven by the app-wide theme) instead of :root[data-theme]. */

.enterprise-login {
    font-family: 'DM Sans', 'DM Sans Fallback', sans-serif;
    color: var(--text);
    background: var(--background);
    font-synthesis: none;
    text-rendering: optimizeLegibility;
    -webkit-font-smoothing: antialiased;
    /* Theme switch. Every colour token holds its light AND dark value on one line, so a contrast fix cannot
       land in one theme only: var(--light-only, L) yields L while --light-only is `initial`, and
       var(--dark-only, D) yields nothing while --dark-only is a single space. [data-theme='dark'] flips both.
       This is the fallback Lightning CSS emits for light-dark(), which itself needs Safari 17.5+ — newer
       than the Safari 16.4 floor Tailwind v4 already sets. Keep the space in `--dark-only: ;`. */
    --light-only: initial;
    --dark-only: ;
    --background: var(--light-only, #fcfbf8) var(--dark-only, #0f172a);
    --surface: var(--light-only, #ffffff) var(--dark-only, #1e293b);
    --panel: var(--light-only, #f0f0e5) var(--dark-only, #172033);
    --text: var(--light-only, #2d352c) var(--dark-only, #f8fafc);
    /* Light was #73766d (4.0–4.5:1 on panel/page): muted copy and placeholders now pass AA on every surface. */
    --muted: var(--light-only, #686b62) var(--dark-only, #94a3b8);
    --secondary: var(--light-only, #45583d) var(--dark-only, #cbd5e1);
    --gold: var(--light-only, #e5bd62) var(--dark-only, #e2b755);
    --gold-hover: var(--light-only, #d9ae50) var(--dark-only, #f1c768);
    --on-gold: var(--light-only, #303426) var(--dark-only, #0f172a);
    --border: var(--light-only, #e3e3da) var(--dark-only, #334155);
    /* Was #dcded5 / #505448 (1.3:1 / 1.8:1): inputs, checkbox and provider buttons now have a ≥3:1 outline. */
    --input-border: var(--light-only, #8c8f82) var(--dark-only, #475569);
    --focus: var(--light-only, #7a8965) var(--dark-only, #60a5fa);
    --subtle: var(--light-only, #f6f6f0) var(--dark-only, #1e293b);
    --success: var(--light-only, #4c7151) var(--dark-only, #4ade80);
    --warning: var(--light-only, #9a702b) var(--dark-only, #fbbf24);
    --error: var(--light-only, #ac4d44) var(--dark-only, #f87171);
    --info: var(--light-only, #52748d) var(--dark-only, #60a5fa);
    --illustration-sun: var(--light-only, #e9cb78) var(--dark-only, #f59e0b);
    --hill-back: var(--light-only, #d4dcc1) var(--dark-only, #1e293b);
    --hill-middle: var(--light-only, #b4c29a) var(--dark-only, #334155);
    --hill-gold: var(--light-only, #d9bb66) var(--dark-only, #e2b755);
    --hill-front: var(--light-only, #667953) var(--dark-only, #475569);
    --illustration-card: var(--light-only, #fffffaf0) var(--dark-only, #1e293bf5);
    --shadow: 0 8px 28px var(--light-only, #4654350b) var(--dark-only, #00000040);
    --radius: 7px;
    /* The global stylesheet locks html/body to overflow:hidden, so this root is its own scroll container. */
    height: 100dvh;
    overflow-y: auto;
}

.enterprise-login[data-theme='dark'] {
    color-scheme: dark;
    --light-only: ;
    --dark-only: initial;
}

.enterprise-login * {
    box-sizing: border-box;
}

/* theme.css colours every h1–h6 slate in @layer base, and a direct rule beats inheritance — re-inherit
   the design's text colour (not in the export, which has no such global). */
.enterprise-login :is(h1, h2, h3) {
    color: inherit;
}

.enterprise-login {
    margin: 0;
    min-width: 320px;
}

.enterprise-login button,
.enterprise-login input,
.enterprise-login select {
    font: inherit;
}

.enterprise-login button {
    cursor: pointer;
}

.enterprise-login button,
.enterprise-login select,
.enterprise-login input {
    -webkit-tap-highlight-color: transparent;
}

.enterprise-login button {
    transition: background-color 200ms, border-color 200ms, transform 200ms;
}

.enterprise-login button:disabled {
    cursor: wait;
    opacity: .65;
}

.enterprise-login button:focus-visible,
.enterprise-login select:focus-visible,
.enterprise-login input[type='checkbox']:focus-visible {
    outline: 2px solid var(--focus);
    outline-offset: 4px;
}

.enterprise-login button:active:not(:disabled) {
    transform: translateY(1px);
}

/* House micro-transition (ui-design.md); skipped while pressed so the 1px press above still lands. */
.enterprise-login :is(.primary-button, .secondary-button):hover:not(:disabled):not(:active) {
    transform: scale(1.01);
}

.enterprise-login .icon {
    flex-shrink: 0;
}

.enterprise-login .app-shell {
    display: flex;
    min-height: 100svh;
    padding: 22px;
    gap: 22px;
}

.enterprise-login .brand-panel {
    /* Was 47% / 740px: a wider brand panel narrows the login column so the form has less empty space around it. */
    width: 52%;
    max-width: 820px;
    flex-shrink: 0;
    border-radius: 13px;
    background: var(--panel);
    padding: 38px 44px 25px;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
    /* Its contents size against the panel's own width (@container brand), not the viewport. inline-size
       only, so the panel's height still follows its content. */
    container: brand / inline-size;
}

.enterprise-login .brand {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--secondary);
    font-weight: 700;
    font-size: 29px;
    letter-spacing: -1.25px;
    line-height: 1;
}

.enterprise-login .brand-dot {
    color: var(--secondary);
}

.enterprise-login .hrms-tag {
    font-weight: 550;
    font-size: 10px;
    letter-spacing: 1px;
    border: 1px solid var(--secondary);
    opacity: .65;
    padding: 5px 6px;
    border-radius: 4px;
    margin: 4px 0 0 7px;
}

.enterprise-login .brand-story {
    margin-top: 77px;
    position: relative;
    z-index: 1;
}

.enterprise-login .eyebrow {
    font-size: 11px;
    letter-spacing: 1.8px;
    font-weight: 650;
    color: var(--secondary);
    display: flex;
    align-items: center;
    gap: 8px;
}

.enterprise-login .eyebrow > span {
    width: 6px;
    height: 6px;
    background: var(--secondary);
    border-radius: 50%;
}

.enterprise-login .brand-headline {
    font-size: clamp(36px, 3.5vw, 55px);
    font-weight: 500;
    line-height: 1.14;
    letter-spacing: -2.4px;
    margin: 19px 0 20px;
}

.enterprise-login .brand-headline > span {
    color: var(--secondary);
    position: relative;
    z-index: 0;
}

.enterprise-login .brand-headline > span::after {
    content: '';
    position: absolute;
    bottom: 3px;
    left: 0;
    right: -3px;
    height: 8px;
    background: var(--gold);
    opacity: .65;
    z-index: -1;
    border-radius: 50%;
    transform: rotate(-2deg);
}

.enterprise-login .brand-story > p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

.enterprise-login .landscape {
    position: relative;
    width: calc(100% + 38px);
    margin: 14px -19px 12px;
    min-height: 290px;
    flex: 1;
    max-height: 400px;
}

/* Headline and cards share one hero so the office scene can run behind both. */
.enterprise-login .brand-hero {
    position: relative;
    flex: 1;
    min-height: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Bleeds edge to edge across the panel (its overflow:hidden trims the overshoot on narrower paddings), fades
   out toward the headline at top-left so the text keeps its contrast, and softens at the top and bottom edges.
   Height follows the width (capped at the hero) and sits on the bottom, so a narrow, tall panel gets the skyline
   behind the cards instead of a blown-up sun/moon behind the copy. */
.enterprise-login .hero-scene {
    position: absolute;
    bottom: 0;
    left: -44px;
    width: calc(100% + 88px);
    height: auto;
    max-height: 100%;
    aspect-ratio: 800 / 520;
    mask-image:
        radial-gradient(ellipse 90% 100% at 0 0, transparent 45%, #000 95%),
        linear-gradient(to bottom, transparent, #000 14%, #000 90%, transparent);
    mask-composite: intersect;
}

.enterprise-login .people-card {
    position: absolute;
    left: 4%;
    top: 29%;
    width: 254px;
    background: var(--illustration-card);
    border: 1px solid color-mix(in srgb, var(--surface) 50%, transparent);
    border-radius: 9px;
    box-shadow: var(--shadow);
    padding: 15px 16px 16px;
    transform: rotate(-3deg);
}

.enterprise-login .card-overline {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    color: var(--muted);
    margin-bottom: 13px;
}

.enterprise-login .status-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: var(--success);
}

.enterprise-login .avatar-stack {
    display: flex;
    align-items: center;
}

.enterprise-login .avatar {
    width: 34px;
    height: 34px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    border-radius: 50%;
    border: 2px solid var(--illustration-card);
    margin-left: -9px;
    flex-shrink: 0;
}

.enterprise-login .avatar:first-child {
    margin-left: 0;
}

.enterprise-login .avatar-one {
    background: #d9bb94;
    color: #554534;
}

.enterprise-login .avatar-two {
    background: #7e917c;
    color: #fff;
}

.enterprise-login .avatar-three {
    background: #b1b7c9;
    color: #374256;
}

.enterprise-login .avatar-four {
    background: #f0ebdc;
    color: #666a55;
}

.enterprise-login .people-text {
    font-size: 11px;
    line-height: 1.6;
    margin-left: 10px;
    color: var(--muted);
}

.enterprise-login .people-text strong {
    color: var(--text);
    font-weight: 550;
    white-space: nowrap;
}

.enterprise-login .leave-card {
    position: absolute;
    right: 0;
    top: 67%;
    background: var(--illustration-card);
    border-radius: 9px;
    padding: 13px 14px;
    display: flex;
    gap: 9px;
    align-items: center;
    box-shadow: var(--shadow);
    transform: rotate(3deg);
    border: 1px solid color-mix(in srgb, var(--surface) 50%, transparent);
}

.enterprise-login .leave-card strong {
    font-weight: 550;
    font-size: 12px;
    display: block;
}

.enterprise-login .leave-card div > span {
    display: block;
    font-size: 10px;
    color: var(--muted);
    margin-top: 4px;
}

.enterprise-login .check-circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    color: var(--secondary);
    background: color-mix(in srgb, var(--hill-back) 55%, transparent);
    display: grid;
    place-items: center;
}

.enterprise-login .check-circle .icon {
    width: 15px;
}

.enterprise-login .tiny-spark {
    color: var(--gold);
    margin-left: 8px;
    font-size: 23px;
}

.enterprise-login .landscape-caption {
    position: absolute;
    bottom: 3%;
    left: 23%;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: 1.8px;
    color: var(--secondary);
    display: flex;
    gap: 8px;
    align-items: center;
}

.enterprise-login .landscape-caption span {
    height: 1px;
    width: 21px;
    background: var(--secondary);
    opacity: .5;
}

/* Dark mode: the caption straddles the hero scene's lit lawn edge (secondary fell to 3.7:1 there). */
.enterprise-login[data-theme='dark'] .landscape-caption {
    color: var(--text);
}

.enterprise-login .panel-bottom {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 29px 0 33px;
}

.enterprise-login .panel-bottom-icon {
    width: 37px;
    height: 37px;
    border: 1px solid color-mix(in srgb, var(--secondary) 17%, transparent);
    border-radius: 50%;
    display: grid;
    place-items: center;
    color: var(--secondary);
}

.enterprise-login .panel-bottom-icon .icon {
    width: 18px;
}

.enterprise-login .panel-bottom strong {
    font-size: 12px;
    font-weight: 550;
}

.enterprise-login .panel-bottom p {
    color: var(--muted);
    font-size: 11px;
    margin: 5px 0 0;
}

.enterprise-login .panel-foot {
    padding-top: 20px;
    border-top: 1px solid color-mix(in srgb, var(--secondary) 12%, transparent);
    display: flex;
    justify-content: space-between;
    gap: 8px;
    color: var(--muted);
    font-size: 11px;
}

.enterprise-login .panel-foot > span:last-child {
    display: flex;
    gap: 8px;
    align-items: center;
}

.enterprise-login .login-side {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    padding: 6px 20px 0;
}

.enterprise-login .utility-bar {
    display: flex;
    justify-content: flex-end;
    min-height: 43px;
}

.enterprise-login .utilities {
    display: flex;
    gap: 12px;
    align-items: center;
}







.enterprise-login .theme-button {
    width: 40px;
    height: 40px;
    border: 0;
    background: transparent;
    color: var(--muted);
    border-radius: var(--radius);
    display: grid;
    place-items: center;
}

.enterprise-login .theme-button:hover {
    background: var(--subtle);
    color: var(--text);
}

.enterprise-login .theme-button .icon {
    width: 18px;
    height: 18px;
}

.enterprise-login .mobile-brand {
    display: none;
}

.enterprise-login .auth-area {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 52px 0 32px;
}

.enterprise-login .auth-content {
    /* Was 380px -> 440px -> 460px for comfortable reading width on desktop. */
    max-width: 460px;
    width: 100%;
    animation: entrance 350ms ease-out;
}

.enterprise-login .welcome-eyebrow {
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
    letter-spacing: 1.55px;
}

.enterprise-login h2,
.enterprise-login .welcome-heading h1 {
    font-weight: 550;
    font-size: 38px;
    letter-spacing: -1.15px;
    line-height: 1.25;
    margin: 10px 0;
}

.enterprise-login .heading-dot {
    color: var(--gold);
}

.enterprise-login .welcome-heading > p {
    color: var(--muted);
    font-size: 15px;
    margin: 11px 0 29px;
}

.enterprise-login fieldset {
    padding: 0;
    border: 0;
    margin: 0;
    min-width: 0;
}

.enterprise-login .field {
    margin-bottom: 19px;
}

.enterprise-login .field > label,
.enterprise-login .modal-content form > label {
    display: block;
    font-size: 14px;
    font-weight: 550;
    margin-bottom: 8px;
    color: var(--text);
}

.enterprise-login .input-wrap {
    display: flex;
    align-items: center;
    background: var(--surface);
    border: 1px solid var(--input-border);
    border-radius: var(--radius);
    min-height: 50px;
    transition: border-color 160ms, box-shadow 160ms;
}

.enterprise-login .input-wrap:focus-within {
    border-color: var(--focus);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--focus) 13%, transparent);
}

.enterprise-login .input-wrap input {
    width: 100%;
    min-width: 0;
    height: 48px;
    padding: 0 16px;
    background: transparent;
    border: 0;
    outline: 0;
    color: var(--text);
    font-size: 14px;
    border-radius: var(--radius);
}

/* No 75% fade: it took placeholders to 2.9:1 (light) and 4.0:1 (dark). */
.enterprise-login .input-wrap input::placeholder {
    color: var(--muted);
}

.enterprise-login .input-wrap.has-error {
    border-color: var(--error);
}

.enterprise-login .input-wrap.has-error:focus-within {
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--error) 12%, transparent);
}

.enterprise-login .password-toggle {
    background: transparent;
    border: 0;
    color: var(--muted);
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: var(--radius);
}

.enterprise-login .password-toggle:hover {
    color: var(--text);
    background: var(--subtle);
}

.enterprise-login .password-toggle .icon {
    width: 18px;
    height: 18px;
}

.enterprise-login .password-field {
    margin-bottom: 12px;
}

.enterprise-login .field-error {
    color: var(--error);
    font-size: 13px;
    line-height: 1.5;
    margin: 7px 0 0;
    display: flex;
    align-items: center;
    gap: 6px;
}

.enterprise-login .field-error .icon {
    width: 15px;
    height: 15px;
}

.enterprise-login .form-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 17px;
    min-height: 29px;
}

.enterprise-login .remember {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    cursor: pointer;
    min-height: 36px;
}

.enterprise-login .remember input {
    appearance: none;
    width: 16px;
    height: 16px;
    border: 1px solid var(--input-border);
    background: var(--surface);
    border-radius: 4px;
    margin: 0;
    cursor: pointer;
    display: grid;
    place-content: center;
}

.enterprise-login .remember input:checked {
    background: var(--secondary);
    border-color: var(--secondary);
}

.enterprise-login .remember input:checked::after {
    content: '';
    width: 7px;
    height: 4px;
    border-left: 1.5px solid var(--background);
    border-bottom: 1.5px solid var(--background);
    transform: rotate(-45deg) translateY(-1px);
}

.enterprise-login .text-link {
    border: 0;
    background: transparent;
    padding: 8px 0;
    font-size: 13.5px;
    color: var(--secondary);
    font-weight: 550;
}

.enterprise-login .text-link:hover {
    text-decoration: underline;
    text-underline-offset: 3px;
}

.enterprise-login .primary-button {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    width: 100%;
    min-height: 50px;
    border-radius: var(--radius);
    background: var(--gold);
    border: 1px solid transparent;
    color: var(--on-gold);
    font-size: 14px;
    font-weight: 650;
}

.enterprise-login .primary-button:hover:not(:disabled) {
    background: var(--gold-hover);
}

.enterprise-login .primary-button .icon {
    width: 17px;
    height: 17px;
}

.enterprise-login .or-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 12.5px;
    color: var(--muted);
    margin: 23px 0 18px;
    white-space: nowrap;
}

.enterprise-login .or-divider > span {
    flex: 1;
    height: 1px;
    background: var(--border);
}

.enterprise-login .provider-buttons {
    display: flex;
    gap: 10px;
}

.enterprise-login .secondary-button {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 48px;
    /* Shares the input outline so the provider buttons keep a ≥3:1 edge in both themes. */
    border: 1px solid var(--input-border);
    background: var(--surface);
    color: var(--text);
    border-radius: var(--radius);
    font-size: 13.5px;
    font-weight: 500;
}

.enterprise-login .secondary-button:hover:not(:disabled) {
    border-color: var(--focus);
    background: var(--subtle);
}

/* A full-width peer of the provider buttons (it also carries .secondary-button): organisation SSO is a primary
   enterprise path, so it no longer reads as a small text link under them. */
.enterprise-login .sso-button {
    gap: 6px;
    width: 100%;
    margin: 10px 0 16px;
}

.enterprise-login .sso-button .icon {
    width: 14px;
    height: 14px;
}

.enterprise-login .sso-button .icon:last-child {
    margin-left: 3px;
}

.enterprise-login .mobile-app-section {
    display: flex;
    align-items: center;
    gap: 14px;
    border: 1px solid var(--border);
    background: var(--subtle);
    padding: 15px;
    border-radius: 8px;
}

.enterprise-login .qr-button {
    padding: 4px;
    background: #fff;
    border: 1px solid #e5e7df;
    border-radius: 4px;
    flex-shrink: 0;
}

.enterprise-login .qr {
    width: 51px;
    height: 51px;
    display: block;
}

.enterprise-login .mobile-app-copy > strong {
    font-size: 11px;
    font-weight: 550;
}

.enterprise-login .mobile-app-copy > p {
    font-size: 10px;
    margin: 4px 0 6px;
    color: var(--muted);
}

.enterprise-login .store-links {
    display: flex;
    gap: 10px;
    align-items: center;
}

.enterprise-login .store-links > button {
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: 550;
    font-size: 9px;
    padding: 3px 0;
    background: transparent;
    border: 0;
    color: var(--secondary);
}

.enterprise-login .store-links > button:hover {
    text-decoration: underline;
}

.enterprise-login .store-links .icon {
    width: 10px;
    height: 10px;
}

.enterprise-login .store-links > span {
    color: var(--muted);
    font-size: 10px;
}

.enterprise-login .security-note {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: var(--muted);
    margin-top: 19px;
}

.enterprise-login .security-note .icon {
    width: 14px;
    height: 14px;
}

.enterprise-login .help-line {
    font-size: 13.5px;
    color: var(--muted);
    margin: 26px 0 0;
}

.enterprise-login .help-line .text-link {
    font-size: 13.5px;
    margin-left: 4px;
    display: inline-flex;
    gap: 5px;
    align-items: center;
}

.enterprise-login .help-line .icon {
    width: 13px;
    height: 13px;
}

.enterprise-login .page-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 16px 4px 5px;
    font-size: 11px;
    color: var(--muted);
}

.enterprise-login .page-footer > div {
    display: flex;
    align-items: center;
    gap: 13px;
}

.enterprise-login .page-footer button {
    font-size: 12px;
    border: 0;
    background: transparent;
    color: var(--muted);
    padding: 8px 0;
}

.enterprise-login .page-footer button:hover {
    color: var(--text);
}

.enterprise-login .success-view {
    padding: 25px 0;
    animation: entrance 250ms ease-out;
}

.enterprise-login .success-symbol {
    display: grid;
    place-items: center;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    color: var(--success);
    background: color-mix(in srgb, var(--success) 12%, transparent);
    margin-bottom: 25px;
}

.enterprise-login .success-symbol .icon {
    width: 27px;
    height: 27px;
}

.enterprise-login .success-view .eyebrow {
    font-size: 11px;
}

.enterprise-login .success-view > p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.enterprise-login .demo-notice {
    padding: 15px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    border: 1px solid var(--border);
    background: var(--subtle);
    border-radius: var(--radius);
    margin: 22px 0;
}

.enterprise-login .demo-notice .icon {
    width: 18px;
    color: var(--secondary);
    margin-top: 2px;
}

.enterprise-login .demo-notice > p {
    font-size: 12px;
    line-height: 1.7;
    color: var(--muted);
    margin: 0;
}

/* The modal's content wrapper inside the shared Modal panel: it carries .enterprise-login for the tokens, theme
   switch and styles, so cancel the rules meant only for the page root (full-height scroll container, 320px floor).
   Its background fills the panel, so the modal keeps the page's palette in both themes. */
.enterprise-login.login-modal {
    height: auto;
    min-width: 0;
    overflow: visible;
}

.enterprise-login .modal-content {
    padding: 34px;
    position: relative;
}

.enterprise-login .modal-close {
    position: absolute;
    top: 9px;
    right: 9px;
}

.enterprise-login .modal-icon {
    display: grid;
    place-items: center;
    width: 45px;
    height: 45px;
    background: var(--panel);
    color: var(--secondary);
    border-radius: 10px;
    margin-bottom: 20px;
}

.enterprise-login .modal-content > h2 {
    font-size: 27px;
    letter-spacing: -.8px;
}

.enterprise-login .modal-content > p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
}

.enterprise-login .modal-content form {
    margin-top: 22px;
}

.enterprise-login .modal-content form .primary-button {
    margin-top: 18px;
}

.enterprise-login .modal-content > .modal-footnote {
    font-size: 11px;
    margin-top: 20px;
}

.enterprise-login .modal-message {
    background: var(--panel);
    color: var(--secondary);
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 15px;
    margin-top: 20px;
    border-radius: var(--radius);
}

.enterprise-login .modal-message .icon {
    width: 17px;
    margin-top: 2px;
}

.enterprise-login .modal-message p {
    margin: 0;
    font-size: 12px;
    line-height: 1.7;
}

.enterprise-login .mobile-download {
    display: flex;
    align-items: center;
    flex-direction: column;
    padding: 18px 0 24px;
    gap: 10px;
    text-align: center;
}

.enterprise-login .qr-large {
    width: 140px;
    height: 140px;
    border-radius: 6px;
    padding: 7px;
    background: #fff;
    margin-bottom: 8px;
}

.enterprise-login .mobile-download strong {
    font-size: 12px;
    font-weight: 550;
}

.enterprise-login .mobile-download > span {
    font-size: 10px;
    color: var(--muted);
    max-width: 250px;
    line-height: 1.6;
}

.enterprise-login .store-badge {
    border: 1px solid var(--border);
    padding: 12px;
    font-size: 12px;
    flex: 1;
    text-align: center;
    border-radius: var(--radius);
    color: var(--muted);
}

@keyframes entrance { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

@media (min-width: 1600px) {
    /* No centred max-width on the shell any more: it left 82px (1920) to 402px (2560) beside the panel against
       22px above and below. The panel grows instead, so the split stays balanced on wide screens. */
    .enterprise-login .brand-panel {
        width: 52%;
        max-width: 900px;
    }
    .enterprise-login .brand-story {
        margin-top: 95px;
    }
    .enterprise-login .landscape {
        max-height: 470px;
    }
}

@media (max-width: 1100px) {
    .enterprise-login .app-shell {
        padding: 16px;
        gap: 16px;
    }
    .enterprise-login .brand-panel {
        width: 48%;
        padding: 31px 30px 23px;
    }
    .enterprise-login .brand {
        font-size: 27px;
    }
    .enterprise-login .hrms-tag {
        font-size: 8px;
        margin-left: 3px;
    }
    .enterprise-login .brand-story {
        margin-top: 78px;
    }
    .enterprise-login .brand-headline {
        font-size: 41px;
        letter-spacing: -1.8px;
    }
    .enterprise-login .brand-story > p {
        font-size: 12px;
    }
    .enterprise-login .desktop-break {
        display: none;
    }
    .enterprise-login .login-side {
        padding: 4px 14px 0;
    }
    .enterprise-login .auth-content {
        max-width: 400px;
    }
    .enterprise-login .people-card {
        width: 235px;
        left: -1%;
        top: 29%;
        padding: 13px;
    }
    .enterprise-login .people-text {
        font-size: 10px;
        margin-left: 6px;
    }
    .enterprise-login .avatar {
        width: 30px;
        height: 30px;
    }
    .enterprise-login .leave-card {
        right: -3%;
        padding: 11px;
    }
    .enterprise-login .landscape {
        margin-top: 27px;
        min-height: 300px;
    }
    .enterprise-login .panel-foot > span:last-child {
        display: none;
    }
    .enterprise-login .panel-bottom {
        margin-top: 21px;
    }
}

@media (max-width: 820px) and (min-width: 701px) {
    .enterprise-login .brand-panel {
        width: 38%;
        padding: 28px 22px 22px;
    }
    /* Stays viewport-based: SignInForm's success view uses .eyebrow outside the panel too. */
    .enterprise-login .eyebrow {
        font-size: 11px;
        letter-spacing: 1.2px;
    }
    .enterprise-login .auth-area {
        padding-top: 45px;
    }
}

/* The narrow panel (content box ≤285px; today that is the 701–820px viewport range, where the panel is 38%
   wide) — keyed to the panel's real width so the cards follow the space they actually have. */
@container brand (max-width: 285px) {
    .enterprise-login .brand .hrms-tag {
        display: none;
    }
    .enterprise-login .brand-headline {
        font-size: 35px;
        letter-spacing: -1.5px;
    }
    .enterprise-login .people-card {
        left: 0;
        width: 204px;
    }
    .enterprise-login .people-text {
        font-size: 8px;
    }
    .enterprise-login .avatar {
        width: 27px;
        height: 27px;
        margin-left: -11px;
    }
    .enterprise-login .leave-card strong {
        font-size: 10px;
    }
    .enterprise-login .tiny-spark {
        display: none;
    }
    /* Too narrow for the caption: it shrank to an unreadable 6px here. */
    .enterprise-login .landscape-caption {
        display: none;
    }
    .enterprise-login .panel-bottom {
        gap: 8px;
    }
    .enterprise-login .panel-bottom strong {
        font-size: 11px;
    }
    .enterprise-login .panel-bottom p {
        font-size: 11px;
    }
    .enterprise-login .panel-bottom-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
    }
}

@media (min-width: 701px) and (max-height: 900px) {
    .enterprise-login .brand-story {
        margin-top: 55px;
    }
    .enterprise-login .landscape {
        min-height: 250px;
        max-height: 320px;
    }
    .enterprise-login .panel-bottom {
        margin: 18px 0 24px;
    }
    .enterprise-login .auth-area {
        padding: 30px 0 18px;
    }
}

@media (max-width: 700px) {
    .enterprise-login .app-shell {
        display: block;
        padding: 0;
        position: relative;
    }
    .enterprise-login .brand-panel {
        display: none;
    }
    .enterprise-login .login-side {
        padding: 16px 20px 24px;
        min-height: 100svh;
        position: relative;
        overflow: hidden;
    }
    /* Ambient warm glow on mobile for dark and light modes */
    .enterprise-login[data-theme='dark'] .login-side::before {
        content: '';
        position: absolute;
        top: -80px;
        left: 50%;
        transform: translateX(-50%);
        width: 340px;
        height: 280px;
        background: radial-gradient(circle, rgba(96, 165, 250, 0.08) 0%, rgba(51, 65, 85, 0.05) 50%, transparent 70%);
        pointer-events: none;
        z-index: 0;
        border-radius: 50%;
    }
    .enterprise-login[data-theme='light'] .login-side::before {
        content: '';
        position: absolute;
        top: -80px;
        left: 50%;
        transform: translateX(-50%);
        width: 340px;
        height: 280px;
        background: radial-gradient(circle, rgba(229, 189, 98, 0.09) 0%, rgba(180, 194, 154, 0.05) 50%, transparent 70%);
        pointer-events: none;
        z-index: 0;
        border-radius: 50%;
    }
    .enterprise-login .utility-bar {
        position: relative;
        z-index: 1;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
    }
    .enterprise-login .mobile-brand {
        display: block;
    }
    .enterprise-login .mobile-brand .brand {
        font-size: 22px;
        gap: 8px;
    }
    .enterprise-login .mobile-brand .brand > svg {
        width: 32px;
        height: 32px;
    }
    .enterprise-login .mobile-brand .hrms-tag {
        display: none;
    }
    .enterprise-login .utilities {
        gap: 6px;
    }
    .enterprise-login .auth-area {
        padding: 24px 0 18px;
        justify-content: center;
    }
    .enterprise-login .auth-content {
        max-width: 100%;
        width: 100%;
    }
    .enterprise-login .welcome-eyebrow {
        font-size: 11px;
        letter-spacing: 1.3px;
    }
    .enterprise-login h2,
    .enterprise-login .welcome-heading h1 {
        font-size: 28px;
        letter-spacing: -0.8px;
        line-height: 1.2;
        margin: 6px 0 8px;
    }
    .enterprise-login .welcome-heading > p {
        font-size: 13.5px;
        line-height: 1.5;
        margin: 4px 0 20px;
    }
    .enterprise-login .field {
        margin-bottom: 16px;
    }
    .enterprise-login .field > label {
        font-size: 13px;
        margin-bottom: 6px;
    }
    .enterprise-login .input-wrap {
        min-height: 48px;
        border-radius: 8px;
    }
    .enterprise-login .input-wrap input {
        font-size: 15px;
        height: 46px;
        padding: 0 14px;
    }
    .enterprise-login .password-toggle {
        width: 44px;
        height: 44px;
    }
    .enterprise-login .form-options {
        margin-top: 2px;
        margin-bottom: 16px;
        min-height: auto;
    }
    .enterprise-login .remember {
        font-size: 13px;
        min-height: 36px;
        gap: 8px;
    }
    .enterprise-login .remember input {
        width: 16px;
        height: 16px;
    }
    .enterprise-login .text-link {
        font-size: 13px;
        padding: 6px 0;
    }
    .enterprise-login .primary-button {
        min-height: 48px;
        font-size: 14px;
        border-radius: 8px;
    }
    .enterprise-login .or-divider {
        margin: 18px 0 15px;
        font-size: 12px;
    }
    .enterprise-login .provider-buttons {
        gap: 8px;
    }
    .enterprise-login .secondary-button {
        min-height: 46px;
        font-size: 13px;
        border-radius: 8px;
    }
    .enterprise-login .sso-button {
        margin: 8px 0 14px;
        min-height: 46px;
    }
    .enterprise-login .security-note {
        margin-top: 16px;
        font-size: 12px;
    }
    .enterprise-login .help-line {
        margin-top: 22px;
        font-size: 13px;
    }
    .enterprise-login .help-line .text-link {
        font-size: 13px;
    }
    .enterprise-login .page-footer {
        max-width: 100%;
        width: 100%;
        margin: 0 auto;
        padding: 16px 0 8px;
        font-size: 11.5px;
    }
    .enterprise-login .page-footer button {
        font-size: 11.5px;
        min-height: 36px;
    }
    .enterprise-login .modal-content {
        padding: 26px 20px;
    }
}

@media (max-width: 380px) {
    .enterprise-login .login-side {
        padding-left: 16px;
        padding-right: 16px;
    }
    .enterprise-login .welcome-heading h1 {
        font-size: 25px;
    }
    .enterprise-login .provider-buttons {
        gap: 6px;
    }
    .enterprise-login .secondary-button {
        font-size: 12px;
        gap: 6px;
        padding: 0 6px;
    }
    .enterprise-login .page-footer {
        flex-direction: column;
        gap: 4px;
        text-align: center;
    }
}

@media (max-width: 700px) {
    .enterprise-login .theme-button,
    .enterprise-login .text-link,
    .enterprise-login .page-footer button {
        min-height: 40px;
    }
    .enterprise-login .theme-button {
        min-width: 40px;
    }
}

.enterprise-login .hrms-details,
.enterprise-login .desktop-login-context {
    display: none;
}

@media (min-width: 1024px) {
    .enterprise-login .brand-story {
        margin-top: 42px;
    }
    .enterprise-login .brand-story > p {
        max-width: 460px;
    }
    .enterprise-login .landscape {
        min-height: 220px;
        max-height: 280px;
        margin-top: 10px;
        margin-bottom: 24px;
    }
    .enterprise-login .landscape-caption {
        bottom: -6px;
    }
    .enterprise-login .hrms-details {
        display: block;
        padding-top: 20px;
        border-top: 1px solid color-mix(in srgb, var(--secondary) 15%, transparent);
    }
    .enterprise-login .hrms-details-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 17px;
    }
    .enterprise-login .hrms-details-heading h2 {
        font-size: 14px;
        font-weight: 600;
        line-height: 1.5;
        letter-spacing: -.2px;
        margin: 0;
    }
    .enterprise-login .hrms-details-heading > span {
        color: var(--muted);
        font-size: 11px;
        font-weight: 550;
        letter-spacing: 1.1px;
    }
    .enterprise-login .hrms-feature-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 24px;
    }
    .enterprise-login .hrms-feature {
        display: flex;
        gap: 8px;
        align-items: flex-start;
    }
    .enterprise-login .hrms-feature > .icon {
        width: 14px;
        height: 14px;
        color: var(--secondary);
        margin-top: 2px;
    }
    .enterprise-login .hrms-feature h3 {
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
        margin: 0 0 4px;
    }
    .enterprise-login .hrms-feature p {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.65;
        margin: 0;
    }
    .enterprise-login .panel-bottom {
        margin: 23px 0;
    }
    .enterprise-login .panel-bottom p {
        line-height: 1.6;
    }
    .enterprise-login .welcome-heading > .desktop-login-context {
        display: block;
        font-size: 14px;
        line-height: 1.75;
        margin: -15px 0 25px;
        max-width: 460px;
    }
}

/* Let supporting content yield space before shrinking authentication controls. */

@media (min-width: 701px) {
    .enterprise-login .app-shell {
        --viewport-gap: clamp(8px, calc((100svh - 640px) * .06), 18px);
        height: 100svh;
        min-height: 640px;
        padding: clamp(12px, 2svh, 22px);
        gap: clamp(12px, 2svh, 22px);
    }
    .enterprise-login .brand-panel {
        padding-top: clamp(20px, 3svh, 38px);
        padding-bottom: clamp(14px, 2svh, 25px);
        min-height: 0;
    }
    .enterprise-login .brand-panel > .brand,
    .enterprise-login .brand-story,
    .enterprise-login .hrms-details,
    .enterprise-login .panel-bottom,
    .enterprise-login .panel-foot {
        flex-shrink: 0;
    }
    .enterprise-login .brand-story {
        margin-top: clamp(14px, 3svh, 42px);
    }
    .enterprise-login .brand-story .brand-headline {
        font-size: clamp(32px, 3.1vw, 46px);
        margin: 12px 0 14px;
        line-height: 1.12;
    }
    .enterprise-login .brand-story > p {
        font-size: 13px;
        line-height: 1.65;
    }
    .enterprise-login .landscape {
        min-height: 0;
        max-height: 300px;
        margin-top: 8px;
        margin-bottom: 18px;
    }
    .enterprise-login .hrms-details {
        padding-top: var(--viewport-gap);
    }
    .enterprise-login .hrms-details-heading {
        margin-bottom: var(--viewport-gap);
    }
    .enterprise-login .hrms-feature-grid {
        gap: var(--viewport-gap) 20px;
    }
    .enterprise-login .panel-bottom {
        margin: var(--viewport-gap) 0;
    }
    .enterprise-login .panel-foot {
        padding-top: var(--viewport-gap);
    }
    .enterprise-login .login-side {
        min-height: 0;
        padding-top: 0;
        /* Fit-to-window spacing, retuned now that the mobile-app card is gone: full 18px from 820px tall,
           easing to 8px at 720px (the export eased from 940px, which shrank the form on most laptops). */
        --viewport-gap: clamp(8px, calc(8px + (100svh - 720px) / 10), 18px);
    }
    .enterprise-login .auth-area {
        min-height: 0;
        padding: var(--viewport-gap) 0;
    }
    .enterprise-login .welcome-heading {
        display: flow-root;
    }
    .enterprise-login .welcome-heading h1 {
        margin: 8px 0;
    }
    .enterprise-login .welcome-heading > p {
        margin: 8px 0 var(--viewport-gap);
    }
    .enterprise-login .welcome-heading > .desktop-login-context {
        margin: 0 0 var(--viewport-gap);
        line-height: 1.6;
    }
    .enterprise-login .auth-content:has(.field-error, .server-error-notice) .welcome-heading > p,
    .enterprise-login .auth-content:has(.field-error, .server-error-notice) .welcome-eyebrow {
        display: none;
    }
    .enterprise-login .field {
        margin-bottom: var(--viewport-gap);
    }
    .enterprise-login .password-field {
        margin-bottom: 4px;
    }
    .enterprise-login .form-options {
        margin-bottom: var(--viewport-gap);
    }
    .enterprise-login .or-divider {
        margin: var(--viewport-gap) 0;
    }
    .enterprise-login .sso-button {
        margin: 10px 0 var(--viewport-gap);
    }
    .enterprise-login .mobile-app-section {
        padding: 10px 12px;
    }
    .enterprise-login .mobile-app-copy > p {
        line-height: 1.5;
    }
    .enterprise-login .security-note {
        margin-top: var(--viewport-gap);
    }
    .enterprise-login .help-line {
        margin-top: var(--viewport-gap);
    }
    .enterprise-login .page-footer {
        padding-top: 4px;
        padding-bottom: 0;
    }
}

@media (min-width: 701px) and (max-height: 800px) {
    .enterprise-login .brand-story {
        margin-top: 18px;
    }
    .enterprise-login .brand-story .brand-headline {
        font-size: clamp(30px, 3vw, 40px);
        margin: 10px 0;
    }
    .enterprise-login .brand-story > p {
        font-size: 12px;
    }
    .enterprise-login .hrms-feature p {
        line-height: 1.5;
    }
    .enterprise-login .people-card {
        padding: 10px 12px;
    }
    .enterprise-login .leave-card {
        padding: 10px;
    }
}

@media (min-width: 701px) and (max-height: 719px) {
    .enterprise-login .welcome-eyebrow,
    .enterprise-login .welcome-heading > .desktop-login-context {
        display: none;
    }
    .enterprise-login .welcome-heading h1 {
        font-size: 30px;
    }
    .enterprise-login .input-wrap {
        min-height: 44px;
    }
    .enterprise-login .input-wrap input {
        height: 42px;
    }
    .enterprise-login .primary-button {
        min-height: 44px;
    }
    /* Provider and SSO buttons shrink together so the stacked pair stays even. */
    .enterprise-login .secondary-button {
        min-height: 38px;
    }
}

@media (min-width: 701px) and (max-height: 700px) {
    .enterprise-login .landscape,
    .enterprise-login .hero-scene {
        display: none;
    }
    .enterprise-login .brand-hero {
        flex: none;
    }
    .enterprise-login .auth-area {
        padding: 0;
    }
    .enterprise-login .help-line {
        margin-top: 4px;
    }
    .enterprise-login .hrms-details {
        margin-top: var(--viewport-gap);
    }
    .enterprise-login .brand-panel {
        justify-content: space-between;
    }
}

@media (prefers-reduced-motion: reduce) {
    .enterprise-login *,
    .enterprise-login *::before,
    .enterprise-login *::after {
        animation: none !important;
        transition: none !important;
    }
}

/* ── Big screens: scale the brand panel, the login column and the modal as whole units — text, inputs, icons
   and spacing together — instead of re-sizing every font-size. Each tier gates on width AND height, so the
   zoomed content still fits the viewport. Percent widths are unaffected by zoom; px values grow with it. */
@media (min-width: 1600px) and (min-height: 960px) {
    .enterprise-login, .login-modal-panel { --page-zoom: 1.15; }
}
@media (min-width: 2200px) and (min-height: 1300px) {
    .enterprise-login, .login-modal-panel { --page-zoom: 1.4; }
}
@media (min-width: 3200px) and (min-height: 1800px) {
    .enterprise-login, .login-modal-panel { --page-zoom: 1.8; }
}
/* .login-modal-panel is the shared Modal's panel (passed via dialog-class), zoomed whole so its width scales too. */
.enterprise-login .brand-panel,
.enterprise-login .login-side,
.login-modal-panel {
    zoom: var(--page-zoom, 1);
}

/* ── Page-load motion, matching the original login (AuthLayout.vue): the two panels slide in from
   opposite sides, then their content rises in sequence — same 1s ease-out and 300/500/700ms stagger.
   `backwards` holds the start frame during each delay and leaves no transform behind afterwards.
   The prefers-reduced-motion rule above switches all of it off. */
@keyframes zl-slide-from-left { from { opacity: 0; transform: translateX(-48px); } }
@keyframes zl-slide-from-right { from { opacity: 0; transform: translateX(48px); } }
@keyframes zl-rise { from { opacity: 0; transform: translateY(32px); } }

/* The slide briefly pushes past the viewport edge; never let that show a horizontal scrollbar. */
.enterprise-login {
    overflow-x: hidden;
}
.enterprise-login .brand-panel {
    animation: zl-slide-from-left 1000ms ease-out 100ms backwards;
}
.enterprise-login .login-side {
    animation: zl-slide-from-right 1000ms ease-out 100ms backwards;
}
.enterprise-login .brand-story > .eyebrow,
.enterprise-login .brand-story .brand-headline,
.enterprise-login .auth-content {
    animation: zl-rise 1000ms ease-out 300ms backwards;
}
.enterprise-login .brand-story > p,
.enterprise-login .help-line {
    animation: zl-rise 1000ms ease-out 500ms backwards;
}
.enterprise-login .landscape,
.enterprise-login .hero-scene {
    animation: zl-rise 1000ms ease-out 600ms backwards;
}
.enterprise-login .hrms-details {
    animation: zl-rise 1000ms ease-out 700ms backwards;
}
.enterprise-login .panel-bottom,
.enterprise-login .panel-foot {
    animation: zl-rise 1000ms ease-out 800ms backwards;
}
</style>
