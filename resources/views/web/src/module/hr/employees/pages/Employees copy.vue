<script setup>
import { ref, computed } from 'vue'

const emit = defineEmits(['view-profile'])

// State management
const searchQuery = ref('')
const selectedDepartment = ref('')
const selectedStatus = ref('')
const selectedLocation = ref('')
const selectedDateRange = ref('')
const showFilters = ref(false)
const selectedEmployees = ref([])
const currentPage = ref(1)
const itemsPerPage = 8
const viewMode = ref('table') // 'table' or 'grid'
const showActionsMenu = ref(null)

// Filter options
const departments = ['Engineering', 'Design', 'Marketing', 'Sales', 'HR', 'Finance', 'Operations']
const statuses = ['Active', 'On Leave', 'Remote', 'Inactive']
const locations = ['New York', 'San Francisco', 'London', 'Singapore', 'Remote']
const dateRanges = ['Last 30 days', 'Last 90 days', 'Last year', 'All time']

// Mock employee data
const employees = ref([
    {
        id: 1,
        name: 'Sarah Chen',
        avatar: 'SC',
        email: 'sarah.chen@company.com',
        phone: '+1 (555) 123-4567',
        role: 'Senior Software Engineer',
        department: 'Engineering',
        status: 'Active',
        location: 'San Francisco',
        lastActive: '2 hours ago',
        startDate: 'Mar 15, 2022',
        manager: 'David Wilson',
        employeeId: 'EMP-001',
        team: 'Platform',
        bio: 'Passionate about building scalable systems and mentoring junior developers.',
    },
    {
        id: 2,
        name: 'Marcus Johnson',
        avatar: 'MJ',
        email: 'marcus.j@company.com',
        phone: '+1 (555) 234-5678',
        role: 'Product Designer',
        department: 'Design',
        status: 'Active',
        location: 'New York',
        lastActive: '30 min ago',
        startDate: 'Jun 1, 2021',
        manager: 'Emily Rodriguez',
        employeeId: 'EMP-002',
        team: 'Product',
        bio: 'Creating intuitive experiences that delight users.',
    },
    {
        id: 3,
        name: 'Emily Rodriguez',
        avatar: 'ER',
        email: 'emily.r@company.com',
        phone: '+1 (555) 345-6789',
        role: 'Design Lead',
        department: 'Design',
        status: 'Remote',
        location: 'Remote',
        lastActive: '1 hour ago',
        startDate: 'Jan 10, 2020',
        manager: 'James Thompson',
        employeeId: 'EMP-003',
        team: 'Design Systems',
        bio: 'Leading design initiatives and building cohesive design systems.',
    },
    {
        id: 4,
        name: 'David Kim',
        avatar: 'DK',
        email: 'david.kim@company.com',
        phone: '+1 (555) 456-7890',
        role: 'Marketing Manager',
        department: 'Marketing',
        status: 'On Leave',
        location: 'London',
        lastActive: '3 days ago',
        startDate: 'Sep 20, 2021',
        manager: 'Lisa Park',
        employeeId: 'EMP-004',
        team: 'Growth',
        bio: 'Driving brand awareness and customer acquisition strategies.',
    },
    {
        id: 5,
        name: 'Aisha Patel',
        avatar: 'AP',
        email: 'aisha.p@company.com',
        phone: '+1 (555) 567-8901',
        role: 'Sales Representative',
        department: 'Sales',
        status: 'Active',
        location: 'Singapore',
        lastActive: '5 min ago',
        startDate: 'Feb 14, 2023',
        manager: 'Michael Brown',
        employeeId: 'EMP-005',
        team: 'Enterprise',
        bio: 'Building relationships and closing deals across APAC region.',
    },
    {
        id: 6,
        name: 'James Thompson',
        avatar: 'JT',
        email: 'james.t@company.com',
        phone: '+1 (555) 678-9012',
        role: 'VP of Design',
        department: 'Design',
        status: 'Active',
        location: 'New York',
        lastActive: '15 min ago',
        startDate: 'Aug 5, 2019',
        manager: 'CEO',
        employeeId: 'EMP-006',
        team: 'Executive',
        bio: 'Shaping the visual identity and user experience of our products.',
    },
    {
        id: 7,
        name: 'Lisa Park',
        avatar: 'LP',
        email: 'lisa.park@company.com',
        phone: '+1 (555) 789-0123',
        role: 'CMO',
        department: 'Marketing',
        status: 'Active',
        location: 'San Francisco',
        lastActive: '1 hour ago',
        startDate: 'Apr 12, 2018',
        manager: 'CEO',
        employeeId: 'EMP-007',
        team: 'Executive',
        bio: 'Leading global marketing strategy and brand development.',
    },
    {
        id: 8,
        name: 'Robert Garcia',
        avatar: 'RG',
        email: 'robert.g@company.com',
        phone: '+1 (555) 890-1234',
        role: 'DevOps Engineer',
        department: 'Engineering',
        status: 'Inactive',
        location: 'Remote',
        lastActive: '2 weeks ago',
        startDate: 'Nov 30, 2022',
        manager: 'Sarah Chen',
        employeeId: 'EMP-008',
        team: 'Infrastructure',
        bio: 'Streamlining deployment pipelines and infrastructure management.',
    },
    {
        id: 9,
        name: 'Nina Williams',
        avatar: 'NW',
        email: 'nina.w@company.com',
        phone: '+1 (555) 901-2345',
        role: 'HR Specialist',
        department: 'HR',
        status: 'Active',
        location: 'New York',
        lastActive: '45 min ago',
        startDate: 'Jul 8, 2021',
        manager: 'HR Director',
        employeeId: 'EMP-009',
        team: 'People Ops',
        bio: 'Fostering a positive workplace culture and employee development.',
    },
    {
        id: 10,
        name: 'Alex Turner',
        avatar: 'AT',
        email: 'alex.t@company.com',
        phone: '+1 (555) 012-3456',
        role: 'Financial Analyst',
        department: 'Finance',
        status: 'Active',
        location: 'London',
        lastActive: '3 hours ago',
        startDate: 'Oct 25, 2020',
        manager: 'CFO',
        employeeId: 'EMP-010',
        team: 'FP&A',
        bio: 'Providing financial insights to drive strategic decisions.',
    },
    {
        id: 11,
        name: 'Michelle Lee',
        avatar: 'ML',
        email: 'michelle.l@company.com',
        phone: '+1 (555) 111-2222',
        role: 'UX Researcher',
        department: 'Design',
        status: 'Active',
        location: 'San Francisco',
        lastActive: '20 min ago',
        startDate: 'May 3, 2022',
        manager: 'Emily Rodriguez',
        employeeId: 'EMP-011',
        team: 'Research',
        bio: 'Uncovering user needs through qualitative and quantitative research.',
    },
    {
        id: 12,
        name: 'Chris Anderson',
        avatar: 'CA',
        email: 'chris.a@company.com',
        phone: '+1 (555) 333-4444',
        role: 'Backend Developer',
        department: 'Engineering',
        status: 'Remote',
        location: 'Remote',
        lastActive: '10 min ago',
        startDate: 'Dec 12, 2021',
        manager: 'Sarah Chen',
        employeeId: 'EMP-012',
        team: 'API',
        bio: 'Building robust and scalable backend services.',
    },
])

// Computed values
const totalEmployees = computed(() => employees.value.length)

const activeEmployees = computed(() => employees.value.filter(e => e.status === 'Active').length)

const filteredEmployees = computed(() => {
    return employees.value.filter(emp => {
        const matchesSearch = !searchQuery.value ||
            emp.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            emp.email.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            emp.role.toLowerCase().includes(searchQuery.value.toLowerCase())
        const matchesDept = !selectedDepartment.value || emp.department === selectedDepartment.value
        const matchesStatus = !selectedStatus.value || emp.status === selectedStatus.value
        const matchesLocation = !selectedLocation.value || emp.location === selectedLocation.value
        return matchesSearch && matchesDept && matchesStatus && matchesLocation
    })
})

const paginatedEmployees = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage
    return filteredEmployees.value.slice(start, start + itemsPerPage)
})

const totalPages = computed(() => Math.ceil(filteredEmployees.value.length / itemsPerPage))

const allSelected = computed(() => {
    return paginatedEmployees.value.length > 0 &&
        paginatedEmployees.value.every(emp => selectedEmployees.value.includes(emp.id))
})

const someSelected = computed(() => {
    return selectedEmployees.value.length > 0 && !allSelected.value
})

const activeFiltersCount = computed(() => {
    let count = 0
    if (selectedDepartment.value) count++
    if (selectedStatus.value) count++
    if (selectedLocation.value) count++
    if (selectedDateRange.value) count++
    return count
})

// Methods
const toggleSelectAll = () => {
    if (allSelected.value) {
        selectedEmployees.value = []
    } else {
        selectedEmployees.value = paginatedEmployees.value.map(emp => emp.id)
    }
}

const toggleEmployee = (id) => {
    const idx = selectedEmployees.value.indexOf(id)
    if (idx > -1) {
        selectedEmployees.value.splice(idx, 1)
    } else {
        selectedEmployees.value.push(id)
    }
}

const openEmployeeDetail = (employee) => {
    emit('view-profile', employee)
}

const clearFilters = () => {
    selectedDepartment.value = ''
    selectedStatus.value = ''
    selectedLocation.value = ''
    selectedDateRange.value = ''
    searchQuery.value = ''
    currentPage.value = 1
}

const toggleActionsMenu = (id) => {
    showActionsMenu.value = showActionsMenu.value === id ? null : id
}

const getStatusStyles = (status) => {
    const styles = {
        'Active': { bg: 'bg-emerald-50 dark:bg-emerald-900/50', text: 'text-emerald-700 dark:text-emerald-400', dot: 'bg-emerald-500' },
        'On Leave': { bg: 'bg-amber-50 dark:bg-amber-900/50', text: 'text-amber-700 dark:text-amber-400', dot: 'bg-amber-500' },
        'Remote': { bg: 'bg-sky-50 dark:bg-sky-900/50', text: 'text-sky-700 dark:text-sky-400', dot: 'bg-sky-500' },
        'Inactive': { bg: 'bg-slate-100 dark:bg-slate-800', text: 'text-slate-500 dark:text-slate-400', dot: 'bg-slate-400' },
    }
    return styles[status] || styles['Active']
}

const getAvatarColor = (name) => {
    const colors = [
        'from-teal-400 to-teal-600',
        'from-emerald-400 to-emerald-600',
        'from-cyan-400 to-cyan-600',
        'from-slate-400 to-slate-600',
        'from-violet-400 to-violet-600',
    ]
    const index = name.charCodeAt(0) % colors.length
    return colors[index]
}

// Close actions menu when clicking outside
const handleClickOutside = () => {
    showActionsMenu.value = null
}
</script>

<template>
    <div class="relative" @click="handleClickOutside">
        <!-- Breadcrumbs -->
        <nav class="mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">HR</a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-medium">Employees</span>
                </li>
            </ol>
        </nav>

        <!-- Page Header -->
        <header class="mb-8">
            <div class="flex flex-col gap-6">
                <!-- Title Row -->
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-4">
                            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
                                Employee Directory
                            </h1>
                        </div>
                        <p class="text-slate-500 dark:text-slate-400 max-w-xl">
                            View and manage all team members across your organization. Track status, departments, and
                            performance.
                        </p>
                    </div>

                    <!-- Primary Actions -->
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <button class="btn-secondary gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            Import
                        </button>
                        <button class="btn-primary gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add Employee
                        </button>
                    </div>
                </div>

                <!-- Stats Row -->
                <div
                    class="flex flex-wrap items-center gap-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ totalEmployees }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Total Employees</p>
                        </div>
                    </div>

                    <div class="w-px h-10 bg-slate-200 dark:bg-slate-700 hidden sm:block" />

                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ activeEmployees }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Active</p>
                        </div>
                    </div>

                    <div class="w-px h-10 bg-slate-200 dark:bg-slate-700 hidden sm:block" />

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-sky-50 dark:bg-sky-900/50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{employees.filter(e =>
                                e.status === 'Remote').length}}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Remote</p>
                        </div>
                    </div>

                    <div class="w-px h-10 bg-slate-200 dark:bg-slate-700 hidden md:block" />

                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                            <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{new Set(employees.map(e =>
                                e.department)).size}}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Departments</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Filter Bar -->
        <div
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm mb-6 overflow-hidden">
            <div class="p-4 lg:p-5">
                <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-sm">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input v-model="searchQuery" type="search" placeholder="Search employees..."
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:bg-white dark:focus:bg-slate-800 transition-all duration-200" />
                    </div>

                    <!-- Filter Dropdowns -->
                    <div class="hidden lg:flex items-center gap-3 flex-1">
                        <div class="relative">
                            <select v-model="selectedDepartment"
                                class="appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:bg-white dark:focus:bg-slate-800 transition-all cursor-pointer min-w-[140px]">
                                <option value="">Department</option>
                                <option v-for="dept in departments" :key="dept" :value="dept">{{ dept }}</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative">
                            <select v-model="selectedStatus"
                                class="appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:bg-white dark:focus:bg-slate-800 transition-all cursor-pointer min-w-[120px]">
                                <option value="">Status</option>
                                <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative">
                            <select v-model="selectedLocation"
                                class="appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:bg-white dark:focus:bg-slate-800 transition-all cursor-pointer min-w-[140px]">
                                <option value="">Location</option>
                                <option v-for="loc in locations" :key="loc" :value="loc">{{ loc }}</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative">
                            <select v-model="selectedDateRange"
                                class="appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:bg-white dark:focus:bg-slate-800 transition-all cursor-pointer min-w-[130px]">
                                <option value="">Date Hired</option>
                                <option v-for="range in dateRanges" :key="range" :value="range">{{ range }}</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>

                    <!-- Right Actions -->
                    <div class="flex items-center gap-2 ml-auto">
                        <!-- Mobile Filter Button -->
                        <button @click.stop="showFilters = !showFilters" :class="[
                            'lg:hidden inline-flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                            activeFiltersCount > 0
                                ? 'bg-teal-50 text-teal-700'
                                : 'bg-slate-50 text-slate-600 hover:bg-slate-100'
                        ]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filters
                            <span v-if="activeFiltersCount > 0"
                                class="w-5 h-5 rounded-full bg-teal-600 text-white text-xs flex items-center justify-center">
                                {{ activeFiltersCount }}
                            </span>
                        </button>

                        <!-- Clear Filters -->
                        <button v-if="activeFiltersCount > 0" @click="clearFilters"
                            class="text-sm text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 font-medium px-2">
                            Clear
                        </button>

                        <div class="hidden md:block w-px h-6 bg-slate-200 dark:bg-slate-700 mx-1" />

                        <!-- View Toggle -->
                        <div class="hidden md:flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-800 rounded-lg">
                            <button @click="viewMode = 'table'" :class="[
                                'p-1.5 rounded-md transition-all',
                                viewMode === 'table' ? 'bg-white dark:bg-slate-700 text-slate-700 dark:text-white shadow-sm' : 'text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300'
                            ]" aria-label="Table view">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                            </button>
                            <button @click="viewMode = 'grid'" :class="[
                                'p-1.5 rounded-md transition-all',
                                viewMode === 'grid' ? 'bg-white dark:bg-slate-700 text-slate-700 dark:text-white shadow-sm' : 'text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300'
                            ]" aria-label="Grid view">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Filters Expanded -->
                <Transition enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in" leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-2">
                    <div v-if="showFilters" class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 lg:hidden">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="relative">
                                <select v-model="selectedDepartment"
                                    class="w-full appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300">
                                    <option value="">Department</option>
                                    <option v-for="dept in departments" :key="dept" :value="dept">{{ dept }}</option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <div class="relative">
                                <select v-model="selectedStatus"
                                    class="w-full appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300">
                                    <option value="">Status</option>
                                    <option v-for="status in statuses" :key="status" :value="status">{{ status }}
                                    </option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <div class="relative">
                                <select v-model="selectedLocation"
                                    class="w-full appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300">
                                    <option value="">Location</option>
                                    <option v-for="loc in locations" :key="loc" :value="loc">{{ loc }}</option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <div class="relative">
                                <select v-model="selectedDateRange"
                                    class="w-full appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-800 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300">
                                    <option value="">Date Hired</option>
                                    <option v-for="range in dateRanges" :key="range" :value="range">{{ range }}</option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </Transition>
            </div>

            <!-- Bulk Action Bar -->
            <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0"
                enter-to-class="opacity-100" leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100" leave-to-class="opacity-0">
                <div v-if="selectedEmployees.length > 0"
                    class="px-4 lg:px-5 py-3 bg-gradient-to-r from-teal-50 to-emerald-50 dark:from-teal-900/30 dark:to-emerald-900/30 border-t border-teal-100 dark:border-teal-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-teal-600 text-white text-sm font-semibold flex items-center justify-center">
                            {{ selectedEmployees.length }}
                        </div>
                        <span class="text-sm font-medium text-teal-800 dark:text-teal-300">
                            employee{{ selectedEmployees.length > 1 ? 's' : '' }} selected
                        </span>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/60 dark:hover:bg-slate-700 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Export
                        </button>
                        <button
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/60 dark:hover:bg-slate-700 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Message
                        </button>
                        <button
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                            Deactivate
                        </button>
                        <div class="w-px h-6 bg-teal-200 dark:bg-teal-700 mx-1 hidden sm:block" />
                        <button @click="selectedEmployees = []"
                            class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 px-2">
                            Clear selection
                        </button>
                    </div>
                </div>
            </Transition>
        </div>

        <!-- Table View (Desktop) -->
        <div v-if="viewMode === 'table'"
            class="hidden md:block bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-700/50">
                            <th class="text-left py-4 px-5 w-12">
                                <input type="checkbox" :checked="allSelected" :indeterminate="someSelected"
                                    @change="toggleSelectAll"
                                    class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 focus:ring-offset-0 dark:focus:ring-offset-slate-800 cursor-pointer dark:bg-slate-700"
                                    aria-label="Select all employees" />
                            </th>
                            <th
                                class="text-left py-4 px-5 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Employee
                            </th>
                            <th
                                class="text-left py-4 px-5 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Department
                            </th>
                            <th
                                class="text-left py-4 px-5 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Status
                            </th>
                            <th
                                class="text-left py-4 px-5 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Location
                            </th>
                            <th
                                class="text-left py-4 px-5 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Last Active
                            </th>
                            <th class="text-right py-4 px-5 w-20">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        <tr v-for="employee in paginatedEmployees" :key="employee.id"
                            @click="emit('view-profile', employee)" :class="[
                                'group cursor-pointer transition-all duration-150',
                                selectedEmployees.includes(employee.id)
                                    ? 'bg-teal-50/40 dark:bg-teal-900/20'
                                    : 'hover:bg-slate-50/80 dark:hover:bg-slate-700/50'
                            ]">
                            <td class="py-4 px-5" @click.stop>
                                <input type="checkbox" :checked="selectedEmployees.includes(employee.id)"
                                    @change="toggleEmployee(employee.id)"
                                    class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 focus:ring-offset-0 dark:focus:ring-offset-slate-800 cursor-pointer dark:bg-slate-700"
                                    :aria-label="`Select ${employee.name}`" />
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-4">
                                    <div
                                        :class="['w-10 h-10 rounded-full bg-gradient-to-br flex items-center justify-center text-white font-semibold text-sm flex-shrink-0 ring-2 ring-white dark:ring-slate-800 shadow-sm', getAvatarColor(employee.name)]">
                                        {{ employee.avatar }}
                                    </div>
                                    <div class="min-w-0">
                                        <p
                                            class="text-sm font-semibold text-slate-900 dark:text-white truncate group-hover:text-teal-700 dark:group-hover:text-teal-400 transition-colors">
                                            {{ employee.name }}
                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ employee.role
                                            }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                        {{ employee.department }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <span
                                    :class="['inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium', getStatusStyles(employee.status).bg, getStatusStyles(employee.status).text]">
                                    <span :class="['w-1.5 h-1.5 rounded-full', getStatusStyles(employee.status).dot]" />
                                    {{ employee.status }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-1.5 text-sm text-slate-600 dark:text-slate-400">
                                    <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ employee.location }}
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <span class="text-sm text-slate-500 dark:text-slate-400">{{ employee.lastActive
                                    }}</span>
                            </td>
                            <td class="py-4 px-5 text-right" @click.stop>
                                <div class="relative inline-block">
                                    <button @click.stop="toggleActionsMenu(employee.id)"
                                        class="p-2 text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors opacity-0 group-hover:opacity-100 focus:opacity-100"
                                        :aria-expanded="showActionsMenu === employee.id" aria-label="Actions menu">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                        </svg>
                                    </button>

                                    <!-- Actions Dropdown -->
                                    <Transition enter-active-class="transition duration-100 ease-out"
                                        enter-from-class="opacity-0 scale-95" enter-to-class="opacity-100 scale-100"
                                        leave-active-class="transition duration-75 ease-in"
                                        leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
                                        <div v-if="showActionsMenu === employee.id"
                                            class="absolute right-0 top-full mt-1 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 py-1 z-20">
                                            <button @click="emit('view-profile', employee)"
                                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                View Profile
                                            </button>
                                            <button
                                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit Details
                                            </button>
                                            <button
                                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                Send Message
                                            </button>
                                            <div class="my-1 border-t border-slate-100 dark:border-slate-700" />
                                            <button
                                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                </svg>
                                                Deactivate
                                            </button>
                                        </div>
                                    </Transition>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Grid View (Desktop) -->
        <div v-if="viewMode === 'grid'" class="hidden md:grid grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-4">
            <article v-for="employee in paginatedEmployees" :key="employee.id" @click="emit('view-profile', employee)"
                :class="[
                    'group bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 p-5 cursor-pointer transition-all duration-200 hover:shadow-lg hover:border-slate-300/80 dark:hover:border-slate-600 hover:-translate-y-0.5',
                    selectedEmployees.includes(employee.id) ? 'ring-2 ring-teal-500 border-teal-200 dark:border-teal-600' : ''
                ]">
                <div class="flex items-start justify-between mb-4">
                    <input type="checkbox" :checked="selectedEmployees.includes(employee.id)"
                        @change.stop="toggleEmployee(employee.id)" @click.stop
                        class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 dark:bg-slate-700"
                        :aria-label="`Select ${employee.name}`" />
                    <span
                        :class="['inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-medium', getStatusStyles(employee.status).bg, getStatusStyles(employee.status).text]">
                        <span :class="['w-1.5 h-1.5 rounded-full', getStatusStyles(employee.status).dot]" />
                        {{ employee.status }}
                    </span>
                </div>

                <div class="text-center mb-4">
                    <div
                        :class="['w-16 h-16 mx-auto rounded-full bg-gradient-to-br flex items-center justify-center text-white font-bold text-xl ring-4 ring-white dark:ring-slate-800 shadow-md', getAvatarColor(employee.name)]">
                        {{ employee.avatar }}
                    </div>
                    <h3
                        class="mt-3 text-base font-semibold text-slate-900 dark:text-white group-hover:text-teal-700 dark:group-hover:text-teal-400 transition-colors">
                        {{ employee.name }}
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ employee.role }}</p>
                </div>

                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between py-2 border-t border-slate-100 dark:border-slate-700">
                        <span class="text-slate-500 dark:text-slate-400">Department</span>
                        <span class="font-medium text-slate-700 dark:text-slate-300">{{ employee.department }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-t border-slate-100 dark:border-slate-700">
                        <span class="text-slate-500 dark:text-slate-400">Location</span>
                        <span class="font-medium text-slate-700 dark:text-slate-300">{{ employee.location }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-t border-slate-100 dark:border-slate-700">
                        <span class="text-slate-500 dark:text-slate-400">Last active</span>
                        <span class="text-slate-500 dark:text-slate-400">{{ employee.lastActive }}</span>
                    </div>
                </div>
            </article>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden space-y-3">
            <article v-for="employee in paginatedEmployees" :key="employee.id" @click="emit('view-profile', employee)"
                :class="[
                    'bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 p-4 cursor-pointer transition-all active:scale-[0.99]',
                    selectedEmployees.includes(employee.id) ? 'ring-2 ring-teal-500 border-teal-200 dark:border-teal-600 bg-teal-50/20 dark:bg-teal-900/20' : ''
                ]">
                <div class="flex items-start gap-4">
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <input type="checkbox" :checked="selectedEmployees.includes(employee.id)"
                            @change.stop="toggleEmployee(employee.id)" @click.stop
                            class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 dark:bg-slate-700" />
                        <div
                            :class="['w-12 h-12 rounded-full bg-gradient-to-br flex items-center justify-center text-white font-semibold shadow-sm', getAvatarColor(employee.name)]">
                            {{ employee.avatar }}
                        </div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ employee.name }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ employee.role }}</p>
                            </div>
                            <span
                                :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium flex-shrink-0', getStatusStyles(employee.status).bg, getStatusStyles(employee.status).text]">
                                <span :class="['w-1.5 h-1.5 rounded-full', getStatusStyles(employee.status).dot]" />
                                {{ employee.status }}
                            </span>
                        </div>

                        <div
                            class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                {{ employee.department }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                </svg>
                                {{ employee.location }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ employee.lastActive }}
                            </span>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Empty State -->
        <div v-if="filteredEmployees.length === 0"
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 p-12 text-center">
            <div
                class="w-16 h-16 mx-auto rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-1">No employees found</h3>
            <p class="text-slate-500 dark:text-slate-400 mb-4">Try adjusting your filters or search query</p>
            <button @click="clearFilters" class="btn-secondary">
                Clear all filters
            </button>
        </div>

        <!-- Pagination -->
        <div v-if="filteredEmployees.length > 0"
            class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 p-4">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Showing
                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ (currentPage - 1) * itemsPerPage + 1
                    }}</span>
                to
                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ Math.min(currentPage * itemsPerPage,
                    filteredEmployees.length) }}</span>
                of
                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ filteredEmployees.length }}</span>
                employees
            </p>

            <nav class="flex items-center gap-1" aria-label="Pagination">
                <button @click="currentPage = Math.max(1, currentPage - 1)" :disabled="currentPage === 1"
                    class="p-2 text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent dark:disabled:hover:bg-transparent disabled:hover:text-slate-400 dark:disabled:hover:text-slate-500 transition-colors"
                    aria-label="Previous page">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <div class="flex items-center gap-1">
                    <template v-for="page in totalPages" :key="page">
                        <button
                            v-if="page === 1 || page === totalPages || (page >= currentPage - 1 && page <= currentPage + 1)"
                            @click="currentPage = page" :class="[
                                'min-w-[36px] h-9 text-sm font-medium rounded-lg transition-all',
                                currentPage === page
                                    ? 'bg-teal-600 text-white shadow-sm'
                                    : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
                            ]" :aria-current="currentPage === page ? 'page' : undefined">
                            {{ page }}
                        </button>
                        <span v-else-if="page === currentPage - 2 || page === currentPage + 2"
                            class="px-1 text-slate-400 dark:text-slate-500">
                            ...
                        </span>
                    </template>
                </div>

                <button @click="currentPage = Math.min(totalPages, currentPage + 1)"
                    :disabled="currentPage === totalPages"
                    class="p-2 text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent dark:disabled:hover:bg-transparent disabled:hover:text-slate-400 dark:disabled:hover:text-slate-500 transition-colors"
                    aria-label="Next page">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </nav>
        </div>

    </div>
</template>
