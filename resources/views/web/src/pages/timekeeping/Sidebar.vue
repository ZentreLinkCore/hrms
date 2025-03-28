<template>
    <nav class="sidebar">
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                SU<span>Builder</span>
            </a>
            <div class="sidebar-toggler">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        <div class="sidebar-body">
            <ul class="nav" id="sidebarNav">
                <li class="nav-item nav-category">Main</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/dashboard') }" >
                    <router-link class="nav-link" to="/timekeeping/dashboard">
                        <i class="link-icon" data-feather="box"></i>
                        <span class="link-title">Dashboard</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Timekeeper's Processing</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/timesheet-process/timesheet-processing') }">
                    <router-link class="nav-link" to="/timekeeping/timesheet-process/timesheet-processing">
                        <i class="link-icon" data-feather="rotate-ccw"></i>
                        <span class="link-title">Timesheet Processing</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/timesheet-process/adjustment-processing') }">
                    <router-link class="nav-link" to="/timekeeping/timesheet-process/adjustment-processing">
                        <i class="link-icon" data-feather="minimize-2"></i>
                        <span class="link-title">Adjustment Processing</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/timesheet-process/finalpay-processing') }">
                    <router-link class="nav-link" to="/timekeeping/timesheet-process/finalpay-processing">
                        <i class="link-icon" data-feather="refresh-cw"></i>
                        <span class="link-title">Final Pay Processing</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/timesheet-process/timesheet-closing') }">
                    <router-link class="nav-link" to="/timekeeping/timesheet-process/timesheet-closing">
                        <i class="link-icon" data-feather="x-circle"></i>
                        <span class="link-title">Timesheet Closing</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/timesheet-process/timesheet-link') }">
                    <router-link class="nav-link" to="/timekeeping/timesheet-process/timesheet-link">
                        <i class="link-icon" data-feather="link"></i>
                        <span class="link-title">Timesheet Link</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/timesheet-process/leave-convert') }">
                    <router-link class="nav-link" to="/timekeeping/timesheet-process/leave-convert">
                        <i class="link-icon" data-feather="external-link"></i>
                        <span class="link-title">Leave Conversion</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Application</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/applications/app') }">
                    <router-link class="nav-link" to="/timekeeping/applications/app">
                        <i class="link-icon" data-feather="archive"></i>
                        <span class="link-title">Applications</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Reports</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/reports/tsreports') }">
                    <router-link class="nav-link" to="/timekeeping/reports/tsreports">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Timesheet Reports</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/reports/tsadjustment') }">
                    <router-link class="nav-link" to="/timekeeping/reports/tsadjustment">
                        <i class="link-icon" data-feather="file-plus"></i>
                        <span class="link-title">Timesheet Adjustment</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/reports/leaverecords') }">
                    <router-link class="nav-link" to="/timekeeping/reports/leaverecords">
                        <i class="link-icon" data-feather="trello"></i>
                        <span class="link-title">Leave Records</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/reports/daily-monitoring') }">
                    <router-link class="nav-link" to="/timekeeping/reports/daily-monitoring">
                        <i class="link-icon" data-feather="server"></i>
                        <span class="link-title">Daily Monitoring</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/reports/resolution-center') }">
                    <router-link class="nav-link" to="/timekeeping/reports/resolution-center">
                        <i class="link-icon" data-feather="table"></i>
                        <span class="link-title">Resolution Center</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/reports/transaction-logs') }">
                    <router-link class="nav-link" to="/timekeeping/reports/transaction-logs">
                        <i class="link-icon" data-feather="cast"></i>
                        <span class="link-title">Transaction Logs</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Timekeeping Setup</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/setup/calendar-schedule') }">
                    <router-link class="nav-link" to="/timekeeping/setup/calendar-schedule">
                        <i class="link-icon" data-feather="calendar"></i>
                        <span class="link-title">Calendar Schedule</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/setup/holidays') }">
                    <router-link class="nav-link" to="/timekeeping/setup/holidays">
                        <i class="link-icon" data-feather="sunrise"></i>
                        <span class="link-title">Holidays</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/setup/shift-schedule') }">
                    <router-link class="nav-link" to="/timekeeping/setup/shift-schedule">
                        <i class="link-icon" data-feather="watch"></i>
                        <span class="link-title">Shift Schedule</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/setup/leave-master') }">
                    <router-link class="nav-link" to="/timekeeping/setup/leave-master">
                        <i class="link-icon" data-feather="command"></i>
                        <span class="link-title">Leave Master</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/setup/night-differential') }">
                    <router-link class="nav-link" to="/timekeeping/setup/night-differential">
                        <i class="link-icon" data-feather="clock"></i>
                        <span class="link-title">Night Differential</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/setup/time-recorder') }">
                    <router-link class="nav-link" to="/timekeeping/setup/time-recorder">
                        <i class="link-icon" data-feather="monitor"></i>
                        <span class="link-title">Time Recorder</span>
                    </router-link>
                </li>
            </ul>
        </div>
    </nav>
</template>