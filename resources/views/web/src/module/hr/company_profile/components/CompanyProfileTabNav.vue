<template>
    <nav
        class="flex gap-1 overflow-x-auto p-1 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200 dark:border-slate-700"
        aria-label="Company profile sections"
    >
        <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="$emit('change', tab.id)"
            :class="[
                'flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-lg whitespace-nowrap transition-all',
                activeTab === tab.id
                    ? 'bg-white dark:bg-slate-800 text-teal-600 dark:text-teal-400 shadow-sm ring-1 ring-slate-200/60 dark:ring-slate-700'
                    : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-white/60 dark:hover:bg-slate-800/50',
            ]"
        >
            <i :class="['mdi', tab.icon, 'text-base']"></i>
            {{ tab.label }}
        </button>
    </nav>
</template>

<script setup>
defineProps({
    activeTab: { type: String, required: true },
});

defineEmits(["change"]);

const tabs = [
    { id: "contact_gov", label: "Contact & Govt", icon: "mdi-phone-outline" },
    { id: "address", label: "Address", icon: "mdi-map-marker-outline" },
    { id: "mission_vision", label: "Mission & Vision", icon: "mdi-bullseye-arrow" },
    { id: "emp_handbook", label: "Handbook", icon: "mdi-book-open-outline" },
];
</script>
