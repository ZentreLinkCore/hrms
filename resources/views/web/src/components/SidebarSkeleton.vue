<template>
  <div class="skeleton-wrapper py-4" :class="isMinimized ? 'px-2' : 'px-3'">
    <!-- Section 1 -->
    <div class="mb-6">
      <div v-if="!isMinimized" class="px-3 mb-3 h-3 w-24 skeleton-item rounded"></div>
      <div v-else class="border-t border-slate-200 dark:border-slate-700 mb-3"></div>
      <div class="space-y-2">
        <div
          v-for="i in 4"
          :key="`s1-${i}`"
          class="skeleton-item rounded-lg"
          :class="isMinimized ? 'mx-1 h-10' : 'h-10'"
          :style="{ animationDelay: `${(i - 1) * 80}ms` }"
        ></div>
      </div>
    </div>

    <!-- Section 2 -->
    <div class="mb-6">
      <div v-if="!isMinimized" class="px-3 mb-3 h-3 w-32 skeleton-item rounded"></div>
      <div v-else class="border-t border-slate-200 dark:border-slate-700 mb-3"></div>
      <div class="space-y-2">
        <div
          v-for="i in 3"
          :key="`s2-${i}`"
          class="skeleton-item rounded-lg"
          :class="isMinimized ? 'mx-1 h-10' : 'h-10'"
          :style="{ animationDelay: `${(i + 3) * 80}ms` }"
        ></div>
      </div>
    </div>

    <!-- Section 3 -->
    <div class="mb-6">
      <div v-if="!isMinimized" class="px-3 mb-3 h-3 w-28 skeleton-item rounded"></div>
      <div v-else class="border-t border-slate-200 dark:border-slate-700 mb-3"></div>
      <div class="space-y-2">
        <div
          v-for="i in 3"
          :key="`s3-${i}`"
          class="skeleton-item rounded-lg"
          :class="isMinimized ? 'mx-1 h-10' : 'h-10'"
          :style="{ animationDelay: `${(i + 6) * 80}ms` }"
        ></div>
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

<style scoped>
.skeleton-item {
  position: relative;
  overflow: hidden;
  background-color: #e2e8f0; /* slate-200 */
}

.dark .skeleton-item {
  background-color: #334155; /* slate-700 */
}

.skeleton-item::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(
    90deg,
    transparent 0%,
    rgba(255, 255, 255, 0.45) 40%,
    rgba(255, 255, 255, 0.7) 50%,
    rgba(255, 255, 255, 0.45) 60%,
    transparent 100%
  );
  background-size: 200% 100%;
  animation: shimmer-sweep 1.6s ease-in-out infinite;
}

.dark .skeleton-item::after {
  background: linear-gradient(
    90deg,
    transparent 0%,
    rgba(148, 163, 184, 0.08) 40%,
    rgba(148, 163, 184, 0.18) 50%,
    rgba(148, 163, 184, 0.08) 60%,
    transparent 100%
  );
  background-size: 200% 100%;
}

@keyframes shimmer-sweep {
  0%   { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}
</style>
