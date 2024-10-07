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
                <li class="nav-item" :class="{ 'active': $route.path === '/admin/dashboard' }" >              
                    <router-link class="nav-link" to="dashboard">
                        <i class="link-icon" data-feather="box"></i>
                        <span class="link-title">Dashboard</span>
                    </router-link>
                </li>
                <!-- Employee Access -->
                <li class="nav-item nav-category">Employee Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/tk-records/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#tkRecords" role="button"
                        aria-expanded="false" aria-controls="tkRecords">
                        <i class="link-icon" data-feather="clock"></i>
                        <span class="link-title">Timekeeping Records</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="tkRecords">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/calendar">
                                    <span class="link-title1">Calendar</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/timesheet-details">
                                    <span class="link-title1">Timesheet Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/tk-applications">
                                    <span class="link-title1">Timekeeping Applications</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/leave-applications">
                                    <span class="link-title1">Leave Applications</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/application-status/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#appStatus" role="button"
                        aria-expanded="false" aria-controls="appStatus">
                        <i class="link-icon" data-feather="check-circle"></i>
                        <span class="link-title">Application Status</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="appStatus">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/logsheet">
                                    <span class="link-title1">Logsheet</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/change-shift">
                                    <span class="link-title1">Change Shift</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/overtime">
                                    <span class="link-title1">Overtime</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/obtrip">
                                    <span class="link-title1">Official Business Trip</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/leaves">
                                    <span class="link-title1">Leaves</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/compensation/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#compensation" role="button"
                        aria-expanded="false" aria-controls="compensation">
                        <i class="link-icon" data-feather="credit-card"></i>
                        <span class="link-title">Compensation</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="compensation">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/pay-slip">
                                    <span class="link-title1">Pay Slip</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/loans">
                                    <span class="link-title1">Loans</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/compensation-and-benefits">
                                    <span class="link-title1">Compensation and Benefits</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/year-to=date">
                                    <span class="link-title1">Year to Date</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/employee-profile/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#empProfile" role="button"
                        aria-expanded="false" aria-controls="empProfile">
                        <i class="link-icon" data-feather="user-check"></i>
                        <span class="link-title">Employee Profile</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="empProfile">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/employee-profile/employee-details">
                                    <span class="link-title1">Employee Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/employee-profile/change-request">
                                    <span class="link-title1">Change Request</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/announcement') }">
                    <router-link class="nav-link" to="/employee//pages/announcement">
                        <i class="link-icon" data-feather="volume-2"></i>
                        <span class="link-title">Announcement</span>
                    </router-link>
                </li>

                
                <!-- Manager Access -->
                <li class="nav-item nav-category">Manager Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/tk-records/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#tkRecords" role="button"
                        aria-expanded="false" aria-controls="tkRecords">
                        <i class="link-icon" data-feather="clock"></i>
                        <span class="link-title">Timekeeping Records</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="tkRecords">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/calendar">
                                    <span class="link-title1">Calendar</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/timesheet-details">
                                    <span class="link-title1">Timesheet Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/tk-applications">
                                    <span class="link-title1">Timekeeping Applications</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/tk-record/leave-applications">
                                    <span class="link-title1">Leave Applications</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/application-status/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#appStatus" role="button"
                        aria-expanded="false" aria-controls="appStatus">
                        <i class="link-icon" data-feather="check-circle"></i>
                        <span class="link-title">Application Status</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="appStatus">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/logsheet">
                                    <span class="link-title1">Logsheet</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/change-shift">
                                    <span class="link-title1">Change Shift</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/overtime">
                                    <span class="link-title1">Overtime</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/obtrip">
                                    <span class="link-title1">Official Business Trip</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/application-status/leaves">
                                    <span class="link-title1">Leaves</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/compensation/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#compensation" role="button"
                        aria-expanded="false" aria-controls="compensation">
                        <i class="link-icon" data-feather="credit-card"></i>
                        <span class="link-title">Compensation</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="compensation">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/pay-slip">
                                    <span class="link-title1">Pay Slip</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/loans">
                                    <span class="link-title1">Loans</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/compensation-and-benefits">
                                    <span class="link-title1">Compensation and Benefits</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/compensation/year-to=date">
                                    <span class="link-title1">Year to Date</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/employee-profile/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#empProfile" role="button"
                        aria-expanded="false" aria-controls="empProfile">
                        <i class="link-icon" data-feather="user-check"></i>
                        <span class="link-title">Employee Profile</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="empProfile">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/employee-profile/employee-details">
                                    <span class="link-title1">Employee Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/employee/pages/employee-profile/change-request">
                                    <span class="link-title1">Change Request</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/employee/pages/announcement') }">
                    <router-link class="nav-link" to="/employee//pages/announcement">
                        <i class="link-icon" data-feather="volume-2"></i>
                        <span class="link-title">Announcement</span>
                    </router-link>
                </li>

                <!-- HR Access -->
                <li class="nav-item nav-category">HR Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/master-file-reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#masterFile" role="button"
                        aria-expanded="false" aria-controls="masterFile">
                        <i class="link-icon" data-feather="users"></i>
                        <span class="link-title">Masterfile Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="masterFile">
                        <ul class="nav sub-menu">
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/employees') }">
                                <router-link class="nav-link" to="/hr/employees">
                                    <span class="link-title1">201 File</span>
                                </router-link>
                            </li>
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/masterlist') }">
                                <router-link class="nav-link" to="/hr/reports/masterlist">
                                    <span class="link-title1">Masterlist</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/hiredate">
                                    <span class="link-title1">Hired Dates</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/birthday">
                                    <span class="link-title1">Birthday</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/contacts">
                                    <span class="link-title1">Contacts</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/classification">
                                    <span class="link-title1">Classifications</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/compensation-benefits">
                                    <span class="link-title1">Compensation & Benefits</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/resignee">
                                    <span class="link-title1">Resigned Employees</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/daily-temperature">
                                    <span class="link-title1">Daily Temperature</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/employment-record/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#empRecord" role="button"
                        aria-expanded="false" aria-controls="empRecord">
                        <i class="link-icon " data-feather="book"></i>
                        <span class="link-title">Employment Record</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="empRecord">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/educational-attainment">
                                    <span class="link-title1">Educational Attainment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employment-history">
                                    <span class="link-title1">Employment History</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employees-movement">
                                    <span class="link-title1">Employee Movement</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/examinations-summary">
                                    <span class="link-title1">Examinations Taken</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/licences">
                                    <span class="link-title1">Licenses</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/training">
                                    <span class="link-title1">Trainings Taken</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/transaction-logs') }">
                    <router-link class="nav-link" to="/hr/transaction-logs">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Transaction Logs</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/preference') }">
                    <router-link class="nav-link" to="/hr/preference">
                        <i class="link-icon" data-feather="settings"></i>
                        <span class="link-title">Preference</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/device') }">
                    <router-link class="nav-link" to="/hr/device">
                        <i class="link-icon" data-feather="smartphone"></i>
                        <span class="link-title">Device List</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/uploader') }">
                    <router-link class="nav-link" to="/hr/uploader">
                        <i class="link-icon" data-feather="upload"></i>
                        <span class="link-title">Data Uploader</span>
                    </router-link>
                </li>

                <!-- Timekeeping Access -->
                <li class="nav-item nav-category">Timekeeper's Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/master-file-reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#masterFile" role="button"
                        aria-expanded="false" aria-controls="masterFile">
                        <i class="link-icon" data-feather="users"></i>
                        <span class="link-title">Masterfile Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="masterFile">
                        <ul class="nav sub-menu">
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/employees') }">
                                <router-link class="nav-link" to="/hr/employees">
                                    <span class="link-title1">201 File</span>
                                </router-link>
                            </li>
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/masterlist') }">
                                <router-link class="nav-link" to="/hr/reports/masterlist">
                                    <span class="link-title1">Masterlist</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/hiredate">
                                    <span class="link-title1">Hired Dates</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/birthday">
                                    <span class="link-title1">Birthday</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/contacts">
                                    <span class="link-title1">Contacts</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/classification">
                                    <span class="link-title1">Classifications</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/compensation-benefits">
                                    <span class="link-title1">Compensation & Benefits</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/resignee">
                                    <span class="link-title1">Resigned Employees</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/daily-temperature">
                                    <span class="link-title1">Daily Temperature</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/employment-record/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#empRecord" role="button"
                        aria-expanded="false" aria-controls="empRecord">
                        <i class="link-icon " data-feather="book"></i>
                        <span class="link-title">Employment Record</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="empRecord">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/educational-attainment">
                                    <span class="link-title1">Educational Attainment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employment-history">
                                    <span class="link-title1">Employment History</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employees-movement">
                                    <span class="link-title1">Employee Movement</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/examinations-summary">
                                    <span class="link-title1">Examinations Taken</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/licences">
                                    <span class="link-title1">Licenses</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/training">
                                    <span class="link-title1">Trainings Taken</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/transaction-logs') }">
                    <router-link class="nav-link" to="/hr/transaction-logs">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Transaction Logs</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/preference') }">
                    <router-link class="nav-link" to="/hr/preference">
                        <i class="link-icon" data-feather="settings"></i>
                        <span class="link-title">Preference</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/device') }">
                    <router-link class="nav-link" to="/hr/device">
                        <i class="link-icon" data-feather="smartphone"></i>
                        <span class="link-title">Device List</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/uploader') }">
                    <router-link class="nav-link" to="/hr/uploader">
                        <i class="link-icon" data-feather="upload"></i>
                        <span class="link-title">Data Uploader</span>
                    </router-link>
                </li>

                <!-- Payroll Access -->
                <li class="nav-item nav-category">Payroll Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/master-file-reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#masterFile" role="button"
                        aria-expanded="false" aria-controls="masterFile">
                        <i class="link-icon" data-feather="users"></i>
                        <span class="link-title">Masterfile Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="masterFile">
                        <ul class="nav sub-menu">
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/employees') }">
                                <router-link class="nav-link" to="/hr/employees">
                                    <span class="link-title1">201 File</span>
                                </router-link>
                            </li>
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/masterlist') }">
                                <router-link class="nav-link" to="/hr/reports/masterlist">
                                    <span class="link-title1">Masterlist</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/hiredate">
                                    <span class="link-title1">Hired Dates</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/birthday">
                                    <span class="link-title1">Birthday</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/contacts">
                                    <span class="link-title1">Contacts</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/classification">
                                    <span class="link-title1">Classifications</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/compensation-benefits">
                                    <span class="link-title1">Compensation & Benefits</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/resignee">
                                    <span class="link-title1">Resigned Employees</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/daily-temperature">
                                    <span class="link-title1">Daily Temperature</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/employment-record/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#empRecord" role="button"
                        aria-expanded="false" aria-controls="empRecord">
                        <i class="link-icon " data-feather="book"></i>
                        <span class="link-title">Employment Record</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="empRecord">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/educational-attainment">
                                    <span class="link-title1">Educational Attainment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employment-history">
                                    <span class="link-title1">Employment History</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employees-movement">
                                    <span class="link-title1">Employee Movement</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/examinations-summary">
                                    <span class="link-title1">Examinations Taken</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/licences">
                                    <span class="link-title1">Licenses</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/training">
                                    <span class="link-title1">Trainings Taken</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/transaction-logs') }">
                    <router-link class="nav-link" to="/hr/transaction-logs">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Transaction Logs</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/preference') }">
                    <router-link class="nav-link" to="/hr/preference">
                        <i class="link-icon" data-feather="settings"></i>
                        <span class="link-title">Preference</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/device') }">
                    <router-link class="nav-link" to="/hr/device">
                        <i class="link-icon" data-feather="smartphone"></i>
                        <span class="link-title">Device List</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/uploader') }">
                    <router-link class="nav-link" to="/hr/uploader">
                        <i class="link-icon" data-feather="upload"></i>
                        <span class="link-title">Data Uploader</span>
                    </router-link>
                </li>

                <!-- Admin Access -->
                <li class="nav-item nav-category">Admin Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/master-file-reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#masterFile" role="button"
                        aria-expanded="false" aria-controls="masterFile">
                        <i class="link-icon" data-feather="users"></i>
                        <span class="link-title">Masterfile Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="masterFile">
                        <ul class="nav sub-menu">
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/employees') }">
                                <router-link class="nav-link" to="/hr/employees">
                                    <span class="link-title1">201 File</span>
                                </router-link>
                            </li>
                            <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/masterlist') }">
                                <router-link class="nav-link" to="/hr/reports/masterlist">
                                    <span class="link-title1">Masterlist</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/hiredate">
                                    <span class="link-title1">Hired Dates</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/birthday">
                                    <span class="link-title1">Birthday</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/contacts">
                                    <span class="link-title1">Contacts</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/classification">
                                    <span class="link-title1">Classifications</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/compensation-benefits">
                                    <span class="link-title1">Compensation & Benefits</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/resignee">
                                    <span class="link-title1">Resigned Employees</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/master-file-reports/daily-temperature">
                                    <span class="link-title1">Daily Temperature</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/employment-record/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#empRecord" role="button"
                        aria-expanded="false" aria-controls="empRecord">
                        <i class="link-icon " data-feather="book"></i>
                        <span class="link-title">Employment Record</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="empRecord">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/educational-attainment">
                                    <span class="link-title1">Educational Attainment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employment-history">
                                    <span class="link-title1">Employment History</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/employees-movement">
                                    <span class="link-title1">Employee Movement</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/examinations-summary">
                                    <span class="link-title1">Examinations Taken</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/licences">
                                    <span class="link-title1">Licenses</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/training">
                                    <span class="link-title1">Trainings Taken</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/transaction-logs') }">
                    <router-link class="nav-link" to="/hr/transaction-logs">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Transaction Logs</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/preference') }">
                    <router-link class="nav-link" to="/hr/preference">
                        <i class="link-icon" data-feather="settings"></i>
                        <span class="link-title">Preference</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/device') }">
                    <router-link class="nav-link" to="/hr/device">
                        <i class="link-icon" data-feather="smartphone"></i>
                        <span class="link-title">Device List</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/uploader') }">
                    <router-link class="nav-link" to="/hr/uploader">
                        <i class="link-icon" data-feather="upload"></i>
                        <span class="link-title">Data Uploader</span>
                    </router-link>
                </li>
            </ul>
        </div>
    </nav>
</template>