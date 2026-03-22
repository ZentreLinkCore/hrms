<template>
    <!-- Dashboard Page -->
    <main class="flex-1 p-4 md:p-6 lg:p-8">
        <!-- Page header -->
        <header class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white">
                        Dashboard Overview
                    </h1>
                    <p class="mt-1 text-slate-500 dark:text-slate-400">
                        Welcome back! Here's what's happening with your team today.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500 dark:text-slate-400">
                        Last updated: Today, 9:41 AM
                    </span>
                    <button class="btn-ghost" aria-label="Refresh data">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        <!-- KPI Cards Section -->
        <section aria-labelledby="kpi-heading" class="mb-8">
            <h2 id="kpi-heading" class="sr-only">Key Performance Indicators</h2>
            <KpiCards />
        </section>

        <!-- Main grid layout -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
            <!-- Headcount Chart - Takes 2 columns on xl -->
            <section aria-labelledby="chart-heading" class="xl:col-span-2">
                <h2 id="chart-heading" class="sr-only">Headcount Overview</h2>
                <HeadcountChart />
            </section>

            <!-- Quick Actions - Takes 1 column on xl -->
            <section aria-labelledby="quick-actions-heading">
                <h2 id="quick-actions-heading" class="sr-only">Quick Actions</h2>
                <QuickActions />
            </section>
        </div>

        <!-- Recent Activity Section -->
        <section aria-labelledby="activity-heading">
            <h2 id="activity-heading" class="sr-only">Recent Activity</h2>
            <RecentActivity />
        </section>
    </main>
</template>

<script setup>
import KpiCards from './KpiCards.vue';
import HeadcountChart from './HeadcountChart.vue';
import QuickActions from './QuickActions.vue';
import RecentActivity from './RecentActivity.vue';

</script>