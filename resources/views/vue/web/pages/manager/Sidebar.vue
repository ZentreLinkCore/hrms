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
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/manager/dashboard') }" >
                    <router-link class="nav-link" to="/manager/dashboard">
                        <i class="link-icon" data-feather="box"></i>
                        <span class="link-title">Dashboard</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Manager Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/manager/myteam/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#myTeam" role="button"
                        aria-expanded="false" aria-controls="myTeam">
                        <i class="link-icon" data-feather="users"></i>
                        <span class="link-title">My Team</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="myTeam">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/myteam/myteam-attendance">
                                    <span class="link-title1">My Team Attendance</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/myteam/myteam-timesheet">
                                    <span class="link-title1">My Team Timesheet</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/myteam/filing-in-behalf">
                                    <span class="link-title1">Filing in Behalf</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/manager/approvers-menu/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#approversMenu" role="button"
                        aria-expanded="false" aria-controls="approversMenu">
                        <i class="link-icon" data-feather="check-circle"></i>
                        <span class="link-title">Approvers Menu</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="approversMenu">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/approvers-menu/logsheet">
                                    <span class="link-title1">Logsheet Application</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/approvers-menu/changeshift">
                                    <span class="link-title1">Change Shift Application</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/approvers-menu/overtime">
                                    <span class="link-title1">Overtime Application</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/approvers-menu/obtrip">
                                    <span class="link-title1">OB Trip Application</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/approvers-menu/leaves">
                                    <span class="link-title1">Leaves Application</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/approvers-menu/appcancellation">
                                    <span class="link-title1">Application Cancellation</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/manager/staff-schedule/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#myTeam" role="button"
                        aria-expanded="false" aria-controls="myTeam">
                        <i class="link-icon" data-feather="table"></i>
                        <span class="link-title">Staff Schedule</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="myTeam">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/staff-schedule/duty-roster">
                                    <span class="link-title1">Duty Roster</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/staff-schedule/duty-roster-scheduler">
                                    <span class="link-title1">Duty Roster Scheduler</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/staff-schedule/scheduler-uploader">
                                    <span class="link-title1">Scheduler Uploader</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/manager/management-reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#managementReports" role="button"
                        aria-expanded="false" aria-controls="managementReports">
                        <i class="link-icon" data-feather="sliders"></i>
                        <span class="link-title">Management Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="managementReports">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/management-reports/tardiness-report">
                                    <span class="link-title1">Tardiness Report</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/management-reports/ut-report">
                                    <span class="link-title1">Undertime Report</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/management-reports/absences-report">
                                    <span class="link-title1">Absences Report</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/management-reports/reso-center">
                                    <span class="link-title1">Resolution Center</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/manager/management-reports/ytd-statistics">
                                    <span class="link-title1">YTD Statistics</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</template>