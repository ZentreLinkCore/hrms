import type { ApprovalItem } from '../types/types.approvers_menu';
import { ref, computed, onMounted } from 'vue';
import http from '@/app/axios/axiosInstance';

export function useLogsheetApprovals() {
    const isLoading = ref<boolean>(true);
    const searchQuery = ref<string>('');
    const entriesPerPage = ref<string>('10');
    const items = ref<any[]>([]);
    const selected = ref(null);
    const showDetail = ref<boolean>(false);

    const formatTime = (timeStr: string) => {
        if (!timeStr) return '—';
        try {
            const parts = timeStr.split(':');
            const hrs = parseInt(parts[0], 10);
            const mins = parts[1];
            const ampm = hrs >= 12 ? 'PM' : 'AM';
            const displayHrs = hrs % 12 || 12;
            return `${displayHrs}:${mins} ${ampm}`;
        } catch (e) {
            return timeStr;
        }
    };

    const filtered = computed(() => {
        if (!searchQuery.value.trim()) return items.value;
        const q = searchQuery.value.toLowerCase();
        return items.value.filter((r) =>
            r.employee.toLowerCase().includes(q) ||
            r.docnumber.toLowerCase().includes(q) ||
            (r.remarks && r.remarks.toLowerCase().includes(q)),
        );
    });

    const stats = computed(() => ({
        total: items.value.length,
        pending: items.value.filter((r) => r.pending === 1).length,
        approved: items.value.filter((r) => r.status === 1).length,
        declined: items.value.filter((r) => r.status === 2).length,
    }));

    function openDetail(row: null) {
        selected.value = row;
        showDetail.value = true;
    }

    async function refresh() {
        isLoading.value = true;
        try {
            const response = await http.get('api/manager/getApprovalRequest', {
                params: { filter: 'aa' }
            });
            items.value = (response.data.data || []).map((item: { id: any; docnumber: any; name: any; date: any; stime: any; etime: any; remarks: any; status: any; pending: any; approvers: any; alias: any; }) => ({
                id: item.id,
                docnumber: item.docnumber,
                employee: item.name || 'Unknown',
                date: item.date,
                actuallogs: `In: ${formatTime(item.stime)} | Out: ${formatTime(item.etime)}`,
                remarks: item.remarks || '',
                status: item.status,
                pending: item.pending,
                approvers: item.approvers || [],
                alias: item.alias || 'aa',
            }));
        } catch (e) {
            console.error('Error fetching logsheet approvals:', e);
        } finally {
            isLoading.value = false;
        }
    }

    async function approveItem(id: any, stat: any) {
        isLoading.value = true;
        try {
            const target = items.value.find((i) => i.id === id);
            if (!target) return;
            const payload = {
                status: stat,
                data: [{
                    id: target.id,
                    alias: target.alias || 'aa',
                    count: 1,
                    approvers: target.approvers || []
                }]
            };
            await http.post('api/manager/approveRequest', payload);
            await refresh();
        } catch (e) {
            console.error('Error approving/disapproving logsheet:', e);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        refresh();
    });

    return {
        isLoading, searchQuery, entriesPerPage, items, filtered, stats,
        selected, showDetail, openDetail, approveItem, refresh,
    };
}
