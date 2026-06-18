<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="isOpen && employee"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-900/50 dark:bg-slate-950/75 backdrop-blur-sm"
                @click.self="emit('close')"
            >
                <Transition
                    enter-active-class="transition duration-250 ease-out"
                    enter-from-class="opacity-0 scale-[0.97] translate-y-3"
                    enter-to-class="opacity-100 scale-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100 scale-100"
                    leave-to-class="opacity-0 scale-[0.97] translate-y-3"
                    appear
                >
                    <div
                        class="relative w-full max-w-lg max-h-[90vh] flex flex-col bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xl shadow-slate-900/10 dark:shadow-black/40 overflow-hidden"
                        :class="levelAccent"
                    >
                        <!-- Department tint -->
                        <div class="absolute inset-x-0 top-0 h-32 pointer-events-none bg-gradient-to-b to-transparent opacity-[0.06] dark:opacity-[0.10]" :class="deptTintGradient"></div>

                        <!-- Header -->
                        <div class="relative shrink-0 px-5 py-5 border-b border-slate-100 dark:border-slate-700/60">
                            <button
                                @click="emit('close')"
                                class="absolute top-4 right-4 z-10 w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-600 hover:text-slate-700 dark:hover:text-white transition-colors"
                                aria-label="Close"
                            >
                                <i class="mdi mdi-close text-base"></i>
                            </button>

                            <div class="flex items-center gap-5 pr-9">
                                <!-- Avatar -->
                                <div
                                    class="w-16 h-16 rounded-xl flex items-center justify-center font-black text-lg text-white shadow-md overflow-hidden shrink-0"
                                    :class="avatarGradient"
                                >
                                    <img v-if="employee.avatar" :src="employee.avatar" :alt="employee.name" class="w-full h-full object-cover" />
                                    <span v-else class="tracking-tight">{{ initials }}</span>
                                </div>

                                <!-- Identity + meta -->
                                <div class="min-w-0 flex-1 flex flex-col justify-center gap-2.5">
                                    <div class="min-w-0">
                                        <h2 class="text-lg font-black text-slate-900 dark:text-white tracking-tight leading-tight">{{ employee.name }}</h2>
                                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1 leading-tight">
                                            <template v-if="isUnitNode && employee.head_name">
                                                Head: <span class="text-slate-700 dark:text-slate-300">{{ employee.head_name }}</span>
                                            </template>
                                            <template v-else>{{ employee.position }}</template>
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300">
                                            <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="levelDot"></span>
                                            {{ levelLabel }}
                                        </span>
                                        <!-- Inline select dropdown when editing department -->
                                        <select
                                            v-if="isEditingDept"
                                            ref="deptSelect"
                                            v-model="selectedUnitId"
                                            @change="handleDeptChange"
                                            @blur="isEditingDept = false"
                                            class="text-[11px] font-black bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-2 py-0.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-700 dark:text-slate-200 shadow-sm"
                                        >
                                            <option v-for="unit in units" :key="unit.unit_id" :value="unit.unit_id">
                                                {{ unit.name }}
                                            </option>
                                        </select>

                                        <!-- Badge with pencil trigger -->
                                        <div
                                            v-else
                                            class="inline-flex items-center gap-1 cursor-pointer select-none group/dept"
                                            @click="startEditingDept"
                                            title="Change Department"
                                        >
                                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-black" :class="deptPill">
                                                {{ employee.department }}
                                            </span>
                                            <i
                                                v-if="!isUnitNode"
                                                class="mdi mdi-pencil-outline text-slate-400 group-hover/dept:text-slate-600 dark:group-hover/dept:text-slate-200 text-xs transition-colors"
                                            ></i>
                                        </div>
                                        <span
                                            v-if="employee.children?.length"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300"
                                        >
                                            <i class="mdi mdi-account-multiple text-xs" :class="deptIcon"></i>
                                            {{ employee.children.length }} report{{ employee.children.length !== 1 ? 's' : '' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Scrollable body -->
                        <div class="flex-1 min-h-0 overflow-y-auto custom-scrollbar">
                            <!-- Quick stats -->
                            <div class="grid grid-cols-2 gap-2.5 p-5 pb-4">
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700/50">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 shadow-sm">
                                        <i class="mdi text-base text-slate-500 dark:text-slate-400" :class="isUnitNode ? 'mdi-domain' : 'mdi-badge-account-outline'"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">{{ idLabel }}</p>
                                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-mono truncate">{{ displayId }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700/50">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 shadow-sm overflow-hidden">
                                        <img
                                            v-if="isUnitNode && employee.head_avatar"
                                            :src="employee.head_avatar"
                                            :alt="employee.head_name"
                                            class="w-full h-full object-cover"
                                        />
                                        <i v-else class="mdi text-base" :class="[isUnitNode ? 'mdi-account-star' : 'mdi-stairs', isUnitNode ? deptIcon : 'text-slate-500 dark:text-slate-400']"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">{{ isUnitNode ? 'Unit Head' : 'Hierarchy' }}</p>
                                        <p
                                            class="text-sm font-bold truncate"
                                            :class="isUnitNode && !employee.head_name ? 'text-slate-400 dark:text-slate-500 italic' : 'text-slate-800 dark:text-slate-200'"
                                        >
                                            {{ isUnitNode ? (employee.head_name || 'Not assigned') : levelLabel }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Direct reports -->
                            <template v-if="employee.children?.length">
                                <div class="px-5 pb-5">
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="w-6 h-6 rounded-md flex items-center justify-center" :class="deptIconBg">
                                            <i class="mdi mdi-sitemap text-xs text-white"></i>
                                        </div>
                                        <h3 class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider">Direct Reports</h3>
                                        <span class="ml-auto text-[11px] font-bold text-slate-400 dark:text-slate-500">{{ employee.children.length }} people</span>
                                    </div>

                                    <ul class="space-y-2 max-h-52 overflow-y-auto pr-0.5 custom-scrollbar">
                                        <li
                                            v-for="child in employee.children"
                                            :key="child.id"
                                            class="group flex items-center gap-3 p-3 bg-white dark:bg-slate-800/80 rounded-xl border border-slate-200/70 dark:border-slate-700/70 hover:border-slate-300 dark:hover:border-slate-600 hover:shadow-sm transition-all duration-200"
                                            :class="childLeftBorder(child.departmentColor)"
                                        >
                                            <div
                                                class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-black text-white shrink-0 shadow-sm overflow-hidden"
                                                :class="childAvatar(child.departmentColor)"
                                            >
                                                <img v-if="child.avatar" :src="child.avatar" :alt="child.name" class="w-full h-full object-cover" />
                                                <span v-else>{{ childInitials(child.name) }}</span>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[13px] font-black text-slate-800 dark:text-slate-200 truncate tracking-tight">{{ child.name }}</p>
                                                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 truncate">{{ child.position }}</p>
                                            </div>
                                            <span
                                                v-if="child.children?.length"
                                                class="flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-black text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/60 shrink-0"
                                            >
                                                <i class="mdi mdi-account-multiple text-[10px]"></i>
                                                {{ child.children.length }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </template>

                            <!-- Empty team state for leaf nodes -->
                            <div v-else class="px-5 pb-5">
                                <div class="flex items-center gap-3 p-4 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500">
                                        <i class="mdi mdi-account-outline text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-600 dark:text-slate-400">No direct reports</p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">This position has no team members in the org chart</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer actions -->
                        <div class="shrink-0 flex items-center gap-2.5 px-5 py-4 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30">
                            <button
                                v-if="!isUnitNode"
                                @click="goToProfile"
                                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-bold text-white shadow-sm transition-all hover:opacity-90 active:scale-[0.98]"
                                :class="btnColor"
                            >
                                <i class="mdi mdi-account-circle-outline text-sm"></i>
                                View Full Profile
                            </button>
                            <button
                                @click="emit('close')"
                                class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-600 transition-all active:scale-[0.98]"
                                :class="{ 'flex-1': isUnitNode }"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { ref, computed, nextTick } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
    isOpen:   { type: Boolean, default: false },
    employee: { type: Object,  default: null  },
    units:    { type: Array,   default: () => [] },
});
const emit = defineEmits(['close', 'change-department']);

const router = useRouter();

const isEditingDept = ref(false);
const selectedUnitId = ref(null);
const deptSelect = ref(null);

async function startEditingDept() {
    if (isUnitNode.value) return;
    selectedUnitId.value = props.employee?.unit_id || null;
    isEditingDept.value = true;
    await nextTick();
    deptSelect.value?.focus();
}

function handleDeptChange() {
    if (selectedUnitId.value && selectedUnitId.value !== props.employee?.unit_id) {
        emit('change-department', props.employee.id, selectedUnitId.value);
    }
    isEditingDept.value = false;
}

function goToProfile() {
    if (props.employee?.empid) {
        emit('close');
        router.push({
            path: '/hr/employees/details',
            query: { empid: props.employee.empid }
        });
    }
}

const initials = computed(() => {
    if (!props.employee) return '';
    const p = props.employee.name.trim().split(' ');
    return (p[0]?.[0] ?? '') + (p[1]?.[0] ?? '');
});

const isUnitNode = computed(() => {
    const id = props.employee?.id;
    return typeof id === 'string' && id.startsWith('unit_');
});

const idLabel = computed(() => (isUnitNode.value ? 'Unit ID' : 'Employee ID'));

const displayId = computed(() => {
    if (!props.employee) return '';
    if (isUnitNode.value) {
        const unitId = props.employee.unit_id;
        return unitId != null ? `#UNIT-${String(unitId).padStart(4, '0')}` : '—';
    }
    if (props.employee.empid) return props.employee.empid;
    const id = props.employee.id;
    if (typeof id === 'number') return `#${String(id).padStart(4, '0')}`;
    return '—';
});

const levelLabel = computed(() => ({
    executive: 'Executive',
    'c-level': 'C-Level / VP',
    manager:   'Manager',
    staff:     'Staff',
}[props.employee?.level] ?? props.employee?.level ?? 'Staff'));

function childInitials(name) {
    const p = name.trim().split(' ');
    return (p[0]?.[0] ?? '') + (p[1]?.[0] ?? '');
}

// Level accents — matches OrgNode top border
const levelAccents = {
    executive: 'border-t-[3px] border-t-violet-500',
    'c-level': 'border-t-[3px] border-t-indigo-500',
    manager:   'border-t-[3px] border-t-cyan-500',
    staff:     'border-t-[3px] border-t-slate-400',
};
const levelDots = {
    executive: 'bg-violet-500',
    'c-level': 'bg-indigo-500',
    manager:   'bg-cyan-500',
    staff:     'bg-slate-400',
};

const gradients = {
    purple:  'bg-gradient-to-br from-violet-500 to-purple-600',
    indigo:  'bg-gradient-to-br from-indigo-500 to-blue-600',
    emerald: 'bg-gradient-to-br from-emerald-400 to-teal-600',
    orange:  'bg-gradient-to-br from-orange-400 to-rose-500',
    cyan:    'bg-gradient-to-br from-cyan-400 to-sky-600',
    slate:   'bg-gradient-to-br from-slate-400 to-slate-600',
};
const deptTintGradients = {
    purple:  'from-violet-500',
    indigo:  'from-indigo-500',
    emerald: 'from-emerald-500',
    orange:  'from-orange-500',
    cyan:    'from-cyan-500',
    slate:   'from-slate-500',
};
const deptPills = {
    purple:  'bg-violet-100 dark:bg-violet-900/40 text-violet-700 dark:text-violet-300',
    indigo:  'bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300',
    emerald: 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300',
    orange:  'bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300',
    cyan:    'bg-cyan-100 dark:bg-cyan-900/40 text-cyan-700 dark:text-cyan-300',
    slate:   'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300',
};
const deptIcons = {
    purple:  'text-violet-500',
    indigo:  'text-indigo-500',
    emerald: 'text-emerald-500',
    orange:  'text-orange-500',
    cyan:    'text-cyan-500',
    slate:   'text-slate-500',
};
const deptIconBgs = {
    purple:  'bg-violet-500',
    indigo:  'bg-indigo-500',
    emerald: 'bg-emerald-500',
    orange:  'bg-orange-500',
    cyan:    'bg-cyan-500',
    slate:   'bg-slate-500',
};
const btnColors = {
    purple:  'bg-gradient-to-r from-violet-600 to-purple-600 shadow-violet-500/20',
    indigo:  'bg-gradient-to-r from-indigo-600 to-blue-600 shadow-indigo-500/20',
    emerald: 'bg-gradient-to-r from-emerald-500 to-teal-600 shadow-emerald-500/20',
    orange:  'bg-gradient-to-r from-orange-500 to-rose-500 shadow-orange-500/20',
    cyan:    'bg-gradient-to-r from-cyan-500 to-sky-600 shadow-cyan-500/20',
    slate:   'bg-gradient-to-r from-slate-500 to-slate-600 shadow-slate-500/20',
};
const childBorders = {
    purple:  'border-l-[3px] border-l-violet-500',
    indigo:  'border-l-[3px] border-l-indigo-500',
    emerald: 'border-l-[3px] border-l-emerald-500',
    orange:  'border-l-[3px] border-l-orange-500',
    cyan:    'border-l-[3px] border-l-cyan-500',
    slate:   'border-l-[3px] border-l-slate-400',
};

const c = computed(() => props.employee?.departmentColor ?? 'slate');

const levelAccent   = computed(() => levelAccents[props.employee?.level] ?? levelAccents.staff);
const levelDot      = computed(() => levelDots[props.employee?.level]   ?? levelDots.staff);
const avatarGradient = computed(() => gradients[c.value]  ?? gradients.slate);
const deptTintGradient = computed(() => deptTintGradients[c.value] ?? deptTintGradients.slate);
const deptPill      = computed(() => deptPills[c.value]    ?? deptPills.slate);
const deptIcon      = computed(() => deptIcons[c.value]    ?? deptIcons.slate);
const deptIconBg    = computed(() => deptIconBgs[c.value]  ?? deptIconBgs.slate);
const btnColor      = computed(() => btnColors[c.value]    ?? btnColors.slate);
const childAvatar   = (col) => gradients[col] ?? gradients.slate;
const childLeftBorder = (col) => childBorders[col] ?? childBorders.slate;
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 5px;
    height: 5px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: rgba(148, 163, 184, 0.35);
    border-radius: 20px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: rgba(71, 85, 105, 0.5);
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: rgba(148, 163, 184, 0.55);
}
</style>
