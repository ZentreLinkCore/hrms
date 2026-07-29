<template>
    <Teleport to="body">
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show && log"
                class="fixed inset-0 z-50 flex justify-end bg-slate-900/40 backdrop-blur-sm"
                @click.self="$emit('close')"
            >
                <transition
                    appear
                    enter-active-class="transition duration-250 ease-out"
                    enter-from-class="translate-x-full"
                    enter-to-class="translate-x-0"
                    leave-active-class="transition duration-200 ease-in"
                    leave-from-class="translate-x-0"
                    leave-to-class="translate-x-full"
                >
                    <aside
                        v-if="show && log"
                        class="w-full sm:max-w-xl h-full bg-white dark:bg-slate-900 border-l border-slate-200 dark:border-slate-700 shadow-2xl flex flex-col"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="log-detail-title"
                    >
                        <!-- Header -->
                        <div class="shrink-0 px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Audit Log ID</p>
                                    <h2 id="log-detail-title" class="text-base font-black text-slate-900 dark:text-white mt-0.5">
                                        #{{ log.id }}
                                    </h2>
                                    <span
                                        :class="[
                                            'inline-flex mt-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border',
                                            badgeClass(log.action_type),
                                        ]"
                                    >
                                        {{ actionLabel(log.action_type) }}
                                    </span>
                                </div>
                                <button
                                    type="button"
                                    class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0"
                                    aria-label="Close"
                                    @click="$emit('close')"
                                >
                                    <i class="mdi mdi-close text-xl"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="flex-1 overflow-y-auto p-5 space-y-6">
                            <!-- Details Metadata Grid -->
                            <section class="grid grid-cols-2 gap-x-4 gap-y-4">
                                <div class="col-span-2 sm:col-span-1">
                                    <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Created By</p>
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ log.createdby || 'System' }}</p>
                                </div>
                                <div class="col-span-2 sm:col-span-1">
                                    <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Timestamp</p>
                                    <p class="text-xs font-mono text-slate-800 dark:text-slate-200">{{ formatAuditDateTime(log.created_at || (log.date + ' ' + log.time)) }}</p>
                                </div>
                                <div class="col-span-2 sm:col-span-1">
                                    <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Module</p>
                                    <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">{{ log.module || 'System' }}</p>
                                </div>
                                <div class="col-span-2 sm:col-span-1">
                                    <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Network Info</p>
                                    <p class="text-xs font-mono text-slate-600 dark:text-slate-400">
                                        IP: {{ log.ip_address || '—' }}
                                    </p>
                                </div>
                            </section>

                            <!-- Action Description -->
                            <section class="rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-800/40 p-4">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-2">Description / Action</p>
                                <p class="text-xs font-medium text-slate-700 dark:text-slate-300 leading-relaxed font-mono wrap-break-word" v-html="log.action"></p>
                            </section>

                            <!-- Values Comparison -->
                            <section class="space-y-3">
                                <!-- Updates (Action Type 1) -->
                                <div v-if="log.action_type === 1">
                                    <h3 class="text-[9px] font-black text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-2">Changes Made:</h3>
                                    <div class="border border-slate-100 dark:border-slate-800 rounded-xl divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                                        <div
                                            v-for="(diff, idx) in parsedDiffs"
                                            :key="idx"
                                            class="grid grid-cols-12 gap-3 p-3 text-xs bg-white dark:bg-slate-900 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors"
                                        >
                                            <div class="col-span-4 font-bold text-slate-700 dark:text-slate-300 text-capitalize truncate" :title="diff.label">{{ diff.label }}</div>
                                            <div class="col-span-8 flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 line-through decoration-rose-400/50">{{ formatAuditValue(diff.old, diff.rawKey) }}</span>
                                                <i class="mdi mdi-arrow-right text-slate-400"></i>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 font-semibold">{{ formatAuditValue(diff.new, diff.rawKey) }}</span>
                                            </div>
                                        </div>
                                        <div v-if="parsedDiffs.length === 0" class="p-4 text-center text-xs text-slate-400 bg-white dark:bg-slate-900">
                                            No field value updates recorded
                                        </div>
                                    </div>
                                </div>

                                <!-- Inserts (Action Type 0) -->
                                <div v-if="log.action_type === 0">
                                    <h3 class="text-[9px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-2">Inserted Values:</h3>
                                    <div class="border border-slate-100 dark:border-slate-800 rounded-xl divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                                        <div
                                            v-for="(diff, idx) in parsedDiffs"
                                            :key="idx"
                                            class="grid grid-cols-12 gap-3 p-3 text-xs bg-white dark:bg-slate-900 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors"
                                        >
                                            <div class="col-span-4 font-bold text-slate-700 dark:text-slate-300 text-capitalize truncate" :title="diff.label">{{ diff.label }}</div>
                                            <div class="col-span-8 font-semibold text-emerald-600 dark:text-emerald-400">{{ formatAuditValue(diff.new, diff.rawKey) }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Deletes (Action Type 2) -->
                                <div v-if="log.action_type === 2">
                                    <h3 class="text-[9px] font-black text-rose-600 dark:text-rose-400 uppercase tracking-wider mb-2">Deleted Values:</h3>
                                    <div class="border border-slate-100 dark:border-slate-800 rounded-xl divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                                        <div
                                            v-for="(diff, idx) in parsedDiffs"
                                            :key="idx"
                                            class="grid grid-cols-12 gap-3 p-3 text-xs bg-white dark:bg-slate-900 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors"
                                        >
                                            <div class="col-span-4 font-bold text-slate-700 dark:text-slate-300 text-capitalize truncate" :title="diff.label">{{ diff.label }}</div>
                                            <div class="col-span-8 font-semibold text-rose-600 dark:text-rose-400 line-through decoration-rose-400/50">{{ formatAuditValue(diff.old, diff.rawKey) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <!-- Footer -->
                        <div class="shrink-0 flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/80">
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 transition-all cursor-pointer"
                                @click="$emit('print')"
                            >
                                <i class="mdi mdi-printer text-slate-400"></i>
                                Print
                            </button>
                            <button
                                type="button"
                                class="px-4 py-2 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all cursor-pointer"
                                @click="$emit('close')"
                            >
                                Close
                            </button>
                        </div>
                    </aside>
                </transition>
            </div>
        </transition>
    </Teleport>
</template>

<script setup>
import { computed } from 'vue';
import { actionTypeClass, actionTypeLabel, humanizeFieldKey, formatAuditValue, formatAuditDateTime, EXCLUDED_AUDIT_FIELDS } from '../utils/transaction_logs.utils';

const props = defineProps({
    show: { type: Boolean, default: false },
    log: { type: Object, default: null },
    formatDateTime: { type: Function, default: formatAuditDateTime },
});

defineEmits(["close", "print"]);

const badgeClass = actionTypeClass;
const actionLabel = actionTypeLabel;

function normalizeVal(val) {
    if (val === null || val === undefined) return {};
    if (typeof val === 'object' && !Array.isArray(val)) return val;
    if (Array.isArray(val)) {
        return val.length === 1 && typeof val[0] !== 'object'
            ? { value: val[0] }
            : Object.assign({}, val);
    }
    return { value: val };
}

const parsedDiffs = computed(() => {
    if (!props.log) return [];

    let rawList = [];

    if (Array.isArray(props.log.displayvalue) && props.log.displayvalue.length > 0) {
        rawList = props.log.displayvalue;
    } else {
        const oldval = normalizeVal(props.log.oldvalue);
        const newval = normalizeVal(props.log.newvalue);

        const keys = Array.from(new Set([...Object.keys(oldval), ...Object.keys(newval)]));
        rawList = keys.map((key) => ({
            key,
            old: oldval[key],
            new: newval[key],
        }));
    }

    return rawList
        .filter((item) => !EXCLUDED_AUDIT_FIELDS.has(item.key) && (item.old !== undefined || item.new !== undefined))
        .map((item) => ({
            rawKey: item.key,
            label: humanizeFieldKey(item.key),
            old: item.old,
            new: item.new,
        }));
});
</script>
