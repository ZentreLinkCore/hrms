<template>
  <div
    class="min-h-screen w-full flex items-center justify-center bg-slate-50 dark:bg-[#05080F] transition-colors duration-500 p-4 relative overflow-hidden">
    <!-- Atmospheric Glow Blobs -->
    <div
      class="absolute -top-40 -left-40 w-96 h-96 bg-amber-500/10 dark:bg-amber-500/5 rounded-full blur-[100px] pointer-events-none">
    </div>
    <div
      class="absolute -bottom-40 -right-40 w-96 h-96 bg-rose-500/10 dark:bg-rose-500/5 rounded-full blur-[100px] pointer-events-none">
    </div>

    <!-- Floating Zentre Link Core Watermark in background -->
    <div
      class="absolute inset-0 flex items-center justify-center opacity-[0.02] dark:opacity-[0.01] pointer-events-none">
      <span class="text-[12rem] font-bold tracking-widest">ZENTRE</span>
    </div>

    <!-- Main Container Card -->
    <div
      class="relative max-w-md w-full bg-white/70 dark:bg-[#0F1928]/85 backdrop-blur-xl border border-slate-200/50 dark:border-amber-500/10 shadow-2xl rounded-2xl p-8 flex flex-col items-center text-center transition-all duration-300 hover:shadow-[0_20px_50px_rgba(245,158,11,0.1)] group">
      <!-- Premium Accent Line -->
      <div
        class="absolute top-0 left-0 right-0 h-[4px] bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 rounded-t-2xl">
      </div>

      <!-- Glowing Icon Badge -->
      <div
        class="relative w-20 h-20 flex items-center justify-center rounded-2xl bg-amber-500/10 text-amber-500 dark:bg-amber-500/15 mb-6 transition-all duration-300 group-hover:scale-110 group-hover:bg-amber-500/20">
        <div
          class="absolute inset-0 rounded-2xl bg-amber-500/20 blur-md opacity-70 group-hover:opacity-100 transition-opacity">
        </div>
        <ShieldAlert class="w-10 h-10 relative z-10" />
      </div>

      <!-- Error Code Display -->
      <h1
        class="text-7xl font-extrabold tracking-tight bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 bg-clip-text text-transparent mb-2 animate-pulse">
        401
      </h1>

      <!-- Heading -->
      <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-2 tracking-tight">
        Unauthorized Access
      </h2>

      <!-- Subtext -->
      <p class="text-slate-500 dark:text-slate-400 text-sm mb-8 max-w-xs leading-relaxed">
        Oops! Your account does not have authorization or permissions to access this ecosystem segment.
      </p>

      <!-- Action Panel -->
      <div class="w-full flex flex-col gap-3">
        <button @click="reloadPage"
          class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-amber-500 to-rose-600 hover:from-amber-600 hover:to-rose-700 text-white font-semibold rounded-xl shadow-md shadow-amber-500/10 hover:shadow-lg hover:shadow-amber-500/20 transition-all duration-200 active:scale-[0.98]">
          <Home class="w-4 h-4" />
          Return to Dashboard
        </button>

        <a href="/login"
          class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-medium rounded-xl transition-colors duration-200 text-sm">
          Switch Account
        </a>
      </div>

      <!-- Minimal branding watermark -->
      <div
        class="mt-8 flex items-center gap-1.5 opacity-40 dark:opacity-20 text-[10px] tracking-widest text-slate-600 dark:text-slate-400 font-bold uppercase">
        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
        Zentre Link Core
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue"
import { ShieldAlert, Home } from "lucide-vue-next"
import { useAuthStore } from '@/app/store'
import { encryptData, decryptData } from '@/app/security/useCrypto'

const store = useAuthStore();

const user = ref({});

const reloadPage = () => {
  window.location.href = '/';
};

const isDarkTheme = ref(false);
const getStoredTheme = () => localStorage.getItem('theme');
const setTheme = (theme) => {
  document.documentElement.setAttribute('data-bs-theme', theme);
  document.documentElement.classList.toggle('dark', theme === 'dark');
};

onMounted(async () => {
  // set theme
  const storedTheme = getStoredTheme();
  if (storedTheme) {
    isDarkTheme.value = storedTheme === 'dark';
    setTheme(storedTheme);
  } else {
    const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    isDarkTheme.value = preferredTheme === 'dark';
    setTheme(preferredTheme);
  }

  // authorization sync
  try {
    const res = await store.fetchUser();
    const encryptedAccess = localStorage.getItem('access');
    const getAccess = encryptedAccess ? decryptData(encryptedAccess) : null;
    user.value = res;

    if ((res && getAccess) && (res.access_type_id !== getAccess.role)) {
      const access = {
        token: getAccess.token,
        role: res.access_type_id,
      };
      localStorage.setItem("access", encryptData(access));
    }
  } catch (err) {
    console.error("Failed to execute authorization checks:", err);
  }
});
</script>
