<template>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <article
            v-for="emp in employees"
            :key="emp.id"
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col"
        >
            <div class="p-4 border-b border-slate-100 dark:border-slate-700">
                <div class="flex items-center gap-3">
                    <img
                        :src="profileSrc(emp.profile)"
                        alt=""
                        class="w-11 h-11 rounded-xl object-cover ring-2 ring-slate-100 dark:ring-slate-700 shrink-0"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate" v-html="highlight(emp.empid)"></p>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate" v-html="highlight(emp.fullname)"></h3>
                    </div>
                    <span
                        :class="[
                            'shrink-0 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase border',
                            emp.status === 1
                                ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 border-emerald-200 dark:border-emerald-900/40'
                                : 'bg-slate-100 dark:bg-slate-800 text-slate-500 border-slate-200 dark:border-slate-700',
                        ]"
                    >
                        {{ emp.status === 1 ? "Active" : "Inactive" }}
                    </span>
                </div>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-700 flex-1">
                <div
                    v-for="sl in emp.sickleaves"
                    :key="sl.id"
                    class="px-4 py-3 flex items-center gap-3 hover:bg-slate-50/80 dark:hover:bg-slate-700/20 transition-colors cursor-pointer group"
                    @click="$emit('select', sl)"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-slate-900 dark:text-white" v-html="highlight(sl.date_formatted)"></p>
                        <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2" v-html="highlight(sl.remarks || 'No reason specified')"></p>
                        <p class="text-[10px] text-slate-400 mt-1">{{ sl.docnumber }} · {{ sl.leavetype }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-1.5 shrink-0">
                        <span :class="['px-2 py-0.5 rounded text-[9px] font-bold uppercase border', statusClass(sl.status)]">
                            {{ sl.status_name }}
                        </span>
                        <i class="mdi mdi-chevron-right text-slate-300 group-hover:text-teal-500 transition-colors"></i>
                    </div>
                </div>
                <div v-if="!emp.sickleaves?.length" class="px-4 py-8 text-center text-xs text-slate-400">
                    No sick leave records
                </div>
            </div>
        </article>

        <div
            v-if="!employees?.length"
            class="col-span-full py-16 text-center text-sm text-slate-500 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800"
        >
            <i class="mdi mdi-hospital-box-outline text-3xl text-slate-300 dark:text-slate-600 mb-2 block"></i>
            No employees found matching your filters.
        </div>
    </div>
</template>

<script setup>
import { leaveStatusClass, profileSrc } from '../utils/sick_leave_monitoring.utils';

defineProps({
    employees: { type: Array, default: () => [] },
    highlight: { type: Function, required: true },
});

defineEmits(["select"]);

const statusClass = leaveStatusClass;
</script>
