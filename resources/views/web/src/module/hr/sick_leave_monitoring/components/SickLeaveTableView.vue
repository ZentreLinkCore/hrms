<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
            <p class="text-sm text-slate-500">
                Showing <span class="font-semibold text-slate-800 dark:text-white">{{ from }}-{{ to }}</span> of
                <span class="font-semibold text-slate-800 dark:text-white">{{ total }}</span> employees
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse min-w-[1000px] text-sm">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider w-24">Emp ID</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider w-44">Employee</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider w-28">Doc No.</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider w-36">Leave & Date</th>
                        <th class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider w-24">Duration</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Reason</th>
                        <th class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider w-28">Status</th>
                        <th class="px-4 py-3 w-12"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <template v-for="emp in employees" :key="'emp-' + emp.id">
                        <tr
                            v-for="(sl, idx) in emp.sickleaves"
                            :key="'sl-' + sl.id"
                            class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
                        >
                            <td
                                v-if="idx === 0"
                                :rowspan="emp.sickleaves.length || 1"
                                class="px-4 py-3 align-top border-r border-slate-100 dark:border-slate-700/60"
                            >
                                <span class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ emp.empid }}</span>
                            </td>
                            <td
                                v-if="idx === 0"
                                :rowspan="emp.sickleaves.length || 1"
                                class="px-4 py-3 align-top border-r border-slate-100 dark:border-slate-700/60"
                            >
                                <div class="flex items-center gap-2">
                                    <img :src="profileSrc(emp.profile)" alt="" class="w-7 h-7 rounded-lg object-cover shrink-0" />
                                    <span class="text-xs font-semibold text-slate-900 dark:text-white leading-tight">{{ emp.fullname }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 align-middle">
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ sl.docnumber }}</span>
                            </td>
                            <td class="px-4 py-3 align-middle">
                                <p class="text-xs font-bold text-slate-900 dark:text-white">{{ sl.leavetype }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ sl.date_formatted }}</p>
                            </td>
                            <td class="px-4 py-3 text-center align-middle">
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ sl.days }} day(s)</p>
                                <p class="text-[10px] text-slate-400">{{ sl.dy_type }}</p>
                            </td>
                            <td class="px-4 py-3 align-middle max-w-[200px]">
                                <p class="text-xs text-slate-600 dark:text-slate-400 truncate" :title="sl.remarks">{{ sl.remarks || "—" }}</p>
                            </td>
                            <td class="px-4 py-3 text-center align-middle">
                                <span :class="['inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border', statusClass(sl.status)]">
                                    {{ sl.status_name }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center align-middle">
                                <button
                                    type="button"
                                    class="p-2 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-950/30 transition-all"
                                    @click="$emit('select', sl)"
                                >
                                    <i class="mdi mdi-eye-outline text-lg"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="!emp.sickleaves?.length" :key="'empty-' + emp.id">
                            <td class="px-4 py-3 text-xs text-slate-500">{{ emp.empid }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <img :src="profileSrc(emp.profile)" alt="" class="w-7 h-7 rounded-lg object-cover" />
                                    <span class="text-xs font-semibold">{{ emp.fullname }}</span>
                                </div>
                            </td>
                            <td colspan="6" class="px-4 py-3 text-xs text-slate-400 text-center">No sick leave records</td>
                        </tr>
                    </template>
                    <tr v-if="!employees?.length">
                        <td colspan="8" class="px-4 py-16 text-center text-sm text-slate-500">
                            <i class="mdi mdi-hospital-box-outline text-2xl text-slate-300 mb-2 block"></i>
                            No employees found matching your filters.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { leaveStatusClass, profileSrc } from '../utils/sick_leave_monitoring.utils';

defineProps({
    employees: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});

defineEmits(["select"]);

const statusClass = leaveStatusClass;
</script>
