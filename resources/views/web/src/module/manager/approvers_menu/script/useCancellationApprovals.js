import { ref, computed } from 'vue';

const MOCK_CANCELLATIONS = [
    { id: 1, docnumber: 'CS-2026-0038', employee: 'Pedro Garcia', type: 'Change Shift', date_filed: '2026-06-05', cancel_date: '2026-06-09', reason: 'Schedule conflict resolved — no longer needed.', status: 0, pending: 1 },
    { id: 2, docnumber: 'OT-2026-0075', employee: 'Grace Lim', type: 'Overtime', date_filed: '2026-06-03', cancel_date: '2026-06-08', reason: 'Project completed ahead of schedule.', status: 0, pending: 1 },
    { id: 3, docnumber: 'LV-2026-0012', employee: 'Mark Villanueva', type: 'Leaves', date_filed: '2026-06-01', cancel_date: '2026-06-07', reason: 'Appointment rescheduled to next month.', status: 1, pending: 0 },
];

export function useCancellationApprovals() {
    const isLoading = ref(false);
    const searchQuery = ref('');
    const entriesPerPage = ref('10');
    const items = ref([...MOCK_CANCELLATIONS]);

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

    function approveItem(id, stat) {
        const item = items.value.find((r) => r.id === id);
        if (!item) return;
        item.pending = 0;
        item.status = stat;
    }

    return { isLoading, searchQuery, entriesPerPage, items, filtered, stats, approveItem };
}
