import type { ApprovalItem } from '../types/types.approvers_menu';
import { ref, computed } from 'vue';
import { FILTER_OPTIONS } from './useApprovers';
import http from '@/app/axios/axiosInstance';
import { useToast } from 'vue-toastification';

export function useApplicationRequest() {
    const toast = useToast();
    const isLoading = ref<boolean>(true);
    const isProcessing = ref<boolean>(false);
    const filter = ref<string>('all');
    const selectAll = ref<boolean | undefined>(false);
    const searchQuery = ref<string>('');
    const pendingApprovals = ref<{ data: ApprovalItem[]; period: any }>({ data: [], period: null });

    const filteredData = computed(() => {
        let rows = pendingApprovals.value.data ?? [];
        if (filter.value !== 'all') {
            rows = rows.filter((r) => r.filter === filter.value || r.alias === filter.value);
        }
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase().trim();
            rows = rows.filter((r) =>
                (r.name && r.name.toLowerCase().includes(q)) ||
                (r.docnumber && r.docnumber.toLowerCase().includes(q)) ||
                (r.type && r.type.toLowerCase().includes(q)) ||
                (r.remarks && r.remarks.toLowerCase().includes(q)) ||
                (r.filed_by_name && r.filed_by_name.toLowerCase().includes(q))
            );
        }
        return rows;
    });

    const stats = computed(() => {
        const data = pendingApprovals.value.data ?? [];
        return {
            total:   data.length,
            pending: data.filter((r) => r.pending === 1).length,
            locked:  data.filter((r) => r.pay_period_status === 1).length,
            done:    data.filter((r) => r.pending !== 1).length,
        };
    });

    const countChecked = computed(() =>
        (pendingApprovals.value.data ?? []).filter((r) => r.pending === 1 && r.selected).length,
    );

    const selectablePending = computed(() =>
        (pendingApprovals.value.data ?? []).filter((r) => r.pending === 1 && r.pay_period_status !== 1),
    );

    function toggleAll(checked: boolean | undefined) {
        const flag = !!checked;
        selectablePending.value.forEach((item) => {
            item.selected = flag;
        });
        selectAll.value = flag;
    }

    function checkIfAllSelected() {
        const total = selectablePending.value.length;
        const checked = selectablePending.value.filter((r) => r.selected).length;
        selectAll.value = total > 0 && checked === total;
    }

    function setFilter(newFilter: string) {
        filter.value = newFilter;
        checkIfAllSelected();
    }

    async function refresh() {
        isLoading.value = true;
        try {
            const response = await http.get('api/manager/getApprovalRequest');
            const list = (response.data.data || []).map((item: any) => ({
                ...item,
                selected: false,
                filter: item.alias || item.filter,
                pay_period_status: item.pay_period_status || 0,
                message: item.pending === 0 ? 'Approved' : (item.pending === 2 ? 'Disapproved' : ''),
            }));
            pendingApprovals.value = {
                data: list,
                period: response.data.period,
            };
            selectAll.value = false;
        } catch (e: any) {
            console.error('Error fetching approval requests:', e);
            toast.error(e.response?.data?.message || 'Failed to fetch approval requests');
        } finally {
            isLoading.value = false;
        }
    }

    async function approveItems(items: ApprovalItem[], stat: number, cancelReason = ''): Promise<boolean> {
        if (!items.length) return false;
        isProcessing.value = true;
        try {
            const payload = {
                status: stat,
                cancel_reason: cancelReason,
                data: items.map((i) => ({
                    id: i.id,
                    alias: i.alias || i.filter,
                })),
            };
            const response = await http.post('api/manager/approveRequest', payload);

            if (stat === 1) {
                toast.success(items.length > 1 ? `${items.length} requests approved successfully.` : 'Request approved successfully.');
            } else {
                toast.warning(items.length > 1 ? `${items.length} requests disapproved.` : 'Request disapproved.');
            }

            await refresh();
            return true;
        } catch (e: any) {
            console.error('Error approving/disapproving requests:', e);
            const msg = e.response?.data?.message || 'Failed to process request action';
            toast.error(msg);
            return false;
        } finally {
            isProcessing.value = false;
            selectAll.value = false;
        }
    }

    return {
        isLoading,
        isProcessing,
        filter,
        selectAll,
        searchQuery,
        pendingApprovals,
        filteredData,
        stats,
        countChecked,
        selectablePending,
        filterOptions: FILTER_OPTIONS,
        toggleAll,
        checkIfAllSelected,
        setFilter,
        refresh,
        approveItems,
    };
}
