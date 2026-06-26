<template>
    <div class="relative flex flex-col p-4 md:p-6 lg:p-8 gap-5 select-none h-full overflow-hidden">

        <!-- ── Page Header ──────────────────────────────── -->
        <header>
            <nav class="mb-3" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="#"
                            class="text-slate-400 dark:text-slate-500 hover:text-indigo-600 transition-colors"><i
                                class="mdi mdi-home text-base"></i></a></li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li><span
                            class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Employee</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li><span
                            class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Application
                            Status</span></li>
                </ol>
            </nav>
            <div class="space-y-1">
                <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                    Application Status
                </h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">
                    Track and monitor the status of your filed timekeeping applications.
                </p>
            </div>
        </header>

        <!-- ── Category Cards ───────────────────────────── -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
            <router-link v-for="cat in categories" :key="cat.name" :to="cat.path"
                class="group bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 p-5 flex flex-col gap-4 hover:shadow-md hover:border-indigo-200 dark:hover:border-indigo-700/50 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">

                <!-- Icon block -->
                <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" :class="cat.bgColor">
                    <i class="mdi text-2xl leading-none" :class="[cat.icon, cat.iconColor]"></i>
                </div>

                <!-- Content -->
                <div class="flex-1">
                    <h3 class="text-sm font-black text-slate-800 dark:text-slate-100 leading-tight">{{ cat.name }}</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">{{ cat.description }}
                    </p>
                </div>

                <!-- Action -->
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 group-hover:text-indigo-700 transition-colors">
                        View Report
                    </span>
                    <div
                        class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center group-hover:bg-indigo-600 transition-colors">
                        <i
                            class="mdi mdi-arrow-right text-indigo-600 dark:text-indigo-400 text-sm leading-none group-hover:text-white transition-colors"></i>
                    </div>
                </div>
            </router-link>
        </div>
    </div>
</template>

<script setup>
const categories = [
    {
        name: 'Log Sheet',
        description: 'View attendance adjustment and missed log entries.',
        icon: 'mdi-clock-edit-outline',
        bgColor: 'bg-violet-50 dark:bg-violet-900/30',
        iconColor: 'text-violet-600 dark:text-violet-400',
        path: 'application-status/log-sheet',
    },
    {
        name: 'Change Shift',
        description: 'Track shift change requests and their approval status.',
        icon: 'mdi-swap-horizontal',
        bgColor: 'bg-indigo-50 dark:bg-indigo-900/30',
        iconColor: 'text-indigo-600 dark:text-indigo-400',
        path: 'application-status/change-shift',
    },
    {
        name: 'Overtime',
        description: 'Monitor overtime filings, hours, and approvals.',
        icon: 'mdi-account-clock-outline',
        bgColor: 'bg-orange-50 dark:bg-orange-900/30',
        iconColor: 'text-orange-600 dark:text-orange-400',
        path: 'application-status/overtime',
    },
    {
        name: 'Official Business Trip',
        description: 'Track business trip requests and travel approvals.',
        icon: 'mdi-briefcase-outline',
        bgColor: 'bg-teal-50 dark:bg-teal-900/30',
        iconColor: 'text-teal-600 dark:text-teal-400',
        path: 'application-status/official-business-trip',
    },
    {
        name: 'Leaves',
        description: 'View leave applications and monitor approval stages.',
        icon: 'mdi-calendar-minus',
        bgColor: 'bg-rose-50 dark:bg-rose-900/30',
        iconColor: 'text-rose-600 dark:text-rose-400',
        path: 'application-status/leaves',
    },
];
</script>
