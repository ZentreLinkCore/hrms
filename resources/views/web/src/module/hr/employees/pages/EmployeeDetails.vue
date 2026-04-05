<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <!-- Loading Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading Profile..." />

        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">

        <!-- Back Navigation -->
        <div class="mb-6">
            <button @click="emit('back')"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors group">
                <i class="fa fa-arrow-left w-5 h-5 transition-transform group-hover:-translate-x-1"></i>
                Back to Employee List
            </button>
        </div>

        <!-- Profile Header Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden mb-6">
            <!-- Gradient Banner -->
            <div class="h-32 bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600 relative">
                <div
                    class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50">
                </div>

                <!-- Action buttons -->
                <div class="absolute top-4 right-4 flex items-center gap-2">
                    <button
                        class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                        <i class="fa fa-pencil-alt text-lg"></i>
                    </button>
                    <button
                        class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                        <i class="fa fa-ellipsis-v text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="px-6 pb-6">
                <div class="flex flex-col lg:flex-row lg:items-end gap-6 -mt-16 relative">
                    <!-- Avatar -->
                    <div class="flex-shrink-0">
                        <div
                            :class="['w-32 h-32 rounded-2xl bg-gradient-to-br flex items-center justify-center text-white text-4xl font-bold ring-4 ring-white dark:ring-slate-800 shadow-xl', getAvatarColor(data.employee?.fname + ' ' + data.employee?.lname)]">
                            {{ getInitials(data.employee?.fullname) }}
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="flex-1 pt-4 lg:pt-0 lg:pb-2">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-3 mb-1">
                                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{
                                        data.employee?.fullname }}
                                    </h1>
                                    <span
                                        :class="['inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold', getStatusConfig(data.employee?.status_str).light, getStatusConfig(data.employee?.status_str).border]">
                                        <span
                                            :class="['w-2 h-2 rounded-full', getStatusConfig(data.employee?.status_str).bg]"></span>
                                        <span :class="getStatusConfig(data.employee?.status_str).text">{{
                                            data.employee?.status_str
                                        }}</span>
                                    </span>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 font-medium">{{ data.employee?.position }}
                                </p>
                                <div
                                    class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-sm text-slate-500 dark:text-slate-400">
                                    <span class="flex items-center gap-1.5">
                                        <i class="fa fa-building w-4 h-4"></i>
                                        {{ data.employee?.unit }}
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <i class="fa fa-map-marker-alt w-4 h-4"></i>
                                        {{ data.employee?.address }}
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <i class="fa fa-id-badge w-4 h-4"></i>
                                        {{ data.employee?.empid }}
                                    </span>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="flex items-center gap-2">
                                <button
                                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl transition-colors">
                                    <i class="fa fa-envelope w-4 h-4"></i>
                                    Message
                                </button>
                                <button
                                    @click="openEditProfileModal"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                                    <i class="fa fa-pencil-alt w-4 h-4"></i>
                                    Edit Profile
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Navigation -->
                <div class="mt-6 border-t border-slate-200 dark:border-slate-700 pt-4">
                    <nav class="flex gap-1 overflow-x-auto pb-1 -mb-px">
                        <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                            'flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-xl whitespace-nowrap transition-all',
                            activeTab === tab.id
                                ? 'bg-cyan-50 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400'
                                : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50'
                        ]">
                            <i :class="['fa', tab.icon, 'w-4 h-4']"></i>
                            {{ tab.label }}
                        </button>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div v-for="stat in quickStats" :key="stat.label"
                class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4">
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1">{{
                    stat.label }}</p>
                <div class="flex items-baseline gap-1">
                    <span :class="[
                        'text-2xl font-bold',
                        stat.color === 'cyan' ? 'text-cyan-600 dark:text-cyan-400' : '',
                        stat.color === 'emerald' ? 'text-emerald-600 dark:text-emerald-400' : '',
                        stat.color === 'amber' ? 'text-amber-600 dark:text-amber-400' : '',
                        stat.color === 'violet' ? 'text-violet-600 dark:text-violet-400' : '',
                    ]">{{ stat.value }}</span>
                    <span class="text-sm text-slate-400 dark:text-slate-500">{{ stat.suffix }}</span>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Content (2/3) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Overview Tab -->
                <template v-if="activeTab === 'overview'">
                    <!-- Employment Summary Card -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                                <i class="fa fa-briefcase text-cyan-600 dark:text-cyan-400"></i>
                            </div>
                            Employment Summary
                        </h2>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Position</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.position }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Department</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.unit }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Hire Date</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    formatDate(data.employee?.hire_date) }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Employment Type</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.employmentType }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Work Shift</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.wshift }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Company</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.site_info.name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Applications -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 mt-6">
                        <div class="flex items-center justify-between mb-5">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                                    <i class="fa fa-clipboard-list text-violet-600 dark:text-violet-400"></i>
                                </div>
                                Recent Applications
                            </h2>
                            <button class="text-xs font-semibold text-cyan-600 dark:text-cyan-400 hover:underline">View All</button>
                        </div>

                        <div class="space-y-3">
                            <!-- Application Item: Approved -->
                            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="fa fa-calendar-alt text-emerald-600 dark:text-emerald-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Vacation Leave</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Mar 20 – Mar 22, 2025 &bull; 3 days</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Approved
                                </span>
                            </div>

                            <!-- Application Item: Pending -->
                            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                                <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="fa fa-clock text-amber-600 dark:text-amber-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Overtime Request</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Apr 1, 2025 &bull; 3 hrs</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Pending
                                </span>
                            </div>

                            <!-- Application Item: Approved -->
                            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                                <div class="w-10 h-10 rounded-xl bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="fa fa-check-circle text-sky-600 dark:text-sky-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Official Business</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Mar 15, 2025 &bull; Full day</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Approved
                                </span>
                            </div>

                            <!-- Application Item: Rejected -->
                            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                                <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="fa fa-shield-alt text-rose-600 dark:text-rose-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Sick Leave</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Feb 28, 2025 &bull; 1 day</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 dark:bg-rose-900/20 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Rejected
                                </span>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Personal Tab -->
                <template v-if="activeTab === 'personal'">
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                                    <i class="fa fa-user text-violet-600 dark:text-violet-400"></i>
                                </div>
                                Personal Details
                            </h2>
                            <button
                                class="text-sm font-medium text-cyan-600 dark:text-cyan-400 hover:text-cyan-700 dark:hover:text-cyan-300 transition-colors">
                                Edit
                            </button>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4">
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Salutation</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.salutation }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Full Name</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.fname + ' ' + data.employee?.lname }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Nickname</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.nickname }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Gender</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.gender }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Date of Birth</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    formatDate(data.employee?.bdate) }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Age</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    computedAge }} years old </p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Civil Status</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.civil_status }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Nationality</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.nationality_name }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Religion</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.religion }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Blood Type</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.bloodtype }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Dependents</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.birth_place }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Spouse</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.birth_place }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Height</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.height_ft }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Weight</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.weight }} kg</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Place of Birth</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.birth_place }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                     <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                    <i class="fa fa-envelope text-emerald-600 dark:text-emerald-400"></i>
                                </div>
                                Contact Information
                            </h2>

                            <div class="space-y-4">
                                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                    <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                        <i class="fa fa-envelope text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Email</p>
                                        <a :href="`mailto:${data.employee?.email}`" class="text-sm font-semibold text-cyan-600 dark:text-cyan-400 hover:underline">{{ data.employee?.email }}</a>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                    <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                        <i class="fa fa-phone text-green-600 dark:text-green-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Mobile</p>
                                        <a :href="`tel:${data.employee?.contact_number}`" class="text-sm font-semibold text-slate-900 dark:text-white hover:text-cyan-600 dark:hover:text-cyan-400">{{ data.employee?.contact_number }}</a>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                    <div class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center flex-shrink-0">
                                        <i class="fa fa-map-marker-alt text-violet-600 dark:text-violet-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Address</p>
                                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.address }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                                    <i class="fa fa-exclamation-triangle text-red-500"></i>
                                </div>
                                Emergency Contact
                            </h2>

                            <div class="space-y-4">
                                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                    <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                        <i class="fa fa-user text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Name</p>
                                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.emergency_name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                    <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
                                        <i class="fa fa-phone text-green-600 dark:text-green-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Mobile Number</p>
                                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.emergency_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                    <div class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                                        <i class="fa fa-user text-violet-600 dark:text-violet-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Relationship</p>
                                        <a class="text-sm font-semibold text-slate-900 dark:text-white hover:text-cyan-600 dark:hover:text-cyan-400">{{ employeeDetails.contact.emergencyRelation }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Background Tab -->
                <template v-if="activeTab === 'background'">
                    <!-- Work History -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                                    <i class="fa fa-building text-indigo-600 dark:text-indigo-400"></i>
                                </div>
                                Work History
                            </h2>
                            <button @click="openWorkHistoryModal" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/20 hover:bg-indigo-100 transition-all border border-indigo-100 dark:border-indigo-800/50">
                                <i class="fa fa-pencil-alt"></i>
                                Edit
                            </button>
                        </div>

                        <!-- Empty state -->
                        <div v-if="!manualWorkHistory.length" class="flex flex-col items-center justify-center py-10 text-center">
                            <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3 text-slate-400">
                                <i class="fa fa-inbox text-2xl"></i>
                            </div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest italic">No work history recorded</p>
                        </div>

                        <!-- Timeline -->
                        <div v-else class="relative">
                            <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                            <div class="space-y-6">
                                <div v-for="(job, index) in manualWorkHistory" :key="'work'+index" class="relative flex gap-4 group">
                                    <div class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-110" :class="index === 0 ? 'bg-indigo-100 dark:bg-indigo-900/40' : 'bg-slate-100 dark:bg-slate-700'">
                                        <i class="fa fa-briefcase transition-colors" :class="index === 0 ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-400 dark:text-slate-500'"></i>
                                    </div>
                                    <div class="flex-1 pb-2 border border-transparent rounded-xl px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 hover:border-slate-100 dark:hover:border-slate-700 transition-all">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                            <div>
                                                <p class="text-sm font-black text-slate-900 dark:text-white">{{ job.position || '—' }}</p>
                                                <p class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-tight">{{ job.company || '—' }}</p>
                                            </div>
                                            <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap self-start border border-slate-200 dark:border-slate-700 uppercase italic tracking-tighter shadow-sm">
                                                <i class="fa fa-calendar-alt"></i>
                                                {{ job.from || '?' }} — {{ job.to || 'Present' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Educational Background -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 mt-6">
                        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                    <i class="fa fa-graduation-cap text-emerald-600 dark:text-emerald-400"></i>
                                </div>
                                Educational Background
                            </h2>
                            <button @click="openEducationModal" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 hover:bg-emerald-100 transition-all border border-emerald-100 dark:border-emerald-800/50">
                                <i class="fa fa-pencil-alt"></i>
                                Edit
                            </button>
                        </div>

                        <!-- Empty state -->
                        <div v-if="!manualEducation.length" class="flex flex-col items-center justify-center py-10 text-center">
                            <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3 text-slate-400">
                                <i class="fa fa-graduation-cap text-2xl"></i>
                            </div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest italic">No educational background recorded</p>
                        </div>

                        <!-- Timeline -->
                        <div v-else class="relative">
                            <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                            <div class="space-y-6">
                                <div v-for="(edu, index) in manualEducation" :key="'edu'+index" class="relative flex gap-4 group">
                                    <div class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-110" :class="index === 0 ? 'bg-emerald-100 dark:bg-emerald-900/40' : 'bg-slate-100 dark:bg-slate-700'">
                                        <i class="fa fa-graduation-cap transition-colors" :class="index === 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-500'"></i>
                                    </div>
                                    <div class="flex-1 pb-2 border border-transparent rounded-xl px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 hover:border-slate-100 dark:hover:border-slate-700 transition-all">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                            <div>
                                                <p class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ edu.lvl || '—' }}</p>
                                                <p class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase">{{ edu.school || '—' }}</p>
                                            </div>
                                            <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap self-start border border-slate-200 dark:border-slate-700 uppercase italic tracking-tighter shadow-sm">
                                                <i class="fa fa-calendar-alt"></i>
                                                {{ edu.from || '?' }} — {{ edu.to || '?' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Employment Tab -->
                <template v-if="activeTab === 'employment'">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                                <i class="fa fa-briefcase text-indigo-600 dark:text-indigo-400"></i>
                            </div>
                            Employment Details
                        </h2>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4 mb-6">
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Employee Status</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    data.employee?.status_str?.charAt(0).toUpperCase() + data.employee?.status_str?.slice(1)  }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Employee ID</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    data.employee?.empid }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Position</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.position }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Department</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.unit }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Reports To</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.head }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Work Schedule</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.wshift }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Employment Type</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.emptype }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Shift Type</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.wshifttype }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Labor Type</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.labortype }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Hire Date</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    formatDate(data.employee?.hire_date) }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Regularization</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    formatDate(data.employee?.regular_date) }}</p>
                            </div>
                        </div>

                        <!-- Company Location -->
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                                <i class="fa fa-map-marker-alt text-indigo-600 dark:text-indigo-400"></i>
                            </div>
                            Company Location
                        </h2>

                        <div class="grid grid-cols-2 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Company</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    data.employee?.site_info?.name }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Province</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    data.employee?.site_info?.provDesc }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Region</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.site_info?.regDesc }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    City/Municipality</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    data.employee?.site_info?.citymunDesc }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Government IDs -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                <i class="fa fa-id-card text-amber-600 dark:text-amber-400"></i>
                            </div>
                            Government IDs
                        </h2>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                                    <div class="pb-3 sm:pb-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">TIN</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{ data.employee?.tin_no ?? 'N/A' }}</p>
                                    </div>
                                    <div class="sm:pt-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Member Since</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{ data.employee?.tin_date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                                    <div class="pb-3 sm:pb-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">SSS</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{ data.employee?.sss_no ?? 'N/A' }}</p>
                                    </div>
                                    <div class="sm:pt-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Member Since</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{ data.employee?.sss_date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                                    <div class="pb-3 sm:pb-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">PhilHealth</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{ data.employee?.philhealth_no ?? 'N/A' }}</p>
                                    </div>
                                    <div class="sm:pt-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Member Since</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{ data.employee?.philhealth_date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                                    <div class="pb-3 sm:pb-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">PAG-IBIG</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{ data.employee?.hdmf_no ?? 'N/A' }}</p>
                                    </div>
                                    <div class="sm:pt-0">
                                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Member Since</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{ data.employee?.pag_ibig_date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                <i class="fa fa-id-card text-amber-600 dark:text-amber-400"></i>
                            </div>
                            ID Numbers
                        </h2>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    PRC License</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    data.employee?.prc_licence ?? 'N/A' }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Driver's License</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    data.employee?.driver_licence ?? 'N/A' }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Passport Number</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    data.employee?.passport ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Compensation Tab -->
                <template v-if="activeTab === 'compensation'">
                    <div class="space-y-6">
                        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                        <i class="fa fa-money-bill-wave text-emerald-600 dark:text-emerald-400"></i>
                                    </div>
                                    Compensation Details
                                </h2>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                    <i class="fa fa-lock"></i>
                                    Confidential Information
                                </span>
                            </div>

                            <!-- Salary Card -->
                            <div class="bg-gradient-to-br from-emerald-500 to-cyan-600 rounded-2xl p-6 mb-6 text-white shadow-lg shadow-emerald-500/20">
                                <div class="flex items-center justify-between mb-4">
                                    <p class="text-emerald-100 text-sm font-medium">Base Monthly Salary</p>
                                    <div class="flex gap-2">
                                        <button @click="openHistoryModal" class="text-[10px] bg-white/10 hover:bg-white/20 backdrop-blur-md px-2.5 py-1.5 rounded-lg transition-all font-bold flex items-center gap-1.5">
                                            <i class="fa fa-history"></i>
                                            History
                                        </button>
                                        <button @click="toggleInlineSalary" class="text-[10px] bg-white/20 hover:bg-white/30 backdrop-blur-md px-2.5 py-1.5 rounded-lg transition-all font-bold flex items-center gap-1.5">
                                            <i v-if="!isSalaryVisible" class="fa fa-eye"></i>
                                            <i v-else class="fa fa-eye-slash"></i>
                                            {{ isSalaryVisible ? 'Hide' : 'Show' }}
                                        </button>
                                    </div>
                                </div>
                                <p class="text-4xl font-bold mb-4 font-mono tracking-tight">
                                    {{ isSalaryVisible ? (revealedSalary ?? data.employee?.salary ?? employeeDetails.compensation.baseSalary) : '••••••••••' }}
                                </p>
                                <div class="flex items-center gap-4 text-xs text-emerald-100 font-medium">
                                    <span class="bg-white/10 px-2.5 py-1 rounded-lg">Effective: {{ formatDate(data.employee?.salary_effective_date) || 'June 17, 2017' }}</span>
                                    <span>•</span>
                                    <span>Monthly</span>
                                </div>
                            </div>

                            <!-- Payroll Configuration -->
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                                    <span class="w-1 h-4 bg-cyan-500 rounded-full"></span>
                                    Payroll Configuration
                                </h3>
                                <button @click="openPayrollConfigModal" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 hover:bg-cyan-100 transition-all border border-cyan-100 dark:border-cyan-800/50">
                                    <i class="fa fa-pencil-alt"></i>
                                    Edit
                                </button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4">
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Paygroup</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.paygroup || 'Monthlies' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">CBA</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.cba_status || 'Non Member' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Days in a Month</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.days_in_a_month || '26.0833' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Release Through</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.release_through || 'Bank' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Remaining Period</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.remaining_period || '0' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Service Charge</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.sc_stat ? 'Yes' : 'No' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Absences</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.absences || 'N/A' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Lates</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.lates || 'N/A' }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Undertime</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.undertime || 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Manual Compensation & Allowances Group -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Allowances & Benefits -->
                            <div class="space-y-6">
                                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 h-full">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                                            <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                                            Monthly Allowances
                                        </h3>
                                        <button @click="openAllowanceModal" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 hover:bg-emerald-100 transition-all border border-emerald-100 dark:border-emerald-800/50">
                                            <i class="fa fa-pencil-alt"></i>
                                            Edit
                                        </button>
                                    </div>
                                    
                                    <div class="space-y-3">
                                        <div v-for="(allowance, index) in manualAllowances" :key="index"
                                            class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 hover:shadow-md transition-all">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="flex items-center gap-2">
                                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ allowance.type }}</p>
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 uppercase">
                                                        {{ allowance.method }}
                                                    </span>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                                                        ₱{{ allowance.amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div v-for="p in ['1H', '2H']" :key="p" class="flex items-center gap-1.5 opacity-50 transition-opacity" :class="{ 'opacity-100': allowance.period.includes(p) }">
                                                        <div class="w-1.5 h-1.5 rounded-full" :class="allowance.period.includes(p) ? 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' : 'bg-slate-300 dark:bg-slate-700'"></div>
                                                        <span class="text-[10px] font-bold uppercase tracking-wider" :class="allowance.period.includes(p) ? 'text-slate-700 dark:text-slate-300' : 'text-slate-400 font-medium'">
                                                            {{ p }} Deduction
                                                        </span>
                                                    </div>
                                                </div>
                                                <span v-if="allowance.period.length === 0" class="text-[10px] font-bold text-slate-400 italic">No deduction set</span>
                                            </div>
                                        </div>
                                        
                                        <div v-if="manualAllowances.length === 0" class="py-12 text-center border-2 border-dashed border-slate-100 dark:border-slate-800 rounded-2xl">
                                            <p class="text-xs font-medium text-slate-400">No allowances added yet.</p>
                                        </div>
                                    </div>

                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4 mt-8 uppercase tracking-widest flex items-center gap-2">
                                        <span class="w-1 h-4 bg-cyan-500 rounded-full"></span>
                                        Benefits Package
                                    </h3>
                                    <div class="flex flex-wrap gap-2">
                                        <span v-for="benefit in employeeDetails.compensation.benefits" :key="benefit"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-cyan-50 dark:bg-cyan-900/20 text-cyan-700 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-800/50">
                                            <i class="fa fa-check"></i>
                                            {{ benefit }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Manual Settings (SSS, Pagibig, Philhealth) -->
                            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                                        <span class="w-1 h-4 bg-amber-500 rounded-full"></span>
                                        Manual Processing Settings
                                    </h3>
                                    <button @click="openManualCompModal" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-amber-600 bg-amber-50 dark:bg-amber-900/20 hover:bg-amber-100 transition-all border border-amber-100 dark:border-amber-800/50">
                                        <i class="fa fa-pencil-alt"></i>
                                        Edit
                                    </button>
                                </div>
                                <div class="space-y-4">
                                    <div v-for="tag in ['SSS', 'Pag-ibig', 'Philhealth']" :key="tag" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                                        <div class="flex justify-between items-start mb-3">
                                            <p class="text-xs font-bold text-slate-900 dark:text-white">{{ tag }}</p>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400">Default</span>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-[10px] font-bold text-slate-400 uppercase">Period</p>
                                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">No Deduction</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-[10px] font-bold text-slate-400 uppercase">Amount</p>
                                                <p class="text-xs font-bold text-slate-900 dark:text-white">₱0.00</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-900 dark:bg-slate-900/50 border border-slate-800 text-white shadow-xl">
                                        <div class="flex justify-between items-center mb-3">
                                            <p class="text-xs font-bold">Internal Revenue</p>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-cyan-500/20 text-cyan-300">Table-Based</span>
                                        </div>
                                        <div class="space-y-2 text-xs">
                                            <div class="flex justify-between">
                                                <span class="text-slate-400">Deduction Period:</span>
                                                <span class="font-semibold">Is Deducted</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-slate-400">Previous Employer:</span>
                                                <span class="font-semibold text-emerald-400">Yes</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Banking Information Footer -->
                        <div class="bg-gradient-to-r from-slate-50 to-white dark:from-slate-700/30 dark:to-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                                <i class="fa fa-credit-card text-cyan-500"></i>
                                Banking Information
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                        <i class="fa fa-university text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Primary Bank</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ data.employee?.banktype }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                                        <i class="fa fa-check-circle text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Account Number</p>
                                            <button @click="toggleBankAccount"
                                                class="cursor-pointer text-slate-400 hover:text-cyan-500 transition-colors"
                                                :title="isBankAccVisible ? 'Hide account number' : 'Show account number'">
                                                <i :class="isBankAccVisible ? 'fa fa-eye' : 'fa fa-eye-slash'" class="text-xs"></i>
                                            </button>
                                        </div>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono tracking-widest">
                                            {{ isBankAccVisible ? data.employee?.bank_acc_no : maskAccountNumber(data.employee?.bank_acc_no) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                <!-- Leaves Tab -->
                <template v-if="activeTab === 'leaves'">
                    <div class="space-y-6">
                        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm">
                            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                                <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                                        <i class="fa fa-calendar-alt text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    Leaves Entitlement
                                </h2>
                                <button @click="openLeaveModal('new')"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                                    <i class="far fa-plus w-4 h-4"></i>
                                    <span class="hidden lg:inline">Add Leaves</span>
                                </button>
                            </div>

                            <div v-if="isProcessing" class="space-y-3">
                                <!-- Skeleton Cards -->
                                <div v-for="i in data.leaves.data.length" :key="i" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 animate-pulse">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex items-center gap-2">
                                            <div class="h-4 w-24 bg-slate-200 dark:bg-slate-600 rounded"></div>
                                            <div class="h-4 w-16 bg-slate-100 dark:bg-slate-800 rounded"></div>
                                        </div>
                                        <div class="h-4 w-12 bg-slate-100 dark:bg-slate-800 rounded"></div>
                                    </div>
                                    <div class="h-1.5 w-full bg-slate-200 dark:bg-slate-700 rounded-full mb-3"></div>
                                    <div class="flex items-center gap-4 pt-2 border-t border-slate-100 dark:border-slate-700/50">
                                        <div class="h-3 w-20 bg-slate-100 dark:bg-slate-800 rounded"></div>
                                        <div class="h-3 w-20 bg-slate-100 dark:bg-slate-800 rounded"></div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="space-y-3">
                                <div v-for="(leave, index) in data.leaves.data" :key="index"
                                    class="group relative p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 hover:shadow-md hover:border-indigo-200 dark:hover:border-indigo-800/50 transition-all">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-tight">{{ leave.leavetype }}</p>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 border border-indigo-100/50 uppercase italic tracking-tighter">
                                                {{ leave.entitle }} Days Total
                                            </span>
                                        </div>
                                        <div class="text-right">
                                            <div class="flex items-center gap-0.5">
                                                <span class="text-[9px] font-bold text-slate-400 uppercase">Usage</span>
                                                <p class="text-xs font-black text-slate-900 dark:text-white font-mono">
                                                    {{ Math.round((leave.used / leave.entitle) * 100) }}%
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Progress Bar -->
                                    <div class="h-1.5 w-full bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden mb-3">
                                        <div class="h-full bg-indigo-500 transition-all duration-1000 ease-out shadow-[0_0_8px_rgba(99,102,241,0.5)]" 
                                            :style="{ width: (leave.used / leave.entitle) * 100 + '%' }"></div>
                                    </div>

                                    <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/50">
                                        <div class="flex items-center gap-4">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.4)]"></div>
                                                <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                                    Used: <span class="text-rose-600 dark:text-rose-400 font-black italic">{{ leave.used }}d</span>
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.4)]"></div>
                                                <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                                    Balance: <span class="text-emerald-600 dark:text-emerald-400 font-black italic">{{ leave.balance }}d</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 action-menu-container relative">
                                            <span v-if="leave.balance <= 2 && leave.balance > 0 && leave.entitle > 2" class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 text-[9px] font-black uppercase italic tracking-tighter animate-pulse">Running Low</span>
                                            
                                            <!-- Action Menu Trigger -->
                                            <button @click.stop="toggleLeaveActionMenu(index)"
                                                class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-all duration-200 translate-y-0 lg:translate-y-1 lg:group-hover:translate-y-0">
                                                <i class="fa fa-ellipsis-v text-xs"></i>
                                            </button>

                                            <!-- Dropdown Menu -->
                                            <div v-if="activeLeaveActionMenu === index" 
                                                class="absolute right-0 top-full mt-1 w-32 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-200 origin-top-right">
                                                <button @click="openLeaveModal(index)" 
                                                    class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-indigo-600 flex items-center gap-2 transition-colors">
                                                    <i class="fa fa-pencil-alt text-[9px]"></i>
                                                    Update
                                                </button>
                                                <div class="h-px bg-slate-50 dark:bg-slate-700 my-1 mx-2"></div>
                                                <button @click="deleteLeave(index)" 
                                                    class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 flex items-center gap-2 transition-colors">
                                                    <i class="fa fa-trash-alt text-[9px]"></i>
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-if="data.leaves.data.length === 0" class="py-12 text-center border-2 border-dashed border-slate-100 dark:border-slate-800 rounded-2xl">
                                    <p class="text-xs font-medium text-slate-400">No leave entitlements added yet.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Documents Tab -->
                <template v-if="activeTab === 'documents'">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                                    <i class="fa fa-file-alt text-rose-600 dark:text-rose-400"></i>
                                </div>
                                Documents
                            </h2>

                            <button @click="isUploadModalVisible = true"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                                <i class="far fa-plus w-4 h-4"></i>
                                Upload
                            </button>
                        </div>

                        <div class="space-y-3">
                            <div v-for="doc in documents" :key="doc.name"
                                class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-cyan-300 dark:hover:border-cyan-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-all group cursor-pointer">
                                <div
                                    class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="fa fa-file-pdf text-2xl text-red-500"></i>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ doc.name
                                    }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ doc.size }} • {{ doc.date }}
                                    </p>
                                </div>

                                <span
                                    class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">
                                    {{ doc.category }}
                                </span>

                                <div
                                    class="flex items-center gap-1 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                                    <button
                                        class="p-2 text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-900/30 rounded-lg transition-colors">
                                        <i class="fa fa-download"></i>
                                    </button>
                                    <button
                                        class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Right Sidebar (1/3) -->
            <div class="space-y-6">
                <!-- Account Restriction -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa fa-exclamation-triangle w-4 h-4 text-red-500"></i>
                        Account Restriction
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-800/30">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/50 flex flex-shrink-0 items-center justify-center">
                                    <i class="fa fa-pause text-lg text-orange-600 dark:text-orange-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Hold Account</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                :class="restrictionForm.is_hold ? 'bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400' : 'text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800'">
                                {{ restrictionForm.is_hold ? 'Yes' : 'No' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800/30">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-red-100 dark:bg-red-900/50 flex flex-shrink-0 items-center justify-center">
                                    <i class="fa fa-times-circle text-lg text-red-600 dark:text-red-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Suspend Account</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                :class="restrictionForm.is_suspended ? 'bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'">
                                {{ restrictionForm.is_suspended ? 'Yes' : 'No' }}
                            </span>
                        </div>

                        <button @click="openRestrictionModal" class="w-full py-2 flex items-center justify-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/50 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                            <i class="fa fa-cog"></i>
                            Manage Restrictions
                        </button>
                    </div>
                </div>

                <!-- Data Privacy Consent -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa fa-shield-alt w-4 h-4 text-emerald-500"></i>
                        Data Privacy Consent
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700/50"
                            :class="privacyForm.isprivacy ? 'bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800/30' : 'bg-slate-50 dark:bg-slate-900/50'">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg flex flex-shrink-0 items-center justify-center"
                                    :class="privacyForm.isprivacy ? 'bg-emerald-100 dark:bg-emerald-900/50' : 'bg-slate-200 dark:bg-slate-800'">
                                    <i class="fa text-lg" :class="privacyForm.isprivacy ? 'fa-shield-check text-emerald-600 dark:text-emerald-400' : 'fa-shield-alt text-slate-500'"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Consent Status</p>
                                    <p class="text-[10px] text-slate-500 truncate max-w-[120px]">{{ privacyForm.fileName || 'No document uploaded' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                :class="privacyForm.isprivacy ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-400' : 'bg-slate-200 text-slate-500 dark:bg-slate-800 dark:text-slate-400'">
                                {{ privacyForm.isprivacy ? 'Yes' : 'No' }}
                            </span>
                        </div>

                        <button @click="openPrivacyModal" class="w-full py-2 flex items-center justify-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/50 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                            <i class="fa fa-file-alt"></i>
                            Update Consent
                        </button>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa fa-clock w-4 h-4 text-slate-400"></i>
                        Recent Activity
                    </h3>
                    <div class="space-y-4">
                        <div v-for="(activity, index) in activities" :key="index" class="flex items-start gap-3">
                            <div :class="[
                                'w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0',
                                activity.type === 'leave' ? 'bg-amber-100 dark:bg-amber-900/30' : '',
                                activity.type === 'training' ? 'bg-emerald-100 dark:bg-emerald-900/30' : '',
                                activity.type === 'update' ? 'bg-blue-100 dark:bg-blue-900/30' : '',
                                activity.type === 'review' ? 'bg-violet-100 dark:bg-violet-900/30' : '',
                            ]">
                                <i :class="[
                                    'fa',
                                    activity.type === 'leave' ? 'fa-calendar-alt text-amber-600 dark:text-amber-400' : '',
                                    activity.type === 'training' ? 'fa-check-circle text-emerald-600 dark:text-emerald-400' : '',
                                    activity.type === 'update' ? 'fa-pencil-alt text-blue-600 dark:text-blue-400' : '',
                                    activity.type === 'review' ? 'fa-chart-bar text-violet-600 dark:text-violet-400' : '',
                                ]"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-slate-700 dark:text-slate-300">{{ activity.action }}</p>
                                <p class="text-xs text-slate-400 dark:text-slate-500">{{ activity.date }}</p>
                            </div>
                            <span v-if="activity.status === 'pending'"
                                class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                                Pending
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Compensation Center Modal -->
    <Modal v-model:show="isPasswordModalVisible" :dialogClass="`${modalView === 'history' ? 'max-w-2xl' : 'max-w-sm'} transition-all duration-300 ease-in-out`">
        <Transition name="modal-fade" mode="out-in">
            <!-- View: Security Check -->
            <div v-if="modalView === 'verify'" key="verify" class="px-6 py-8 text-center">
                <div class="w-16 h-16 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center mx-auto mb-4 text-amber-600">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                        <i class="fa fa-lock text-amber-600 dark:text-amber-400"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Security Verification</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Sensitive data access requires your administrative password.</p>
                
                <div class="space-y-4">
                    <div class="relative">
                        <input 
                            v-model="verificationPassword"
                            type="password"
                            placeholder="Enter password"
                            class="w-full px-4 py-3 rounded-xl border bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none transition-all text-center font-mono"
                            :class="formErrors.password ? 'border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-emerald-500'"
                            @keyup.enter.prevent="verifyPassword"
                            @input="formErrors.password = ''"
                        >
                        <p v-if="formErrors.password" class="text-[10px] text-red-500 mt-1 font-bold">{{ formErrors.password }}</p>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" @click="isPasswordModalVisible = false; verificationPassword = ''; clearErrors();" 
                            :disabled="isVerifying"
                            class="flex-1 px-4 py-3 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border border-slate-200 dark:border-slate-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Cancel
                        </button>
                        <button type="button" @click="verifyPassword" 
                            :disabled="isVerifying"
                            class="flex-1 px-4 py-3 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                            <i v-if="isVerifying" class="fa fa-spinner animate-spin"></i>
                            <span>{{ isVerifying ? 'Verifying...' : 'Verify' }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- View: Salary History -->
            <div v-else-if="modalView === 'history'" key="history">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                            <i class="fa fa-history text-amber-600 dark:text-amber-400"></i>
                        </div>
                        Salary History
                    </h3>
                    <button type="button" @click="modalView = 'update'" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 border border-cyan-100 dark:border-cyan-800/50 hover:bg-cyan-100 transition-all">
                        <i class="fa fa-plus"></i>
                        Add Entry
                    </button>
                </div>
                
                <div class="px-6 py-6 max-h-[60vh] overflow-y-auto">
                    <div class="space-y-3">
                        <div v-for="(history, index) in salaryHistory" :key="index"
                            class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-all group">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold transition-colors"
                                    :class="history.status === 'Current' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600' : history.status === 'Pending' ? 'bg-amber-100 dark:bg-amber-900/30 text-amber-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-400'">
                                    ₱
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ history.amount }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 group-hover:text-slate-600 transition-colors">{{ history.type }} • {{ history.date }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold tracking-wider uppercase inline-flex items-center gap-1"
                                :class="history.status === 'Current' ? 'bg-emerald-500/10 text-emerald-600' : history.status === 'Pending' ? 'bg-amber-500/10 text-amber-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-400'">
                                <span v-if="history.status === 'Current'" class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span v-else-if="history.status === 'Pending'" class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                {{ history.status }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end bg-slate-50/50 dark:bg-slate-800/50">
                    <button type="button" @click="isPasswordModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Close</button>
                </div>
            </div>

            <!-- View: Update Salary -->
            <div v-else-if="modalView === 'update'" key="update">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fa fa-arrow-up text-cyan-500"></i>
                        New Salary Record
                    </h3>
                    <button type="button" @click="modalView = 'history'" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class="fa fa-times"></i>
                    </button>
                </div>

                <div class="px-6 py-6 space-y-5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">New Base Salary</label>
                        <div class="relative flex items-center w-full">
                            <span class="absolute left-4 z-10 text-slate-400 font-bold pointer-events-none">₱</span>
                            <InputNumber v-model="newSalaryData.amount" inputId="decimal" mode="decimal" locale="en-US" :minFractionDigits="2" :maxFractionDigits="2" 
                                :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                :inputClass="['w-full pl-9 pr-4 py-3 rounded-xl border bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none transition-all', formErrors.amount ? 'border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-cyan-500']" 
                                @input="formErrors.amount = ''"
                            />
                        </div>
                        <p v-if="formErrors.amount" class="text-[10px] text-red-500 mt-1 ml-1 font-bold">{{ formErrors.amount }}</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Effective Date</label>
                        <input v-model="newSalaryData.effectiveDate" type="date" 
                            class="w-full px-4 py-3 rounded-xl border bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none transition-all"
                            :class="formErrors.effectiveDate ? 'border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-cyan-500'"
                            @input="formErrors.effectiveDate = ''"
                        >
                        <p v-if="formErrors.effectiveDate" class="text-[10px] text-red-500 mt-1 ml-1 font-bold">{{ formErrors.effectiveDate }}</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Update Type</label>
                        <select v-model="newSalaryData.type" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500 outline-none transition-all appearance-none cursor-pointer">
                            <option>Annual Increase</option>
                            <option>Performance Adjustment</option>
                            <option>Promotion</option>
                            <option>Regularization</option>
                            <option>Market Adjustment</option>
                        </select>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex flex-col gap-3 bg-slate-50/50 dark:bg-slate-800/50">
                    <p v-if="formErrors.general" class="text-xs text-red-500 font-bold text-center mb-1">{{ formErrors.general }}</p>
                    <div class="flex items-center justify-end gap-3">
                        <button type="button" @click="modalView = 'history'; clearErrors();" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Back</button>
                        <button type="button" @click="submitSalaryUpdate" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/20 transition-all">Save Record</button>
                    </div>
                </div>
            </div>
        </Transition>
    </Modal>

    <!-- Manual Compensation Modal (Dedicated) -->
    <Modal v-model:show="isManualCompModalVisible" dialogClass="max-w-2xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-edit text-amber-500"></i>
                Manual Processing Settings
            </h3>
            <button type="button" @click="isManualCompModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-6 text-left">
            <!-- Tax Section -->
            <div class="p-5 rounded-2xl bg-slate-900 text-white shadow-xl">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-3 bg-cyan-400 rounded-full"></span>
                        Internal Revenue (Tax)
                    </h4>
                    <select v-model="manualCompData.ir.type" class="bg-white/10 border border-white/20 rounded-lg px-2 py-1 text-[10px] font-bold outline-none focus:ring-1 focus:ring-cyan-400 cursor-pointer">
                        <option class="bg-slate-900">Table-Based</option>
                        <option class="bg-slate-900">Fixed Amount</option>
                        <option class="bg-slate-900">Exempted</option>
                    </select>
                </div>
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-2">Deduction Period</p>
                        <div class="flex gap-2">
                            <button v-for="p in ['1H', '2H']" :key="p" @click="togglePeriod(manualCompData.ir.periods, p)"
                                class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all border"
                                :class="manualCompData.ir.periods.includes(p) ? 'bg-cyan-500 border-cyan-400 text-white' : 'bg-white/5 border-white/10 text-slate-400 hover:bg-white/10'">
                                {{ p }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statutory Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div v-for="(cfg, key) in { sss: 'SSS', pagibig: 'Pag-ibig', philhealth: 'Philhealth' }" :key="key" 
                    class="p-4 rounded-2xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50 hover:border-slate-200 dark:hover:border-slate-700 transition-all">
                    <div class="flex flex-col gap-2 mb-3">
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">{{ cfg }}</h4>
                        <select v-model="manualCompData[key].mode" class="w-full text-[10px] font-bold px-2 py-1.5 rounded bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 outline-none focus:ring-1 focus:ring-amber-500 transition-all cursor-pointer appearance-none">
                            <option>Default</option>
                            <option>Actual</option>
                            <option>Custom</option>
                            <option>Manual</option>
                        </select>
                    </div>
                    
                    <div class="space-y-3 pt-2 border-t border-slate-100 dark:border-slate-700/50">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1.5">Period</p>
                            <div class="flex gap-1.5">
                                <button v-for="p in ['1H', '2H']" :key="p" @click="togglePeriod(manualCompData[key].periods, p)"
                                    class="flex-1 py-1 rounded text-[10px] font-bold transition-all border"
                                    :class="manualCompData[key].periods.includes(p) ? 'bg-slate-900 dark:bg-slate-700 border-slate-900 dark:border-slate-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/50'">
                                    {{ p }}
                                </button>
                            </div>
                        </div>
                        <div :class="{ 'opacity-50 pointer-events-none transition-opacity': manualCompData[key].mode === 'Default' }">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">{{ cfg === 'Pag-ibig' ? 'Pag-IBIG' : cfg }} Amount</p>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none">₱</span>
                                <InputNumber v-model="manualCompData[key].amount" inputId="decimal" mode="decimal" locale="en-US" :minFractionDigits="2" :maxFractionDigits="2" 
                                    :unstyled="true" placeholder="0.00"
                                    :pt="{ root: { class: 'w-full' } }"
                                    inputClass="w-full pl-6 pr-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-amber-500 outline-none transition-all" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Previous Employer Toggle Section -->
            <div class="p-5 rounded-2xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50 mt-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-1">Previous Employer</h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Include payroll data from a previous employer for tax consolidation.</p>
                    </div>
                    <div class="flex gap-1 bg-white dark:bg-slate-800 p-1 rounded-lg border border-slate-200 dark:border-slate-700">
                        <button v-for="opt in [{label: 'No', value: false}, {label: 'Yes', value: true}]" :key="opt.label"
                            @click="manualCompData.previousEmployer.hasPrevious = opt.value"
                            class="px-4 py-1.5 rounded-md text-[10px] font-bold transition-all"
                            :class="manualCompData.previousEmployer.hasPrevious === opt.value ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-400 hover:text-slate-600'">
                            {{ opt.label }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isManualCompModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="isManualCompModalVisible = false" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-lg shadow-amber-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>

    <!-- Subsidiary Modal: Previous Employer Details -->
    <Modal v-model:show="isPreviousEmployerModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-building text-amber-500"></i>
                Previous Employer Details
            </h3>
            <button type="button" @click="isPreviousEmployerModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[80vh] overflow-y-auto space-y-6 text-left">
            <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-900/10 border border-amber-100 dark:border-amber-900/20">
                <p class="text-xs text-amber-700 dark:text-amber-400 font-bold flex items-center gap-2">
                    <i class="fa fa-info-circle"></i>
                    Enter historical payroll data for tax consolidation purposes.
                </p>
            </div>

            <!-- Basic Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <div v-for="field in [{key: 'name', label: 'Employer Name', ph: 'Enter Employer Name'}, {key: 'tin', label: 'TIN ID', ph: '123-456-789'}]" :key="field.key">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">{{ field.label }}</label>
                    <input v-model="manualCompData.previousEmployer[field.key]" type="text" :placeholder="field.ph"
                        class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                </div>
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Registered Address</label>
                        <input v-model="manualCompData.previousEmployer.address" type="text" placeholder="Enter Registered Address"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Zip Code</label>
                        <input v-model="manualCompData.previousEmployer.zipCode" type="text" placeholder="Enter Zip Code"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Financial Summary Grid -->
            <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div v-for="(label, key) in {
                        gross: 'Gross Income',
                        taxable: 'Taxable Income',
                        nonTaxable: 'Non-Taxable Income',
                        additionalExclusion: 'Additional Exclusion',
                        thirteenthMonth: '13th Month Pay',
                        deMinimis: 'De Minimis Benefits',
                        taxWithheld: 'Tax Withheld'
                    }" :key="key">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">{{ label }}</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none">₱</span>
                            <InputNumber v-model="manualCompData.previousEmployer.financials[key]" inputId="decimal" mode="decimal" locale="en-US" :minFractionDigits="2" :maxFractionDigits="2" 
                                :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                inputClass="w-full pl-6 pr-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-amber-500 outline-none transition-all" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isPreviousEmployerModalVisible = false; manualCompData.previousEmployer.hasPrevious = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="isPreviousEmployerModalVisible = false" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-lg shadow-amber-600/20 transition-all">Apply Data</button>
        </div>
    </Modal>

    <!-- Subsidiary Modal: Allowance Management -->
    <Modal v-model:show="isAllowanceModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-coins text-emerald-500"></i>
                Manage Monthly Allowances
            </h3>
            <button type="button" @click="isAllowanceModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">
            <div v-for="(allowance, index) in tempAllowances" :key="index" 
                class="relative p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200/50 dark:hover:shadow-none">
                
                <div class="grid grid-cols-12 gap-4 items-end">
                    <!-- Column 1: Type -->
                    <div class="col-span-4">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Allowance Type</label>
                        <select v-model="allowance.type" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="" disabled>Select Type</option>
                            <option v-for="opt in ['Transportation', 'Meal', 'Communication', 'Clothing', 'Laundry', 'Medical']" :key="opt" :value="opt">{{ opt }}</option>
                        </select>
                    </div>

                    <!-- Column 2: Method -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Method</label>
                        <select v-model="allowance.method" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[10px] font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="Fixed">Fixed</option>
                            <option value="Percentage">Percent</option>
                        </select>
                    </div>

                    <!-- Column 3: Amount -->
                    <div class="col-span-3">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Amount</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none">₱</span>
                            <InputNumber v-model="allowance.amount" inputId="decimal" mode="decimal" locale="en-US" :minFractionDigits="2" :maxFractionDigits="2" 
                                :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                inputClass="w-full pl-6 pr-2 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-emerald-500 outline-none transition-all" />
                        </div>
                    </div>

                    <!-- Column 4: Period Selection -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1 text-center">Period</label>
                        <div class="flex items-center justify-center gap-1 bg-white dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
                            <button v-for="p in ['1H', '2H']" :key="p" 
                                type="button"
                                @click="allowance.period.includes(p) ? allowance.period.splice(allowance.period.indexOf(p),1) : allowance.period.push(p)"
                                class="flex-1 py-1 rounded-lg text-[9px] font-bold transition-all"
                                :class="allowance.period.includes(p) ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                {{ p }}
                            </button>
                        </div>
                    </div>

                    <!-- Column 5: Remove Row -->
                    <div class="col-span-1 pb-1 flex justify-center">
                        <button type="button" @click="removeAllowanceRow(index)" class="p-2 text-slate-300 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-xl transition-all">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="tempAllowances.length === 0" class="py-12 text-center border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-3xl group hover:border-emerald-500 transition-colors cursor-pointer" @click="addAllowanceRow">
                <p class="text-xs font-bold text-slate-400 group-hover:text-emerald-500 transition-colors italic">Click here to add your first allowance</p>
            </div>

            <!-- Add Row Button -->
            <button type="button" @click="addAllowanceRow" class="w-full py-4 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-slate-400 hover:text-emerald-600 hover:border-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-all flex items-center justify-center gap-2">
                <i class="fa fa-plus"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Add New Allowance</span>
            </button>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isAllowanceModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveAllowance" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all">Save All Changes</button>
        </div>
    </Modal>

    <!-- Subsidiary Modal: Leaves Management -->
    <Modal v-model:show="isLeaveModalVisible" dialogClass="max-w-xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-calendar-alt text-indigo-500"></i>
                <span v-if="editingLeaveIndex === 'new'">Add: Leave Entry</span>
                <span v-else-if="editingLeaveIndex !== null">
                    Edit: <span class="text-indigo-600">{{ tempLeaves?.type || 'Leave Entry' }}</span>
                </span>
                <span v-else>Manage Leave Entitlements</span>
            </h3>
            <button type="button" @click="isLeaveModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">

            <!-- Single Edit Mode -->
            <template v-if="editingLeaveIndex !== null">
                <div class="p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-indigo-100 dark:border-indigo-800/50">
                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Leave Type</label>
                            <CSelect 
                                :options="data.options.leaves" 
                                v-model="tempLeaves.idleave" 
                                placeholder="Select Leave" 
                                clearable 
                            />
                        </div>
                        <div class="grid grid-cols-3 gap-4">    
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Entitlement</label>
                                <InputNumber v-model="tempLeaves.entitle" inputId="integeronly" :unstyled="true" placeholder="0"
                                    :pt="{ root: { class: 'w-full' } }"
                                    inputClass="w-full px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-indigo-500 outline-none transition-all text-center font-mono" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Used</label>
                                <div class="px-3 py-2.5 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-xs font-black text-rose-600 dark:text-rose-400 text-center font-mono">
                                    {{ tempLeaves?.used || 0 }}d
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Balance</label>
                                <div class="px-3 py-2.5 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-xs font-black text-emerald-600 dark:text-emerald-400 text-center font-mono">
                                    {{ Math.max(0, (tempLeaves?.entitle || 0) - (tempLeaves?.used || 0)) }}d
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isLeaveModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveLeaves(tempLeaves)" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>



    <!-- Subsidiary Modal: Work History Management -->
    <Modal v-model:show="isWorkHistoryModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-building text-indigo-500"></i>
                Manage Work History
            </h3>
            <button type="button" @click="isWorkHistoryModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">
            <div v-for="(job, index) in tempWorkHistory" :key="index" 
                class="relative p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200/50 dark:hover:shadow-none">
                
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-6 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Company Name</label>
                        <input v-model="job.company" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                    </div>
                    <div class="col-span-6 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Position / Title</label>
                        <input v-model="job.position" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                    </div>
                    <div class="col-span-11 grid grid-cols-2 gap-4 mt-2">
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">From (e.g. June 2018)</label>
                            <input v-model="job.from" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">To (e.g. Present)</label>
                            <input v-model="job.to" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                        </div>
                    </div>
                    <div class="col-span-1 pb-1 flex justify-center items-end">
                        <button type="button" @click="removeWorkHistoryRow(index)" class="p-2.5 text-slate-300 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-xl transition-all">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" @click="addWorkHistoryRow" class="w-full py-4 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-slate-400 hover:text-indigo-600 hover:border-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/10 transition-all flex items-center justify-center gap-2">
                <i class="fa fa-plus"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Add Work Experience</span>
            </button>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isWorkHistoryModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveWorkHistory" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>

    <!-- Subsidiary Modal: Education Management -->
    <Modal v-model:show="isEducationModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-graduation-cap text-emerald-500"></i>
                Manage Educational Background
            </h3>
            <button type="button" @click="isEducationModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">
            <div v-for="(edu, index) in tempEducation" :key="index" 
                class="relative p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200/50 dark:hover:shadow-none">
                
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-7 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Institution / School Name</label>
                        <input v-model="edu.school" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                    </div>
                    <div class="col-span-5 space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Education Level</label>
                        <select v-model="edu.lvl" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="" disabled>Select Level</option>
                            <option v-for="l in ['Elementary', 'Secondary', 'Tertiary', 'Vocational', 'Masteral', 'Doctorate']" :key="l" :value="l">{{ l }}</option>
                        </select>
                    </div>
                    <div class="col-span-11 grid grid-cols-2 gap-4 mt-2">
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">From Year</label>
                            <input v-model="edu.from" type="text" placeholder="e.g. 2012" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">To Year</label>
                            <input v-model="edu.to" type="text" placeholder="e.g. 2016" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all">
                        </div>
                    </div>
                    <div class="col-span-1 pb-1 flex justify-center items-end">
                        <button type="button" @click="removeEducationRow(index)" class="p-2.5 text-slate-300 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-xl transition-all">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" @click="addEducationRow" class="w-full py-4 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-slate-400 hover:text-emerald-600 hover:border-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-all flex items-center justify-center gap-2">
                <i class="fa fa-plus"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Add Educational Record</span>
            </button>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isEducationModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveEducation" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>

    <!-- Subsidiary Modal: Document Upload -->
    <Modal v-model:show="isUploadModalVisible" dialogClass="max-w-xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-cloud-upload-alt text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Upload Document
            </h3>
            <button type="button" @click="isUploadModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 space-y-6">
            <!-- Drag & Drop Zone -->
            <div 
                class="relative border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-3xl p-10 text-center transition-all group hover:border-cyan-500 hover:bg-cyan-50/30 dark:hover:bg-cyan-900/10 cursor-pointer overflow-hidden"
                @click="$refs.fileInput.click()">
                <input type="file" ref="fileInput" class="hidden" @change="handleFileChange">
                <div class="relative z-10">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform group-hover:shadow-xl group-hover:shadow-cyan-500/20 group-hover:bg-white text-slate-400 group-hover:text-cyan-500 border border-slate-100 dark:border-slate-700">
                        <i v-if="!uploadForm.file" class="fa fa-file-alt"></i>
                        <i v-else class="fa fa-check-circle text-cyan-500"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-900 dark:text-white mb-1 uppercase tracking-tight">
                        {{ uploadForm.file ? uploadForm.file.name : 'Select or Drag a Document' }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Supports PDF, PNG, JPG (Max 5MB)</p>
                </div>
                <div v-if="uploadForm.file" class="absolute inset-0 bg-cyan-500/5 backdrop-blur-[1px]"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                <!-- Document Category -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Document Category</label>
                    <select v-model="uploadForm.category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option value="" disabled>Select Category</option>
                        <option v-for="cat in ['Employment Contract', 'Government IDs', 'Educational Records', 'Training Certificates', 'Clearances', 'Medical Records', 'Performance Reviews']" :key="cat" :value="cat">{{ cat }}</option>
                    </select>
                </div>

                <!-- Custom Name -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Display Name (Optional)</label>
                    <input v-model="uploadForm.name" type="text" placeholder="e.g. PhilHealth ID" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all placeholder:text-slate-300 dark:placeholder:text-slate-600">
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isUploadModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveUpload" :disabled="!uploadForm.file || !uploadForm.category" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/20 transition-all disabled:opacity-50 disabled:cursor-not-allowed">Upload Document</button>
        </div>
    </Modal>
    <!-- Main Edit Profile Modal -->
    <Modal v-model:show="isEditProfileModalVisible" dialogClass="max-w-6xl transition-all duration-300 ease-in-out flex flex-col max-h-[calc(100vh-2rem)] md:max-h-[calc(100vh-4rem)]">
        <div class="shrink-0 px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-pencil-alt text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Edit Employee Profile
            </h3>
            <button type="button" @click="isEditProfileModalVisible = false" class="text-slate-400 hover:text-slate-600 hover:rotate-90 transition-all duration-300">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <!-- Tab Navigation -->
        <div class="shrink-0 px-4 md:px-8 border-b border-slate-100 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm z-20">
            <div class="flex items-center gap-4 md:gap-8 overflow-x-auto hide-scrollbar">
                <button v-for="tab in [
                    { id: 'personal', label: 'Personal', icon: 'fa-user' },
                    { id: 'contact', label: 'Contact', icon: 'fa-phone' },
                    { id: 'employment', label: 'Employment', icon: 'fa-briefcase' },
                    { id: 'id', label: 'Identification', icon: 'fa-id-card' }
                ]" :key="tab.id" @click="editModalTab = tab.id" 
                :class="[
                    'py-4 text-xs font-bold uppercase tracking-widest border-b-2 transition-all flex items-center gap-2 whitespace-nowrap shrink-0',
                    editModalTab === tab.id 
                        ? 'text-cyan-600 border-cyan-600' 
                        : 'text-slate-400 border-transparent hover:text-slate-600 hover:border-slate-200'
                ]">
                    <i :class="['fa', tab.icon, 'text-lg']"></i>
                    {{ tab.label }}
                </button>
            </div>
        </div>

        <div class="flex-1 min-h-0 px-4 md:px-8 py-6 md:py-8 overflow-y-auto space-y-8 md:space-y-10 custom-scrollbar scroll-smooth">
            <!-- Section 1: Personal Details -->
            <div v-show="editModalTab === 'personal'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/20 flex items-center justify-center text-cyan-600 dark:text-cyan-400 text-sm font-bold shadow-sm">01</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Personal Information</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Salutation</label>
                        <select v-model="editForm.salutation" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="s in ['Mr.', 'Ms.', 'Mrs.', 'Dr.']" :key="s" :value="s">{{ s }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nickname</label>
                        <input v-model="editForm.nickname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Gender</label>
                        <select v-model="editForm.gender" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Birth Date</label>
                        <input v-model="editForm.bdate" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">First Name</label>
                        <input v-model="editForm.fname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all underline-offset-4">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Middle Name</label>
                        <input v-model="editForm.mname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Last Name</label>
                        <input v-model="editForm.lname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Civil Status</label>
                        <select v-model="editForm.civil_status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="c in ['Single', 'Married', 'Widowed', 'Separated']" :key="c" :value="c">{{ c }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nationality</label>
                        <select v-model="editForm.nationality" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="n in data.options?.nationality" :key="n.id" :value="n.id">{{ n.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Religion</label>
                        <input v-model="editForm.religion" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Blood Type</label>
                        <select v-model="editForm.bloodtype" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="b in ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']" :key="b" :value="b">{{ b }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Height (cm)</label>
                        <InputNumber v-model="editForm.height_ft" :unstyled="true" inputClass="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Weight (kg)</label>
                        <InputNumber v-model="editForm.weight" :unstyled="true" inputClass="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Place of Birth</label>
                        <input v-model="editForm.birth_place" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 2: Contact Details -->
            <div v-show="editModalTab === 'contact'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-sm font-bold shadow-sm">02</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Contact Information</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                        <div class="relative">
                            <i class="fa fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input v-model="editForm.email" type="email" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Mobile Number</label>
                        <div class="relative">
                            <i class="fa fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input v-model="editForm.contact_number" type="tel" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Residential Address</label>
                    <div class="relative">
                        <i class="fa fa-map-marker-alt absolute left-4 top-3 text-slate-400"></i>
                        <textarea v-model="editForm.address" rows="2" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"></textarea>
                    </div>
                </div>
            </div>

            <!-- Section 3: Emergency Contact -->
            <div v-show="editModalTab === 'contact'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center text-rose-600 dark:text-rose-400 text-sm font-bold shadow-sm">03</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Emergency Contact</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Contact Name</label>
                        <input v-model="editForm.emergency_name" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Relationship</label>
                        <input v-model="editForm.emergencyRelation" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Contact Number</label>
                        <input v-model="editForm.emergency_number" type="tel" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 4: Employment Information -->
            <div v-show="editModalTab === 'employment'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-sm font-bold shadow-sm">04</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Employment Details</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Position</label>
                        <select v-model="editForm.pos_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="p in data.options?.position" :key="p.id" :value="p.id">{{ p.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Department</label>
                        <select v-model="editForm.unit_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="u in data.options?.classification" :key="u.id" :value="u.id">{{ u.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Employment Type</label>
                        <select v-model="editForm.emptype_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="e in data.options?.empstat" :key="e.id" :value="e.id">{{ e.text }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Labor Type</label>
                        <select v-model="editForm.laborid" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="l in data.options?.labortypes" :key="l.id" :value="l.id">{{ l.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Work Shift</label>
                        <select v-model="editForm.wshift_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="w in data.options?.wshift" :key="w.id" :value="w.id">{{ w.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Shift Type</label>
                        <select v-model="editForm.wshifttype_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="s in data.options?.shifttype" :key="s.id" :value="s.id">{{ s.text }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Hire Date</label>
                        <input v-model="editForm.hire_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Regularization Date</label>
                        <input v-model="editForm.regular_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 5: Company Location -->
            <div v-show="editModalTab === 'employment'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600 dark:text-amber-400 text-sm font-bold shadow-sm">05</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Company Location</h4>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Assigned Site / Location</label>
                    <select v-model="editForm.site" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all">
                        <option v-for="s in data.options?.site" :key="s.id" :value="s.id">{{ s.text }}</option>
                    </select>
                </div>
            </div>

            <!-- Section 6: Government IDs -->
            <div v-show="editModalTab === 'id'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center text-violet-600 dark:text-violet-400 text-sm font-bold shadow-sm">06</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Statutory IDs & Memberships</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <!-- TIN -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">TIN Number</label>
                            <input v-model="editForm.tin_no" type="text" placeholder="000-000-000-000" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">TIN Date</label>
                            <input v-model="editForm.tin_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                    <!-- SSS -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">SSS Number</label>
                            <input v-model="editForm.sss_no" type="text" placeholder="00-0000000-0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">SSS Date</label>
                            <input v-model="editForm.sss_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                    <!-- PhilHealth -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PhilHealth ID</label>
                            <input v-model="editForm.philhealth_no" type="text" placeholder="00-000000000-0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PhilHealth Date</label>
                            <input v-model="editForm.philhealth_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                    <!-- Pag-IBIG -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pag-IBIG MID</label>
                            <input v-model="editForm.hdmf_no" type="text" placeholder="0000-000000-00" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pag-IBIG Date</label>
                            <input v-model="editForm.pag_ibig_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 7: Professional IDs -->
            <div v-show="editModalTab === 'id'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/20 flex items-center justify-center text-cyan-600 dark:text-cyan-400 text-sm font-bold shadow-sm">07</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Other Identification</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PRC License No.</label>
                        <input v-model="editForm.prc_licence" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Driver's License</label>
                        <input v-model="editForm.driver_licence" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Passport Number</label>
                        <input v-model="editForm.passport" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>
            </div>
        </div>

        <div class="shrink-0 px-4 md:px-8 py-4 md:py-5 border-t border-slate-100 dark:border-slate-800 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <button type="button" @click="isEditProfileModalVisible = false" class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all text-center">Cancel</button>
            <button type="button" @click="saveProfileUpdate" :disabled="isUpdatingProfile" class="w-full sm:w-auto justify-center px-8 py-2.5 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/30 transition-all flex items-center gap-2 active:scale-95 disabled:opacity-70 disabled:cursor-wait font-mono tracking-tighter">
                <i v-if="isUpdatingProfile" class="fa fa-spinner animate-spin"></i>
                {{ isUpdatingProfile ? 'Processing...' : 'Save All Changes' }}
            </button>
        </div>
    </Modal>

    <!-- Account Restriction Modal -->
    <Modal v-model:show="isRestrictionModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                    <i class="fa fa-exclamation-triangle text-red-600 dark:text-red-400"></i>
                </div>
                Account Restrictions
            </h3>
            <button type="button" @click="isRestrictionModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>
        
        <div class="px-6 py-6 space-y-6 bg-white dark:bg-slate-900">
            <p class="text-xs text-slate-500 leading-relaxed">Control employee access to the system. Holding restricts specific actions while suspending completely blocks login.</p>

            <div class="space-y-4">
                <label class="flex items-start gap-4 p-4 rounded-xl border cursor-pointer transition-all"
                    :class="editRestrictionForm.is_hold ? 'border-orange-500 bg-orange-50/50 dark:bg-orange-900/10 dark:border-orange-500/50' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                    <div class="flex items-center h-5 mt-0.5">
                        <input type="checkbox" v-model="editRestrictionForm.is_hold" class="w-4 h-4 rounded border-slate-300 text-orange-600 focus:ring-orange-600 bg-white">
                    </div>
                    <div>
                        <h4 class="text-sm font-bold" :class="editRestrictionForm.is_hold ? 'text-orange-700 dark:text-orange-400' : 'text-slate-900 dark:text-white'">Hold Account</h4>
                        <p class="text-xs mt-1" :class="editRestrictionForm.is_hold ? 'text-orange-600/80 dark:text-orange-400/80' : 'text-slate-500'">Place the employee's account on a temporary hold.</p>
                    </div>
                </label>

                <label class="flex items-start gap-4 p-4 rounded-xl border cursor-pointer transition-all"
                    :class="editRestrictionForm.is_suspended ? 'border-red-500 bg-red-50/50 dark:bg-red-900/10 dark:border-red-500/50' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                    <div class="flex items-center h-5 mt-0.5">
                        <input type="checkbox" v-model="editRestrictionForm.is_suspended" class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-600 bg-white">
                    </div>
                    <div>
                        <h4 class="text-sm font-bold" :class="editRestrictionForm.is_suspended ? 'text-red-700 dark:text-red-400' : 'text-slate-900 dark:text-white'">Suspend Account</h4>
                        <p class="text-xs mt-1" :class="editRestrictionForm.is_suspended ? 'text-red-600/80 dark:text-red-400/80' : 'text-slate-500'">Prevent the employee from logging into any portal permanently or until lifted.</p>
                    </div>
                </label>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isRestrictionModalVisible = false" class="px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">Cancel</button>
            <button type="button" @click="saveRestrictions" :disabled="isUpdatingRestrictions" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 dark:bg-red-600 hover:bg-black dark:hover:bg-red-700 shadow-lg shadow-slate-900/20 dark:shadow-red-900/20 transition-all flex items-center gap-2 disabled:opacity-70">
                <i v-if="isUpdatingRestrictions" class="fa fa-spinner animate-spin"></i>
                Apply Restrictions
            </button>
        </div>
    </Modal>

    <!-- Data Privacy Consent Modal -->
    <Modal v-model:show="isPrivacyModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                    <i class="fa fa-shield-alt text-emerald-600 dark:text-emerald-400"></i>
                </div>
                Data Privacy Consent
            </h3>
            <button type="button" @click="isPrivacyModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>
        
        <div class="px-6 py-6 space-y-6 bg-white dark:bg-slate-900">
            <p class="text-xs text-slate-500 leading-relaxed">Update the employee's Data Privacy Act (DPA) consent status and upload their signed agreement document.</p>

            <div class="space-y-3">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Has Consented?</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all"
                        :class="editPrivacyForm.isprivacy ? 'border-emerald-500 bg-emerald-50/50 dark:bg-emerald-900/10' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                        <input type="radio" v-model="editPrivacyForm.isprivacy" :value="true" class="w-4 h-4 text-emerald-600 focus:ring-emerald-600 border-slate-300 bg-white">
                        <span class="text-sm font-semibold" :class="editPrivacyForm.isprivacy ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-700 dark:text-slate-300'">Yes, Consented</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all"
                        :class="!editPrivacyForm.isprivacy ? 'border-slate-400 bg-slate-50/50 dark:bg-slate-800' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                        <input type="radio" v-model="editPrivacyForm.isprivacy" :value="false" class="w-4 h-4 text-slate-600 focus:ring-slate-600 border-slate-300 bg-white">
                        <span class="text-sm font-semibold" :class="!editPrivacyForm.isprivacy ? 'text-slate-900 dark:text-white' : 'text-slate-700 dark:text-slate-300'">No Consent</span>
                    </label>
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Consent Document (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 dark:border-slate-600 border-dashed rounded-xl hover:border-emerald-500 dark:hover:border-emerald-500 transition-colors bg-slate-50 dark:bg-slate-800/30 cursor-pointer" @click="$refs.privacyFileInput.click()">
                    <div class="space-y-1 text-center">
                        <i class="fa fa-cloud-upload-alt px-3 py-2 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-full text-2xl mb-2 inline-block"></i>
                        <div class="flex text-sm text-slate-600 dark:text-slate-400 justify-center">
                            <span class="relative font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-emerald-500">
                                <span>{{ editPrivacyForm.file ? editPrivacyForm.file.name : 'Upload signed consent' }}</span>
                                <input id="privacy-file-upload" name="privacy-file-upload" type="file" class="sr-only" ref="privacyFileInput" @change="handlePrivacyFileChange" accept=".pdf,.png,.jpg,.jpeg">
                            </span>
                        </div>
                        <p class="text-[10px] text-slate-500">PDF, PNG, JPG up to 5MB</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isPrivacyModalVisible = false" class="px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">Cancel</button>
            <button type="button" @click="savePrivacyConsent" :disabled="isUpdatingPrivacy" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all flex items-center gap-2 disabled:opacity-70">
                <i v-if="isUpdatingPrivacy" class="fa fa-spinner animate-spin"></i>
                Save Consent
            </button>
        </div>
    </Modal>

    <!-- Subsidiary Modal: Payroll Configuration Management -->
    <Modal v-model:show="isPayrollConfigModalVisible" dialogClass="max-w-2xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-info-circle text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Edit Payroll Configuration
            </h3>
            <button type="button" @click="isPayrollConfigModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 space-y-6 text-left">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Paygroup -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Paygroup</label>
                    <select v-model="payrollConfigForm.paygroup" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in ['Monthlies', 'Dailies', 'Contractuals']" :key="opt" :value="opt">{{ opt }}</option>
                    </select>
                </div>

                <!-- CBA Status -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">CBA Status</label>
                    <select v-model="payrollConfigForm.cba_status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in ['Non Member', 'Member', 'Officer']" :key="opt" :value="opt">{{ opt }}</option>
                    </select>
                </div>

                <!-- Days in a Month -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Days in a Month</label>
                    <input v-model="payrollConfigForm.days_in_a_month" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                </div>

                <!-- Release Through -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Release Through</label>
                    <select v-model="payrollConfigForm.release_through" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in ['Bank', 'Cash', 'Cheque']" :key="opt" :value="opt">{{ opt }}</option>
                    </select>
                </div>

                <!-- Remaining Period -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Remaining Period</label>
                    <input v-model="payrollConfigForm.remaining_period" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                </div>

                <!-- Service Charge Toggle -->
                <div class="flex items-center justify-between p-4 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-1">Service Charge</h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Enable service charge benefits.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" v-model="payrollConfigForm.sc_stat" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-cyan-600"></div>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <!-- Absences -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Absences</label>
                    <input v-model="payrollConfigForm.absences" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                </div>

                <!-- Lates -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Lates</label>
                    <input v-model="payrollConfigForm.lates" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                </div>

                <!-- Undertime -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Undertime</label>
                    <input v-model="payrollConfigForm.undertime" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isPayrollConfigModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="savePayrollConfig" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>
    
    </div>
    </div>
</template>

<script setup>
import { computed, ref, onMounted, watch } from 'vue'
import { useRoute, useRouter } from "vue-router";
import { useApiRequest } from "../script/useApiRequest";
import { useInitialProfile } from "@/src/composables/useInitialProfile";
import { useEmployeesDetails } from "../script/useEmployeesDetails";
import Modal from "@/src/components/Modal.vue";
import InputNumber from 'primevue/inputnumber';
import LoadingState from "@/src/components/LoadingState.vue";
import { format } from 'date-fns';

const props = defineProps({
    employee: {
        type: Object,
        default: () => []
    }
})

const emit = defineEmits(['back'])

const route = useRoute();
const router = useRouter();
const apiRequest = useApiRequest();
const { getInitials } = useInitialProfile();
const { 
    handleSubmitTableRow, 
    handleUpdateTableRow,
    handleDeleteTableRow,
    isProcessing
} = useEmployeesDetails();

const isLoading = ref(false);
const activeTab = ref('overview');
const isSalaryVisible = ref(false);
const isBankAccVisible = ref(false);
const isPasswordModalVisible = ref(false);
const verificationPassword = ref('');
const isVerified = ref(false);
const modalView = ref('verify'); // 'verify', 'history', 'update'
const pendingAction = ref('toggle'); // 'toggle', 'history'
const revealedSalary = ref(null);
const data = ref({});
const formErrors = ref({
    password: '',
    amount: '',
    effectiveDate: '',
    general: ''
});
const isVerifying = ref(false);

const clearErrors = () => {
    formErrors.value = { password: '', amount: '', effectiveDate: '', general: '' };
};

watch(isPasswordModalVisible, (visible) => {
    if (!visible) clearErrors();
});

const salaryHistory = ref([
    { amount: '₱85,000.00', date: 'Jan 20, 2025', type: 'Annual Increase', status: 'Current' },
    { amount: '₱78,500.00', date: 'Jan 15, 2024', type: 'Performance Adjustment', status: 'Past' },
    { amount: '₱72,000.00', date: 'Mar 15, 2022', type: 'Regularization', status: 'Past' },
]);

const newSalaryData = ref({
    amount: '',
    effectiveDate: new Date().toISOString().substr(0, 10),
    type: 'Annual Increase'
});



const toggleInlineSalary = () => {
    if (!isVerified.value && !isSalaryVisible.value) {
        pendingAction.value = 'toggle';
        modalView.value = 'verify';
        clearErrors();
        isPasswordModalVisible.value = true;
    } else {
        isSalaryVisible.value = !isSalaryVisible.value;
    }
}

const toggleBankAccount = () => {
    if (!isVerified.value && !isBankAccVisible.value) {
        pendingAction.value = 'bank';
        modalView.value = 'verify';
        clearErrors();
        isPasswordModalVisible.value = true;
    } else {
        isBankAccVisible.value = !isBankAccVisible.value;
    }
}

const openHistoryModal = () => {
    clearErrors();
    if (!isVerified.value) {
        pendingAction.value = 'history';
        modalView.value = 'verify';
        isPasswordModalVisible.value = true;
    } else {
        modalView.value = 'history';
        isPasswordModalVisible.value = true;
    }
}

const isManualCompModalVisible = ref(false);
const isPayrollConfigModalVisible = ref(false);
const isPreviousEmployerModalVisible = ref(false);
const manualCompData = ref({
    ir: { type: 'Table-Based', periods: ['1H', '2H'] },
    sss: { mode: 'Default', periods: ['1H'], amount: 0 },
    pagibig: { mode: 'Default', periods: ['1H', '2H'], amount: 0 },
    philhealth: { mode: 'Default', periods: ['2H'], amount: 0 },

    previousEmployer: {
        hasPrevious: false,
        name: '',
        tin: '',
        address: '',
        zipCode: '',
        financials: {
            gross: 0,
            taxable: 0,
            nonTaxable: 0,
            additionalExclusion: 0,
            thirteenthMonth: 0,
            deMinimis: 0,
            taxWithheld: 0
        }
    }
});

const manualAllowances = ref([
    { type: 'Transportation', method: 'Fixed', amount: 3000, period: ['1H', '2H'] },
    { type: 'Meal', method: 'Fixed', amount: 2500, period: ['1H'] },
    { type: 'Communication', method: 'Fixed', amount: 1500, period: ['2H'] },
]);
const manualBenefits = ref(['Health Insurance', 'Life Insurance', 'Retirement Plan', 'Stock Options']);

const isAllowanceModalVisible = ref(false);
const tempAllowances = ref([]);

const openAllowanceModal = () => {
    tempAllowances.value = manualAllowances.value.map(a => ({ ...a, period: [...a.period] }));
    isAllowanceModalVisible.value = true;
};

const addAllowanceRow = () => {
    tempAllowances.value.push({ type: '', method: 'Fixed', amount: 0, period: [] });
};

const removeAllowanceRow = (index) => {
    tempAllowances.value.splice(index, 1);
};

const saveAllowance = () => {
    manualAllowances.value = tempAllowances.value.map(a => ({ ...a, period: [...a.period] }));
    isAllowanceModalVisible.value = false;
};

const manualLeaves = ref([
    { type: 'Vacation Leave', entitlement: 15, used: 3, balance: 12 },
    { type: 'Sick Leave', entitlement: 12, used: 2, balance: 10 },
    { type: 'Emergency Leave', entitlement: 5, used: 0, balance: 5 },
]);

// Status logic
const isLeaveModalVisible = ref(false);
const tempLeaves = ref();
const editingLeaveIndex = ref(null);
const activeLeaveActionMenu = ref(null);



const toggleLeaveActionMenu = (index) => {
    if (activeLeaveActionMenu.value === index) {
        activeLeaveActionMenu.value = null;
    } else {
        activeLeaveActionMenu.value = index;
    }
};

const deleteLeave = async (index) => {
    activeLeaveActionMenu.value = null;
    const leave = data.value.leaves.data[index];
    
    const res = await handleDeleteTableRow('leaves', leave.id, data.value.employee.id, leave.leavetype || leave.type);
    if (res) {
        data.value.leaves = res;
    }
};

// Open for single-entry edit (from hover button on card) or new entry
const openLeaveModal = (index = null) => {
    editingLeaveIndex.value = index;
    activeLeaveActionMenu.value = null;
    if (index === 'new') {
        // New entry: start with empty row
        tempLeaves.value = { idleave: 0, entitle: 0, used: 0, balance: 0 };
    } else if (index !== null) {
        // Single edit: only load the targeted leave entry
        tempLeaves.value = { ...data.value.leaves.data[index] };
    } else {
        // Manage all: load all entries
        tempLeaves.value = manualLeaves.value.map(l => ({ ...l }));
    }
    isLeaveModalVisible.value = true;
};

const saveLeaves = async (value) => {
    isLeaveModalVisible.value = false;
    const prevIndex = editingLeaveIndex.value;
    editingLeaveIndex.value = null;

    if (prevIndex === 'new') {
        await handleSubmitTableRow('leaves', value, data.value.employee.id).then((res) => {
            if (res) data.value.leaves = res;
        }).catch((err) => {
            console.log(err);
        });
    } else if (prevIndex !== null) {
        await handleUpdateTableRow('leaves', value, data.value.employee.id).then((res) => {
            if (res) data.value.leaves = res;
        }).catch((err) => {
            console.log(err);
        });
    } else {
        // Manage all: write back the full list
        manualLeaves.value = tempLeaves.value.map(l => ({
            ...l,
            balance: Math.max(0, l.entitlement - (l.used || 0))
        }));
    }
};

// Work History State
const manualWorkHistory = ref([]);
const tempWorkHistory = ref([]);
const isWorkHistoryModalVisible = ref(false);

const openWorkHistoryModal = () => {
    tempWorkHistory.value = manualWorkHistory.value.map(w => ({ ...w }));
    isWorkHistoryModalVisible.value = true;
};

const addWorkHistoryRow = () => {
    tempWorkHistory.value.push({ company: '', position: '', from: '', to: '', description: '' });
};

const removeWorkHistoryRow = (index) => {
    tempWorkHistory.value.splice(index, 1);
};

const saveWorkHistory = () => {
    manualWorkHistory.value = tempWorkHistory.value.map(w => ({ ...w }));
    isWorkHistoryModalVisible.value = false;
};

// Educational Background logic
const manualEducation = ref([]);
const tempEducation = ref([]);
const isEducationModalVisible = ref(false);

const openEducationModal = () => {
    tempEducation.value = manualEducation.value.map(e => ({ ...e }));
    isEducationModalVisible.value = true;
};

const addEducationRow = () => {
    tempEducation.value.push({ school: '', lvl: '', from: '', to: '' });
};

const removeEducationRow = (index) => {
    tempEducation.value.splice(index, 1);
};

const saveEducation = () => {
    manualEducation.value = tempEducation.value.map(e => ({ ...e }));
    isEducationModalVisible.value = false;
};

// Edit Profile Modal Logic
const isEditProfileModalVisible = ref(false);
const editModalTab = ref('personal');
const editForm = ref({});
const isUpdatingProfile = ref(false);

const openEditProfileModal = () => {
    const emp = data.value.employee;
    editForm.value = {
        id: emp.id,
        empid: emp.empid,
        salutation: emp.salutation,
        fname: emp.fname,
        mname: emp.mname,
        lname: emp.lname,
        nickname: emp.nickname,
        gender: emp.gender,
        bdate: emp.bdate,
        civil_status: emp.civil_status,
        nationality: emp.nationality,
        religion: emp.religion,
        bloodtype: emp.bloodtype,
        height_ft: emp.height_ft,
        weight: emp.weight,
        birth_place: emp.birth_place,
        email: emp.email,
        contact_number: emp.contact_number,
        address: emp.address,
        emergency_name: emp.emergency_name,
        emergency_number: emp.emergency_number,
        emergencyRelation: emp.emergencyRelation || emp.emergency_relationship,
        emptype_id: emp.emptype_id,
        pos_id: emp.pos_id,
        unit_id: emp.unit_id,
        idlvl: emp.idlvl,
        wshift_id: emp.wshift_id,
        wshifttype_id: emp.wshifttype_id,
        laborid: emp.laborid,
        hire_date: emp.hire_date,
        regular_date: emp.regular_date,
        site: emp.site,
        tin_no: emp.tin_no,
        tin_date: emp.tin_date,
        sss_no: emp.sss_no,
        sss_date: emp.sss_date,
        philhealth_no: emp.philhealth_no,
        philhealth_date: emp.philhealth_date,
        hdmf_no: emp.hdmf_no,
        pag_ibig_date: emp.pag_ibig_date,
        prc_licence: emp.prc_licence,
        driver_licence: emp.driver_licence,
        passport: emp.passport,
    };
    editModalTab.value = 'personal';
    isEditProfileModalVisible.value = true;
};

const saveProfileUpdate = async () => {
    const result = await Swal.fire({
        title: "Confirm Update",
        text: "Are you sure you want to update the employee profile?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#0891b2",
        cancelButtonColor: "#64748b",
        confirmButtonText: "Yes, Update Profile"
    });

    if (result.isConfirmed) {
        isUpdatingProfile.value = true;
        try {
            // Perform dual updates for Account and AccountJob tables
            const [resPersonal, resAssignment] = await Promise.all([
                apiRequest.updateEmployeeDetails({ ...editForm.value, type: 'personal' }),
                apiRequest.updateEmployeeDetails({ ...editForm.value, type: 'assignment' })
            ]);

            if (resPersonal.status === 200 || resAssignment.status === 200) {
                Swal.fire("Updated!", "Profile has been successfully updated.", "success");
                isEditProfileModalVisible.value = false;
                fetchEmployeeDetails({ empid: route.query.empid });
            } else {
                Swal.fire("Error", "Failed to update profile details.", "error");
            }
        } catch (error) {
            console.error("Profile update error:", error);
            Swal.fire("Error", "An unexpected error occurred while saving.", "error");
        } finally {
            isUpdatingProfile.value = false;
        }
    }
};

// Document Upload State
const isUploadModalVisible = ref(false);
const uploadForm = ref({
    file: null,
    category: '',
    name: ''
});

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        uploadForm.value.file = file;
    }
};

const saveUpload = () => {
    // Simulated upload logic
    console.log("Uploading file:", uploadForm.value);
    
    // Reset form
    uploadForm.value = { file: null, category: '', name: '' };
    isUploadModalVisible.value = false;
    
    // In a real app, you'd trigger an API call and then update the 'documents' list
};

// Account Restriction Logic
const restrictionForm = ref({
    is_hold: false,
    is_suspended: false,
});
const editRestrictionForm = ref({
    is_hold: false,
    is_suspended: false,
});
const isRestrictionModalVisible = ref(false);
const isUpdatingRestrictions = ref(false);

const openRestrictionModal = () => {
    editRestrictionForm.value = { ...restrictionForm.value };
    isRestrictionModalVisible.value = true;
};

const saveRestrictions = async () => {
    isUpdatingRestrictions.value = true;
    try {
        // Simulated API Request for demo
        await new Promise(resolve => setTimeout(resolve, 800));
        
        restrictionForm.value = { ...editRestrictionForm.value };
        
        Swal.fire({
            icon: 'success',
            title: 'Restrictions Updated',
            text: 'Account restrictions successfully applied.',
            confirmButtonColor: '#0f172a'
        });
        isRestrictionModalVisible.value = false;
    } catch (error) {
        Swal.fire("Error", "Failed to update restrictions.", "error");
    } finally {
        isUpdatingRestrictions.value = false;
    }
};

// Data Privacy Consent Logic
const privacyFileInput = ref(null);
const privacyForm = ref({
    isprivacy: false,
    fileName: null
});
const editPrivacyForm = ref({
    isprivacy: false,
    file: null
});
const isPrivacyModalVisible = ref(false);
const isUpdatingPrivacy = ref(false);

const openPrivacyModal = () => {
    editPrivacyForm.value = { 
        isprivacy: privacyForm.value.isprivacy,
        file: null
    };
    isPrivacyModalVisible.value = true;
};

const handlePrivacyFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        editPrivacyForm.value.file = file;
    }
};

const savePrivacyConsent = async () => {
    isUpdatingPrivacy.value = true;
    try {
        // Simulated API Request
        // If integrating real logic: FormData to handle file upload along with `isprivacy` bool.
        await new Promise(resolve => setTimeout(resolve, 800));
        
        privacyForm.value.isprivacy = editPrivacyForm.value.isprivacy;
        if (editPrivacyForm.value.file) {
            privacyForm.value.fileName = editPrivacyForm.value.file.name;
        }
        
        Swal.fire({
            icon: 'success',
            title: 'Consent Updated',
            text: 'Data privacy consent applied successfully.',
            confirmButtonColor: '#059669' // emerald-600
        });
        isPrivacyModalVisible.value = false;
    } catch (error) {
        Swal.fire("Error", "Failed to update consent.", "error");
    } finally {
        isUpdatingPrivacy.value = false;
    }
};

// Sync Manual Refs with Data
watch(() => data.value, (newVal) => {
    if (newVal?.background) {
        if (newVal.background.experience?.data) {
            manualWorkHistory.value = newVal.background.experience.data.map(w => ({ ...w }));
        }
        if (newVal.background.education?.data) {
            manualEducation.value = newVal.background.education.data.map(e => ({ ...e }));
        }
    }
}, { immediate: true, deep: true });

watch(() => manualCompData.value.previousEmployer.hasPrevious, (newVal) => {
    if (newVal) {
        isPreviousEmployerModalVisible.value = true;
    }
});

const payrollConfigForm = ref({
    paygroup: '',
    cba_status: '',
    days_in_a_month: '',
    release_through: '',
    remaining_period: '',
    sc_stat: false,
    absences: '',
    lates: '',
    undertime: ''
});

const openPayrollConfigModal = () => {
    const emp = data.value.employee;
    payrollConfigForm.value = {
        paygroup: emp.paygroup || 'Monthlies',
        cba_status: emp.cba_status || 'Non Member',
        days_in_a_month: emp.days_in_a_month || '26.0833',
        release_through: emp.release_through || 'Bank',
        remaining_period: emp.remaining_period || '0',
        sc_stat: emp.sc_stat === 1 || emp.sc_stat === true,
        absences: emp.absences || 'N/A',
        lates: emp.lates || 'N/A',
        undertime: emp.undertime || 'N/A'
    };
    isPayrollConfigModalVisible.value = true;
};

const savePayrollConfig = async () => {
    isLoading.value = true;
    try {
        // Simulated API update
        await new Promise(resolve => setTimeout(resolve, 800));
        
        // Update local state
        data.value.employee.paygroup = payrollConfigForm.value.paygroup;
        data.value.employee.cba_status = payrollConfigForm.value.cba_status;
        data.value.employee.days_in_a_month = payrollConfigForm.value.days_in_a_month;
        data.value.employee.release_through = payrollConfigForm.value.release_through;
        data.value.employee.remaining_period = payrollConfigForm.value.remaining_period;
        data.value.employee.sc_stat = payrollConfigForm.value.sc_stat ? 1 : 0;
        data.value.employee.absences = payrollConfigForm.value.absences;
        data.value.employee.lates = payrollConfigForm.value.lates;
        data.value.employee.undertime = payrollConfigForm.value.undertime;

        Swal.fire({
            icon: 'success',
            title: 'Updated',
            text: 'Payroll configuration updated successfully.',
            confirmButtonColor: '#0891b2'
        });
        isPayrollConfigModalVisible.value = false;
    } catch (error) {
        Swal.fire("Error", "Failed to update payroll configuration.", "error");
    } finally {
        isLoading.value = false;
    }
};

const openManualCompModal = () => {
    isManualCompModalVisible.value = true;
}

const togglePeriod = (array, period) => {
    const index = array.indexOf(period);
    if (index > -1) {
        array.splice(index, 1);
    } else {
        array.push(period);
    }
};

const verifyPassword = async () => {
    clearErrors();
    if (!verificationPassword.value) {
        formErrors.value.password = 'Password is required';
        return;
    }
    isVerifying.value = true;
    try {
        const res = await apiRequest.showSalary({
            empid: route.query.empid,
            password: verificationPassword.value,
        });

        if (res?.salary !== undefined) {
            isVerified.value = true;
            isSalaryVisible.value = true;
            revealedSalary.value = res.salary;
            verificationPassword.value = '';

            // Populate real salary history from API
            if (res.salary_history?.data?.length) {
                salaryHistory.value = res.salary_history.data.map(h => ({
                    amount: '₱' + h.amount,
                    date: h.effective_date,
                    type: h.type_name ?? h.stat_str,
                    status: h.status === 1 ? 'Current' : h.status === 2 ? 'Pending' : 'Past',
                }));
            }

            if (pendingAction.value === 'history') {
                modalView.value = 'history';
            } else {
                // Also reveal bank account if it was the pending action
                if (pendingAction.value === 'bank') {
                    isBankAccVisible.value = true;
                }
                isPasswordModalVisible.value = false;
            }
        } else {
            formErrors.value.password = res?.message ?? 'Invalid password. Please try again.';
        }
    } catch (e) {
        // 422 = wrong password (intentional, won't trigger global logout interceptor)
        // Extract the message from the error response if available
        const msg = e?.response?.data?.message ?? e?.message ?? 'Incorrect password or an error occurred.';
        formErrors.value.password = msg;
    } finally {
        isVerifying.value = false;
    }
}

const submitSalaryUpdate = async () => {
    clearErrors();
    let hasError = false;

    if (!newSalaryData.value.amount) {
        formErrors.value.amount = 'Salary amount is required';
        hasError = true;
    }
    if (!newSalaryData.value.effectiveDate) {
        formErrors.value.effectiveDate = 'Effective date is required';
        hasError = true;
    }

    if (hasError) return;

    try {
        const res = await apiRequest.changeRequest({
            empid: route.query.empid,
            amount: newSalaryData.value.amount,
            effective_date: newSalaryData.value.effectiveDate,
            type_name: newSalaryData.value.type,
        }, 'showSalaryHistory');

        if (res?.status === 200) {
            // Re-verify to refresh salary & history in modal
            const refreshed = await apiRequest.showSalary({
                empid: route.query.empid,
                type: 'salhis', // bypass password check for re-fetch
            });

            if (refreshed?.salary_history?.data?.length) {
                salaryHistory.value = refreshed.salary_history.data.map(h => ({
                    amount: '₱' + h.amount,
                    date: h.effective_date,
                    type: h.type_name ?? h.stat_str,
                    status: h.status === 1 ? 'Current' : 'Past',
                }));
                revealedSalary.value = refreshed.salary;
            }

            newSalaryData.value = { amount: '', effectiveDate: new Date().toISOString().substr(0, 10), type: 'Annual Increase' };
            modalView.value = 'history';
        } else {
            formErrors.value.general = res?.message ?? 'Failed to update salary. Please try again.';
        }
    } catch (e) {
        formErrors.value.general = 'An error occurred while saving. Please try again.';
    }
}

const maskAccountNumber = (value) => {
    if (!value) return '—';
    const str = String(value);
    // Strip separators to get only digits
    const digitsOnly = str.replace(/\D/g, '');
    if (digitsOnly.length <= 4) return str; // too short, show as-is
    // Build masked digit string: bullets for all but last 4
    const masked = '●'.repeat(digitsOnly.length - 4) + digitsOnly.slice(-4);
    // Re-insert original separators at their original positions
    let result = '';
    let digitIndex = 0;
    for (let i = 0; i < str.length; i++) {
        if (/\D/.test(str[i])) {
            result += str[i]; // separator character (-, space, etc.)
        } else {
            result += masked[digitIndex++];
        }
    }
    return result;
};

const getAvatarColor = (name) => {
    const colors = [
        'from-cyan-500 to-blue-600',
        'from-emerald-500 to-teal-600',
        'from-violet-500 to-purple-600',
        'from-rose-500 to-pink-600',
        'from-amber-500 to-orange-600',
    ]
    const index = name?.charCodeAt(0) % colors.length || 0
    return colors[index]
}

const getStatusConfig = (status) => {
    const configs = {
        'Active': { bg: 'bg-emerald-500', text: 'text-emerald-600', light: 'bg-emerald-50 dark:bg-emerald-900/30', border: 'border-emerald-200 dark:border-emerald-800' },
        'On Leave': { bg: 'bg-amber-500', text: 'text-amber-600', light: 'bg-amber-50 dark:bg-amber-900/30', border: 'border-amber-200 dark:border-amber-800' },
        'Remote': { bg: 'bg-sky-500', text: 'text-sky-600', light: 'bg-sky-50 dark:bg-sky-900/30', border: 'border-sky-200 dark:border-sky-800' },
        'Inactive': { bg: 'bg-slate-400', text: 'text-slate-500', light: 'bg-slate-100 dark:bg-slate-800', border: 'border-slate-200 dark:border-slate-700' },
    }
    return configs[status] || configs['Active']
}

const formatDate = (dateString, formatStr = 'MMMM d, yyyy') => {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return dateString;
        return format(date, formatStr);
    } catch (e) {
        return dateString;
    }
};

const fetchEmployeeDetails = async (params = {}) => {
    isLoading.value = true;
    await apiRequest.getEmployeeDetails(params).then((res) => {
        data.value = res;
        data.value.addr_flag = data.value.employee.addr_flag === 1 ? true : false;
        isLoading.value = false;
    })
};

// Tab configuration
const tabs = [
    { id: 'overview', label: 'Overview', icon: 'fa-home' },
    { id: 'personal', label: 'Personal', icon: 'fa-user' },
    { id: 'employment', label: 'Employment', icon: 'fa-briefcase' },
    { id: 'compensation', label: 'Compensation', icon: 'fa-money-bill-wave' },
    { id: 'leaves', label: 'Leaves', icon: 'fa-calendar-alt' },
    { id: 'documents', label: 'Documents', icon: 'fa-file-alt' },
    { id: 'background', label: 'Background', icon: 'fa-graduation-cap' },
]

// Detailed employee information
const employeeDetails = computed(() => {
    const emp = props.employee
    return {
        personal: {
            fullName: emp.name || 'N/A',
            nickname: emp.nickname || emp.name?.split(' ')[0] || 'N/A',
            gender: emp.gender || 'Male',
            dateOfBirth: emp.birthday || 'January 15, 1990',
            age: emp.age || '34',
            civilStatus: emp.civilStatus || 'Single',
            nationality: emp.nationality || 'Filipino',
            religion: emp.religion || 'Catholic',
            bloodType: emp.bloodType || 'O+',
            height: emp.height || '175 cm',
            weight: emp.weight || '70 kg',
            placeOfBirth: emp.birthPlace || 'Cebu City, Philippines',
        },
        contact: {
            email: emp.email || 'employee@company.com',
            mobile: emp.phone || '+63 917 123 4567',
            telephone: emp.telephone || '+63 32 123 4567',
            currentAddress: emp.address || '123 Main Street, IT Park, Cebu City 6000',
            permanentAddress: emp.permanentAddress || '456 Home Street, Mandaue City 6014',
            emergencyName: emp.emergencyName || 'Maria Santos',
            emergencyRelation: emp.emergencyRelation || 'Mother',
            emergencyPhone: emp.emergencyContact || '+63 912 345 6789',
        },
        employment: {
            employeeId: emp.employeeId || 'EMP-2024-001',
            position: emp.role || 'Senior Software Engineer',
            department: emp.department || 'Engineering',
            team: emp.team || 'Platform Team',
            manager: emp.manager || 'John Smith',
            employmentType: emp.employmentType || 'Full-time',
            employmentStatus: emp.status || 'Active',
            hireDate: emp.startDate || 'March 15, 2022',
            regularizationDate: emp.regularizationDate || 'September 15, 2022',
            workSchedule: emp.workShift || '9:00 AM - 6:00 PM',
            workArrangement: emp.workArrangement || 'Hybrid',
            officeLocation: emp.location || 'Cebu HQ - Tower 1',
        },
        compensation: {
            baseSalary: emp.salary || '₱85,000.00',
            salaryGrade: emp.salaryGrade || 'Grade 7',
            payFrequency: emp.payFrequency || 'Semi-monthly',
            bankName: emp.bank || 'BDO Unibank',
            bankAccount: emp.bankAccountNo || '****-****-1234',
            allowances: manualAllowances.value.map(a => ({
                type: a.type,
                method: a.method,
                amount: typeof a.amount === 'number' ? '₱' + a.amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : a.amount,
                period: a.period.length > 0 ? a.period.join(', ') : 'No Deduction'
            })),
            benefits: manualBenefits.value,
        },
        governmentIds: {
            tin: emp.tin || '123-456-789-000',
            sss: emp.sss || '34-5678901-2',
            philhealth: emp.philhealth || '12-345678901-2',
            pagibig: emp.pagibig || '1234-5678-9012',
        },
    }
})

// Quick stats
const quickStats = computed(() => [
    { label: 'Years of Service', value: data.value.employee?.years_of_service, suffix: 'yrs', color: 'cyan' },
    { label: 'Leave Balance', value: '15', suffix: 'days', color: 'emerald' },
    { label: 'Performance', value: '4.8', suffix: '/5', color: 'amber' },
    { label: 'Projects', value: '12', suffix: 'done', color: 'violet' },
])

// Recent activities
const activities = [
    { action: 'Submitted leave request', date: '2 hours ago', type: 'leave', status: 'pending' },
    { action: 'Completed compliance training', date: '3 days ago', type: 'training', status: 'completed' },
    { action: 'Updated bank account details', date: '1 week ago', type: 'update', status: 'completed' },
    { action: 'Annual performance review', date: '2 weeks ago', type: 'review', status: 'completed' },
]

// Documents
const documents = [
    { name: 'Employment Contract', type: 'PDF', size: '2.4 MB', date: 'Mar 15, 2022', category: 'Contract' },
    { name: 'NDA Agreement', type: 'PDF', size: '1.1 MB', date: 'Mar 15, 2022', category: 'Legal' },
    { name: 'Performance Review 2025', type: 'PDF', size: '856 KB', date: 'Jan 20, 2025', category: 'Review' },
    { name: 'Benefits Enrollment Form', type: 'PDF', size: '1.8 MB', date: 'Jan 5, 2025', category: 'Benefits' },
    { name: 'Tax Form 2316', type: 'PDF', size: '245 KB', date: 'Feb 1, 2025', category: 'Tax' },
]

const computedAge = computed(() => {
    if (!data.value.employee.bdate) return 'N/A';

    const today = new Date();
    const birthDate = new Date(data.value.employee.bdate);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDifference = today.getMonth() - birthDate.getMonth();

    // Adjust age if the birthday hasn't happened yet this year
    if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }

    return age;
});

onMounted(async () => {
    fetchEmployeeDetails({ empid: route.query.empid });

    // Handle clicking outside action menus
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.action-menu-container')) {
            activeLeaveActionMenu.value = null;
        }
    });
});
</script>

<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
  transition: all 0.3s ease-in-out;
}

.modal-fade-enter-from {
  opacity: 0;
  transform: translateX(20px);
}

.modal-fade-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}

/* Ensure the modal content doesn't jump during resize */
:deep(.relative) {
  transition: all 0.3s ease-in-out;
}
</style>