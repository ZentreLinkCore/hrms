<template>
    <div>
        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            {{ label }}
        </label>

        <p
            v-if="!editable"
            class="text-sm font-medium text-slate-800 dark:text-slate-200 py-2.5 px-3 bg-slate-50 dark:bg-slate-900/60 rounded-lg min-h-[42px] flex items-center"
        >
            <slot name="display">
                {{ displayValue || "N/A" }}
            </slot>
        </p>

        <div v-else>
            <slot />
        </div>

        <span v-if="error" class="text-xs text-rose-500 mt-1 block">{{ error }}</span>
    </div>
</template>

<script setup>
defineProps({
    label: { type: String, required: true },
    editable: { type: Boolean, default: false },
    displayValue: { type: [String, Number], default: "" },
    error: { type: String, default: "" },
});
</script>
