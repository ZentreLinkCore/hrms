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
                <li class="nav-item nav-category">MAIN</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/dashboard') }">              
                    <router-link class="nav-link" to="/employee/dashboard">
                        <i class="link-icon" data-feather="box"></i>
                        <span class="link-title">Dashboard</span>
                    </router-link>
                </li>

                <li class="nav-item nav-category">TIMEKEEPING RECORDS</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/tk-record/calendar') }">
                    <router-link class="nav-link" to="/employee/pages/tk-record/calendar">
                        <i class="link-icon" data-feather="calendar"></i>
                        <span class="link-title">Calendar</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/tk-record/timesheet-details') }">
                    <router-link class="nav-link" to="/employee/pages/tk-record/timesheet-details">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Timesheet Details</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/tk-record/tk-applications') }">
                    <router-link class="nav-link" to="/employee/pages/tk-record/tk-applications">
                        <i class="link-icon" data-feather="book"></i>
                        <span class="link-title">Timekeeping Applications</span>
                    </router-link>
                </li>

                <li class="nav-item nav-category">STATUS</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/status/application-status') }">
                    <router-link class="nav-link" to="/employee/status/application-status">
                        <i class="link-icon" data-feather="pie-chart"></i>
                        <span class="link-title">Application Status</span>
                    </router-link>
                </li>

                <li class="nav-item nav-category">COMPENSATION</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/compensation/pay-slip') }">
                    <router-link class="nav-link" to="/employee/pages/compensation/pay-slip">
                        <i class="link-icon" data-feather="columns"></i>
                        <span class="link-title">Pay Slip</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/compensation/loans') }">
                    <router-link class="nav-link" to="/employee/pages/compensation/loans">
                        <i class="link-icon" data-feather="file-minus"></i>
                        <span class="link-title">Loans</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/compensation/compensation-and-benefits') }">
                    <router-link class="nav-link" to="/employee/pages/compensation/compensation-and-benefits">
                        <i class="link-icon" data-feather="file-plus"></i>
                        <span class="link-title">Compensation and Benefits</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/compensation/year-to-date') }">
                    <router-link class="nav-link" to="/employee/pages/compensation/year-to-date">
                        <i class="link-icon" data-feather="book-open"></i>
                        <span class="link-title">Year to Date</span>
                    </router-link>
                </li>

                <li class="nav-item nav-category">EMPLOYEE PROFILE</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/employee-profile/employee-details') }">
                    <router-link class="nav-link" to="/employee/pages/employee-profile/employee-details">
                        <i class="link-icon" data-feather="user-check"></i>
                        <span class="link-title">Employee Details</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/employee-profile/change-request') }">
                    <router-link class="nav-link" to="/employee/pages/employee-profile/change-request">
                        <i class="link-icon" data-feather="user-x"></i>
                        <span class="link-title">Change Request</span>
                    </router-link>
                </li>

                <li class="nav-item nav-category">Announcement</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/announcement') }">
                    <router-link class="nav-link" to="/employee/pages/announcement">
                        <i class="link-icon" data-feather="volume-2"></i>
                        <span class="link-title">Announcement</span>
                    </router-link>
                </li>
            </ul>
        </div>
    </nav>
</template>