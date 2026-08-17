<template>
    <Modal :show="show" @update:show="$emit('close')" dialogClass="max-w-3xl">
        <div v-if="separation" class="flex flex-col w-full max-h-[90vh]">
            <!-- Header -->
            <div class="border-b border-slate-100 dark:border-slate-800/80 px-6 py-4.5 flex items-center justify-between shrink-0 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100 dark:from-emerald-950/60 dark:to-teal-900/30 border border-emerald-100 dark:border-emerald-800/40 flex items-center justify-center shadow-xs shrink-0">
                        <i class="mdi mdi-clipboard-check-outline text-emerald-600 dark:text-emerald-400 text-xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-slate-900 dark:text-white leading-none">
                                Exit Clearance Board
                            </h2>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/30">
                                {{ separation.status }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            <span class="font-bold text-slate-700 dark:text-slate-200">{{ separation.fullname }}</span>
                            <span class="mx-1.5 text-slate-300 dark:text-slate-600">·</span>
                            <span class="font-mono text-[11px]">{{ separation.empid }}</span>
                            <span class="mx-1.5 text-slate-300 dark:text-slate-600">·</span>
                            <span>{{ separation.department || "No Department" }}</span>
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="$emit('close')"
                    aria-label="Close modal">
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>

            <!-- Progress Summary Card -->
            <div class="px-6 pt-5">
                <div
                    class="rounded-2xl border p-4.5 transition-all shadow-2xs"
                    :class="allCleared
                        ? 'bg-emerald-50/80 border-emerald-200/80 dark:bg-emerald-950/30 dark:border-emerald-800/50'
                        : 'bg-amber-50/80 border-amber-200/80 dark:bg-amber-950/30 dark:border-amber-800/50'">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-xs"
                                :class="allCleared ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white'">
                                <i :class="['mdi', allCleared ? 'mdi-shield-check' : 'mdi-progress-clock', 'text-xl']"></i>
                            </div>
                            <div>
                                <h3
                                    class="text-xs font-black uppercase tracking-wider"
                                    :class="allCleared ? 'text-emerald-800 dark:text-emerald-200' : 'text-amber-800 dark:text-amber-200'">
                                    {{ allCleared ? 'All Areas Signed & Cleared' : `${signedCount} of ${separation.clearance?.length || 0} Areas Signed` }}
                                </h3>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                    {{ allCleared ? 'Separation status advances to Cleared; ready for Timekeeping & Payroll final pay endorsement.' : 'Encode clearance status and record any outstanding accountabilities per area.' }}
                                </p>
                            </div>
                        </div>

                        <div v-if="totalAccountability > 0" class="sm:text-right bg-white dark:bg-slate-800 px-3.5 py-2 rounded-xl border border-rose-200 dark:border-rose-900/50 shadow-2xs">
                            <span class="text-[10px] font-black uppercase tracking-wider text-rose-500 dark:text-rose-400 block">
                                Total Accountabilities
                            </span>
                            <span class="text-sm font-black text-rose-600 dark:text-rose-300">
                                {{ peso(totalAccountability) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clearance Rows / Cards -->
            <div class="p-6 overflow-y-auto flex-1 space-y-4 text-left">
                <div
                    v-for="item in separation.clearance"
                    :key="item.area"
                    class="rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 bg-white dark:bg-slate-800/80 hover:border-emerald-200 dark:hover:border-emerald-800/50 transition-all shadow-2xs space-y-4">

                    <!-- Area Card Header -->
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-700/60 pb-3.5">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-2xs"
                                :class="areaBgClass(item.area)">
                                <i :class="['mdi', areaIcon(item.area), 'text-lg']"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">
                                    {{ item.area }} Clearance
                                </h4>
                                <p v-if="item.status !== 'Pending' && (item.cleared_by || item.signed_by)" class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">
                                    <template v-if="item.cleared_by">
                                        <span class="text-slate-600 dark:text-slate-300 font-semibold">Signatory:</span> {{ item.cleared_by }}
                                    </template>
                                    <template v-if="item.signed_by">
                                        · <span class="text-slate-600 dark:text-slate-300 font-semibold">Encoded by:</span> HR User #{{ item.signed_by }}
                                    </template>
                                    <template v-if="item.signed_date">
                                        · {{ fmtDate(item.signed_date) }}
                                    </template>
                                </p>
                            </div>
                        </div>
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border"
                            :class="badge(item.status)">
                            <span class="w-1.5 h-1.5 rounded-full" :class="dot(item.status)"></span>
                            {{ item.status }}
                        </span>
                    </div>

                    <!-- Area Form Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Status Selection -->
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                                Area Clearance State
                            </label>
                            <c-select v-model="item._statusSelect" :options="statusOptions" />
                        </div>

                        <!-- Has Outstanding Accountability -->
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                                Has Outstanding Accountability?
                            </label>
                            <div class="flex items-center gap-6 pt-1.5">
                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                                    <input type="radio" :value="false" v-model="item._hasAccountability" class="accent-emerald-600 w-4 h-4 cursor-pointer" />
                                    <span>No Accountability</span>
                                </label>
                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                                    <input type="radio" :value="true" v-model="item._hasAccountability" class="accent-amber-500 w-4 h-4 cursor-pointer" />
                                    <span class="text-amber-700 dark:text-amber-400 font-bold">Yes (Deductible)</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Expandable Accountability Input Fields -->
                    <div
                        v-if="item._hasAccountability"
                        class="p-4 rounded-xl bg-amber-50/70 dark:bg-amber-950/20 border border-amber-200/80 dark:border-amber-900/40 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-amber-900 dark:text-amber-300 uppercase tracking-wider mb-1">
                                Accountability Description <span class="text-rose-500">*</span>
                            </label>
                            <input
                                v-model="item.accountability"
                                placeholder="e.g. Unreturned MacBook Pro, access badge..."
                                class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-800 rounded-lg text-xs text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-amber-900 dark:text-amber-300 uppercase tracking-wider mb-1">
                                Deduction Amount (PHP) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">₱</span>
                                <input
                                    v-model.number="item.amount"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    placeholder="0.00"
                                    class="w-full pl-6 pr-3 py-2 bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-800 rounded-lg text-xs font-bold text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none" />
                            </div>
                        </div>
                    </div>

                    <!-- Cleared By Signatory (When Status is Cleared) -->
                    <div v-if="item._statusSelect === 'Cleared'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                                Cleared By <span class="normal-case font-normal text-slate-400">(Departmental Signatory)</span>
                            </label>
                            <c-select v-model="item.cleared_by" :options="signatoryOptions" searchable placeholder="Select signatory..." />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                                Remarks <span class="normal-case font-normal text-slate-400">(Optional memo)</span>
                            </label>
                            <input
                                v-model="item.remarks"
                                placeholder="Sign-off comments, ticket #..."
                                class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none" />
                        </div>
                    </div>

                    <!-- Remarks (When Pending) -->
                    <div v-else>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Remarks <span class="normal-case font-normal text-slate-400">(Optional memo)</span>
                        </label>
                        <input
                            v-model="item.remarks"
                            placeholder="Pending requirements, notes..."
                            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none" />
                    </div>

                    <!-- Area Save Button -->
                    <div class="flex justify-end pt-1 border-t border-slate-100 dark:border-slate-700/40">
                        <button
                            type="button"
                            @click="save(item)"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white shadow-sm transition-all active:scale-95 cursor-pointer"
                            :class="item._statusSelect === 'Cleared'
                                ? (item._hasAccountability ? 'bg-amber-500 hover:bg-amber-600 shadow-amber-500/20' : 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-500/20')
                                : 'bg-slate-600 hover:bg-slate-700 shadow-slate-500/20'">
                            <i class="mdi mdi-content-save-outline text-sm"></i>
                            <span>Save {{ item.area }} Sign-off</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="border-t border-slate-100 dark:border-slate-800/80 px-6 py-4 flex items-center justify-between gap-3 shrink-0 bg-slate-50/60 dark:bg-slate-900/40">
                <p class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                    <i class="mdi mdi-shield-sync-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                    Accountabilities automatically flow to Payroll as final pay deductions.
                </p>
                <button
                    type="button"
                    class="px-5 py-2.5 text-xs font-bold rounded-xl bg-slate-800 dark:bg-slate-700 text-white hover:bg-slate-900 dark:hover:bg-slate-600 transition-all cursor-pointer"
                    @click="$emit('close')">
                    Done
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import { computed, watch } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
    show: { type: Boolean, default: false },
    separation: { type: Object, default: null },
    employees: { type: Array, default: () => [] },
});

const emit = defineEmits(["close", "sign"]);

const statusOptions = [
    { id: "Pending", text: "Pending Clearance" },
    { id: "Cleared", text: "Cleared" },
];

const signatoryOptions = computed(() =>
    props.employees.map((e) => ({ id: e.text, text: e.text }))
);

watch(
    () => props.separation,
    (sep) => {
        if (!sep?.clearance) return;
        sep.clearance.forEach((c) => {
            c._statusSelect = c.status === "Pending" ? "Pending" : "Cleared";
            c._hasAccountability = c.status === "With Accountability";
        });
    },
    { immediate: true }
);

const signedCount = computed(() => props.separation?.clearance?.filter((c) => c.status !== "Pending").length ?? 0);
const allCleared = computed(() => !!props.separation?.clearance?.length && props.separation.clearance.every((c) => c.status !== "Pending"));
const totalAccountability = computed(() => props.separation?.clearance?.reduce((s, c) => s + (Number(c.amount) || 0), 0) ?? 0);

function save(item) {
    let status;
    if (item._hasAccountability) status = "With Accountability";
    else status = item._statusSelect === "Cleared" ? "Cleared" : "Pending";

    const amount = status === "With Accountability" ? Number(item.amount) || 0 : 0;
    const accountability = status === "With Accountability" ? item.accountability ?? "" : null;
    const cleared_by = status === "Pending" ? null : item.cleared_by ?? "";
    const remarks = item.remarks ?? null;

    emit("sign", item.area, { status, amount, accountability, cleared_by, remarks });
}

function peso(v) {
    return "₱ " + Number(v).toLocaleString("en-PH", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function fmtDate(d) {
    if (!d) return "";
    return new Date(d).toLocaleDateString(undefined, { month: "short", day: "numeric", year: "numeric" });
}

const AREA_ICON = {
    "Dept Head": "mdi-account-tie",
    IT: "mdi-laptop",
    Finance: "mdi-cash-multiple",
    Admin: "mdi-office-building-cog",
    HR: "mdi-account-heart",
};

function areaIcon(a) {
    return AREA_ICON[a] ?? "mdi-clipboard-outline";
}

const AREA_BG = {
    "Dept Head": "bg-indigo-50 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800/40",
    IT: "bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400 border border-sky-100 dark:border-sky-800/40",
    Finance: "bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/40",
    Admin: "bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-100 dark:border-amber-800/40",
    HR: "bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-100 dark:border-rose-800/40",
};

function areaBgClass(a) {
    return AREA_BG[a] ?? "bg-slate-100 text-slate-600 dark:bg-slate-700/60 dark:text-slate-300";
}

const BADGE = {
    Pending: "bg-slate-50 text-slate-600 border-slate-200/70 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700",
    Cleared: "bg-emerald-50 text-emerald-700 border-emerald-200/70 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800/50",
    "With Accountability": "bg-amber-50 text-amber-700 border-amber-200/70 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/50",
};

function badge(s) {
    return BADGE[s] ?? BADGE.Pending;
}

const DOT = {
    Pending: "bg-slate-400",
    Cleared: "bg-emerald-500",
    "With Accountability": "bg-amber-500",
};

function dot(s) {
    return DOT[s] ?? "bg-slate-400";
}
</script>
