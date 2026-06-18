<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <!-- Table meta -->
        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                Showing
                <span class="font-semibold text-slate-900 dark:text-white">{{ from }}-{{ to }}</span>
                of
                <span class="font-semibold text-slate-900 dark:text-white">{{ total }}</span>
                devices
            </p>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table id="deviceListTable" class="w-full border-collapse min-w-[640px]">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50">
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.15em]">
                            Location
                        </th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.15em]">
                            Serial No.
                        </th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.15em]">
                            Last Update
                        </th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.15em]">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <tr
                        v-for="device in devices"
                        :key="device.id"
                        class="group transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-700/40"
                    >
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 border border-teal-100 dark:border-teal-900/30 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform"
                                >
                                    <i class="mdi mdi-map-marker-radius text-teal-600 dark:text-teal-400 text-lg"></i>
                                </div>
                                <span class="text-sm font-semibold text-slate-900 dark:text-white truncate">
                                    {{ device.location }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <code class="text-xs font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-900 px-2.5 py-1 rounded-lg">
                                {{ device.serialNo }}
                            </code>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                                <i class="mdi mdi-clock-outline text-slate-400"></i>
                                {{ device.lastUpdate }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span
                                :class="[
                                    'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider border shadow-sm',
                                    device.status === 'online'
                                        ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 border-emerald-100 dark:border-emerald-800/50'
                                        : 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 border-rose-100 dark:border-rose-800/50',
                                ]"
                            >
                                <span
                                    :class="[
                                        'w-1.5 h-1.5 rounded-full',
                                        device.status === 'online' ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500',
                                    ]"
                                ></span>
                                {{ device.status === 'online' ? 'Online' : 'Offline' }}
                            </span>
                        </td>
                    </tr>

                    <tr v-if="!devices.length">
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center mb-3">
                                    <i class="mdi mdi-devices text-slate-400 text-xl"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No devices found</p>
                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Try adjusting your search or filters</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
defineProps({
    devices: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});
</script>
