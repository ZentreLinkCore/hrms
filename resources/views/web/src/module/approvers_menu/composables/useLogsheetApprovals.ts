import type { LogsheetApprovalItem, PaginationData } from '../types/types.approvers_menu';
import { ref, computed, onMounted } from 'vue';
import http from '@/app/axios/axiosInstance';
import { useToast } from 'vue-toastification';
import { formatTime } from './useApprovers';

export function useLogsheetApprovals() {
    const toast = useToast();
    const isLoading = ref<boolean>(true);
    const isProcessing = ref<boolean>(false);
    const searchQuery = ref<string>('');
    const entriesPerPage = ref<number>(10);
    const currentPage = ref<number>(1);
    const items = ref<LogsheetApprovalItem[]>([]);
    const selected = ref<LogsheetApprovalItem | null>(null);
    const showDetail = ref<boolean>(false);

    const filtered = computed(() => {
        if (!searchQuery.value.trim()) return items.value;
        const q = searchQuery.value.toLowerCase().trim();
        return items.value.filter((r) =>
            (r.employee && r.employee.toLowerCase().includes(q)) ||
            (r.docnumber && r.docnumber.toLowerCase().includes(q)) ||
            (r.remarks && r.remarks.toLowerCase().includes(q)) ||
            (r.date && r.date.toLowerCase().includes(q))
        );
    });

    const totalPages = computed(() => {
        const total = filtered.value.length;
        const per = Number(entriesPerPage.value) || 10;
        return Math.max(1, Math.ceil(total / per));
    });

    const paginatedItems = computed(() => {
        const per = Number(entriesPerPage.value) || 10;
        const start = (currentPage.value - 1) * per;
        return filtered.value.slice(start, start + per);
    });

    const paginationData = computed<PaginationData>(() => {
        const total = filtered.value.length;
        const per = Number(entriesPerPage.value) || 10;
        const from = total === 0 ? 0 : (currentPage.value - 1) * per + 1;
        const to = Math.min(currentPage.value * per, total);
        return {
            from,
            to,
            total,
            currentPage: currentPage.value,
            totalPages: totalPages.value,
            perPage: per,
        };
    });

    const stats = computed(() => ({
        total: items.value.length,
        pending: items.value.filter((r) => Number(r.pending) === 1).length,
        approved: items.value.filter((r) => Number(r.status) === 1).length,
        declined: items.value.filter((r) => Number(r.status) === 2).length,
    }));

    function setPage(page: number) {
        if (page >= 1 && page <= totalPages.value) {
            currentPage.value = page;
        }
    }

    function openDetail(row: LogsheetApprovalItem) {
        selected.value = row;
        showDetail.value = true;
    }

    async function refresh() {
        isLoading.value = true;
        try {
            const response = await http.get('api/manager/getApprovalRequest', {
                params: { filter: 'aa' },
            });
            items.value = (response.data.data || []).map((item: any) => ({
                id: item.id,
                docnumber: item.docnumber || `LOG-${item.id}`,
                employee: item.name || 'Unknown Employee',
                date: item.date || '',
                stime: item.stime || '',
                etime: item.etime || '',
                actuallogs: `In: ${formatTime(item.stime)} | Out: ${formatTime(item.etime)}`,
                remarks: item.remarks || '',
                status: item.status,
                pending: item.pending,
                approvers: item.approvers || [],
                alias: item.alias || 'aa',
                pic: item.pic || '',
            }));
            currentPage.value = 1;
        } catch (e: any) {
            console.error('Error fetching logsheet approvals:', e);
            toast.error(e.response?.data?.message || 'Failed to fetch logsheet approvals');
        } finally {
            isLoading.value = false;
        }
    }

    async function approveItem(id: number, stat: number, cancelReason = ''): Promise<boolean> {
        isProcessing.value = true;
        try {
            const target = items.value.find((i) => i.id === id);
            if (!target) return false;
            const payload = {
                status: stat,
                cancel_reason: cancelReason,
                data: [{
                    id: target.id,
                    alias: target.alias || 'aa',
                    count: 1,
                    approvers: target.approvers || [],
                }],
            };
            await http.post('api/manager/approveRequest', payload);

            if (stat === 1) {
                toast.success('Logsheet request approved successfully.');
            } else {
                toast.warning('Logsheet request disapproved.');
            }

            await refresh();
            return true;
        } catch (e: any) {
            console.error('Error approving/disapproving logsheet:', e);
            toast.error(e.response?.data?.message || 'Failed to process logsheet action');
            return false;
        } finally {
            isProcessing.value = false;
        }
    }

    onMounted(() => {
        refresh();
    });

    return {
        isLoading,
        isProcessing,
        searchQuery,
        entriesPerPage,
        currentPage,
        totalPages,
        items,
        filtered,
        paginatedItems,
        paginationData,
        stats,
        selected,
        showDetail,
        setPage,
        openDetail,
        approveItem,
        refresh,
    };
}
