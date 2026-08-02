<template>
  <div class="space-y-6" aria-label="Loading Payroll Dashboard">
    <!-- Welcome Banner Skeleton -->
    <div class="skeleton-card h-32 rounded-2xl p-6 flex flex-col justify-between">
      <div class="flex justify-between items-center">
        <div class="skeleton-item h-5 w-48 rounded"></div>
        <div class="skeleton-item h-6 w-24 rounded-full"></div>
      </div>
      <div class="skeleton-item h-4 w-72 rounded"></div>
    </div>

    <!-- Overview Cards Skeleton (4 Cards Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="n in 4" :key="`kpi-${n}`" class="skeleton-card h-32 rounded-xl p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <div class="skeleton-item h-3.5 w-24 rounded"></div>
          <div class="skeleton-item h-9 w-9 rounded-lg"></div>
        </div>
        <div class="skeleton-item h-7 w-36 rounded mt-1"></div>
        <div class="skeleton-item h-3.5 w-28 rounded mt-1"></div>
      </div>
    </div>

    <!-- Processing Checkpoint Banner Skeleton -->
    <div class="skeleton-card h-24 rounded-xl p-5 flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="skeleton-item h-9 w-9 rounded-xl"></div>
          <div class="space-y-1.5">
            <div class="skeleton-item h-4 w-64 rounded"></div>
            <div class="skeleton-item h-3 w-40 rounded"></div>
          </div>
        </div>
        <div class="skeleton-item h-9 w-36 rounded-lg"></div>
      </div>
      <div class="skeleton-item h-2 w-full rounded-full"></div>
    </div>

    <!-- Main Grid Layout Skeleton (2 Cols Left, 1 Col Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left Column (2 Cols) -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Quick Action Hub Skeleton -->
        <div class="skeleton-card rounded-xl p-6 space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1.5">
              <div class="skeleton-item h-5 w-56 rounded"></div>
              <div class="skeleton-item h-3 w-72 rounded"></div>
            </div>
            <div class="skeleton-item h-9 w-52 rounded-lg"></div>
          </div>

          <!-- Category Pills -->
          <div class="flex gap-2 pb-2">
            <div v-for="i in 6" :key="`cat-${i}`" class="skeleton-item h-7 w-24 rounded-lg"></div>
          </div>

          <!-- 6 Action Cards Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3.5 pt-2">
            <div v-for="i in 6" :key="`act-${i}`" class="skeleton-item h-20 rounded-xl"></div>
          </div>
        </div>

        <!-- Analytics Charts Skeleton -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="lg:col-span-2 skeleton-card h-72 rounded-xl p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
              <div class="skeleton-item h-4 w-44 rounded"></div>
              <div class="skeleton-item h-4 w-32 rounded"></div>
            </div>
            <div class="flex items-end justify-between gap-2 h-44 pt-4">
              <div v-for="b in 7" :key="`bar-${b}`" class="skeleton-item flex-1 rounded-t" :style="{ height: `${[40, 60, 50, 75, 45, 65, 80][b-1]}%` }"></div>
            </div>
          </div>
          <div class="skeleton-card h-72 rounded-xl p-6 flex flex-col justify-between">
            <div class="skeleton-item h-4 w-36 rounded"></div>
            <div class="space-y-4">
              <div v-for="d in 4" :key="`dept-${d}`" class="space-y-1.5">
                <div class="flex justify-between">
                  <div class="skeleton-item h-3 w-20 rounded"></div>
                  <div class="skeleton-item h-3 w-16 rounded"></div>
                </div>
                <div class="skeleton-item h-2 w-full rounded-full"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column (1 Col) -->
      <div class="space-y-6">
        <!-- Calendar Widget Skeleton -->
        <div class="skeleton-card rounded-xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="skeleton-item h-4 w-40 rounded"></div>
            <div class="skeleton-item h-5 w-24 rounded-full"></div>
          </div>
          <div class="space-y-3">
            <div v-for="e in 4" :key="`evt-${e}`" class="skeleton-item h-12 rounded-xl"></div>
          </div>
        </div>

        <!-- Recent Activities Skeleton -->
        <div class="skeleton-card rounded-xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="skeleton-item h-4 w-40 rounded"></div>
            <div class="skeleton-item h-3 w-20 rounded"></div>
          </div>
          <div class="space-y-3">
            <div v-for="a in 4" :key="`act-log-${a}`" class="skeleton-item h-14 rounded-lg"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Uses exact .skeleton-card and .skeleton-item CSS shimmer-sweep classes from global PortalContentSkeleton.vue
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
