<template>
  <div class="space-y-6" aria-label="Loading HR Dashboard">
    <!-- Welcome Banner Skeleton -->
    <div class="skeleton-card h-32 rounded-2xl p-6 flex flex-col justify-between">
      <div class="flex justify-between items-center">
        <div class="skeleton-item h-5 w-48 rounded"></div>
        <div class="skeleton-item h-6 w-24 rounded-full"></div>
      </div>
      <div class="skeleton-item h-4 w-72 rounded"></div>
    </div>

    <!-- Alerts Banner Skeleton Placeholder -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div v-for="n in 3" :key="`alert-skel-${n}`" class="skeleton-card h-20 rounded-xl p-4 flex items-center gap-3">
        <div class="skeleton-item h-10 w-10 rounded-lg shrink-0"></div>
        <div class="flex-1 space-y-2">
          <div class="skeleton-item h-3.5 w-32 rounded"></div>
          <div class="skeleton-item h-3 w-48 rounded"></div>
        </div>
      </div>
    </div>

    <!-- Overview KPI Cards Skeleton (4 Cards Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
      <div v-for="n in 4" :key="`kpi-skel-${n}`" class="skeleton-card h-36 rounded-2xl p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <div class="skeleton-item h-3.5 w-28 rounded"></div>
          <div class="skeleton-item h-10 w-10 rounded-xl"></div>
        </div>
        <div class="skeleton-item h-8 w-36 rounded mt-1"></div>
        <div class="skeleton-item h-3 w-32 rounded mt-1"></div>
        <div class="skeleton-item h-1.5 w-full rounded-full mt-2"></div>
      </div>
    </div>

    <!-- Main Content Layout Grid Skeleton (2 Cols Left, 1 Col Right) -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <!-- Left Column (2 Cols on XL) -->
      <div class="xl:col-span-2 space-y-6">
        <!-- Headcount Chart Skeleton -->
        <div class="skeleton-card rounded-2xl p-6 space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1.5">
              <div class="skeleton-item h-5 w-44 rounded"></div>
              <div class="skeleton-item h-3 w-64 rounded"></div>
            </div>
            <div class="skeleton-item h-8 w-48 rounded-lg"></div>
          </div>
          <div class="flex items-center gap-6 pt-2">
            <div class="skeleton-item h-10 w-28 rounded"></div>
            <div class="skeleton-item h-10 w-28 rounded"></div>
          </div>
          <div class="h-64 flex items-end justify-between gap-2 pt-4">
            <div v-for="b in 12" :key="`bar-skel-${b}`" class="skeleton-item flex-1 rounded-t" :style="{ height: `${[40, 55, 60, 68, 72, 80, 75, 85, 88, 92, 90, 95][b-1]}%` }"></div>
          </div>
        </div>

        <!-- Pending Leaves Skeleton -->
        <div class="skeleton-card rounded-2xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="skeleton-item h-5 w-48 rounded"></div>
            <div class="skeleton-item h-4 w-20 rounded"></div>
          </div>
          <div class="space-y-3 pt-2">
            <div v-for="l in 3" :key="`leave-skel-${l}`" class="skeleton-item h-14 rounded-xl"></div>
          </div>
        </div>

        <!-- Recent Activity Skeleton -->
        <div class="skeleton-card rounded-2xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="skeleton-item h-5 w-36 rounded"></div>
            <div class="skeleton-item h-7 w-48 rounded-full"></div>
          </div>
          <div class="space-y-3 pt-2">
            <div v-for="a in 4" :key="`act-skel-${a}`" class="skeleton-item h-16 rounded-xl"></div>
          </div>
        </div>
      </div>

      <!-- Right Column (1 Col on XL) -->
      <div class="space-y-6">
        <!-- Quick Actions Launchpad Skeleton -->
        <div class="skeleton-card rounded-2xl p-6 space-y-4">
          <div class="skeleton-item h-5 w-32 rounded"></div>
          <div class="grid grid-cols-2 gap-3 pt-1">
            <div v-for="q in 4" :key="`quick-skel-${q}`" class="skeleton-item h-24 rounded-xl"></div>
          </div>
        </div>

        <!-- Department Snapshot Skeleton -->
        <div class="skeleton-card rounded-2xl p-6 space-y-4">
          <div class="skeleton-item h-5 w-44 rounded"></div>
          <div class="space-y-3.5 pt-2">
            <div v-for="d in 5" :key="`dept-skel-${d}`" class="space-y-1.5">
              <div class="flex justify-between">
                <div class="skeleton-item h-3.5 w-24 rounded"></div>
                <div class="skeleton-item h-3.5 w-12 rounded"></div>
              </div>
              <div class="skeleton-item h-2 w-full rounded-full"></div>
            </div>
          </div>
        </div>

        <!-- Upcoming Events Skeleton -->
        <div class="skeleton-card rounded-2xl p-6 space-y-4">
          <div class="skeleton-item h-5 w-36 rounded"></div>
          <div class="space-y-3 pt-1">
            <div v-for="e in 3" :key="`event-skel-${e}`" class="skeleton-item h-16 rounded-xl"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// HR Dashboard Skeleton loader
</script>

<style scoped>
.skeleton-card {
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
}

.dark .skeleton-card {
  background-color: #1e293b;
  border-color: #334155;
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
  0% {
    background-position: 200% 0;
  }
  100% {
    background-position: -200% 0;
  }
}
</style>
