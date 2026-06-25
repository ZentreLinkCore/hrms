<template>
    <!-- Flat card grid used when filtering/searching -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
        <div
            v-for="node in nodes"
            :key="node.id"
            class="group flex items-center gap-3 p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 hover:shadow-md hover:border-slate-300 dark:hover:border-slate-600 hover:-translate-y-0.5 cursor-pointer transition-all duration-200"
            :class="leftBorder(node.departmentColor)"
            @click="emit('click', node)"
        >
            <!-- Avatar -->
            <div
                class="w-11 h-11 rounded-xl flex items-center justify-center font-black text-sm text-white shrink-0 shadow-sm overflow-hidden"
                :class="avatarGradient(node.departmentColor)"
            >
                <img v-if="node.avatar" :src="node.avatar" :alt="node.name" class="w-full h-full object-cover" />
                <span v-else>{{ initials(node.name) }}</span>
            </div>

            <!-- Info -->
            <div class="flex-1 min-w-0">
                <p class="text-sm font-black text-slate-900 dark:text-white truncate tracking-tight">{{ node.name }}</p>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ node.position }}</p>
                <p
                    v-if="isUnitNode(node)"
                    class="text-[11px] truncate mt-0.5"
                    :class="node.head_name ? 'font-semibold text-slate-600 dark:text-slate-300' : 'font-medium text-slate-400 dark:text-slate-500 italic'"
                >
                    <i class="mdi mdi-account-star text-[11px]"></i>
                    {{ node.head_name || 'No head assigned' }}
                </p>
                <div class="flex items-center gap-2 mt-1.5">
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-tight" :class="deptBadge(node.departmentColor)">
                        {{ node.department }}
                    </span>
                    <span v-if="node.children?.length" class="flex items-center gap-1 text-[10px] font-semibold text-slate-400 dark:text-slate-500">
                        <i class="mdi mdi-account-multiple text-xs"></i>
                        {{ node.children.length }}
                    </span>
                </div>
            </div>

            <!-- Arrow -->
            <i class="mdi mdi-chevron-right text-slate-300 dark:text-slate-600 group-hover:text-slate-400 dark:group-hover:text-slate-400 transition-colors shrink-0"></i>
        </div>

        <!-- Empty State -->
        <div v-if="!nodes.length" class="col-span-full flex flex-col items-center justify-center py-16 gap-3">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                <i class="mdi mdi-magnify text-2xl text-slate-400 dark:text-slate-500"></i>
            </div>
            <p class="text-base font-bold text-slate-600 dark:text-slate-400">No employees found</p>
            <p class="text-sm text-slate-400 dark:text-slate-500">Try adjusting your search or filter</p>
        </div>
    </div>
</template>

<script setup>
defineProps({ nodes: { type: Array, default: () => [] } });
const emit = defineEmits(['click']);

function initials(name) {
    const p = name.trim().split(' ');
    return (p[0]?.[0] ?? '') + (p[1]?.[0] ?? '');
}

function isUnitNode(node) {
    const id = node.id;
    return typeof id === 'string' && id.startsWith('unit_');
}

const gradients = {
    purple:  'bg-gradient-to-br from-violet-500 to-purple-600',
    indigo:  'bg-gradient-to-br from-indigo-500 to-blue-600',
    emerald: 'bg-gradient-to-br from-emerald-400 to-teal-600',
    orange:  'bg-gradient-to-br from-orange-400 to-rose-500',
    cyan:    'bg-gradient-to-br from-cyan-400 to-sky-600',
    slate:   'bg-gradient-to-br from-slate-400 to-slate-600',
};
const badges = {
    purple:  'bg-violet-100 dark:bg-violet-900/40 text-violet-700 dark:text-violet-300',
    indigo:  'bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300',
    emerald: 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300',
    orange:  'bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300',
    cyan:    'bg-cyan-100 dark:bg-cyan-900/40 text-cyan-700 dark:text-cyan-300',
    slate:   'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300',
};
const borders = {
    purple:  'border-l-4 border-l-violet-500',
    indigo:  'border-l-4 border-l-indigo-500',
    emerald: 'border-l-4 border-l-emerald-500',
    orange:  'border-l-4 border-l-orange-500',
    cyan:    'border-l-4 border-l-cyan-500',
    slate:   'border-l-4 border-l-slate-400',
};

const avatarGradient = (c) => gradients[c] ?? gradients.slate;
const deptBadge      = (c) => badges[c]   ?? badges.slate;
const leftBorder     = (c) => borders[c]  ?? borders.slate;
</script>
