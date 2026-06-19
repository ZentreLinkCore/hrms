<template>
    <div v-bind="$attrs">
        <p v-if="label" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">{{ label }}</p>
        <slot name="value">
            <p :class="['text-sm font-semibold text-slate-800 dark:text-slate-200', mono ? 'font-mono text-xs' : '']">
                {{ value || "—" }}
            </p>
        </slot>
    </div>
</template>

<script setup>
defineProps({
    label: { type: String, default: "" },
    value: { type: String, default: "" },
    mono: { type: Boolean, default: false },
});
</script>
