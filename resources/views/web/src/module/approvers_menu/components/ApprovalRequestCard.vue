<template>
    <div
        class="group px-4 py-4 border-b border-slate-100 dark:border-slate-700/40 last:border-b-0 hover:bg-slate-50/60 dark:hover:bg-slate-700/20 transition-colors"
        :class="{ 'bg-teal-50/30 dark:bg-teal-900/10': item.selected }"
    >
        <div class="flex items-start gap-3">
            <!-- Checkbox / Lock -->
            <div class="pt-1 shrink-0 w-5">
                <template v-if="item.pay_period_status === 1">
                    <i class="mdi mdi-lock text-slate-400 text-base" title="Locked period"></i>
                </template>
                <template v-else-if="item.pending === 1">
                    <input
                        v-model="item.selected"
                        type="checkbox"
                        class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500/30"
                        @change="$emit('selection-change')"
                    />
                </template>
                <template v-else>
                    <input type="checkbox" disabled class="w-4 h-4 rounded opacity-40" />
                </template>
            </div>

            <!-- Avatar + main content -->
            <div class="flex-1 min-w-0">
                <div class="flex flex-col md:flex-row md:items-start gap-3 md:gap-4">
                    <!-- Employee -->
                    <div class="flex items-center gap-3 md:w-48 shrink-0">
                        <img
                            :src="avatarSrc(item.pic)"
                            :alt="item.name"
                            class="w-9 h-9 shrink-0 rounded-full object-cover ring-2 ring-white dark:ring-slate-700 shadow-sm"
                        />
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{{ item.name }}</p>
                            <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500">{{ item.docnumber }}</p>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="flex-1 min-w-0 space-y-1.5">
                        <ul class="text-xs text-slate-600 dark:text-slate-300 space-y-0.5 list-none m-0 p-0" v-html="item.content"></ul>
                        <p v-if="item.filed_by_name || item.filed_by" class="text-xs text-slate-500 dark:text-slate-400">
                            <span class="font-semibold text-slate-600 dark:text-slate-300">Filed by</span>
                            <span class="mx-1">—</span>
                            {{ item.filed_by_name || item.filed_by }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            <span class="font-semibold text-slate-600 dark:text-slate-300">Reason</span>
                            <span class="mx-1">—</span>
                            {{ item.remarks }}
                        </p>
                    </div>

                    <!-- Type + date -->
                    <div class="flex md:flex-col items-center md:items-end gap-2 md:gap-1 shrink-0">
                        <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide"
                            :class="[meta.bg, meta.color]"
                        >
                            <i class="mdi text-sm leading-none" :class="meta.icon"></i>
                            {{ item.type }}
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">{{ formatDate(item.date) }}</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 mt-3 pt-3 border-t border-slate-100/80 dark:border-slate-700/40">
                    <template v-if="item.pay_period_status === 1">
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400">
                            <i class="mdi mdi-lock-outline text-sm leading-none"></i>
                            Locked
                        </span>
                    </template>
                    <template v-else-if="item.pending === 1">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800/50 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-all"
                            @click="$emit('approve', item)"
                        >
                            <i class="mdi mdi-check text-sm leading-none"></i>
                            Approve
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800/50 text-rose-700 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-all"
                            @click="$emit('disapprove', item)"
                        >
                            <i class="mdi mdi-close text-sm leading-none"></i>
                            Disapprove
                        </button>
                    </template>
                    <template v-else>
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400">
                            {{ item.message }}
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { formatDate, typeMeta, avatarSrc } from '../composables/useApprovers';

const props = defineProps({
    item: { type: Object, required: true },
});

defineEmits(['approve', 'disapprove', 'selection-change']);

const meta = computed(() => typeMeta(props.item.type));
</script>
