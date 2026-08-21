<template>
    <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden">
        <!-- Table Header Info Bar -->
        <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/75 dark:bg-slate-900/40 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-70"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Showing
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ from }}–{{ to }}</span>
                    of
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ total }}</span>
                    devices
                </p>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-[0.16em] text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-devices text-sm text-emerald-600 dark:text-emerald-400"></i>
                Hardware Directory
            </span>
        </div>

        <!-- Wide Table Container with Drag-to-Scroll Support -->
        <div
            ref="tableContainer"
            class="overflow-x-auto select-none cursor-grab active:cursor-grabbing"
            @mousedown="startDrag"
        >
            <table id="deviceListTable" class="w-full min-w-[720px] border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="pl-6 pr-4 py-3.5 text-left">Location</th>
                        <th class="px-4 py-3.5 text-left">Serial No.</th>
                        <th class="px-4 py-3.5 text-left">Last Update</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="pl-4 pr-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                    <tr
                        v-for="device in devices"
                        :key="device.id"
                        class="group hover:bg-emerald-50/40 dark:hover:bg-emerald-950/15 transition-colors duration-150"
                    >
                        <!-- Location Name & Icon Badge -->
                        <td class="pl-6 pr-4 py-3.5 whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <div class="w-9.5 h-9.5 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-xs shadow-emerald-600/25 shrink-0 group-hover:scale-105 transition-transform">
                                    <i class="mdi mdi-map-marker-radius text-white text-base"></i>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">
                                    {{ device.location }}
                                </span>
                            </div>
                        </td>

                        <!-- Serial Number (Monospace Badge) -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <code class="font-mono text-xs font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-900 px-2.5 py-1 rounded-lg border border-slate-200/60 dark:border-slate-700/60 shadow-2xs">
                                {{ device.serialNo || device.serial_no }}
                            </code>
                        </td>

                        <!-- Last Update Timestamp -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800/80 text-xs font-semibold text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700/60 shadow-2xs">
                                <i class="mdi mdi-clock-outline text-emerald-600 dark:text-emerald-400 text-sm shrink-0"></i>
                                <span>{{ device.lastUpdate || device.last_update || '—' }}</span>
                            </div>
                        </td>

                        <!-- Connectivity Status -->
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <span
                                :class="[
                                    'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border transition-all duration-150 shadow-2xs',
                                    device.status === 'online'
                                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30'
                                        : 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30'
                                ]"
                            >
                                <span
                                    :class="[
                                        'w-1.5 h-1.5 rounded-full',
                                        device.status === 'online' ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'
                                    ]"
                                ></span>
                                <span>{{ device.status === 'online' ? 'Online' : 'Offline' }}</span>
                            </span>
                        </td>

                        <!-- Actions (Edit / Delete) -->
                        <td class="pl-4 pr-6 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 opacity-90 group-hover:opacity-100 transition-all duration-150">
                                <button
                                    type="button"
                                    title="Edit Device"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 hover:text-emerald-600 dark:hover:text-emerald-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-emerald-300 dark:hover:border-emerald-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('edit', device)"
                                >
                                    <i class="mdi mdi-pencil-outline text-sm"></i>
                                </button>
                                <button
                                    type="button"
                                    title="Remove Device"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-rose-300 dark:hover:border-rose-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('delete', device)"
                                >
                                    <i class="mdi mdi-trash-can-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty State Slot -->
                    <tr v-if="!devices?.length">
                        <td colspan="5" class="p-0">
                            <EmptyState
                                title="No Devices Found"
                                description="No biometric device records match your current search criteria. Try modifying your filter or register a new device."
                                icon="mdi mdi-devices"
                                sub-icon="mdi mdi-magnify"
                                :show-action="true"
                                action-text="Register Device"
                                action-icon="mdi mdi-plus"
                                @action="$emit('create')"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import EmptyState from "@/src/components/EmptyState.vue";

defineProps({
    devices: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});

defineEmits(["edit", "delete", "create"]);

const tableContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
    if (e.button !== 0 || e.target.closest("button, a, input, select")) return;
    if (!tableContainer.value) return;

    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;
    window.addEventListener("mousemove", onDrag);
    window.addEventListener("mouseup", stopDrag);
}

function onDrag(e) {
    if (!isDragging || !tableContainer.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
    isDragging = false;
    window.removeEventListener("mousemove", onDrag);
    window.removeEventListener("mouseup", stopDrag);
}
</script>
