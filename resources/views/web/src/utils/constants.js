export const APP_CATEGORIES = [
    { type: 'all', shortName: 'All', icon: 'fas fa-th-large' },
    { type: 'cs', shortName: 'Shift', icon: 'fas fa-exchange-alt' },
    { type: 'aa', shortName: 'Adjust', icon: 'fas fa-clock' },
    { type: 'ot', shortName: 'OT', icon: 'fas fa-user-clock' },
    { type: 'obt', shortName: 'OBT', icon: 'fas fa-plane' },
    { type: 'leave', shortName: 'Leave', icon: 'fas fa-calendar-minus' }
];

export const STATUS_OPTIONS = [
    { value: 0, label: 'Pending', icon: 'fas fa-clock', class: 'pending' },
    { value: 1, label: 'Approved', icon: 'fas fa-check', class: 'approved' },
    { value: 2, label: 'Declined', icon: 'fas fa-times', class: 'declined' }
];

export const TYPE_OPTIONS = [
    { value: 'cs', label: 'Shift', icon: 'fas fa-exchange-alt' },
    { value: 'aa', label: 'Adjustment', icon: 'fas fa-clock' },
    { value: 'ot', label: 'OT', icon: 'fas fa-user-clock' },
    { value: 'obt', label: 'OBT', icon: 'fas fa-plane' },
    { value: 'leave', label: 'Leave', icon: 'fas fa-calendar-minus' }
];

export const TYPE_NAMES = {
    cs: 'Change Shift',
    aa: 'Attendance Adjustment',
    ot: 'Overtime',
    obt: 'Official Business Trip',
    leave: 'Leave'
};

export const TYPE_ICONS = {
    cs: 'fas fa-exchange-alt',
    aa: 'fas fa-clock',
    ot: 'fas fa-user-clock',
    obt: 'fas fa-plane',
    leave: 'fas fa-calendar-minus'
};

export const STATUS_CONFIG = {
    0: { class: 'pending', text: 'Pending', icon: 'fas fa-clock', description: 'Awaiting approval' },
    1: { class: 'approved', text: 'Approved', icon: 'fas fa-check-circle', description: 'Request approved' },
    2: { class: 'disapproved', text: 'Disapproved', icon: 'fas fa-times-circle', description: 'Request disapproved' }
};

export const DAILY_STATUS_CONFIG = {
    'W' : { class: 'working', text: 'Working Day', icon: 'fas fa-briefcase' },
    'N' : { class: 'restday', text: 'Rest Day', icon: 'fas fa-couch' },
    'A' : { class: 'absent', text: 'Absent', icon: 'fas fa-user-slash' },
    'H': { class: 'holiday', text: 'Holiday', icon: 'fas fa-star' }
}