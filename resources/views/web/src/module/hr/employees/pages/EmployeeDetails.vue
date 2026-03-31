<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Loading Overlay -->
        <div v-if="isLoading"
            class="fixed inset-0 bg-slate-900/30 dark:bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center">
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-2xl flex items-center gap-4">
                <div class="w-10 h-10 border-4 border-cyan-500 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-slate-700 dark:text-slate-300 font-medium">Loading...</span>
            </div>
        </div>

        <!-- Back Navigation -->
        <div class="mb-6">
            <button @click="emit('back')"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors group">
                <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Employee List
            </button>
        </div>

        <!-- Profile Header Card -->
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden mb-6">
            <!-- Gradient Banner -->
            <div class="h-32 bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600 relative">
                <div
                    class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50">
                </div>

                <!-- Action buttons -->
                <div class="absolute top-4 right-4 flex items-center gap-2">
                    <button
                        class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </button>
                    <button
                        class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                        </svg>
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
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        {{ data.employee?.unit }}
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ data.employee?.address }}
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                        </svg>
                                        {{ data.employee?.empid }}
                                    </span>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="flex items-center gap-2">
                                <button
                                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    Message
                                </button>
                                <button
                                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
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
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="tab.icon" />
                            </svg>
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
                                <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            Employment Summary
                        </h2>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Position</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.position }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Department</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.department }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Team</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.team }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Manager</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.manager }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Work Arrangement</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.workArrangement }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Hire Date</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.hireDate }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            Contact Information
                        </h2>

                        <div class="space-y-4">
                            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                <div
                                    class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Email
                                    </p>
                                    <a :href="`mailto:${employeeDetails.contact.email}`"
                                        class="text-sm font-semibold text-cyan-600 dark:text-cyan-400 hover:underline">
                                        {{ employeeDetails.contact.email }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                <div
                                    class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Mobile
                                    </p>
                                    <a :href="`tel:${employeeDetails.contact.mobile}`"
                                        class="text-sm font-semibold text-slate-900 dark:text-white hover:text-cyan-600 dark:hover:text-cyan-400">
                                        {{ employeeDetails.contact.mobile }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                                <div
                                    class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Address
                                    </p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                        employeeDetails.contact.currentAddress }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Personal Tab -->
                <template v-if="activeTab === 'personal'">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-violet-600 dark:text-violet-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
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
                                    Full Name</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.fullName }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Nickname</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.nickname }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Gender</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.gender }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Date of Birth</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.dateOfBirth }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Age</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.age }} years old</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Civil Status</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.civilStatus }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Nationality</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.nationality }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Religion</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.religion }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Blood Type</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.bloodType }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Height</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.height }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Weight</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.weight }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Place of Birth</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.personal.placeOfBirth }}</p>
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
                                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            Employment Details
                        </h2>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4">
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Employee ID</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                    employeeDetails.employment.employeeId }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Position</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.position }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Department</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.department }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Team</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.team }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Reports To</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.manager }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Employment Type</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.employmentType }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Hire Date</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.hireDate }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Regularization</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.regularizationDate }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Work Schedule</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.workSchedule }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Work Arrangement</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.workArrangement }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30 md:col-span-2">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    Office Location</p>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                    employeeDetails.employment.officeLocation }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Government IDs -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                </svg>
                            </div>
                            Government IDs
                        </h2>

                        <div class="grid grid-cols-2 gap-4">
                            <div
                                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    TIN</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{
                                    employeeDetails.governmentIds.tin }}</p>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    SSS</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{
                                    employeeDetails.governmentIds.sss }}</p>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    PhilHealth</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{
                                    employeeDetails.governmentIds.philhealth }}</p>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700">
                                <p
                                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                                    PAG-IBIG</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{
                                    employeeDetails.governmentIds.pagibig }}</p>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Compensation Tab -->
                <template v-if="activeTab === 'compensation'">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                Compensation & Benefits
                            </h2>
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Confidential
                            </span>
                        </div>

                        <!-- Salary Card -->
                        <div class="bg-gradient-to-br from-emerald-500 to-cyan-600 rounded-2xl p-6 mb-6 text-white">
                            <p class="text-emerald-100 text-sm mb-1">Base Monthly Salary</p>
                            <p class="text-4xl font-bold mb-2">{{ employeeDetails.compensation.baseSalary }}</p>
                            <div class="flex items-center gap-4 text-sm text-emerald-100">
                                <span>{{ employeeDetails.compensation.salaryGrade }}</span>
                                <span>•</span>
                                <span>{{ employeeDetails.compensation.payFrequency }}</span>
                            </div>
                        </div>

                        <!-- Allowances -->
                        <div class="mb-6">
                            <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Monthly Allowances
                            </h3>
                            <div class="space-y-2">
                                <div v-for="allowance in employeeDetails.compensation.allowances" :key="allowance.name"
                                    class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                                    <span class="text-sm text-slate-600 dark:text-slate-400">{{ allowance.name }}</span>
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                        allowance.amount }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Benefits -->
                        <div class="mb-6">
                            <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Benefits</h3>
                            <div class="flex flex-wrap gap-2">
                                <span v-for="benefit in employeeDetails.compensation.benefits" :key="benefit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-cyan-50 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ benefit }}
                                </span>
                            </div>
                        </div>

                        <!-- Banking -->
                        <div
                            class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700">
                            <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Bank Information
                            </h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase mb-1">
                                        Bank</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                        employeeDetails.compensation.bankName }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase mb-1">
                                        Account Number</p>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                                        employeeDetails.compensation.bankAccount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Documents Tab -->
                <template v-if="activeTab === 'documents'">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-rose-600 dark:text-rose-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                Documents
                            </h2>
                            <button
                                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Upload
                            </button>
                        </div>

                        <div class="space-y-3">
                            <div v-for="doc in documents" :key="doc.name"
                                class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-cyan-300 dark:hover:border-cyan-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-all group cursor-pointer">
                                <div
                                    class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm4 18H6V4h7v5h5v11z" />
                                    </svg>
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
                                    class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        class="p-2 text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-900/30 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </button>
                                    <button
                                        class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Right Sidebar (1/3) -->
            <div class="space-y-6">
                <!-- Emergency Contact -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Emergency Contact
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Name</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                employeeDetails.contact.emergencyName
                            }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Relationship</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                                employeeDetails.contact.emergencyRelation }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Phone</p>
                            <a :href="`tel:${employeeDetails.contact.emergencyPhone}`"
                                class="text-sm font-semibold text-red-600 dark:text-red-400 hover:underline">
                                {{ employeeDetails.contact.emergencyPhone }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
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
                                <svg :class="[
                                    'w-4 h-4',
                                    activity.type === 'leave' ? 'text-amber-600 dark:text-amber-400' : '',
                                    activity.type === 'training' ? 'text-emerald-600 dark:text-emerald-400' : '',
                                    activity.type === 'update' ? 'text-blue-600 dark:text-blue-400' : '',
                                    activity.type === 'review' ? 'text-violet-600 dark:text-violet-400' : '',
                                ]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path v-if="activity.type === 'leave'" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    <path v-else-if="activity.type === 'training'" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    <path v-else-if="activity.type === 'update'" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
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

                <!-- Quick Links -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">Quick Actions</h3>
                    <div class="space-y-2">
                        <button
                            class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-slate-600 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-slate-50 dark:hover:bg-slate-700/50 rounded-lg transition-colors text-left">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Request Time Off
                        </button>
                        <button
                            class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-slate-600 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-slate-50 dark:hover:bg-slate-700/50 rounded-lg transition-colors text-left">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Generate Payslip
                        </button>
                        <button
                            class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-slate-600 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-slate-50 dark:hover:bg-slate-700/50 rounded-lg transition-colors text-left">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Request Transfer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useRoute, useRouter } from "vue-router";
import { useApiRequest } from "../script/useApiRequest";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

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

const isLoading = ref(false);
const activeTab = ref('overview');
const data = ref({});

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

const fetchEmployeeDetails = async (params = {}) => {
    isLoading.value = true;
    await apiRequest.getEmployeeDetails(params).then((res) => {
        data.value = res;
        data.value.addr_flag = data.value.employee.addr_flag === 1 ? true : false;

        console.log(data.value)
        isLoading.value = false;
    })
};

// Tab configuration
const tabs = [
    { id: 'overview', label: 'Overview', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
    { id: 'personal', label: 'Personal', icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' },
    { id: 'employment', label: 'Employment', icon: 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' },
    { id: 'compensation', label: 'Compensation', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z' },
    { id: 'documents', label: 'Documents', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' },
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
            allowances: [
                { name: 'Transportation', amount: '₱3,000.00' },
                { name: 'Meal', amount: '₱2,500.00' },
                { name: 'Communication', amount: '₱1,500.00' },
            ],
            benefits: ['Health Insurance', 'Life Insurance', 'Retirement Plan', 'Stock Options'],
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
    { label: 'Years of Service', value: '2.8', suffix: 'yrs', color: 'cyan' },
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

onMounted(async () => {
    await fetchEmployeeDetails({
        empid: route.query.empid || null,
    });
});
</script>