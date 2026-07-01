<template>
  <Transition
        enter-active-class="transition-opacity duration-300 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-200 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="isVisible"
            :class="[
                absolute ? 'absolute rounded-2xl' : 'fixed',
                'inset-0 z-9999 flex items-center justify-center bg-slate-900/20 dark:bg-slate-900/40 backdrop-blur-[2px] p-4'
            ]"
            :style="absolute ? {} : { left: sidebarOffset }">
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-[0_20px_50px_rgba(0,0,0,0.2)] dark:shadow-[0_20px_50px_rgba(0,0,0,0.4)] flex items-center gap-4 border border-slate-100 dark:border-slate-700 transform animate-in fade-in zoom-in duration-300 scale-100">
                <div class="w-8 h-8 border-[3px] border-cyan-500 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-slate-700 dark:text-slate-300 font-bold text-sm tracking-wide">{{ message }}</span>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { inject, computed } from "vue";
import { useRoute } from "vue-router";
import Spinner from "@/src/components/Preloader/Spinner.vue";

defineProps({
    isVisible: {
        type: Boolean,
        default: false
    },
    message: {
        type: String,
        default: 'Loading...'
    },
    absolute: {
        type: Boolean,
        default: false
    }
});

const route = useRoute();
const sidebarMinimized = inject('sidebarMinimized', null);

const sidebarOffset = computed(() => {
    if (route?.meta?.hideSidebar) return '0px';
    if (!sidebarMinimized) return '0px';
    // lg breakpoint = 1024px; below that sidebar is hidden (mobile)
    if (window.innerWidth < 1024) return '0px';
    return sidebarMinimized.value ? '4rem' : '16rem'; // 64px : 256px
});
</script>

<style scoped>
/* No extra styles needed */
</style>
