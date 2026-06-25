<template>
  <div class="p-4 sm:p-6 space-y-6">
    <!-- Stat Cards Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div
        v-for="i in 4"
        :key="`stat-${i}`"
        class="skeleton-card rounded-xl p-4"
        :style="{ animationDelay: `${(i - 1) * 60}ms` }"
      >
        <div class="flex items-start justify-between mb-3">
          <div class="skeleton-item h-3 w-20 rounded"></div>
          <div class="skeleton-item h-9 w-9 rounded-lg" style="animation-delay: 80ms"></div>
        </div>
        <div class="skeleton-item h-7 w-24 rounded mb-2" style="animation-delay: 120ms"></div>
        <div class="skeleton-item h-2.5 w-16 rounded"></div>
      </div>
    </div>

    <!-- Main Content Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <!-- Large card (2/3 width) -->
      <div class="lg:col-span-2 skeleton-card rounded-xl p-4 sm:p-5">
        <!-- Card header -->
        <div class="flex items-center justify-between mb-5">
          <div class="skeleton-item h-4 w-36 rounded"></div>
          <div class="skeleton-item h-8 w-24 rounded-lg"></div>
        </div>
        <!-- Table rows -->
        <div class="space-y-3">
          <!-- Table header -->
          <div class="grid grid-cols-4 gap-3 pb-2">
            <div v-for="j in 4" :key="`th-${j}`" class="skeleton-item h-3 rounded" :style="{ animationDelay: `${j * 40}ms` }"></div>
          </div>
          <!-- Table body rows -->
          <div
            v-for="i in 5"
            :key="`tr-${i}`"
            class="grid grid-cols-4 gap-3 py-1"
            :style="{ animationDelay: `${i * 50}ms` }"
          >
            <div class="flex items-center gap-2 col-span-1">
              <div class="skeleton-item h-8 w-8 rounded-full flex-shrink-0" :style="{ animationDelay: `${i * 50}ms` }"></div>
              <div class="skeleton-item h-3 rounded flex-1" :style="{ animationDelay: `${i * 50 + 30}ms` }"></div>
            </div>
            <div class="skeleton-item h-3 rounded self-center" :style="{ animationDelay: `${i * 50 + 40}ms` }"></div>
            <div class="skeleton-item h-3 w-16 rounded self-center" :style="{ animationDelay: `${i * 50 + 60}ms` }"></div>
            <div class="skeleton-item h-6 w-16 rounded-full self-center" :style="{ animationDelay: `${i * 50 + 80}ms` }"></div>
          </div>
        </div>
      </div>

      <!-- Small card (1/3 width) -->
      <div class="skeleton-card rounded-xl p-4 sm:p-5">
        <!-- Card header -->
        <div class="skeleton-item h-4 w-28 rounded mb-5"></div>
        <!-- List items -->
        <div class="space-y-4">
          <div
            v-for="i in 5"
            :key="`li-${i}`"
            class="flex items-center gap-3"
            :style="{ animationDelay: `${i * 60}ms` }"
          >
            <div class="skeleton-item h-9 w-9 rounded-full flex-shrink-0" :style="{ animationDelay: `${i * 60}ms` }"></div>
            <div class="flex-1 space-y-1.5">
              <div class="skeleton-item h-3 rounded w-3/4" :style="{ animationDelay: `${i * 60 + 30}ms` }"></div>
              <div class="skeleton-item h-2.5 rounded w-1/2" :style="{ animationDelay: `${i * 60 + 50}ms` }"></div>
            </div>
            <div class="skeleton-item h-3 w-10 rounded flex-shrink-0" :style="{ animationDelay: `${i * 60 + 70}ms` }"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Second Row — two equal cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
      <div
        v-for="card in 2"
        :key="`card2-${card}`"
        class="skeleton-card rounded-xl p-4 sm:p-5"
        :style="{ animationDelay: `${card * 80}ms` }"
      >
        <div class="flex items-center justify-between mb-4">
          <div class="skeleton-item h-4 w-32 rounded"></div>
          <div class="skeleton-item h-7 w-20 rounded-lg"></div>
        </div>
        <!-- Mini bar chart placeholder -->
        <div class="flex items-end gap-2 h-24 mt-2">
          <div
            v-for="b in 8"
            :key="`bar-${b}`"
            class="skeleton-item flex-1 rounded-t"
            :style="{
              height: barHeights[b - 1] + '%',
              animationDelay: `${b * 40}ms`
            }"
          ></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Randomized-looking bar heights for the chart skeleton (deterministic, not reactive)
const barHeights = [45, 70, 55, 85, 40, 65, 75, 50]
</script>

<style scoped>
.skeleton-card {
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
}

.dark .skeleton-card {
  background-color: #1e293b; /* slate-800 */
  border-color: #334155;     /* slate-700 */
}

.skeleton-item {
  position: relative;
  overflow: hidden;
  background-color: #e2e8f0;
}

.dark .skeleton-item {
  background-color: #334155;
}

.skeleton-item::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(
    90deg,
    transparent 0%,
    rgba(255, 255, 255, 0.5) 40%,
    rgba(255, 255, 255, 0.75) 50%,
    rgba(255, 255, 255, 0.5) 60%,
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
