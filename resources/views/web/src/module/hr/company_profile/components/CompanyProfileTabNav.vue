<template>
    <nav
        class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 p-1.5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm"
        aria-label="Company profile navigation tabs"
    >
        <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            :class="[
                'w-full flex items-center justify-center gap-1.5 sm:gap-2 px-2.5 sm:px-3 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer select-none truncate',
                activeTab === tab.id
                    ? 'bg-emerald-600 text-white shadow-sm shadow-emerald-600/25'
                    : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-slate-700/60'
            ]"
            @click="$emit('change', tab.id)"
        >
            <i :class="['mdi', tab.icon, 'text-base shrink-0', activeTab === tab.id ? 'text-white' : 'text-slate-400 dark:text-slate-500']"></i>
            <span class="truncate">{{ tab.label }}</span>

            <!-- Optional Attachment Count Badge for Handbook Tab -->
            <span
                v-if="tab.id === 'emp_handbook' && handbookCount"
                :class="[
                    'ml-1 px-1.5 py-0.5 rounded-md text-[10px] font-black shrink-0',
                    activeTab === tab.id
                        ? 'bg-emerald-700 text-emerald-100'
                        : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
                ]"
            >
                {{ handbookCount }}
            </span>
        </button>
    </nav>
</template>

<script setup lang="ts">
defineProps<{
    activeTab: string;
    handbookCount?: number;
}>();

defineEmits<{
    (e: "change", tabId: any): void;
}>();

const tabs = [
    { id: "contact_gov", label: "Employer & Compliance", icon: "mdi-shield-check-outline" },
    { id: "address", label: "Registered Location", icon: "mdi-map-marker-radius-outline" },
    { id: "mission_vision", label: "Mission & Vision", icon: "mdi-bullseye-arrow" },
    { id: "emp_handbook", label: "Employee Handbook", icon: "mdi-book-open-page-variant-outline" },
];
</script>
