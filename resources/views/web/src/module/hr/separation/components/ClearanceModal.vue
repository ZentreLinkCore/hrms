<template>
    <Modal :show="show" @update:show="$emit('close')" dialogClass="max-w-2xl">
        <div v-if="separation" class="flex flex-col w-full max-h-[90vh]">
            <!-- Header -->
            <div class="border-b border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shadow-sm">
                        <i class="mdi mdi-clipboard-check-outline text-teal-600 dark:text-teal-400 text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white leading-none">Exit Clearance</h2>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">{{ separation.fullname }} · {{ separation.empid }}</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all" @click="$emit('close')" aria-label="Close">
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Progress banner -->
            <div class="px-5 pt-4">
                <div class="flex items-center justify-between rounded-xl border px-4 py-3"
                    :class="allCleared ? 'bg-emerald-50 border-emerald-200 dark:bg-emerald-500/10 dark:border-emerald-500/30' : 'bg-amber-50 border-amber-200 dark:bg-amber-500/10 dark:border-amber-500/30'">
                    <div class="flex items-center gap-2 text-xs font-bold" :class="allCleared ? 'text-emerald-700 dark:text-emerald-300' : 'text-amber-700 dark:text-amber-300'">
                        <i :class="['mdi', allCleared ? 'mdi-shield-check' : 'mdi-progress-clock', 'text-base']"></i>
                        {{ allCleared ? 'All areas cleared — ready to endorse' : `${signedCount}/${separation.clearance.length} areas signed` }}
                    </div>
                    <div v-if="totalAccountability > 0" class="text-xs font-bold text-rose-600 dark:text-rose-400">
                        Accountabilities: {{ peso(totalAccountability) }}
                    </div>
                </div>
            </div>

            <!-- Clearance rows -->
            <div class="p-5 overflow-y-auto flex-1 space-y-3 text-left">
                <div v-for="item in separation.clearance" :key="item.area"
                    class="rounded-xl border border-slate-200 dark:border-slate-700 p-4 bg-white dark:bg-slate-800/60 space-y-3">
                    <!-- Header -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center shrink-0">
                                <i :class="['mdi', areaIcon(item.area), 'text-slate-600 dark:text-slate-300 text-base']"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ item.area }}</p>
                                <p v-if="item.status !== 'Pending' && (item.cleared_by || item.signed_by)" class="text-[10px] text-slate-400 dark:text-slate-500">
                                    <template v-if="item.cleared_by">Cleared by {{ item.cleared_by }}</template>
                                    <template v-if="item.signed_by"> · encoded by {{ item.signed_by }}</template>
                                    <template v-if="item.signed_date"> · {{ item.signed_date }}</template>
                                </p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border" :class="badge(item.status)">
                            <span class="w-1.5 h-1.5 rounded-full" :class="dot(item.status)"></span>{{ item.status }}
                        </span>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status</label>
                        <c-select v-model="item._statusSelect" :options="statusOptions" />
                    </div>

                    <!-- Has Outstanding Accountability? -->
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Has Outstanding Accountability?</label>
                        <div class="flex items-center gap-5">
                            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300 cursor-pointer">
                                <input type="radio" :value="false" v-model="item._hasAccountability" class="accent-teal-600" /> No
                            </label>
                            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300 cursor-pointer">
                                <input type="radio" :value="true" v-model="item._hasAccountability" class="accent-amber-500" /> Yes
                            </label>
                        </div>
                    </div>

                    <!-- If Yes: description + amount -->
                    <div v-if="item._hasAccountability" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Description</label>
                            <input v-model="item.accountability" placeholder="e.g. unreturned laptop" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 outline-none" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Amount</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">₱</span>
                                <input v-model.number="item.amount" type="number" min="0" step="0.01" placeholder="0.00" class="w-full pl-6 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 outline-none" />
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Remarks <span class="normal-case font-normal">(optional)</span></label>
                        <input v-model="item.remarks" placeholder="Notes…" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 outline-none" />
                    </div>

                    <!-- Cleared By (needed when clearing) -->
                    <div v-if="item._statusSelect === 'Cleared'">
                        <label class="block text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Cleared By <span class="normal-case font-normal">(dept signatory)</span></label>
                        <c-select v-model="item.cleared_by" :options="signatoryOptions" searchable placeholder="Select signatory" />
                    </div>

                    <!-- Save this area -->
                    <div class="flex justify-end pt-1">
                        <button type="button" @click="save(item)"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold text-white shadow-sm transition-all active:scale-95"
                            :class="item._statusSelect === 'Cleared' ? (item._hasAccountability ? 'bg-amber-500 hover:bg-amber-600' : 'bg-emerald-600 hover:bg-emerald-700') : 'bg-slate-500 hover:bg-slate-600'">
                            <i class="mdi mdi-content-save-outline text-sm"></i> Save
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-between gap-2 shrink-0 bg-slate-50/50 dark:bg-slate-900/10">
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Accountabilities flow to Payroll as final-pay deductions.</p>
                <button type="button" class="px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all" @click="$emit('close')">Done</button>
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
    { id: "Pending", text: "Pending" },
    { id: "Cleared", text: "Cleared" },
];

// Signatory options for the "Cleared By" picker — value is the readable name label
// (so cleared_by stays a human-readable string; no backend change needed).
const signatoryOptions = computed(() =>
    props.employees.map((e) => ({ id: e.text, text: e.text }))
);

// Seed the two form controls from the stored status:
//   Pending             -> Pending / No accountability
//   Cleared             -> Cleared / No accountability
//   With Accountability -> Cleared / Yes accountability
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

const signedCount = computed(() => props.separation?.clearance.filter((c) => c.status !== "Pending").length ?? 0);
const allCleared = computed(() => !!props.separation?.clearance.length && props.separation.clearance.every((c) => c.status !== "Pending"));
const totalAccountability = computed(() => props.separation?.clearance.reduce((s, c) => s + (Number(c.amount) || 0), 0) ?? 0);

// Derive the stored status from the two controls, then emit the sign-off.
//   Yes accountability            -> 'With Accountability'
//   Cleared + No accountability   -> 'Cleared'
//   otherwise                     -> 'Pending'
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
const AREA_ICON = { "Dept Head": "mdi-account-tie", IT: "mdi-laptop", Finance: "mdi-cash-multiple", Admin: "mdi-office-building-cog", HR: "mdi-account-heart" };
function areaIcon(a) { return AREA_ICON[a] ?? "mdi-clipboard-outline"; }

const BADGE = {
    Pending: "bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-700/50 dark:text-slate-300 dark:border-slate-600",
    Cleared: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30",
    "With Accountability": "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30",
};
function badge(s) { return BADGE[s] ?? BADGE.Pending; }
const DOT = { Pending: "bg-slate-400", Cleared: "bg-emerald-500", "With Accountability": "bg-amber-500" };
function dot(s) { return DOT[s] ?? "bg-slate-400"; }
</script>
