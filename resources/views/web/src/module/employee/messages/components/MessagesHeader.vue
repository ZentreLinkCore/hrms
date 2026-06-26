<template>
    <header class="shrink-0">
        <!-- Breadcrumb -->
        <nav class="mb-3" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                        <i class="mdi mdi-home text-base"></i>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
                        Employee's Access
                    </span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
                        Messages & Chat
                    </span>
                </li>
            </ol>
        </nav>

        <!-- Title & actions row -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-5">
            <div class="space-y-1">
                <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                    Messages & Communication
                </h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium max-w-xl">
                    Coordinate with department channels, consult the AI HR Assistant, and message team members.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <!-- Role Simulation selector -->
                <div
                    class="flex items-center gap-2 bg-white dark:bg-slate-800 px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <span
                        class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 whitespace-nowrap">Preview:</span>
                    <select :value="activeRole" @change="$emit('update:activeRole', $event.target.value)"
                        class="text-xs font-bold text-teal-600 dark:text-teal-400 bg-transparent border-none outline-none cursor-pointer">
                        <option value="employee">Employee</option>
                        <option value="manager">Manager</option>
                        <option value="hr">HR Specialist</option>
                        <option value="timekeeping">Timekeeper</option>
                        <option value="payroll">Payroll Specialist</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <button @click="$emit('new-conversation')"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-semibold transition-all shadow-sm shadow-teal-500/20 active:scale-95 cursor-pointer whitespace-nowrap">
                    <i class="mdi mdi-plus text-base leading-none"></i>
                    New Conversation
                </button>
            </div>
        </div>


        <!-- Stats bar removed -->
    </header>
</template>

<script setup>
defineProps({
    activeRole: { type: String, default: 'employee' },
});
defineEmits(['update:activeRole', 'new-conversation']);
</script>
