import { ref, computed } from 'vue';

const MOCK_LOGSHEETS = [
    { id: 1, docnumber: 'LS-2026-0021', employee: 'Elena Cruz', date: '2026-06-10', actuallogs: 'In: — | Out: 5:30 PM', remarks: 'Missed time-in, was present at 8:00 AM.', status: 0, pending: 1 },
    { id: 2, docnumber: 'LS-2026-0019', employee: 'Ryan Ocampo', date: '2026-06-09', actuallogs: 'In: 9:15 AM | Out: 6:00 PM', remarks: 'Late arrival due to traffic.', status: 0, pending: 1 },
    { id: 3, docnumber: 'LS-2026-0017', employee: 'Sofia Navarro', date: '2026-06-08', actuallogs: 'In: 8:00 AM | Out: —', remarks: 'Forgot to clock out.', status: 1, pending: 0 },
    { id: 4, docnumber: 'LS-2026-0014', employee: 'Diego Ramos', date: '2026-06-07', actuallogs: 'In: 7:55 AM | Out: 5:00 PM', remarks: 'Early departure for medical.', status: 2, pending: 0 },
];

export function useLogsheetApprovals() {
    const isLoading = ref(false);
    const searchQuery = ref('');
    const entriesPerPage = ref('10');
    const items = ref([...MOCK_LOGSHEETS]);
    const selected = ref(null);
    const showDetail = ref(false);

    const filtered = computed(() => {
        if (!searchQuery.value.trim()) return items.value;
        const q = searchQuery.value.toLowerCase();
        return items.value.filter((r) =>
            r.employee.toLowerCase().includes(q) ||
            r.docnumber.toLowerCase().includes(q) ||
            r.remarks.toLowerCase().includes(q),
        );
    });

    const stats = computed(() => ({
        total: items.value.length,
        pending: items.value.filter((r) => r.pending === 1).length,
        approved: items.value.filter((r) => r.status === 1).length,
        declined: items.value.filter((r) => r.status === 2).length,
    }));

    function openDetail(row) {
        selected.value = row;
        showDetail.value = true;
    }

    function approveItem(id, stat) {
        const item = items.value.find((r) => r.id === id);
        if (!item) return;
        item.pending = 0;
        item.status = stat;
    }

    return {
        isLoading, searchQuery, entriesPerPage, items, filtered, stats,
        selected, showDetail, openDetail, approveItem,
    };
}
