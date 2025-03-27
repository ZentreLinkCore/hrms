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
                <li class="nav-item nav-category">Timekeeper's Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/timesheet-process/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#tkProcess" role="button"
                        aria-expanded="false" aria-controls="tkProcess">
                        <i class="link-icon" data-feather="rotate-ccw"></i>
                        <span class="link-title">Processing</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="tkProcess">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/timesheet-process/timesheet-processing">
                                    <span class="link-title1">Timesheet Processing</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/timesheet-process/adjustment-processing">
                                    <span class="link-title1">Adjustment Processing</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/timesheet-process/finalpay-processing">
                                    <span class="link-title1">Final Pay Processing</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/timesheet-process/timesheet-link">
                                    <span class="link-title1">Timesheet Link</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/timesheet-process/timesheet-closing">
                                    <span class="link-title1">Timesheet Closing</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/timesheet-process/leave-convert">
                                    <span class="link-title1">Leave Conversion</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/applications/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#applications" role="button"
                        aria-expanded="false" aria-controls="applications">
                        <i class="link-icon" data-feather="archive"></i>
                        <span class="link-title">Applications</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="applications">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/applications/change-shift">
                                    <span class="link-title1">Change Shift</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/applications/logsheet">
                                    <span class="link-title1">Log Sheet</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/applications/overtime">
                                    <span class="link-title1">Overtime</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/applications/obtrip">
                                    <span class="link-title1">Official Business Trip</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/applications/leaves">
                                    <span class="link-title1">Leaves</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/applications/app-cancel">
                                    <span class="link-title1">Cancelled Applications</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/applications/duty-roster">
                                    <span class="link-title1">Duty Roster</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#reports" role="button"
                        aria-expanded="false" aria-controls="reports">
                        <i class="link-icon" data-feather="folder"></i>
                        <span class="link-title">Timesheet Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="reports">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/timesheet-details">
                                    <span class="link-title1">Timesheet Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/timesheet-summary">
                                    <span class="link-title1">Timesheet Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/change-shift-adj">
                                    <span class="link-title1">Change Shift Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/logsheet-adj">
                                    <span class="link-title1">Log Sheet Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/overtime-adj">
                                    <span class="link-title1">Overtime Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/obtrip-adj">
                                    <span class="link-title1">OB Trip Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/leave-adj">
                                    <span class="link-title1">Leave Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/reports/transaction-logs">
                                    <span class="link-title1">Transaction Logs</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/time-attendance/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#timeAttendance" role="button"
                        aria-expanded="false" aria-controls="timeAttendance">
                        <i class="link-icon" data-feather="folder-plus"></i>
                        <span class="link-title">Time Attendance</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="timeAttendance">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/daily-time-record">
                                    <span class="link-title1">Daily Time Record</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/attendance-monitoring">
                                    <span class="link-title1">Attendance Monitoring</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/leave-balance">
                                    <span class="link-title1">Leave Balance</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/leave-usage">
                                    <span class="link-title1">Leave Usage</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/absences">
                                    <span class="link-title1">Absences</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/tardiness-detail">
                                    <span class="link-title1">Tardiness Detail</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/undertime-detail">
                                    <span class="link-title1">Undertime Detail</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/overtime-detail">
                                    <span class="link-title1">Overtime Detail</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/nightdiff-detail">
                                    <span class="link-title1">Night Premium Detail</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/absenteeism">
                                    <span class="link-title1">Absenteeism</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/tardiness-summary">
                                    <span class="link-title1">Tardiness Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/undertime-summary">
                                    <span class="link-title1">Undertime Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/overtime-summary">
                                    <span class="link-title1">Overtime Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/nightdiff-summary">
                                    <span class="link-title1">Night Premium Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/time-attendance/resolution-center">
                                    <span class="link-title1">Resolution Center</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/timekeeping/maintenance/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#maintenance" role="button"
                        aria-expanded="false" aria-controls="maintenance">
                        <i class="link-icon" data-feather="tool"></i>
                        <span class="link-title">Timesheet Setup</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="maintenance">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/maintenance/calendar-schedule">
                                    <span class="link-title1">Calendar Schedule</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/maintenance/holidays">
                                    <span class="link-title1">Holidays</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/maintenance/shift-schedule">
                                    <span class="link-title1">Shift Schedule</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/maintenance/leave-master">
                                    <span class="link-title1">Leave Master</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/maintenance/night-diff">
                                    <span class="link-title1">Night Differential</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/maintenance/premium-class">
                                    <span class="link-title1">Premium Class</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/timekeeping/maintenance/time-recorder">
                                    <span class="link-title1">Time Recorder</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</template>