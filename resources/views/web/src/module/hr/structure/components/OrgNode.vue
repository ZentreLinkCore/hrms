<template>
    <div class="flex flex-col items-center" :class="{ 'opacity-40 pointer-events-none': draggedId === node.id }">

        <!-- Node Card -->
        <div
            class="group relative flex flex-col items-center gap-2 p-3.5 w-44 rounded-2xl cursor-grab select-none transition-all duration-200 bg-white dark:bg-slate-800 border-2 shadow-sm hover:shadow-lg hover:-translate-y-1"
            :class="[
                isDragOver
                    ? 'border-indigo-400 dark:border-indigo-500 ring-2 ring-indigo-300/50 scale-105 shadow-indigo-200/60 dark:shadow-indigo-900/60'
                    : 'border-slate-200/80 dark:border-slate-700/80',
                topAccent
            ]"
            draggable="true"
            @dragstart="emit('dragstart', node, $event)"
            @dragover.prevent="emit('dragover', node, $event)"
            @dragleave="emit('dragleave', $event)"
            @drop.prevent="emit('drop', node, $event)"
            @dragend="emit('dragend', $event)"
            @click="emit('click', node)"
        >
            <!-- Drag handle -->
            <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity text-slate-300 dark:text-slate-600">
                <i class="mdi mdi-drag text-base"></i>
            </div>

            <!-- Avatar -->
            <div
                class="w-13 h-13 rounded-xl flex items-center justify-center font-black text-base text-white shadow-md overflow-hidden shrink-0"
                :class="avatarGradient"
            >
                <img v-if="node.avatar" :src="node.avatar" :alt="node.name" class="w-full h-full object-cover" />
                <span v-else class="text-base font-black tracking-tight">{{ initials }}</span>
            </div>

            <!-- Info -->
            <div class="text-center w-full min-w-0">
                <p class="text-[13px] font-black text-slate-900 dark:text-white truncate tracking-tight">{{ node.name }}</p>
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ node.position }}</p>
                <p
                    v-if="isUnitNode"
                    class="text-[10px] font-semibold truncate mt-1 leading-tight"
                    :class="node.head_name ? 'text-slate-600 dark:text-slate-300' : 'text-slate-400 dark:text-slate-500 italic'"
                >
                    <i class="mdi mdi-account-star text-[10px]" :class="node.head_name ? deptIcon : ''"></i>
                    {{ node.head_name ? node.head_name : 'No head assigned' }}
                </p>
                <span class="inline-block mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-tight" :class="deptBadge">
                    {{ node.department }}
                </span>
            </div>

            <!-- Reports count -->
            <div
                v-if="node.children?.length"
                class="absolute -bottom-2.5 left-1/2 -translate-x-1/2 flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black text-white border-2 border-white dark:border-slate-900 shadow-sm"
                :class="countBadge"
            >
                <i class="mdi mdi-account-multiple text-[10px]"></i>
                {{ node.children.length }}
            </div>
        </div>

        <!-- Expand toggle (below card before connector) -->
        <button
            v-if="node.children?.length"
            @click.stop="isExpanded = !isExpanded"
            class="mt-3 w-5 h-5 rounded-full flex items-center justify-center border-2 border-white dark:border-slate-900 shadow-sm z-10 transition-transform hover:scale-110"
            :class="toggleColor"
            :title="isExpanded ? 'Collapse' : 'Expand'"
        >
            <i class="mdi text-[10px] text-white" :class="isExpanded ? 'mdi-chevron-up' : 'mdi-chevron-down'"></i>
        </button>

        <!-- Vertical connector down to children row -->
        <template v-if="node.children?.length && isExpanded">
            <div class="w-px h-4" :class="connectorLine"></div>

            <!-- Horizontal bar spanning children -->
            <div class="relative flex items-start" :class="node.children.length > 1 ? 'gap-4' : ''">

                <!-- Horizontal spanning line for multi-child -->
                <div
                    v-if="node.children.length > 1"
                    class="absolute top-0 left-1/2 -translate-x-1/2 h-px"
                    :class="connectorLine"
                    :style="{ width: `calc(100% - 88px)` }"
                ></div>

                <!-- Each child branch -->
                <div
                    v-for="child in node.children"
                    :key="child.id"
                    class="flex flex-col items-center"
                >
                    <!-- Stub line from horizontal bar to child -->
                    <div class="w-px h-4" :class="connectorLine"></div>
                    <OrgNode
                        :node="child"
                        :depth="depth + 1"
                        :dragged-id="draggedId"
                        :drag-over-id="dragOverId"
                        @dragstart="(n,e) => emit('dragstart', n, e)"
                        @dragover="(n,e) => emit('dragover', n, e)"
                        @dragleave="emit('dragleave', $event)"
                        @drop="(n,e) => emit('drop', n, e)"
                        @dragend="emit('dragend', $event)"
                        @click="n => emit('click', n)"
                    />
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    node:       { type: Object,  required: true },
    depth:      { type: Number,  default: 0 },
    draggedId:  { type: [Number, String],  default: null },
    dragOverId: { type: [Number, String],  default: null },
});

const emit = defineEmits(['dragstart', 'dragover', 'dragleave', 'drop', 'dragend', 'click']);

const isExpanded = ref(true);

const initials = computed(() => {
    const p = props.node.name.trim().split(' ');
    return (p[0]?.[0] ?? '') + (p[1]?.[0] ?? '');
});

const isDragOver = computed(() => props.dragOverId === props.node.id);

const isUnitNode = computed(() => {
    const id = props.node.id;
    return typeof id === 'string' && id.startsWith('unit_');
});

// Color maps based on departmentColor
const gradients = {
    purple:  'from-violet-500 to-purple-600',
    indigo:  'from-indigo-500 to-blue-600',
    emerald: 'from-emerald-400 to-teal-600',
    orange:  'from-orange-400 to-rose-500',
    cyan:    'from-cyan-400 to-sky-600',
    slate:   'from-slate-400 to-slate-600',
};
const badges = {
    purple:  'bg-violet-100 dark:bg-violet-900/40 text-violet-700 dark:text-violet-300',
    indigo:  'bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300',
    emerald: 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300',
    orange:  'bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300',
    cyan:    'bg-cyan-100 dark:bg-cyan-900/40 text-cyan-700 dark:text-cyan-300',
    slate:   'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300',
};
const counts = {
    purple:  'bg-violet-600',
    indigo:  'bg-indigo-600',
    emerald: 'bg-emerald-600',
    orange:  'bg-orange-500',
    cyan:    'bg-cyan-600',
    slate:   'bg-slate-500',
};
const accents = {
    executive: 'border-t-violet-500',
    'c-level': 'border-t-indigo-500',
    manager:   'border-t-cyan-500',
    staff:     'border-t-slate-400',
};
const connectors = {
    purple:  'bg-violet-300 dark:bg-violet-700',
    indigo:  'bg-indigo-300 dark:bg-indigo-700',
    emerald: 'bg-emerald-300 dark:bg-emerald-700',
    orange:  'bg-orange-300 dark:bg-orange-700',
    cyan:    'bg-cyan-300 dark:bg-cyan-700',
    slate:   'bg-slate-300 dark:bg-slate-600',
};
const toggles = {
    purple:  'bg-violet-600',
    indigo:  'bg-indigo-600',
    emerald: 'bg-emerald-600',
    orange:  'bg-orange-500',
    cyan:    'bg-cyan-600',
    slate:   'bg-slate-500',
};

const c = props.node.departmentColor;
const avatarGradient = computed(() => `bg-gradient-to-br ${gradients[c] ?? gradients.slate}`);
const deptBadge      = computed(() => badges[c]    ?? badges.slate);
const countBadge     = computed(() => counts[c]    ?? counts.slate);
const topAccent      = computed(() => accents[props.node.level] ?? 'border-t-slate-300');
const connectorLine  = computed(() => connectors[c] ?? connectors.slate);
const toggleColor    = computed(() => toggles[c]   ?? toggles.slate);
const deptIcon       = computed(() => {
    const icons = {
        purple: 'text-violet-500', indigo: 'text-indigo-500', emerald: 'text-emerald-500',
        orange: 'text-orange-500', cyan: 'text-cyan-500', slate: 'text-slate-500',
    };
    return icons[c] ?? icons.slate;
});
</script>

<style scoped>
/* Only dimension utility not available in Tailwind */
.w-13 { width: 3.25rem; }
.h-13 { height: 3.25rem; }
</style>
