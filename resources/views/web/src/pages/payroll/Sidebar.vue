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
        <div class="sidebar-body perfect-scrollbar-example">
            <ul class="nav" id="sidebarNav">
                <li class="nav-item nav-category">Main</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/dashboard') }" >
                    <router-link class="nav-link" to="/payroll/dashboard">
                        <i class="link-icon" data-feather="box"></i>
                        <span class="link-title">Dashboard</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Payroll Processing</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/pprocess/regular-cycle') }">
                    <router-link class="nav-link" to="/payroll/pprocess/regular-cycle">
                        <i class="link-icon" data-feather="refresh-ccw"></i>
                        <span class="link-title">Regular Cycle</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/pprocess/special-pay') }">
                    <router-link class="nav-link" to="/payroll/pprocess/special-pay">
                        <i class="link-icon" data-feather="repeat"></i>
                        <span class="link-title">Special Pay</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/pprocess/thirteen-month') }">
                    <router-link class="nav-link" to="/payroll/pprocess/thirteen-month">
                        <i class="link-icon" data-feather="calendar"></i>
                        <span class="link-title">13th Month Pay</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/pprocess/offcycle') }">
                    <router-link class="nav-link" to="/payroll/pprocess/offcycle">
                        <i class="link-icon" data-feather="pocket"></i>
                        <span class="link-title">Retro Active</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/pprocess/final-pay') }">
                    <router-link class="nav-link" to="/payroll/pprocess/final-pay">
                        <i class="link-icon" data-feather="arrow-down-circle"></i>
                        <span class="link-title">Final Pay</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/pprocess/year-end') }">
                    <router-link class="nav-link" to="/payroll/pprocess/year-end">
                        <i class="link-icon" data-feather="book-open"></i>
                        <span class="link-title">Year End</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Entries</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/pay-entries/entries') }">
                    <router-link class="nav-link" to="/payroll/pay-entries/entries">
                        <i class="link-icon" data-feather="copy"></i>
                        <span class="link-title">Payroll Entries</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Reports</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/reports/tk-reports') }">
                    <router-link class="nav-link" to="/payroll/reports/tk-reports">
                        <i class="link-icon" data-feather="align-left"></i>
                        <span class="link-title">Timekeeping Reports</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/reports/timesheet-adjustment') }">
                    <router-link class="nav-link" to="/payroll/reports/timesheet-adjustment">
                        <i class="link-icon" data-feather="check-square"></i>
                        <span class="link-title">Timesheet Adjustment</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/reports/preports') }">
                    <router-link class="nav-link" to="/payroll/reports/preports">
                        <i class="link-icon" data-feather="database"></i>
                        <span class="link-title">Payroll Reports</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/reports/prooflist') }">
                    <router-link class="nav-link" to="/payroll/reports/prooflist">
                        <i class="link-icon" data-feather="list"></i>
                        <span class="link-title">Prooflist</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/reports/transaction-logs') }">
                    <router-link class="nav-link" to="/payroll/reports/transaction-logs">
                        <i class="link-icon" data-feather="cast"></i>
                        <span class="link-title">Transaction Logs</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Government Routines</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/gov-routines/sss') }">
                    <router-link class="nav-link" to="/payroll/gov-routines/sss">
                        <i class="link-icon" data-feather="check"></i>
                        <span class="link-title">SSS</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/gov-routines/philhealth') }">
                    <router-link class="nav-link" to="/payroll/gov-routines/philhealth">
                        <i class="link-icon" data-feather="check"></i>
                        <span class="link-title">Philhealth</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/gov-routines/pagibig') }">
                    <router-link class="nav-link" to="/payroll/gov-routines/pagibig">
                        <i class="link-icon" data-feather="check"></i>
                        <span class="link-title">Pagibibg</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/gov-routines/bir') }">
                    <router-link class="nav-link" to="/payroll/gov-routines/bir">
                        <i class="link-icon" data-feather="check"></i>
                        <span class="link-title">BIR</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Maintenance</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/maintenance/payroll-periods') }">
                    <router-link class="nav-link" to="/payroll/maintenance/payroll-periods">
                        <i class="link-icon" data-feather="bar-chart-2"></i>
                        <span class="link-title">Payroll Periods</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/maintenance/pay-group') }">
                    <router-link class="nav-link" to="/payroll/maintenance/pay-group">
                        <i class="link-icon" data-feather="chrome"></i>
                        <span class="link-title">Payroll Groups</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/maintenance/bank-setup') }">
                    <router-link class="nav-link" to="/payroll/maintenance/bank-setup">
                        <i class="link-icon" data-feather="briefcase"></i>
                        <span class="link-title">Bank List</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/maintenance/overtime-rates') }">
                    <router-link class="nav-link" to="/payroll/maintenance/overtime-rates">
                        <i class="link-icon" data-feather="watch"></i>
                        <span class="link-title">Overtime Rates</span>
                    </router-link>
                </li>
                <li class="nav-item nav-category">Account Classification</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/acc-classification/loan-type') }">
                    <router-link class="nav-link" to="/payroll/acc-classification/loan-type">
                        <i class="link-icon" data-feather="file-minus"></i>
                        <span class="link-title">Loan Types</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/acc-classification/transaction-class') }">
                    <router-link class="nav-link" to="/payroll/acc-classification/transaction-class">
                        <i class="link-icon" data-feather="folder"></i>
                        <span class="link-title">Transaction Class</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/acc-classification/transaction-type') }">
                    <router-link class="nav-link" to="/payroll/acc-classification/transaction-type">
                        <i class="link-icon" data-feather="bookmark"></i>
                        <span class="link-title">Transaction Types</span>
                    </router-link>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/acc-classification/chart-of-account') }">
                    <router-link class="nav-link" to="/payroll/acc-classification/chart-of-account">
                        <i class="link-icon" data-feather="codepen"></i>
                        <span class="link-title">Accounting & ERP</span>
                    </router-link>
                </li>
            </ul>
        </div>
    </nav>
</template>