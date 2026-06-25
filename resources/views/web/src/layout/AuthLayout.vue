<template>
  <div class="relative h-screen w-full flex overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#0B1220] to-[#05080F]"></div>

    <!-- Left Panel - Branding & Info (Desktop) -->
    <div :class="[
      'relative z-10 hidden md:flex md:w-1/2 xl:w-3/5 flex-col p-6 md:p-8 xl:p-10 transform transition-all duration-1000 ease-out',
      mounted ? 'translate-x-0 opacity-100' : '-translate-x-12 opacity-0'
    ]">
      <!-- Logo & Brand -->
      <div class="flex items-start gap-3 md:gap-4">
        <div class="relative w-14 h-14 md:w-16 md:h-16 xl:w-20 xl:h-20 flex-shrink-0">
          <div class="absolute inset-0 blur-xl bg-[#00E5FF]/20"></div>
          <img src="/public/zentre-link.png" alt="Zentre Link" class="relative w-full h-full object-contain" />
        </div>
        <div class="flex flex-col justify-center h-14 md:h-16 xl:h-20">
          <h1 class="text-lg md:text-xl xl:text-2xl font-bold text-[#EAF6FF] leading-tight">Zentre Link Core</h1>
          <p class="text-xs md:text-sm xl:text-base text-[#8FA3BF] leading-snug">Enterprise Ecosystem</p>
        </div>
      </div>

      <!-- Hero Content (Vertically Centered) -->
      <div class="flex-grow flex items-center">
        <div class="max-w-2xl">
          <h2 :class="[
            'text-2xl md:text-3xl xl:text-4xl font-bold text-white leading-tight mb-3 md:mb-4 transform transition-all duration-1000 delay-300 ease-out',
            mounted ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
          ]">
            Your Unified
            <span class="block mt-2 text-[#00E5FF]">Enterprise Core</span>
          </h2>
          <p :class="[
            'text-sm md:text-base xl:text-lg mb-4 md:mb-6 text-[#8FA3BF] transform transition-all duration-1000 delay-500 ease-out',
            mounted ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
          ]">
            Seamlessly integrate your People Engine (HRMS) and Commerce Engine (POS)
            into one synchronized platform. Enterprise-grade security meets intuitive design.
          </p>

          <!-- Features -->
          <div :class="[
            'grid grid-cols-2 gap-2 md:gap-3 xl:gap-4 transform transition-all duration-1000 delay-700 ease-out',
            mounted ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
          ]">
            <div v-for="(feature, index) in features" :key="index"
              class="flex items-start gap-2 md:gap-3 p-2 md:p-3 xl:p-4 rounded-xl border border-[#00E5FF]/15 bg-[#0F1928]/40 hover:border-[#00E5FF]/40 transition-all duration-300 hover:scale-105 cursor-pointer">
              <div
                class="w-8 h-8 md:w-10 md:h-10 xl:w-12 xl:h-12 rounded-lg md:rounded-xl flex items-center justify-center bg-[#00E5FF]/10 flex-shrink-0">
                <component :is="feature.icon" class="w-5 h-5 md:w-6 md:h-6 xl:w-7 xl:h-7 text-[#00E5FF]" />
              </div>
              <div>
                <p class="font-semibold text-xs md:text-sm xl:text-base text-white">{{ feature.label }}</p>
                <p class="text-xs text-[#6F85A5]">{{ feature.desc }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Info -->
      <div class="flex items-center justify-between text-xs md:text-sm">
        <p class="text-[#6F85A5]">
          © 2026 Zentre Link Technologies • Enterprise Platform
        </p>
        <div class="flex gap-3 text-[#7DA8FF]">
          <button class="hover:text-cyan-400 transition-colors">Privacy</button>
          <button class="hover:text-cyan-400 transition-colors">Terms</button>
        </div>
      </div>
    </div>

    <!-- Right Panel - Login Form -->
    <div :class="[
      'relative z-10 flex-1 flex items-center justify-center p-4 sm:p-6 md:p-8 xl:p-10 transform transition-all duration-1000 ease-out',
      mounted ? 'translate-x-0 opacity-100' : 'translate-x-12 opacity-0'
    ]">
      <div class="w-full max-w-md">
        <!-- Mobile Logo (shows only on mobile) -->
        <div class="md:hidden flex flex-col items-center mb-3 sm:mb-4">
          <div class="relative w-16 h-16 sm:w-20 sm:h-20 mb-2">
            <div class="absolute inset-0 blur-xl bg-[#00E5FF]/20"></div>
            <img src="/public/zentre-link.png" alt="Zentre Link" class="relative w-full h-full object-contain" />
          </div>
          <h1 class="text-lg sm:text-xl font-bold text-[#EAF6FF]">Zentre Link Core</h1>
        </div>

        <!-- Login Card -->
        <div :class="[
          'relative rounded-xl md:rounded-2xl p-4 sm:p-5 md:p-6 xl:p-7 bg-[#0F1928]/85 backdrop-blur-xl border border-[#00FFFF]/20 shadow-2xl transform transition-all duration-1000 delay-300 ease-out',
          mounted ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
        ]" style="box-shadow: 0 20px 60px rgba(0, 229, 255, 0.2);">
          <!-- Top accent line -->
          <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-32 md:w-40 h-1 bg-gradient-to-r from-transparent via-[#00E5FF] to-transparent rounded-full">
          </div>

          <!-- Heading -->
          <div class="mb-4 md:mb-5">
            <h2 class="text-lg md:text-xl xl:text-2xl font-bold text-white mb-1">Access the Core</h2>
            <p class="text-xs md:text-sm text-[#8FA3BF]">Unified People & Commerce Intelligence</p>
          </div>

          <!-- Login Form -->
          <router-view></router-view>

          <!-- Bottom accent line -->
          <div
            class="absolute bottom-0 left-1/2 -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-transparent via-[#00E5FF]/50 to-transparent rounded-full">
          </div>
        </div>

        <!-- Footer Text -->
        <p class="text-[10px] md:text-xs text-center mt-2.5 md:mt-3 tracking-wider text-[#8FA3BF]/40">
          ENTERPRISE ACCESS ONLY
        </p>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Custom scrollbar for panels */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}

::-webkit-scrollbar-track {
  background: transparent;
}

::-webkit-scrollbar-thumb {
  background: rgba(0, 229, 255, 0.2);
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: rgba(0, 229, 255, 0.4);
}
</style>

<script setup>
import { ref, onMounted } from 'vue'
import { Users, ShoppingCart, ShieldCheck, TrendingUp } from 'lucide-vue-next'

const mounted = ref(false);

const features = [
  { icon: Users, label: 'People Engine', desc: 'Complete HRMS' },
  { icon: ShoppingCart, label: 'Commerce Engine', desc: 'Integrated POS' },
  { icon: ShieldCheck, label: 'Enterprise Security', desc: 'Bank-level encryption' },
  { icon: TrendingUp, label: 'Real-time Analytics', desc: 'Data-driven insights' },
]

onMounted(() => {
  setTimeout(() => {
    mounted.value = true;
    console.log('AuthLayout mounted', mounted.value)
  }, 100)
})
</script>