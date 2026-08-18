<template>
    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
            {{ label }}
        </label>

        <!-- View Mode: Clean uniform height container matching edit inputs -->
        <div
            v-if="!editable"
            class="w-full h-9.5 px-3 bg-slate-50/80 dark:bg-slate-900/50 border border-slate-200/70 dark:border-slate-700/70 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 flex items-center overflow-hidden"
        >
            <slot name="display">
                <span v-if="displayValue" class="truncate">{{ displayValue }}</span>
                <span v-else class="text-slate-400 dark:text-slate-500 italic text-[11px]">Not provided</span>
            </slot>
        </div>

        <!-- Edit Mode: Slot for input/select components -->
        <div v-else>
            <slot />
        </div>

        <span v-if="error" class="text-[11px] font-semibold text-rose-500 mt-1 flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline text-xs"></i>
            <span>{{ error }}</span>
        </span>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    label: string;
    editable?: boolean;
    displayValue?: string | number;
    error?: string;
}>();
</script>
