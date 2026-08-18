<template>
    <Modal :show="isOpen && !!employee" dialog-class="max-w-lg !p-0" @update:show="emit('close')">
        <div v-if="employee" class="relative flex flex-col overflow-hidden" :class="levelAccent">
            <!-- Header Bar -->
            <div class="relative shrink-0 px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                        <i class="mdi mdi-badge-account-horizontal-outline text-base"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                        {{ isUnitNode ? 'Organizational Unit Details' : 'Employee Hierarchy Profile' }}
                    </h3>
                </div>

                <button
                    type="button"
                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-700 dark:hover:text-white transition-colors cursor-pointer"
                    aria-label="Close"
                    @click="emit('close')"
                >
                    <i class="mdi mdi-close text-base"></i>
                </button>
            </div>

            <!-- Employee Identity Hero -->
            <div class="px-5 py-4 bg-slate-50/70 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 flex items-center gap-4">
                <!-- Avatar -->
                <div
                    class="w-14 h-14 rounded-xl flex items-center justify-center font-black text-base text-white shadow-xs overflow-hidden shrink-0 ring-2 ring-white dark:ring-slate-700"
                    :class="avatarGradient"
                >
                    <img
                        v-if="employee.avatar"
                        :src="employee.avatar.startsWith('http') || employee.avatar.startsWith('/') ? employee.avatar : `/assets/images/profile/${employee.avatar}`"
                        :alt="employee.name"
                        class="w-full h-full object-cover"
                    />
                    <span v-else>{{ initials }}</span>
                </div>

                <!-- Details -->
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <span
                            v-if="employee.empid"
                            class="font-mono text-[10px] font-bold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 px-1.5 py-0.5 rounded border border-slate-200 dark:border-slate-700"
                        >
                            {{ employee.empid }}
                        </span>
                        <h2 class="text-sm font-black text-slate-900 dark:text-white truncate">
                            {{ employee.name }}
                        </h2>
                    </div>

                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                        <template v-if="isUnitNode && employee.head_name">
                            Unit Head: <span class="text-slate-700 dark:text-slate-300 font-bold">{{ employee.head_name }}</span>
                        </template>
                        <template v-else>
                            {{ employee.position || 'Employee' }}
                        </template>
                    </p>

                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <!-- Level Badge -->
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="levelDot"></span>
                            {{ levelLabel }}
                        </span>

                        <!-- Unit / Department Badge with change dropdown -->
                        <select
                            v-if="isEditingDept"
                            ref="deptSelect"
                            v-model="selectedUnitId"
                            class="text-[11px] font-bold bg-white dark:bg-slate-800 border border-emerald-500 rounded-lg px-2 py-0.5 outline-none focus:ring-2 focus:ring-emerald-500/20 text-slate-700 dark:text-slate-200 shadow-sm"
                            @change="handleDeptChange"
                            @blur="isEditingDept = false"
                        >
                            <option v-for="unit in units" :key="unit.unit_id" :value="unit.unit_id">
                                {{ unit.name }}
                            </option>
                        </select>
                        <div
                            v-else
                            class="inline-flex items-center gap-1 cursor-pointer group/dept"
                            title="Click to reassign department"
                            @click="startEditingDept"
                        >
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold" :class="deptPill">
                                {{ employee.department }}
                            </span>
                            <i v-if="!isUnitNode" class="mdi mdi-pencil-outline text-slate-400 group-hover/dept:text-emerald-600 dark:group-hover/dept:text-emerald-400 text-xs transition-colors"></i>
                        </div>

                        <!-- Direct Reports Count -->
                        <span
                            v-if="employee.children?.length"
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 text-slate-600 dark:text-slate-300"
                        >
                            <i class="mdi mdi-account-multiple text-xs text-emerald-500"></i>
                            {{ employee.children.length }} direct report{{ employee.children.length !== 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Scrollable Body -->
            <div class="flex-1 max-h-[55vh] overflow-y-auto p-5 space-y-4">
                <!-- Quick Meta Information Grid -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/60">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-2xs text-slate-600 dark:text-slate-300">
                            <i class="mdi text-base" :class="isUnitNode ? 'mdi-domain' : 'mdi-card-account-details-outline'"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                                {{ idLabel }}
                            </p>
                            <p class="text-xs font-bold text-slate-800 dark:text-slate-200 font-mono truncate">
                                {{ displayId }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/60">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-2xs text-slate-600 dark:text-slate-300">
                            <i class="mdi text-base" :class="isUnitNode ? 'mdi-account-star text-amber-500' : 'mdi-sitemap text-emerald-500'"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                                {{ isUnitNode ? 'Unit Head' : 'Hierarchy Level' }}
                            </p>
                            <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
                                {{ isUnitNode ? (employee.head_name || 'Not assigned') : levelLabel }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Direct Reports Section -->
                <div v-if="employee.children?.length">
                    <div class="flex items-center justify-between mb-2.5">
                        <h4 class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="mdi mdi-account-group-outline text-emerald-600 text-sm"></i>
                            <span>Direct Subordinates</span>
                        </h4>
                        <span class="text-[11px] font-bold text-slate-400">
                            {{ employee.children.length }} members
                        </span>
                    </div>

                    <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                        <div
                            v-for="child in employee.children"
                            :key="child.id"
                            class="flex items-center justify-between p-2.5 bg-white dark:bg-slate-800/90 rounded-xl border border-slate-200/70 dark:border-slate-700/70 hover:border-emerald-500/50 dark:hover:border-emerald-500/50 hover:shadow-xs transition-all cursor-pointer group"
                            @click="emit('open-child', child)"
                        >
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold text-white shrink-0 overflow-hidden bg-slate-600">
                                    <img
                                        v-if="child.avatar"
                                        :src="child.avatar.startsWith('http') || child.avatar.startsWith('/') ? child.avatar : `/assets/images/profile/${child.avatar}`"
                                        :alt="child.name"
                                        class="w-full h-full object-cover"
                                    />
                                    <span v-else>{{ childInitials(child.name) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                                        {{ child.name }}
                                    </p>
                                    <p class="text-[10px] font-medium text-slate-500 dark:text-slate-400 truncate">
                                        {{ child.position || 'Employee' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <span
                                    v-if="child.children?.length"
                                    class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400"
                                >
                                    {{ child.children.length }} reports
                                </span>
                                <i class="mdi mdi-chevron-right text-slate-400 group-hover:text-emerald-500 transition-colors"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty Subordinates State -->
                <div v-else class="flex items-center gap-3 p-3.5 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/30 text-xs text-slate-500">
                    <i class="mdi mdi-information-outline text-slate-400 text-lg"></i>
                    <span>No direct subordinates reporting to this node in the hierarchy.</span>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="shrink-0 flex items-center justify-end gap-2 px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40">
                <button
                    v-if="!isUnitNode && employee.empid"
                    type="button"
                    class="h-9 inline-flex items-center justify-center gap-1.5 px-4 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white shadow-2xs transition-all cursor-pointer"
                    @click="goToProfile"
                >
                    <i class="mdi mdi-account-circle-outline text-sm"></i>
                    <span>View Masterlist Profile</span>
                </button>
                <button
                    type="button"
                    class="h-9 px-4 text-xs font-bold rounded-xl bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-600 transition-all cursor-pointer"
                    @click="emit('close')"
                >
                    Close
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { ref, computed, nextTick } from "vue";
import { useRouter } from "vue-router";
import Modal from "@/src/components/Modal.vue";
import type { OrgNodeItem, StructureUnitOption } from "../types/types.structure";

const props = defineProps<{
    isOpen: boolean;
    employee: OrgNodeItem | null;
    units: StructureUnitOption[];
}>();

const emit = defineEmits<{
    (e: "close"): void;
    (e: "change-department", employeeId: number | string, unitId: number): void;
    (e: "open-child", child: OrgNodeItem): void;
}>();

const router = useRouter();

const isEditingDept = ref(false);
const selectedUnitId = ref<number | null>(null);
const deptSelect = ref<HTMLSelectElement | null>(null);

async function startEditingDept() {
    if (isUnitNode.value) return;
    selectedUnitId.value = props.employee?.unit_id || null;
    isEditingDept.value = true;
    await nextTick();
    deptSelect.value?.focus();
}

function handleDeptChange() {
    if (selectedUnitId.value && selectedUnitId.value !== props.employee?.unit_id && props.employee) {
        emit("change-department", props.employee.id, selectedUnitId.value);
    }
    isEditingDept.value = false;
}

function goToProfile() {
    if (props.employee?.empid) {
        emit("close");
        router.push({
            path: "/hr/employees/details",
            query: { empid: props.employee.empid },
        });
    }
}

const initials = computed(() => {
    if (!props.employee) return "";
    const p = (props.employee.name || "").trim().split(" ");
    return ((p[0]?.[0] ?? "") + (p[1]?.[0] ?? "")).toUpperCase();
});

const isUnitNode = computed(() => {
    const id = props.employee?.id;
    return typeof id === "string" && id.startsWith("unit_");
});

const idLabel = computed(() => (isUnitNode.value ? "Unit Identifier" : "Employee ID"));

const displayId = computed(() => {
    if (!props.employee) return "";
    if (isUnitNode.value) {
        const unitId = props.employee.unit_id;
        return unitId != null ? `#UNIT-${String(unitId).padStart(4, "0")}` : "—";
    }
    if (props.employee.empid) return props.employee.empid;
    const id = props.employee.id;
    if (typeof id === "number") return `#${String(id).padStart(4, "0")}`;
    return "—";
});

const levelLabel = computed(() => {
    const lvl = props.employee?.level;
    if (lvl === "executive") return "Executive";
    if (lvl === "c-level") return "C-Level / VP";
    if (lvl === "manager") return "Manager / Lead";
    return "Staff Member";
});

function childInitials(name: string) {
    const p = (name || "").trim().split(" ");
    return ((p[0]?.[0] ?? "") + (p[1]?.[0] ?? "")).toUpperCase();
}

const levelAccents: Record<string, string> = {
    executive: "border-t-4 border-t-emerald-500",
    "c-level": "border-t-4 border-t-teal-500",
    manager: "border-t-4 border-t-indigo-500",
    staff: "border-t-4 border-t-slate-400",
};

const levelDots: Record<string, string> = {
    executive: "bg-emerald-500",
    "c-level": "bg-teal-500",
    manager: "bg-indigo-500",
    staff: "bg-slate-400",
};

const gradients: Record<string, string> = {
    emerald: "bg-emerald-600",
    teal: "bg-teal-600",
    indigo: "bg-indigo-600",
    blue: "bg-blue-600",
    cyan: "bg-cyan-600",
    purple: "bg-purple-600",
    orange: "bg-amber-600",
    slate: "bg-slate-600",
};

const badges: Record<string, string> = {
    emerald: "bg-emerald-100 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-300",
    teal: "bg-teal-100 dark:bg-teal-950/50 text-teal-800 dark:text-teal-300",
    indigo: "bg-indigo-100 dark:bg-indigo-950/50 text-indigo-800 dark:text-indigo-300",
    blue: "bg-blue-100 dark:bg-blue-950/50 text-blue-800 dark:text-blue-300",
    cyan: "bg-cyan-100 dark:bg-cyan-950/50 text-cyan-800 dark:text-cyan-300",
    purple: "bg-purple-100 dark:bg-purple-950/50 text-purple-800 dark:text-purple-300",
    orange: "bg-amber-100 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300",
    slate: "bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300",
};

const colorKey = computed(() => props.employee?.departmentColor || "emerald");
const levelAccent = computed(() => levelAccents[props.employee?.level || "staff"] ?? levelAccents.staff);
const levelDot = computed(() => levelDots[props.employee?.level || "staff"] ?? levelDots.staff);
const avatarGradient = computed(() => gradients[colorKey.value] ?? gradients.emerald);
const deptPill = computed(() => badges[colorKey.value] ?? badges.emerald);
</script>
