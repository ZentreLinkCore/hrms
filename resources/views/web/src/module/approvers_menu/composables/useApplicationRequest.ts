import type { ApprovalItem } from '../types/types.approvers_menu';
import { ref, computed } from 'vue';
import { FILTER_OPTIONS } from './useApprovers';
import http from '@/app/axios/axiosInstance';

export function useApplicationRequest() {
    const isLoading      = ref<boolean>(true);
    const filter         = ref<string>('all');
    const selectAll      = ref<boolean | undefined>(false);
    const searchQuery    = ref<string>('');
    const pendingApprovals = ref<{ data: ApprovalItem[]; period: any }>({ data: [], period: null });

    const filteredData = computed(() => {
        let rows = pendingApprovals.value.data ?? [];
        if (filter.value !== 'all') {
            rows = rows.filter((r) => r.filter === filter.value);
        }
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            rows = rows.filter((r) =>
                r.name.toLowerCase().includes(q) ||
                r.docnumber.toLowerCase().includes(q) ||
                r.type.toLowerCase().includes(q) ||
                (r.remarks && r.remarks.toLowerCase().includes(q)),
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
        selectablePending.value.forEach((item) => { item.selected = checked; });
        selectAll.value = checked;
    }

    function checkIfAllSelected() {
        const total = selectablePending.value.length;
        const checked = selectablePending.value.filter((r) => r.selected).length;
        selectAll.value = total > 0 && checked === total;
    }

    function setFilter(newFilter: string) {
        filter.value = newFilter;
    }

    async function refresh() {
        isLoading.value = true;
        try {
            const response = await http.get('api/manager/getApprovalRequest');
            const list = (response.data.data || []).map((item: { alias: any; pending: number; }) => ({
                ...item,
                selected: false,
                filter: item.alias,
                pay_period_status: 0,
                message: item.pending === 0 ? 'Approved' : '',
            }));
            pendingApprovals.value = {
                data: list,
                period: response.data.period
            };
        } catch (e) {
            console.error('Error fetching approval requests:', e);
        } finally {
            isLoading.value = false;
        }
    }

    async function approveItems(items: any[], stat: any, cancelReason = '') {
        isLoading.value = true;
        try {
            const payload = {
                status: stat,
                cancel_reason: cancelReason,
                data: items.map((i: { id: any; alias: any; filter: any; approvers: any; }) => ({
                    id: i.id,
                    alias: i.alias || i.filter,
                    count: 1,
                    approvers: i.approvers || []
                }))
            };
            await http.post('api/manager/approveRequest', payload);
            await refresh();
        } catch (e) {
            console.error('Error approving/disapproving requests:', e);
        } finally {
            isLoading.value = false;
            selectAll.value = false;
        }
    }

    return {
        isLoading, filter, selectAll, searchQuery, pendingApprovals,
        filteredData, stats, countChecked, selectablePending,
        filterOptions: FILTER_OPTIONS,
        toggleAll, checkIfAllSelected, setFilter, refresh, approveItems,
    };
}
