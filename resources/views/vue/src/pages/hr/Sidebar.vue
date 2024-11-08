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
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/dashboard') }">              
                    <router-link class="nav-link" to="/hr/dashboard">
                        <i class="link-icon" data-feather="box"></i>
                        <span class="link-title">Dashboard</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/employees') }">
                    <router-link class="nav-link" to="/hr/employees">
                        <i class="link-icon" data-feather="users"></i>
                        <span class="link-title">Employees</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">REPORTS</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/masterlist') }">
                    <router-link class="nav-link" to="/hr/reports/masterlist">
                        <i class="link-icon" data-feather="user-check"></i>
                        <span class="link-title">Employee Masterlist</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/reports/master-file-reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#masterFile" role="button"
                        aria-expanded="false" aria-controls="masterFile">
                        <i class="link-icon" data-feather="file-minus"></i>
                        <span class="link-title">Masterfile Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="masterFile">
                        <ul class="nav sub-menu">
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
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/emp-movement">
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
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/hr/reports/employment-record/disciplinary-action">
                                    <span class="link-title1">Disciplinary Action</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item nav-category">SETTINGS</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/preference') }">
                    <router-link class="nav-link" to="/hr/preference">
                        <i class="link-icon" data-feather="settings"></i>
                        <span class="link-title">Preference</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">MAINTENANCE</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/device') }">
                    <router-link class="nav-link" to="/hr/device">
                        <i class="link-icon" data-feather="smartphone"></i>
                        <span class="link-title">Device</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">UPLOADER</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/uploader') }">
                    <router-link class="nav-link" to="/hr/uploader">
                        <i class="link-icon" data-feather="upload"></i>
                        <span class="link-title">Data Uploader</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">ORGANIZATIONAL DATA</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/org_data/structure') }">
                    <router-link class="nav-link" to="/hr/org_data/structure">
                        <i class="link-icon" data-feather="git-pull-request"></i>
                        <span class="link-title">Structure</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/org_data/company') }">
                    <router-link class="nav-link" to="/hr/org_data/company">
                        <i class="link-icon" data-feather="inbox"></i>
                        <span class="link-title">Company</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/org_data/business-units') }">
                    <router-link class="nav-link" to="/hr/org_data/business-units">
                        <i class="link-icon" data-feather="layers"></i>
                        <span class="link-title">Business Units</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/org_data/position') }">
                    <router-link class="nav-link" to="/hr/org_data/position">
                        <i class="link-icon" data-feather="user-plus"></i>
                        <span class="link-title">Position</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/org_data/approver-matrix') }">
                    <router-link class="nav-link" to="/hr/org_data/approver-matrix">
                        <i class="link-icon" data-feather="layout"></i>
                        <span class="link-title">Approver Matrix</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/org_data/company-activities') }">
                    <router-link class="nav-link" to="/hr/org_data/company-activities">
                        <i class="link-icon" data-feather="calendar"></i>
                        <span class="link-title">Company Activities/Events</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">TRANSACTION</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/transaction-logs') }">
                    <router-link class="nav-link" to="/hr/transaction-logs">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Transaction Logs</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">HEALTH & SAFETY</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/health-safety/sick-leave-monitoring') }">
                    <router-link class="nav-link" to="/hr/health-safety/sick-leave-monitoring">
                        <i class="link-icon" data-feather="monitor"></i>
                        <span class="link-title">Sick Leave Monitoring</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/hr/health-safety/incident-reporting') }">
                    <router-link class="nav-link" to="/hr/health-safety/incident-reporting">
                        <i class="link-icon" data-feather="activity"></i>
                        <span class="link-title">Incident Report</span>
                    </router-link>
                </li>
            </ul>
        </div>
    </nav>
</template>

<script setup>
$().text();
</script>