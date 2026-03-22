<template>
  <div class="animate-pulse py-4" :class="isMinimized ? 'px-2' : 'px-3'">
    <!-- Section 1 -->
    <div class="mb-6">
      <div v-if="!isMinimized" class="px-3 mb-3 h-3 w-24 bg-slate-300 dark:bg-slate-600 rounded"></div>
      <div v-else class="border-t border-slate-200 dark:border-slate-700 mb-3"></div>
      <div class="space-y-2">
        <div v-for="i in 4" :key="`s1-${i}`" 
          :class="['h-10 bg-slate-200 dark:bg-slate-700 rounded-lg', isMinimized ? 'mx-1' : '']"></div>
      </div>
    </div>
    
    <!-- Section 2 -->
    <div class="mb-6">
      <div v-if="!isMinimized" class="px-3 mb-3 h-3 w-32 bg-slate-300 dark:bg-slate-600 rounded"></div>
      <div v-else class="border-t border-slate-200 dark:border-slate-700 mb-3"></div>
      <div class="space-y-2">
        <div v-for="i in 3" :key="`s2-${i}`" 
          :class="['h-10 bg-slate-200 dark:bg-slate-700 rounded-lg', isMinimized ? 'mx-1' : '']"></div>
      </div>
    </div>
    
    <!-- Section 3 -->
    <div class="mb-6">
      <div v-if="!isMinimized" class="px-3 mb-3 h-3 w-28 bg-slate-300 dark:bg-slate-600 rounded"></div>
      <div v-else class="border-t border-slate-200 dark:border-slate-700 mb-3"></div>
      <div class="space-y-2">
        <div v-for="i in 3" :key="`s3-${i}`" 
          :class="['h-10 bg-slate-200 dark:bg-slate-700 rounded-lg', isMinimized ? 'mx-1' : '']"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  isMinimized: {
    type: Boolean,
    default: false
  }
})
</script>
