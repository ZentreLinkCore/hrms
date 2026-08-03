import type { TimesheetProcessingItem, TimesheetProcessingFilters, TimesheetPeriod } from '../types/types.timesheet_processing';
import { onMounted, ref, watch, computed } from "vue";
import { useTimesheetProcessingApi } from '../api/timesheet_processing.api';
import { useDebounce } from "@vueuse/core";
import { useProcessingCheckpoint } from "@/src/module/payroll/payroll_processing/composables/useProcessingCheckpoint";

export function useTimesheetProcessing() {
    const apiRequest = useTimesheetProcessingApi();
    const checkpointStore = useProcessingCheckpoint();

    const employees = ref<TimesheetProcessingItem[]>([]);
    const isLoading = ref<boolean>(false);
    const selectedCutoffPeriod = ref<Date[]>([]);
    const period = ref<TimesheetPeriod>({
        period_start: "",
        period_end: "",
        check_period_flag: true
    });

    // Scope key helper for checkpointing
    const getScopeKey = () => {
        if (period.value.period_start && period.value.period_end) {
            return `period:${period.value.period_start}_to_${period.value.period_end}`;
        }
        return `period_default`;
    };

    // Selection
    const selectedEmpIds = ref<(string | number)[]>([]);

    // Filter refs
    const searchQuery = ref("");
    const debouncedQuery = useDebounce(searchQuery, 300);
    const selectedDepartment = ref("");
    const selectedStatus = ref("");
    const selectedEmployeeType = ref("");

    // Pagination refs
    const currentPage = ref(1);
    const perPage = ref(10);

    // Watch filters and page limits to reset page to 1
    watch([searchQuery, selectedDepartment, selectedStatus, selectedEmployeeType, perPage], () => {
        currentPage.value = 1;
    });

    // Processing modal refs
    const isProcessingActive = ref<boolean>(false);
    const processingProgress = ref(0);
    const processingLogs = ref<string[]>([]);
    const processingSuccess = ref<boolean>(false);
    const isPeriodLocked = ref<boolean>(false);

    async function fetchEmployeesList(params = {}) {
        isLoading.value = true;
        currentPage.value = 1;
        try {
            const queryParams = {
                ...(period.value.period_start && period.value.period_end
                    ? { from: period.value.period_start, to: period.value.period_end }
                    : {}),
                ...(period.value.id ? { idperiod: period.value.id } : {}),
                ...params
            };
            const res = await apiRequest.getEmployeesProcessingStatus(queryParams);
            employees.value = res.employees;

            if (res.period) {
                period.value = res.period;
                const sdate = res.period.period_start;
                const edate = res.period.period_end;
                selectedCutoffPeriod.value = [
                    new Date(`${sdate}T00:00:00+08:00`),
                    new Date(`${edate}T00:00:00+08:00`)
                ];
            }

            const key = `${period.value.period_start}_${period.value.period_end}`;
            const lockStatus = await apiRequest.getPeriodLockStatus(key);
            isPeriodLocked.value = lockStatus.status === "Locked";

            // Check for active interrupted checkpoint
            const scopeKey = getScopeKey();
            await checkpointStore.checkActiveCheckpoint('timesheet_process', scopeKey);
        } catch (err) {
            console.error("Failed to load employees for processing status", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        fetchEmployeesList();

        window.addEventListener('beforeunload', () => {
            if (isProcessingActive.value) {
                checkpointStore.markInterrupted();
            }
        });
    });

    // Unique filter sources
    const uniqueDepartments = computed(() => {
        const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
        return Array.from(set).sort();
    });

    const uniqueEmployeeTypes = computed(() => {
        const set = new Set(employees.value.map(emp => emp.employee_type).filter(Boolean));
        return Array.from(set).sort();
    });

    // Filter Logic
    const filteredEmployees = computed(() => {
        let result = employees.value;

        if (debouncedQuery.value) {
            const s = debouncedQuery.value.toLowerCase();
            result = result.filter(
                (emp) =>
                    emp.fullname.toLowerCase().includes(s) ||
                    emp.empid.toLowerCase().includes(s) ||
                    emp.position.toLowerCase().includes(s)
            );
        }

        if (selectedDepartment.value) {
            result = result.filter((emp) => emp.unit === selectedDepartment.value);
        }

        if (selectedStatus.value) {
            result = result.filter((emp) => emp.processing_status === selectedStatus.value);
        }

        if (selectedEmployeeType.value) {
            result = result.filter((emp) => emp.employee_type === selectedEmployeeType.value);
        }

        return result;
    });

    // Pagination computations
    const paginatedEmployees = computed(() => {
        const start = (currentPage.value - 1) * perPage.value;
        const end = start + perPage.value;
        return filteredEmployees.value.slice(start, end);
    });

    const totalPages = computed(() => {
        return Math.ceil(filteredEmployees.value.length / perPage.value) || 1;
    });

    const paginationData = computed(() => {
        const total = filteredEmployees.value.length;
        const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
        const to = Math.min(currentPage.value * perPage.value, total);
        return { from, to, total };
    });

    // Stats calculations
    const stats = computed(() => {
        const total = employees.value.length;
        const processed = employees.value.filter(e => e.processing_status === "Processed").length;
        const pending = employees.value.filter(e => e.processing_status === "Pending").length;
        const locked = employees.value.filter(e => e.processing_status === "Locked").length;

        return { total, processed, pending, locked };
    });

    // Multi-select bulk state helper
    const isAllSelected = computed({
        get() {
            const visible = filteredEmployees.value.filter(e => e.processing_status !== "Locked");
            return visible.length > 0 && selectedEmpIds.value.length === visible.length;
        },
        set(value) {
            if (value) {
                // Select only unlocked employees
                selectedEmpIds.value = filteredEmployees.value
                    .filter(e => e.processing_status !== "Locked")
                    .map(e => e.empid);
            } else {
                selectedEmpIds.value = [];
            }
        }
    });

    // Reset filters
    function resetFilters() {
        searchQuery.value = "";
        selectedDepartment.value = "";
        selectedStatus.value = "";
        selectedEmployeeType.value = "";
        selectedEmpIds.value = [];
    }

    // Process actions with batch chunking (by 10) & checkpoint tracking
    async function processSelectedTimesheets(empIds: string | any[], isResume = false) {
        if (!empIds || empIds.length === 0) return;

        const scopeKey = getScopeKey();

        isProcessingActive.value = true;
        processingLogs.value = [];
        processingSuccess.value = false;

        let idsToProcess = [...empIds];

        if (!isResume) {
            processingProgress.value = 0;
            await checkpointStore.startCheckpoint('timesheet_process', scopeKey, idsToProcess, {
                period_start: period.value.period_start,
                period_end: period.value.period_end
            });
            processingLogs.value.push(`[SYSTEM] Starting fresh execution for ${idsToProcess.length} employee(s).`);
        } else if (checkpointStore.activeCheckpoint.value) {
            const chk = checkpointStore.activeCheckpoint.value;
            idsToProcess = chk.pending_ids && chk.pending_ids.length > 0 ? chk.pending_ids : idsToProcess;
            processingProgress.value = checkpointStore.progressPercentage.value;
            processingLogs.value.push(`[SYSTEM] Resuming execution from checkpoint: ${checkpointStore.completedCount.value}/${checkpointStore.totalRecordsCount.value} completed (${checkpointStore.progressPercentage.value}%).`);
            processingLogs.value.push(`[SYSTEM] Skipping ${checkpointStore.completedCount.value} previously calculated records.`);
        }

        const totalToProcess = idsToProcess.length;
        const chunkSize = 10;
        
        processingLogs.value.push(`[SYSTEM] Batching size configuration: ${chunkSize} per API request.`);

        // Iterate in chunks of 10
        for (let offset = 0; offset < totalToProcess; offset += chunkSize) {
            const chunk = idsToProcess.slice(offset, offset + chunkSize);
            const batchNum = Math.floor(offset / chunkSize) + 1;
            const totalBatches = Math.ceil(totalToProcess / chunkSize);

            processingLogs.value.push(`[SYSTEM] Dispatching API Batch ${batchNum} of ${totalBatches} (${chunk.length} employees)...`);
            
            // Loop through chunk for terminal visualization
            for (let i = 0; i < chunk.length; i++) {
                const currentEmpId = chunk[i];
                const empObj = employees.value.find(e => e.empid === currentEmpId);
                const name = empObj ? empObj.fullname : currentEmpId;
                processingLogs.value.push(`[RUNNING] Batch ${batchNum} -> Calculating hours for ${name}...`);
            }

            // Call API for this chunk
            await apiRequest.processTimesheets(chunk, period.value);

            // Record chunk checkpoint success
            const lastEmpId = chunk[chunk.length - 1];
            await checkpointStore.recordChunkSuccess(chunk, lastEmpId);

            // Update progress bar
            processingProgress.value = checkpointStore.progressPercentage.value;

            // Print success logs for this batch
            for (let i = 0; i < chunk.length; i++) {
                const currentEmpId = chunk[i];
                const empObj = employees.value.find(e => e.empid === currentEmpId);
                const name = empObj ? empObj.fullname : currentEmpId;
                processingLogs.value.push(`[SUCCESS] Batch ${batchNum} -> Process completed for ${name} (${currentEmpId}).`);
            }

            const processedSoFar = offset + chunk.length;
            if (processedSoFar < totalToProcess) {
                processingLogs.value.push(`[SYSTEM] Batch ${batchNum} complete. Checkpoint saved.`);
            }
        }

        processingLogs.value.push(`[SYSTEM] All batches resolved successfully. Committing records.`);
        processingProgress.value = 100;
        processingSuccess.value = true;
        
        // Fetch updated statuses
        await fetchEmployeesList();
        
        // Clear bulk selections
        selectedEmpIds.value = [];
    }

    // Resume interrupted checkpoint timesheets
    async function resumeCheckpointTimesheets() {
        const chk = checkpointStore.activeCheckpoint.value;
        if (!chk || !chk.pending_ids || chk.pending_ids.length === 0) return;
        await processSelectedTimesheets(chk.pending_ids, true);
    }

    // Lock actions
    async function toggleLockStatus(empIds: any, isLocked: any) {
        const targetStatus = isLocked ? "Locked" : "Processed";
        const ids = Array.isArray(empIds) ? empIds : [empIds];
        employees.value.forEach(emp => {
            if (ids.includes(emp.empid)) {
                emp.processing_status = targetStatus;
            }
        });

        isLoading.value = true;
        try {
            await apiRequest.toggleLockStatus(empIds, isLocked, period.value);
            await fetchEmployeesList();
            selectedEmpIds.value = [];
        } catch (err) {
            console.error("Lock toggling error", err);
        } finally {
            isLoading.value = false;
        }
    }

    return {
        employees,
        isLoading,
        selectedCutoffPeriod,
        period,
        selectedEmpIds,
        searchQuery,
        selectedDepartment,
        selectedStatus,
        selectedEmployeeType,
        isProcessingActive,
        processingProgress,
        processingLogs,
        processingSuccess,
        isPeriodLocked,
        uniqueDepartments,
        uniqueEmployeeTypes,
        filteredEmployees,
        stats,
        isAllSelected,
        fetchEmployeesList,
        resetFilters,
        processSelectedTimesheets,
        resumeCheckpointTimesheets,
        checkpointStore,
        toggleLockStatus,
        currentPage,
        perPage,
        paginatedEmployees,
        totalPages,
        paginationData
    };
}
