<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-2xs overflow-hidden">
        <!-- Drag to scrollable table container -->
        <div
            ref="tableContainer"
            class="overflow-x-auto select-none cursor-grab active:cursor-grabbing scrollbar-thin"
            @mousedown="startDrag"
        >
            <table class="w-full border-collapse min-w-[1050px] text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700 text-slate-400 dark:text-slate-500 uppercase font-black tracking-wider">
                        <th class="px-5 py-3.5 text-left w-64">Employee</th>
                        <th class="px-4 py-3.5 text-left w-36">Document #</th>
                        <th class="px-4 py-3.5 text-left w-48">Leave & Date</th>
                        <th class="px-4 py-3.5 text-center w-28">Duration</th>
                        <th class="px-4 py-3.5 text-left">Reason & Diagnosis</th>
                        <th class="px-4 py-3.5 text-center w-28">Medical Cert</th>
                        <th class="px-4 py-3.5 text-center w-32">Status</th>
                        <th class="px-5 py-3.5 text-right w-20">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-slate-700 dark:text-slate-300">
                    <template v-for="emp in employees" :key="'emp-' + emp.id">
                        <tr
                            v-for="(sl, idx) in emp.sickleaves"
                            :key="'sl-' + sl.id"
                            class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors group"
                        >
                            <!-- Employee Column (Grouped if multiple) -->
                            <td
                                v-if="idx === 0"
                                :rowspan="emp.sickleaves.length || 1"
                                class="px-5 py-4 align-top border-r border-slate-100 dark:border-slate-700/50"
                            >
                                <div class="flex items-start gap-3">
                                    <!-- Initials Avatar -->
                                    <div class="relative shrink-0 mt-0.5">
                                        <div
                                            v-if="hasCustomProfile(emp.profile)"
                                            class="w-9 h-9 rounded-xl ring-2 ring-white dark:ring-slate-700 shadow-2xs overflow-hidden"
                                        >
                                            <img
                                                class="w-full h-full object-cover"
                                                :src="getProfileImage(emp.profile)"
                                                :alt="emp.fullname"
                                            />
                                        </div>
                                        <div
                                            v-else
                                            class="w-9 h-9 rounded-xl bg-linear-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs"
                                        >
                                            {{ getInitials(emp.fullname) || 'EM' }}
                                        </div>
                                        <span
                                            class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full border-2 border-white dark:border-slate-800"
                                            :class="emp.status === 1 ? 'bg-emerald-500' : 'bg-slate-400'"
                                            :title="emp.status === 1 ? 'Active Employee' : 'Inactive Employee'"
                                        ></span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-slate-900 dark:text-white leading-tight truncate">
                                            {{ emp.fullname }}
                                        </p>
                                        <p class="text-[10px] font-mono text-teal-600 dark:text-teal-400 font-bold mt-0.5">
                                            {{ emp.empid }}
                                        </p>
                                        <p class="text-[10px] text-slate-400 truncate mt-0.5">
                                            {{ emp.department || 'General' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Document Number -->
                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <span class="font-mono font-bold text-slate-800 dark:text-slate-200 text-xs">
                                    {{ sl.docnumber }}
                                </span>
                            </td>

                            <!-- Leave Category & Date -->
                            <td class="px-4 py-4 align-top">
                                <p class="font-bold text-slate-900 dark:text-white leading-tight">
                                    {{ sl.leavetype }}
                                </p>
                                <div class="flex items-center gap-1.5 text-[10px] text-slate-500 dark:text-slate-400 font-mono mt-1">
                                    <i class="mdi mdi-calendar-range text-xs text-slate-400"></i>
                                    <span>{{ sl.date_formatted }}</span>
                                </div>
                            </td>

                            <!-- Duration & Day Type -->
                            <td class="px-4 py-4 align-top text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700/60 font-bold text-slate-700 dark:text-slate-300 text-[10px]">
                                    {{ sl.days }} day{{ sl.days > 1 ? 's' : '' }}
                                </span>
                                <p class="text-[10px] text-slate-400 mt-1">{{ sl.dy_type }}</p>
                            </td>

                            <!-- Medical Remarks & Diagnosis -->
                            <td class="px-4 py-4 align-top max-w-xs">
                                <p
                                    class="text-xs text-slate-700 dark:text-slate-300 line-clamp-2 leading-relaxed"
                                    :title="sl.remarks"
                                >
                                    {{ sl.remarks || '—' }}
                                </p>
                            </td>

                            <!-- Medical Certificate / Attachment -->
                            <td class="px-4 py-4 align-top text-center whitespace-nowrap">
                                <span
                                    v-if="sl.file"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 font-semibold text-[10px] border border-teal-200/60 dark:border-teal-900/40"
                                    title="Medical certificate attached"
                                >
                                    <i class="mdi mdi-paperclip text-xs"></i>
                                    <span>Attached</span>
                                </span>
                                <span v-else class="text-[10px] text-slate-400">None</span>
                            </td>

                            <!-- Approval Status Badge (Using Global StatusBadge) -->
                            <td class="px-4 py-4 align-top text-center whitespace-nowrap">
                                <StatusBadge
                                    :status="mapStatusType(sl.status)"
                                    :custom-label="sl.status_name"
                                />
                            </td>

                            <!-- Action -->
                            <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    class="inline-flex items-center justify-center p-1.5 rounded-lg text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-950/40 transition-colors cursor-pointer"
                                    title="View leave application details"
                                    @click="$emit('select', sl)"
                                >
                                    <i class="mdi mdi-eye-outline text-lg"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Empty sick leave sub-row for an employee -->
                        <tr v-if="!emp.sickleaves || emp.sickleaves.length === 0" :key="'empty-sl-' + emp.id">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-500">
                                        {{ getInitials(emp.fullname) || 'EM' }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-slate-200">{{ emp.fullname }}</p>
                                        <p class="text-[10px] text-slate-400 font-mono">{{ emp.empid }}</p>
                                    </div>
                                </div>
                            </td>
                            <td colspan="7" class="px-4 py-4 text-center text-xs text-slate-400">
                                No sick leave records found for this period.
                            </td>
                        </tr>
                    </template>

                    <!-- Global Empty State -->
                    <tr v-if="!employees || employees.length === 0">
                        <td colspan="8" class="p-8">
                            <EmptyState
                                icon="mdi-hospital-box-outline"
                                title="No Sick Leave Records Found"
                                message="No medical absences or sick leave applications match the selected filters or payroll period."
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, onBeforeUnmount } from "vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";
import EmptyState from "@/src/components/EmptyState.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";

defineProps({
    employees: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});

defineEmits(["select"]);

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const mapStatusType = (status) => {
    const s = Number(status);
    if (s === 0) return "pending";
    if (s === 1) return "approved";
    if (s === 2) return "rejected";
    if (s === 3) return "cancelled";
    return "pending";
};

// Drag to scroll logic
const tableContainer = ref(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

const startDrag = (e) => {
    // Only trigger drag on main mouse click and not on interactive buttons/inputs
    if (e.target.closest("button") || e.target.closest("a") || e.target.closest("input")) return;
    isDown = true;
    startX = e.pageX - (tableContainer.value?.offsetLeft || 0);
    scrollLeft = tableContainer.value?.scrollLeft || 0;
    window.addEventListener("mousemove", onDrag);
    window.addEventListener("mouseup", stopDrag);
};

const onDrag = (e) => {
    if (!isDown || !tableContainer.value) return;
    e.preventDefault();
    const x = e.pageX - (tableContainer.value.offsetLeft || 0);
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
};

const stopDrag = () => {
    isDown = false;
    window.removeEventListener("mousemove", onDrag);
    window.removeEventListener("mouseup", stopDrag);
};

onBeforeUnmount(() => {
    window.removeEventListener("mousemove", onDrag);
    window.removeEventListener("mouseup", stopDrag);
});
</script>
