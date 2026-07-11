import type { StructureItem, StructureFilters } from '../types/types.structure';
import { ref, computed, onMounted } from "vue";
import { useStructureApi } from "../api/structure.api";

// ─── Flatten helper ────────────────────────────────────────────────────────────
function flattenTree(nodes: any[], result: any[] = []): any[] {
    for (const node of nodes) {
        result.push(node);
        if (node.children?.length) flattenTree(node.children, result);
    }
    return result;
}

// ─── Composable ───────────────────────────────────────────────────────────────
export function useOrgStructure() {
    const apiRequest = useStructureApi();

    const isLoading    = ref<boolean>(false);
    const orgData      = ref<any[]>([]);
    const stats        = ref({ total_employees: 0, total_units: 0 });
    const searchQuery  = ref("");
    const selectedDept = ref("");
    const zoomLevel    = ref(1);

    // Employee details modal
    const selectedEmployee = ref<StructureItem | null>(null);
    const isModalOpen      = ref<boolean>(false);

    // Drag state
    const draggedNode   = ref<StructureItem | null>(null);
    const dragOverNode  = ref<StructureItem | null>(null);
    const isDragging    = ref<boolean>(false);

    // Derived flat list
    const allNodes = computed(() => flattenTree(orgData.value));

    const departments = computed(() => {
        const depts = [...new Set(allNodes.value.map((n: any) => n.department).filter(Boolean))];
        return depts.sort();
    });

    const allUnits = computed(() => {
        const seen = new Set();
        const units: any[] = [];
        for (const node of allNodes.value) {
            if (node.unit_id && typeof node.id === "string" && node.id.startsWith("unit_")) {
                if (!seen.has(node.unit_id)) {
                    seen.add(node.unit_id);
                    units.push({
                        unit_id: node.unit_id,
                        name: node.name
                    });
                }
            }
        }
        return units.sort((a, b) => a.name.localeCompare(b.name));
    });

    const filteredOrgData = computed(() => {
        if (!searchQuery.value && !selectedDept.value) return orgData.value;
        // When actively searching/filtering → switch to flat list
        return allNodes.value.filter((n: any) => {
            const matchSearch = !searchQuery.value ||
                n.name?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                n.position?.toLowerCase().includes(searchQuery.value.toLowerCase());
            const matchDept = !selectedDept.value || n.department === selectedDept.value;
            return matchSearch && matchDept;
        });
    });

    const isFiltered = computed(() => !!(searchQuery.value || selectedDept.value));

    // ── API Fetch ─────────────────────────────────────────────────────────────
    async function fetchOrgStructure() {
        isLoading.value = true;
        try {
            const res = await apiRequest.getOrgStructure();
            orgData.value = res.data ?? [];
            stats.value   = res.stats ?? {};
        } catch (err) {
            console.error("[OrgStructure] Failed to load:", err);
            orgData.value = [];
        } finally {
            isLoading.value = false;
        }
    }

    // ── Drag & Drop ───────────────────────────────────────────────────────────
    function onDragStart(node: any, event: DragEvent) {
        draggedNode.value = node;
        isDragging.value  = true;
        if (event.dataTransfer) {
            event.dataTransfer.effectAllowed = "move";
            event.dataTransfer.setData("text/plain", String(node.id));
        }
    }

    function onDragOver(node: any, event: DragEvent) {
        event.preventDefault();
        if (draggedNode.value && draggedNode.value.id !== node.id) {
            dragOverNode.value = node;
            if (event.dataTransfer) {
                event.dataTransfer.dropEffect = "move";
            }
        }
    }

    function onDragLeave() {
        dragOverNode.value = null;
    }

    async function onDrop(targetNode: any, event: DragEvent) {
        event.preventDefault();
        if (!draggedNode.value || draggedNode.value.id === targetNode.id) {
            resetDrag();
            return;
        }

        const moved = { ...draggedNode.value };

        // Optimistic UI update
        removeNodeFromTree(orgData.value, moved.id);
        addNodeToParent(orgData.value, targetNode.id, moved);

        // Sync to backend — only for employee nodes (not unit nodes)
        if (typeof moved.id === "number" && targetNode.unit_id) {
            try {
                await apiRequest.moveNode({
                    employee_id:    moved.id,
                    target_unit_id: targetNode.unit_id,
                });
            } catch (err) {
                console.error("[OrgStructure] Move failed, refreshing...", err);
                fetchOrgStructure(); // revert on failure
            }
        }

        resetDrag();
    }

    function onDragEnd() {
        resetDrag();
    }

    function resetDrag() {
        draggedNode.value  = null;
        dragOverNode.value = null;
        isDragging.value   = false;
    }

    function removeNodeFromTree(nodes: any[], id: any): boolean {
        for (let i = 0; i < nodes.length; i++) {
            if (nodes[i].id === id) { nodes.splice(i, 1); return true; }
            if (nodes[i].children?.length && removeNodeFromTree(nodes[i].children, id)) return true;
        }
        return false;
    }

    function addNodeToParent(nodes: any[], parentId: any, node: any): boolean {
        for (const n of nodes) {
            if (n.id === parentId) {
                if (!n.children) n.children = [];
                n.children.push({ ...node });
                return true;
            }
            if (n.children?.length && addNodeToParent(n.children, parentId, node)) return true;
        }
        return false;
    }

    // ── Direct Department Reassignment ─────────────────────────────────────────
    async function changeDepartment(employeeId: any, targetUnitId: any) {
        isLoading.value = true;
        try {
            await apiRequest.moveNode({
                employee_id:    employeeId,
                target_unit_id: targetUnitId,
            });
            await fetchOrgStructure();
            
            // Auto-update the active modal employee detail reference
            if (selectedEmployee.value && selectedEmployee.value.id === employeeId) {
                const updatedNode = allNodes.value.find((n: any) => n.id === employeeId);
                if (updatedNode) {
                    selectedEmployee.value = updatedNode;
                }
            }
        } catch (err) {
            console.error("[OrgStructure] Change department failed:", err);
        } finally {
            isLoading.value = false;
        }
    }

    // ── Employee modal ────────────────────────────────────────────────────────
    function openEmployee(node: any) {
        selectedEmployee.value = node;
        isModalOpen.value = true;
    }

    // Zoom
    function zoomIn() {
        if (zoomLevel.value < 1.5) zoomLevel.value = +(zoomLevel.value + 0.1).toFixed(1);
    }
    function zoomOut() {
        if (zoomLevel.value > 0.5) zoomLevel.value = +(zoomLevel.value - 0.1).toFixed(1);
    }
    function resetZoom() {
        zoomLevel.value = 1;
    }

    function closeModal() {
        isModalOpen.value = false;
        selectedEmployee.value = null;
    }

    onMounted(fetchOrgStructure);

    return {
        isLoading,
        orgData,
        stats,
        searchQuery,
        selectedDept,
        zoomLevel,
        departments,
        allNodes,
        allUnits,
        filteredOrgData,
        isFiltered,
        selectedEmployee,
        isModalOpen,
        draggedNode,
        dragOverNode,
        isDragging,
        fetchOrgStructure,
        onDragStart,
        onDragOver,
        onDragLeave,
        onDrop,
        onDragEnd,
        openEmployee,
        closeModal,
        zoomIn,
        zoomOut,
        resetZoom,
        changeDepartment,
    };
}
