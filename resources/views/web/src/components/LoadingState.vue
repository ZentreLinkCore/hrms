<template>
  <Transition 
    enter-active-class="transition-opacity duration-200" 
    enter-from-class="opacity-0"
    enter-to-class="opacity-100" 
    leave-active-class="transition-opacity duration-200" 
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div v-if="isVisible" class="absolute inset-0 bg-white/80 dark:bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center">
      <div class="text-center">
        <Spinner class="mx-auto mb-4" />
        <p class="text-slate-600 dark:text-slate-400 font-medium">{{ message }}</p>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import Spinner from "@/src/components/Preloader/Spinner.vue";

defineProps({
    isVisible: {
        type: Boolean,
        default: false
    },
    message: {
        type: String,
        default: 'Loading...'
    }
});
</script>

<style scoped>
/* No extra styles needed for simplified version */
</style>
