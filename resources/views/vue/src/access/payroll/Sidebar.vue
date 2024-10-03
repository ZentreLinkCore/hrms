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
                <li class="nav-item nav-category">Payroll Access</li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/payroll-process/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#payrollProcess" role="button"
                        aria-expanded="false" aria-controls="payrollProcess">
                        <i class="link-icon" data-feather="refresh-ccw"></i>
                        <span class="link-title">Regular Process</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="payrollProcess">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-process/payroll-processing">
                                    <span class="link-title1">Payroll Processing</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/special-process/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#specialProcess" role="button"
                        aria-expanded="false" aria-controls="specialProcess">
                        <i class="link-icon" data-feather="repeat"></i>
                        <span class="link-title">Special Process</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="specialProcess">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/special-process/finalpay-processing">
                                    <span class="link-title1">Final Pay Processing</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/special-process/13thmonth-processing">
                                    <span class="link-title1">13th Month Processing</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/offcycle-process/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#offCycle" role="button"
                        aria-expanded="false" aria-controls="offCycle">
                        <i class="link-icon" data-feather="pocket"></i>
                        <span class="link-title">Off Cycle Process</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="offCycle">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/offcycle-process/retro-active-processing">
                                    <span class="link-title1">Retro Active Processing</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/yearend-process/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#yearEnd" role="button"
                        aria-expanded="false" aria-controls="yearEnd">
                        <i class="link-icon" data-feather="book-open"></i>
                        <span class="link-title">Year End Process</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="yearEnd">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/yearend-process/yearend-processing">
                                    <span class="link-title1">Year End Processing</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/payroll-entries/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#payrollEntries" role="button"
                        aria-expanded="false" aria-controls="payrollEntries">
                        <i class="link-icon" data-feather="package"></i>
                        <span class="link-title">Payroll Entries</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="payrollEntries">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-entries/timesheet-summary">
                                    <span class="link-title1">Timesheet Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-entries/batch-entry">
                                    <span class="link-title1">Batch Entry</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-entries/recurring-entry">
                                    <span class="link-title1">Recurring Entry</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-entries/service-charge">
                                    <span class="link-title1">Service Charge</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-entries/bonuses">
                                    <span class="link-title1">Bonuses</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-entries/loans">
                                    <span class="link-title1">Employee Loans</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/payroll-entries/uploader">
                                    <span class="link-title1">Data Uploader</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#payrollReports" role="button"
                        aria-expanded="false" aria-controls="payrollReports">
                        <i class="link-icon" data-feather="mail"></i>
                        <span class="link-title">Payroll Reports</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="payrollReports">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/payroll-register">
                                    <span class="link-title1">Payroll Register</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/payroll-summary">
                                    <span class="link-title1">Payroll Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/payslip">
                                    <span class="link-title1">Payslip</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/yeartodate">
                                    <span class="link-title1">Year to Date</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/pro-rate13th">
                                    <span class="link-title1">13th Month Pro Rated</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/leave-usage">
                                    <span class="link-title1">Leave Usage</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/overtime-summary">
                                    <span class="link-title1">Overtime Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/nidgth-diff-summary">
                                    <span class="link-title1">Night Differential Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/absences-summary">
                                    <span class="link-title1">Absences Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/late-summary">
                                    <span class="link-title1">Late/Tardines Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/undertime-summary">
                                    <span class="link-title1">Undertime Summary</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/cs-adj-summary">
                                    <span class="link-title1">Change Shift Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/logsheet-adj-summary">
                                    <span class="link-title1">Logsheet Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/overtime-adj-summary">
                                    <span class="link-title1">Overtime Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/obtrip-adj-summary">
                                    <span class="link-title1">OB Trip Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/leave-adj-summary">
                                    <span class="link-title1">Leave Adjustment</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/reports/leave-adj-summary">
                                    <span class="link-title1">Transaction Logs</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/prooflist-reports/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#prooflist" role="button"
                        aria-expanded="false" aria-controls="prooflist">
                        <i class="link-icon" data-feather="paperclip"></i>
                        <span class="link-title">Prooflist</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="prooflist">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/prooflist-reports/deduction-details">
                                    <span class="link-title1">Deduction Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/prooflist-reports/loan-details">
                                    <span class="link-title1">Loan Deduction Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/prooflist-reports/taxable-details">
                                    <span class="link-title1">Taxable Income Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/prooflist-reports/npntaxable-details">
                                    <span class="link-title1">Non-taxable Income Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/prooflist-reports/transaction-details">
                                    <span class="link-title1">Transaction Details</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/prooflist-reports/overtime-details">
                                    <span class="link-title1">Overtime Details</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/government-routines/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#govRoutines" role="button"
                        aria-expanded="false" aria-controls="govRoutines">
                        <i class="link-icon" data-feather="pie-chart"></i>
                        <span class="link-title">Government Routines</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="govRoutines">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/government-routines/sss">
                                    <span class="link-title1">SSS</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/government-routines/philhealth">
                                    <span class="link-title1">PhilHealth</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/government-routines/pagibig">
                                    <span class="link-title1">Pag-ibig</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/government-routines/bir">
                                    <span class="link-title1">BIR</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/maintenance/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#maintenance" role="button"
                        aria-expanded="false" aria-controls="maintenance">
                        <i class="link-icon" data-feather="tool"></i>
                        <span class="link-title">Payroll Maintenance</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="maintenance">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/maintenance/payroll-periods">
                                    <span class="link-title1">Payroll Periods</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/maintenance/bank-setup">
                                    <span class="link-title1">Bank Setup</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/maintenance/loan-types">
                                    <span class="link-title1">Loan Types</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item" :class="{ 'active': $route.path.startsWith('/payroll/lookup-values/') }">
                    <a class="nav-link" data-bs-toggle="collapse" href="#lookupValues" role="button"
                        aria-expanded="false" aria-controls="lookupValues">
                        <i class="link-icon" data-feather="search"></i>
                        <span class="link-title">Lookup Values</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse" id="lookupValues">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/lookup-values/payroll-groups">
                                    <span class="link-title1">Payroll Groups</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/lookup-values/transaction-class">
                                    <span class="link-title1">Transaction Class</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/lookup-values/transaction-types">
                                    <span class="link-title1">Transaction Types</span>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/lookup-values/chart-of-accounts">
                                    <span class="link-title1">Chart of Accounts</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</template>