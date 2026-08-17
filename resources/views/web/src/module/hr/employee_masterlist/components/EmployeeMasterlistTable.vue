<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm overflow-hidden">
        <!-- Drag-to-Scroll Table Container -->
        <div
            ref="tableContainer"
            class="overflow-x-auto cursor-grab active:cursor-grabbing select-none scrollbar-thin"
            @mousedown="startDrag"
        >
            <table class="w-full text-left text-xs border-collapse min-w-[1400px]">
                <thead>
                    <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4 sticky left-0 z-10 bg-slate-50 dark:bg-slate-900">Emp ID</th>
                        <th class="py-3.5 px-4 sticky left-[105px] z-10 bg-slate-50 dark:bg-slate-900">Employee</th>
                        <th class="py-3.5 px-3 text-center">Job Level</th>
                        <th class="py-3.5 px-3 text-center">Gender</th>
                        <th class="py-3.5 px-4 text-left">Position</th>
                        <th class="py-3.5 px-3 text-center">Pay Group</th>
                        <th class="py-3.5 px-3 text-center">Tenure / Service</th>
                        <th class="py-3.5 px-3 text-center">Dates (Hire / Reg / Sep)</th>
                        <th class="py-3.5 px-4 text-left">Unit &amp; Superior</th>
                        <th class="py-3.5 px-3 text-center">SSS No.</th>
                        <th class="py-3.5 px-3 text-center">PhilHealth No.</th>
                        <th class="py-3.5 px-3 text-center">Pag-IBIG No.</th>
                        <th class="py-3.5 px-3 text-center">TIN No.</th>
                        <th class="py-3.5 px-3 text-center">Payroll Account</th>
                        <th class="py-3.5 px-3 text-center">Type</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    <tr
                        v-for="emp in rows"
                        :key="emp.empid"
                        class="hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors group"
                    >
                        <!-- Emp ID (Sticky Left) -->
                        <td class="py-3 px-4 sticky left-0 z-1 bg-white dark:bg-slate-800 group-hover:bg-slate-50/70 dark:group-hover:bg-slate-700/30 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700/60 px-2 py-0.5 rounded-md border border-slate-200 dark:border-slate-600">
                                <i class="mdi mdi-identifier text-slate-400 text-xs"></i>
                                {{ emp.empid }}
                            </span>
                        </td>

                        <!-- Employee Name & Avatar (Sticky Left) -->
                        <td class="py-3 px-4 sticky left-[105px] z-1 bg-white dark:bg-slate-800 group-hover:bg-slate-50/70 dark:group-hover:bg-slate-700/30 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center font-black text-xs shrink-0 shadow-xs">
                                    {{ getInitials(emp) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 dark:text-slate-100 truncate">
                                        {{ formatFullName(emp) }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 truncate">
                                        {{ emp.position || emp.unit || 'Employee' }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <!-- Job Level -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <span v-if="emp.joblvl" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 text-slate-700 dark:text-slate-300">
                                {{ emp.joblvl }}
                            </span>
                            <span v-else class="text-slate-400 text-[11px]">-</span>
                        </td>

                        <!-- Gender -->
                        <td class="py-3 px-3 text-center whitespace-nowrap text-slate-600 dark:text-slate-300">
                            {{ emp.gender || '-' }}
                        </td>

                        <!-- Position -->
                        <td class="py-3 px-4 text-left whitespace-nowrap font-medium text-slate-800 dark:text-slate-200">
                            {{ emp.position || '-' }}
                        </td>

                        <!-- Pay Group -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <span v-if="emp.paygroup" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-100 dark:border-emerald-800/40">
                                {{ emp.paygroup }}
                            </span>
                            <span v-else class="text-slate-400 text-[11px]">-</span>
                        </td>

                        <!-- Tenure / Service -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1 font-bold text-slate-700 dark:text-slate-300 bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-300 px-2 py-0.5 rounded-full border border-amber-100 dark:border-amber-800/40 text-[10px]">
                                <i class="mdi mdi-clock-outline text-[11px]"></i>
                                <span>{{ emp.years_of_service ?? 0 }} yrs</span>
                            </div>
                        </td>

                        <!-- Dates (Hire / Reg / Sep) -->
                        <td class="py-3 px-3 text-center whitespace-nowrap text-[11px] font-medium text-slate-600 dark:text-slate-300">
                            <div><span class="text-[9px] font-bold text-slate-400 uppercase">H:</span> {{ emp.hire_date || '-' }}</div>
                            <div v-if="emp.regular_date" class="text-[10px] text-slate-500"><span class="text-[9px] font-bold text-slate-400 uppercase">R:</span> {{ emp.regular_date }}</div>
                            <div v-if="emp.separation_date" class="text-[10px] text-rose-500 font-semibold"><span class="text-[9px] font-bold text-rose-400 uppercase">S:</span> {{ emp.separation_date }}</div>
                        </td>

                        <!-- Unit & Superior -->
                        <td class="py-3 px-4 text-left whitespace-nowrap">
                            <p class="font-bold text-slate-800 dark:text-slate-200 text-xs">{{ emp.unit || '-' }}</p>
                            <p v-if="emp.head_name" class="text-[10px] text-slate-400">
                                <span class="font-bold text-slate-400">Head:</span> {{ emp.head_name }}
                            </p>
                        </td>

                        <!-- SSS No. (Statutory Monospace) -->
                        <td class="py-3 px-3 text-center whitespace-nowrap font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300">
                            {{ emp.sss_no || '-' }}
                        </td>

                        <!-- PhilHealth No. (Statutory Monospace) -->
                        <td class="py-3 px-3 text-center whitespace-nowrap font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300">
                            {{ emp.philhealth_no || '-' }}
                        </td>

                        <!-- Pag-IBIG No. (Statutory Monospace) -->
                        <td class="py-3 px-3 text-center whitespace-nowrap font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300">
                            {{ emp.hdmf_no || '-' }}
                        </td>

                        <!-- TIN No. (Statutory Monospace) -->
                        <td class="py-3 px-3 text-center whitespace-nowrap font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300">
                            {{ emp.tin_no || '-' }}
                        </td>

                        <!-- Payroll Account (Statutory Monospace) -->
                        <td class="py-3 px-3 text-center whitespace-nowrap font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300">
                            {{ emp.bank_acc_no || '-' }}
                        </td>

                        <!-- Employment Type -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                {{ emp.emp_stat || '-' }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span :class="[
                                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border shadow-2xs',
                                emp.status === 1 
                                    ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/50' 
                                    : 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/50'
                            ]">
                                <span :class="[
                                    'w-1.5 h-1.5 rounded-full',
                                    emp.status === 1 ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'
                                ]"></span>
                                {{ emp.status === 1 ? 'Active' : (emp.status_name || 'Inactive') }}
                            </span>
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr v-if="!rows || rows.length === 0">
                        <td colspan="16" class="px-6 py-14 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2.5 max-w-sm mx-auto">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500">
                                    <i class="mdi mdi-account-search-outline text-2xl"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200">No employees found</p>
                                <p class="text-xs text-slate-400 text-center">
                                    No records match the current search query or filter criteria. Try adjusting your filters.
                                </p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";

defineProps({
    rows: {
        type: Array,
        default: () => [],
    },
});

const tableContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
    if (!tableContainer.value) return;
    if (e.target.closest("select") || e.target.closest("input") || e.target.closest("button") || e.target.closest("a")) {
        return;
    }
    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;

    const onMouseMove = (moveEvent) => {
        if (!isDragging || !tableContainer.value) return;
        moveEvent.preventDefault();
        const x = moveEvent.pageX - tableContainer.value.offsetLeft;
        const walk = (x - startX) * 1.5;
        tableContainer.value.scrollLeft = scrollLeft - walk;
    };

    const onMouseUp = () => {
        isDragging = false;
        window.removeEventListener("mousemove", onMouseMove);
        window.removeEventListener("mouseup", onMouseUp);
    };

    window.addEventListener("mousemove", onMouseMove);
    window.addEventListener("mouseup", onMouseUp);
}

function getInitials(emp) {
    const f = emp.fname ? emp.fname.charAt(0) : "";
    const l = emp.lname ? emp.lname.charAt(0) : "";
    return (f + l).toUpperCase() || "E";
}

function formatFullName(emp) {
    if (emp.fullname) return emp.fullname;
    const parts = [emp.lname ? `${emp.lname},` : "", emp.fname, emp.mname].filter(Boolean);
    return parts.join(" ") || emp.empid;
}
</script>
