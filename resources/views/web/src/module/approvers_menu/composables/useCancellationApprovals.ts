import type { RawCancellationItem, PaginationData } from '../types/types.approvers_menu';
import { ref, computed, onMounted } from 'vue';
import http from '@/app/axios/axiosInstance';
import { useToast } from 'vue-toastification';

export function useCancellationApprovals() {
    const toast = useToast();
    const isLoading = ref<boolean>(true);
    const isProcessing = ref<boolean>(false);
    const searchQuery = ref<string>('');
    const entriesPerPage = ref<number>(10);
    const currentPage = ref<number>(1);
    const items = ref<RawCancellationItem[]>([]);

    const filtered = computed(() => {
        if (!searchQuery.value.trim()) return items.value;
        const q = searchQuery.value.toLowerCase().trim();
        return items.value.filter((r) =>
            (r.employee && r.employee.toLowerCase().includes(q)) ||
            (r.docnumber && r.docnumber.toLowerCase().includes(q)) ||
            (r.type && r.type.toLowerCase().includes(q)) ||
            (r.reason && r.reason.toLowerCase().includes(q))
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

    async function refresh() {
        isLoading.value = true;
        try {
            const response = await http.get('api/manager/getCancellationRequest');
            items.value = (response.data.data || []).map((item: any) => ({
                id: item.id,
                docnumber: item.docnumber,
                employee: item.employee || 'Unknown Employee',
                type: item.type || 'Application',
                date_filed: item.date_filed || '',
                cancel_date: item.cancel_date || '',
                reason: item.reason || '',
                status: item.status,
                pending: item.pending,
            }));
            currentPage.value = 1;
        } catch (e: any) {
            console.error('Error fetching cancellation approvals:', e);
            toast.error(e.response?.data?.message || 'Failed to fetch cancellation requests');
        } finally {
            isLoading.value = false;
        }
    }

    async function approveItem(id: number, stat: number): Promise<boolean> {
        isProcessing.value = true;
        try {
            await http.post('api/manager/approveCancellation', { id, status: stat });
            if (stat === 1) {
                toast.success('Cancellation request approved.');
            } else {
                toast.warning('Cancellation request declined.');
            }
            await refresh();
            return true;
        } catch (e: any) {
            console.error('Error processing cancellation approval:', e);
            toast.error(e.response?.data?.message || 'Failed to process cancellation approval');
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
        setPage,
        approveItem,
        refresh,
    };
}
