import { ref, computed } from 'vue';
import { FILTER_OPTIONS } from './useApprovers';

// ── Static mock data ─────────────────────────────────────
const MOCK_PERIOD = {
    id: 1,
    period_start: '2026-06-01',
    period_end: '2026-06-15',
};

const MOCK_REQUESTS = [
    {
        id: 1, idacct: 101, name: 'Maria Santos', docnumber: 'CS-2026-0042',
        pic: null, type: 'Change Shift', filter: 'cs', date: '2026-06-10',
        remarks: 'Need to swap to night shift for family emergency.',
        content: '<li>From: Day Shift (8AM–5PM)</li><li>To: Night Shift (10PM–7AM)</li><li>Date: Jun 12, 2026</li>',
        pending: 1, pay_period_status: 0, selected: false, message: '',
        approvers: [{ approver: 101, sub_approver: [], status: 0, date_approve: null }],
    },
    {
        id: 2, idacct: 102, name: 'Juan Dela Cruz', docnumber: 'OT-2026-0087',
        pic: null, type: 'Overtime', filter: 'ot', date: '2026-06-09',
        remarks: 'Project deadline — need 3 extra hours.',
        content: '<li>Date: Jun 11, 2026</li><li>Hours: 3.0 hrs</li><li>Time: 6:00 PM – 9:00 PM</li>',
        pending: 1, pay_period_status: 0, selected: false, message: '',
        approvers: [{ approver: 102, sub_approver: [], status: 0, date_approve: null }],
    },
    {
        id: 3, idacct: 103, name: 'Ana Reyes', docnumber: 'LV-2026-0015',
        pic: null, type: 'Leaves', filter: 'leave', date: '2026-06-08',
        remarks: 'Medical appointment — half-day leave.',
        content: '<li>Leave Type: Sick Leave</li><li>Date: Jun 14, 2026</li><li>Duration: 0.5 day</li>',
        pending: 1, pay_period_status: 0, selected: false, message: '',
        approvers: [{ approver: 103, sub_approver: [], status: 0, date_approve: null }],
    },
    {
        id: 4, idacct: 104, name: 'Carlos Mendoza', docnumber: 'AA-2026-0033',
        pic: null, type: 'Attendance Adjustment', filter: 'aa', date: '2026-06-07',
        remarks: 'Forgot to clock in — was present at 8:05 AM.',
        content: '<li>Date: Jun 6, 2026</li><li>Adjustment: Time In → 8:05 AM</li>',
        pending: 1, pay_period_status: 1, selected: false, message: '',
        approvers: [{ approver: 104, sub_approver: [], status: 0, date_approve: null }],
    },
    {
        id: 5, idacct: 105, name: 'Lisa Tan', docnumber: 'OBT-2026-0009',
        pic: null, type: 'Official Business Trip', filter: 'obt', date: '2026-06-06',
        remarks: 'Client meeting in Cebu — 2 days.',
        content: '<li>Destination: Cebu City</li><li>Duration: Jun 18–19, 2026</li>',
        pending: 0, pay_period_status: 0, selected: false, message: 'Already Approved',
        approvers: [{ approver: 105, sub_approver: [], status: 1, date_approve: '2026-06-06' }],
    },
];

export function useApplicationRequest() {
    const isLoading      = ref(false);
    const filter         = ref('all');
    const selectAll      = ref(false);
    const searchQuery    = ref('');
    const pendingApprovals = ref({ data: [...MOCK_REQUESTS], period: MOCK_PERIOD });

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
                r.remarks.toLowerCase().includes(q),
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

    function toggleAll(checked) {
        selectablePending.value.forEach((item) => { item.selected = checked; });
        selectAll.value = checked;
    }

    function checkIfAllSelected() {
        const total = selectablePending.value.length;
        const checked = selectablePending.value.filter((r) => r.selected).length;
        selectAll.value = total > 0 && checked === total;
    }

    function setFilter(newFilter) {
        filter.value = newFilter;
    }

    async function refresh() {
        isLoading.value = true;
        await new Promise((r) => setTimeout(r, 400));
        isLoading.value = false;
    }

    function approveItems(items, stat, cancelReason = '') {
        const ids = new Set(items.map((i) => i.id));
        pendingApprovals.value.data.forEach((item) => {
            if (!ids.has(item.id)) return;
            item.pending = stat === 1 ? 0 : 0;
            item.message = stat === 1 ? 'Approved' : 'Disapproved';
            item.approvers.forEach((a) => {
                a.status = stat;
                a.date_approve = new Date().toISOString();
            });
            if (stat === 2 && cancelReason) item.cancel_reason = cancelReason;
            item.selected = false;
        });
        selectAll.value = false;
    }

    return {
        isLoading, filter, selectAll, searchQuery, pendingApprovals,
        filteredData, stats, countChecked, selectablePending,
        filterOptions: FILTER_OPTIONS,
        toggleAll, checkIfAllSelected, setFilter, refresh, approveItems,
    };
}
