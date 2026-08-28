<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Card Header -->
    <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/50 border border-blue-200/60 dark:border-blue-800/40 flex items-center justify-center text-blue-600 dark:text-blue-400">
          <i class="mdi mdi-shield-lock-outline text-lg"></i>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
              Unit Roster Lock Control
            </h4>
            <!-- Active Department Filter Pill -->
            <span
              v-if="activeFilteredDepartmentName"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-100 dark:bg-blue-950/80 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
            >
              <span>{{ activeFilteredDepartmentName }}</span>
              <button
                type="button"
                class="hover:text-blue-900 dark:hover:text-white cursor-pointer ml-0.5"
                @click="$emit('clear-department-filter')"
                title="Clear department filter"
              >
                <i class="mdi mdi-close text-xs"></i>
              </button>
            </span>
          </div>
          <p class="text-[11px] font-semibold text-slate-400 dark:text-slate-400">
            Target Period: <span class="font-mono text-slate-700 dark:text-slate-200">{{ activePeriodLabel }}</span>
          </p>
        </div>
      </div>

      <!-- Header Controls: Expand/Collapse All + Bulk Lock Action -->
      <div class="flex items-center gap-2">
        <!-- Expand / Collapse All Toggle -->
        <button
          v-if="parentNodesCount > 0"
          type="button"
          class="flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-700/60 border border-slate-200/80 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer"
          @click="toggleExpandAll"
          :title="isAllExpanded ? 'Collapse all departments' : 'Expand all departments'"
        >
          <i class="mdi text-sm" :class="isAllExpanded ? 'mdi-unfold-less-horizontal' : 'mdi-unfold-more-horizontal'"></i>
          <span>{{ isAllExpanded ? 'Collapse All' : 'Expand All' }}</span>
        </button>

        <!-- Bulk Lock Action -->
        <button
          v-if="unlockableSelectedCount > 0"
          type="button"
          class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-sm shadow-blue-500/20 transition-all cursor-pointer disabled:opacity-50"
          @click="$emit('bulk-lock')"
        >
          <i class="mdi mdi-lock text-sm"></i>
          <span>Lock {{ unlockableSelectedCount }} Unit(s)</span>
        </button>
      </div>
    </div>

    <!-- Table Content Area with Drag-to-Scroll & Hierarchical Expand/Collapse Rows -->
    <div
      ref="tableContainer"
      class="grow overflow-x-auto cursor-grab active:cursor-grabbing select-none scrollbar-thin"
      @mousedown="startDrag"
      @mousemove="onDrag"
      @mouseup="stopDrag"
      @mouseleave="stopDrag"
    >
      <table v-if="visibleUnits.length > 0" class="w-full text-left border-collapse min-w-190">
        <thead>
          <tr class="border-b border-slate-200/80 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40">
            <!-- Select All Checkbox -->
            <th class="p-3.5 text-center w-12">
              <input
                type="checkbox"
                :checked="isAllSelected"
                :indeterminate="isIndeterminate"
                @change="toggleSelectAll"
                class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 cursor-pointer"
                title="Select all open units"
              />
            </th>
            <th class="p-3.5 text-left text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider">
              Unit / Department Hierarchy
            </th>
            <th class="p-3.5 text-center text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-28">
              Headcount
            </th>
            <th class="p-3.5 text-center text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-28">
              Roster Status
            </th>
            <th class="p-3.5 text-left text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-44">
              Lock Source
            </th>
            <th class="p-3.5 text-left text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-52">
              Locked By & Date
            </th>
            <th class="p-3.5 text-center text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-32">
              Action
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800">
          <tr
            v-for="unit in visibleUnits"
            :key="unit.id"
            class="hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors"
            :class="[
              unit.is_locked ? 'bg-blue-50/15 dark:bg-blue-950/10' : '',
              unit.level === 0 ? 'font-semibold' : 'bg-slate-50/20 dark:bg-slate-900/10'
            ]"
          >
            <!-- Checkbox (disabled if already locked or inherited) -->
            <td class="p-3.5 text-center">
              <input
                v-if="!unit.is_locked && !unit.inherited_from"
                type="checkbox"
                :value="unit.id"
                :checked="selectedUnitIds.includes(unit.id)"
                @change="toggleSelectUnit(unit.id)"
                class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 cursor-pointer"
              />
              <span v-else class="text-slate-300 dark:text-slate-600">
                <i class="mdi mdi-lock text-sm"></i>
              </span>
            </td>

            <!-- Unit Name with Hierarchy Tree Indentation & Expand/Collapse Toggle -->
            <td class="p-3.5 text-xs text-slate-800 dark:text-white">
              <div
                class="flex items-center gap-2"
                :style="{ paddingLeft: `${unit.level * 22}px` }"
              >
                <!-- Expand / Collapse Chevron Button for Parent Units -->
                <button
                  v-if="unit.hasChildren"
                  type="button"
                  class="w-5 h-5 rounded-md flex items-center justify-center text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-transform duration-150 cursor-pointer"
                  @click.stop="toggleExpand(unit.id)"
                  :title="isExpanded(unit.id) ? 'Collapse sub-units' : 'Expand sub-units'"
                >
                  <i
                    class="mdi mdi-chevron-right text-base transition-transform duration-200"
                    :class="{ 'rotate-90 text-blue-600 dark:text-blue-400': isExpanded(unit.id) }"
                  ></i>
                </button>
                <!-- Spacer for leaf nodes to align nicely -->
                <span v-else class="w-5 h-5 flex items-center justify-center text-slate-300 dark:text-slate-600">
                  <i v-if="unit.level > 0" class="mdi mdi-circle-small text-lg"></i>
                </span>

                <!-- Node Icon -->
                <div
                  class="w-6 h-6 rounded flex items-center justify-center shrink-0"
                  :class="[
                    unit.level === 0
                      ? 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400'
                      : 'text-slate-400 dark:text-slate-500'
                  ]"
                >
                  <i
                    class="mdi text-sm"
                    :class="unit.level === 0 ? 'mdi-domain' : 'mdi-subdirectory-arrow-right'"
                  ></i>
                </div>

                <!-- Unit Name & Sub-unit Count Pill -->
                <div class="flex items-center gap-2 truncate">
                  <span
                    class="truncate cursor-pointer hover:text-blue-600 dark:hover:text-blue-400"
                    :class="unit.level === 0 ? 'font-black text-slate-900 dark:text-white' : 'font-medium text-slate-700 dark:text-slate-200'"
                    @click="unit.hasChildren ? toggleExpand(unit.id) : null"
                  >
                    {{ unit.name }}
                  </span>

                  <!-- Child Sub-units Badge -->
                  <span
                    v-if="unit.hasChildren"
                    class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700/60 text-slate-500 dark:text-slate-400 border border-slate-200/60 dark:border-slate-600/40 shrink-0"
                  >
                    {{ unit.childrenCount }} sub-unit{{ unit.childrenCount > 1 ? 's' : '' }}
                  </span>
                </div>
              </div>
            </td>

            <!-- Headcount -->
            <td class="p-3.5 text-center font-mono text-xs font-bold text-slate-600 dark:text-slate-300">
              <span>{{ unit.headcount }}</span>
              <span
                v-if="unit.hasChildren && unit.totalTreeHeadcount !== unit.headcount"
                class="text-[10px] font-normal text-slate-400 dark:text-slate-400 block"
                title="Total headcount including all sub-units"
              >
                ({{ unit.totalTreeHeadcount }} total)
              </span>
            </td>

            <!-- Status Badge -->
            <td class="p-3.5 text-center">
              <StatusBadge
                :status="unit.is_locked ? 'closed' : 'active'"
                :custom-label="unit.is_locked ? 'Locked' : 'Open'"
              />
            </td>

            <!-- Lock Source Chip -->
            <td class="p-3.5 text-xs">
              <div v-if="unit.is_locked">
                <span
                  v-if="unit.lock_source === 'manual'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40"
                >
                  <i class="mdi mdi-account-cog text-xs"></i>
                  Manual · TK
                </span>
                <span
                  v-else-if="unit.lock_source === 'auto'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/40"
                >
                  <i class="mdi mdi-robot text-xs"></i>
                  Auto · Closed
                </span>
                <span v-else class="text-slate-400 dark:text-slate-500">—</span>
              </div>
              <div v-else class="text-slate-400 dark:text-slate-500 font-mono text-[11px]">
                Open for drafting
              </div>
            </td>

            <!-- Locked By & Date -->
            <td class="p-3.5 text-xs">
              <div v-if="unit.is_locked" class="space-y-0.5">
                <p class="font-semibold text-slate-800 dark:text-slate-200 truncate">
                  {{ unit.locked_by_name || 'Timekeeping' }}
                </p>
                <p class="font-mono text-[10px] text-slate-400 dark:text-slate-500">
                  {{ unit.locked_at || '—' }}
                </p>
              </div>
              <span v-else class="text-slate-400 dark:text-slate-500">—</span>
            </td>

            <!-- Action -->
            <td class="p-3.5 text-center">
              <div v-if="unit.inherited_from" class="text-[11px] font-semibold text-slate-400 dark:text-slate-500 italic">
                Locked via {{ unit.inherited_from }}
              </div>
              <div v-else-if="!unit.is_locked">
                <button
                  type="button"
                  class="px-3 py-1 rounded-lg text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-sm transition-all cursor-pointer"
                  @click="$emit('lock-unit', unit)"
                >
                  <i class="mdi mdi-lock mr-1"></i> Lock
                </button>
              </div>
              <div v-else>
                <button
                  type="button"
                  class="px-3 py-1 rounded-lg text-xs font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 transition-all cursor-pointer"
                  @click="$emit('unlock-unit', unit)"
                >
                  <i class="mdi mdi-lock-open-variant mr-1"></i> Unlock
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Empty State -->
      <EmptyState
        v-else
        title="No Units Available"
        description="There are no active organizational units matching the current filter."
        icon="mdi mdi-domain-off"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { RosterUnitLockRow } from '../types/types.duty_roster';

interface HierarchyUnitNode extends RosterUnitLockRow {
  level: number;
  hasChildren: boolean;
  childrenCount: number;
  totalTreeHeadcount: number;
  children: HierarchyUnitNode[];
}

const props = defineProps<{
  units: RosterUnitLockRow[];
  selectedUnitIds: number[];
  activePeriodLabel: string;
  selectedDepartment?: string | number;
}>();

const emit = defineEmits<{
  (e: 'update:selectedUnitIds', ids: number[]): void;
  (e: 'lock-unit', unit: RosterUnitLockRow): void;
  (e: 'unlock-unit', unit: RosterUnitLockRow): void;
  (e: 'bulk-lock'): void;
  (e: 'clear-department-filter'): void;
}>();

// Filter out Startup Builder (id = 1 or name = 'Startup Builder')
const filteredUnits = computed(() => {
  return props.units.filter(u => u.id !== 1 && u.name?.trim().toLowerCase() !== 'startup builder');
});

// Active department filter name label
const activeFilteredDepartmentName = computed(() => {
  if (!props.selectedDepartment || props.selectedDepartment === 'all') return null;
  const deptId = Number(props.selectedDepartment);
  const found = props.units.find(u => u.id === deptId);
  return found ? found.name : null;
});

// Build Hierarchical Tree based on idunder
const unitHierarchyTree = computed<HierarchyUnitNode[]>(() => {
  const units = filteredUnits.value;
  if (!units || units.length === 0) return [];

  const unitMap = new Map<number, HierarchyUnitNode>();
  units.forEach(u => {
    unitMap.set(u.id, {
      ...u,
      level: 0,
      hasChildren: false,
      childrenCount: 0,
      totalTreeHeadcount: u.headcount ?? 0,
      children: []
    });
  });

  const roots: HierarchyUnitNode[] = [];

  unitMap.forEach(node => {
    // Top-level if no idunder, or idunder is 0, or idunder is 1 (Startup Builder root), or parent not in map
    const parentId = node.idunder;
    if (!parentId || parentId === 0 || parentId === 1 || !unitMap.has(parentId)) {
      node.level = 0;
      roots.push(node);
    } else {
      const parent = unitMap.get(parentId)!;
      parent.children.push(node);
      parent.hasChildren = true;
      parent.childrenCount = parent.children.length;
    }
  });

  // Calculate recursive levels and aggregated total headcounts
  function calculateHierarchy(node: HierarchyUnitNode, currentLevel: number): number {
    node.level = currentLevel;
    let sum = node.headcount ?? 0;
    node.children.forEach(child => {
      sum += calculateHierarchy(child, currentLevel + 1);
    });
    node.totalTreeHeadcount = sum;
    node.hasChildren = node.children.length > 0;
    node.childrenCount = node.children.length;
    return sum;
  }

  roots.forEach(root => calculateHierarchy(root, 0));

  // If a department is selected from the header, filter root list to that branch (or its descendants)
  if (props.selectedDepartment && props.selectedDepartment !== 'all') {
    const targetDeptId = Number(props.selectedDepartment);
    const targetNode = unitMap.get(targetDeptId);
    if (targetNode) {
      return [targetNode];
    }
  }

  // Sort roots alphabetically
  return roots.sort((a, b) => a.name.localeCompare(b.name));
});

// Expand/Collapse state: track expanded parent node IDs
const expandedUnitIds = ref<Set<number>>(new Set());

// Auto-expand if a department filter is selected
watch(
  () => props.selectedDepartment,
  (newDept) => {
    if (newDept && newDept !== 'all') {
      expandedUnitIds.value.add(Number(newDept));
    }
  },
  { immediate: true }
);

// Check if a node is expanded
function isExpanded(unitId: number): boolean {
  return expandedUnitIds.value.has(unitId);
}

// Toggle individual node expansion
function toggleExpand(unitId: number) {
  const next = new Set(expandedUnitIds.value);
  if (next.has(unitId)) {
    next.delete(unitId);
  } else {
    next.add(unitId);
  }
  expandedUnitIds.value = next;
}

// All parent nodes that have children
const allParentIds = computed<number[]>(() => {
  const parents: number[] = [];
  function collectParents(nodes: HierarchyUnitNode[]) {
    nodes.forEach(n => {
      if (n.hasChildren) {
        parents.push(n.id);
        collectParents(n.children);
      }
    });
  }
  collectParents(unitHierarchyTree.value);
  return parents;
});

const parentNodesCount = computed(() => allParentIds.value.length);

const isAllExpanded = computed(() => {
  if (allParentIds.value.length === 0) return false;
  return allParentIds.value.every(id => expandedUnitIds.value.has(id));
});

function toggleExpandAll() {
  if (isAllExpanded.value) {
    expandedUnitIds.value = new Set();
  } else {
    expandedUnitIds.value = new Set(allParentIds.value);
  }
}

// Flatten visible tree nodes based on expansion state
const visibleUnits = computed<HierarchyUnitNode[]>(() => {
  const result: HierarchyUnitNode[] = [];

  function traverse(nodes: HierarchyUnitNode[]) {
    nodes.forEach(node => {
      result.push(node);
      // If node is expanded, include its children
      if (node.hasChildren && expandedUnitIds.value.has(node.id)) {
        traverse(node.children);
      }
    });
  }

  traverse(unitHierarchyTree.value);
  return result;
});

// Drag to scroll logic
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if ((e.target as HTMLElement).tagName === 'BUTTON' || (e.target as HTMLElement).tagName === 'INPUT') {
    return;
  }
  if (!tableContainer.value) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
}

function onDrag(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
}

// Bulk Selection (across all filtered open units)
const openUnits = computed(() => filteredUnits.value.filter(u => !u.is_locked && !u.inherited_from));
const unlockableSelectedCount = computed(() => props.selectedUnitIds.length);

const isAllSelected = computed(() => {
  return openUnits.value.length > 0 && openUnits.value.every(u => props.selectedUnitIds.includes(u.id));
});

const isIndeterminate = computed(() => {
  const count = props.selectedUnitIds.length;
  return count > 0 && count < openUnits.value.length;
});

function toggleSelectAll() {
  if (isAllSelected.value) {
    emit('update:selectedUnitIds', []);
  } else {
    emit('update:selectedUnitIds', openUnits.value.map(u => u.id));
  }
}

function toggleSelectUnit(id: number) {
  const current = [...props.selectedUnitIds];
  const idx = current.indexOf(id);
  if (idx > -1) {
    current.splice(idx, 1);
  } else {
    current.push(id);
  }
  emit('update:selectedUnitIds', current);
}
</script>
