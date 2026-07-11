import type { RawCancellationItem } from '../types/types.approvers_menu';
import { ref, computed, onMounted } from 'vue';
import http from '@/app/axios/axiosInstance';

export function useCancellationApprovals() {
    const isLoading = ref<boolean>(true);
    const searchQuery = ref<string>('');
    const entriesPerPage = ref<string>('10');
    const items = ref<any[]>([]);

    const filtered = computed(() => {
        if (!searchQuery.value.trim()) return items.value;
        const q = searchQuery.value.toLowerCase();
        return items.value.filter((r) =>
            r.employee.toLowerCase().includes(q) ||
            r.docnumber.toLowerCase().includes(q) ||
            r.type.toLowerCase().includes(q),
        );
    });

    const stats = computed(() => ({
        total: items.value.length,
        pending: items.value.filter((r) => r.pending === 1).length,
        approved: items.value.filter((r) => r.status === 1).length,
    }));

    async function refresh() {
        isLoading.value = true;
        try {
            const response = await http.get('api/manager/getCancellationRequest');
            items.value = (response.data.data || []).map((item: RawCancellationItem) => ({
                id: item.id,
                docnumber: item.docnumber,
                employee: item.employee || 'Unknown',
                type: item.type || '',
                date_filed: item.date_filed,
                cancel_date: item.cancel_date,
                reason: item.reason || '',
                status: item.status,
                pending: item.pending,
            }));
        } catch (e) {
            console.error('Error fetching cancellation approvals:', e);
        } finally {
            isLoading.value = false;
        }
    }

    async function approveItem(id: any, stat: any) {
        isLoading.value = true;
        try {
            await http.post('api/manager/approveCancellation', { id, status: stat });
            await refresh();
        } catch (e) {
            console.error('Error processing cancellation approval:', e);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        refresh();
    });

    return { isLoading, searchQuery, entriesPerPage, items, filtered, stats, approveItem, refresh };
}
