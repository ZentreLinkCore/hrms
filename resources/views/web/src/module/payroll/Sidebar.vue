<template>
    <nav class="navbar navbar-light navbar-vertical navbar-expand-xl" v-if="isNav == 'vertical'">
        <div class="navbar-top-header d-flex align-items-center">
            <div class="toggle-icon-wrapper">
                <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" id="nav-toggle-btn" data-bs-toggle="tooltip" data-bs-placement="left" title="Toggle Navigation">
                    <span class="navbar-toggle-icon">
                        <span class="toggle-line"></span>
                    </span>
                </button>
            </div>
            <a class="navbar-brand" href="https://prium.github.io/falcon/v3.23.0/index.html">
                <div class="d-flex align-items-center py-3">
                        <!-- <img class="me-2" src="/public/assets/images/icons/spot-illustrations/falcon.png" alt="" width="40" /> -->
                        <svg class="text-primary icon-30" version="1.0" xmlns="http://www.w3.org/2000/svg" style="width:2.4rem;"
                             viewBox="0 0 1351.000000 946.000000" fill="none" preserveAspectRatio="xMidYMid meet">
                            <g transform="translate(0.000000,946.000000) scale(0.100000,-0.100000)" fill="currentColor" stroke="none">
                                <path d="M9105 8548 c-44 -50 -105 -119 -136 -152 -119 -130 -375 -419 -402
                                        -454 -16 -20 -59 -69 -95 -107 -37 -39 -112 -122 -167 -185 -55 -62 -127 -144
                                        -160 -180 -33 -37 -98 -109 -143 -161 -183 -206 -280 -315 -347 -389 -38 -42
                                        -110 -123 -160 -180 -49 -57 -117 -133 -150 -170 -33 -36 -69 -77 -79 -91 -11
                                        -13 -54 -60 -95 -105 -42 -44 -119 -129 -171 -189 -52 -60 -124 -141 -160
                                        -180 -36 -40 -108 -121 -160 -180 -105 -119 -177 -200 -291 -326 -42 -46 -89
                                        -100 -105 -119 -15 -19 -57 -67 -93 -106 -36 -39 -106 -117 -156 -174 -49 -57
                                        -124 -140 -165 -185 -41 -45 -118 -130 -170 -190 -52 -60 -124 -141 -160 -180
                                        -89 -98 -252 -282 -341 -384 -41 -47 -105 -119 -144 -162 -38 -42 -110 -123
                                        -160 -179 -49 -57 -119 -135 -155 -174 -36 -40 -112 -125 -170 -191 -58 -66
                                        -130 -147 -160 -180 -31 -33 -78 -85 -104 -115 -27 -30 -54 -58 -61 -62 -15
                                        -9 -53 30 -251 252 -71 80 -201 226 -289 324 -88 98 -203 227 -255 286 -52 58
                                        -189 212 -305 340 -115 129 -238 266 -271 304 -34 39 -93 107 -133 151 -39 44
                                        -71 86 -71 93 0 7 102 128 228 269 125 141 259 293 298 337 39 45 185 209 324
                                        366 286 323 488 551 610 690 46 52 121 137 168 188 l84 92 633 0 c348 0 640 3
                                        648 6 9 3 123 121 254 262 131 141 272 293 313 337 42 44 132 141 200 215 68
                                        74 163 176 210 225 47 50 138 147 202 216 l117 126 -52 6 c-72 9 -3048 7
                                        -3068 -1 -9 -4 -123 -128 -254 -277 -130 -148 -281 -319 -334 -380 -114 -128
                                        -379 -431 -460 -525 -31 -35 -77 -87 -102 -115 -25 -27 -158 -178 -295 -335
                                        -317 -362 -633 -722 -895 -1020 -114 -129 -246 -280 -294 -335 -48 -55 -163
                                        -185 -254 -289 -91 -104 -166 -192 -166 -196 0 -7 223 -261 790 -901 154 -173
                                        361 -407 460 -520 99 -112 205 -231 235 -264 30 -33 136 -153 235 -265 266
                                        -303 651 -737 709 -801 28 -30 89 -99 136 -153 47 -54 114 -130 150 -170 36
                                        -40 79 -88 95 -107 79 -92 244 -276 260 -289 10 -8 30 -31 45 -52 24 -33 91
                                        -110 226 -257 27 -31 76 -86 108 -123 32 -38 64 -68 70 -67 11 1 83 78 356
                                        384 84 94 202 226 263 295 62 69 146 162 187 207 41 44 118 130 170 189 52 59
                                        124 140 160 179 36 39 108 120 160 180 52 60 131 148 175 195 44 48 123 135
                                        175 195 52 59 129 145 170 190 41 46 125 138 185 206 61 67 139 155 175 194
                                        36 39 112 124 170 190 58 65 137 153 175 195 39 43 79 88 90 102 23 28 138
                                        157 245 274 41 45 120 132 175 194 55 62 129 145 165 184 36 40 112 125 170
                                        191 58 65 134 150 170 190 36 39 112 125 170 189 58 65 139 155 180 200 41 46
                                        122 136 180 201 58 66 139 156 180 200 41 45 118 130 170 190 52 60 129 145
                                        170 190 41 44 89 97 105 116 99 117 279 309 291 309 15 0 53 -40 275 -290 90
                                        -101 207 -232 259 -290 52 -59 221 -248 375 -421 153 -173 296 -332 316 -354
                                        168 -182 339 -382 339 -395 0 -9 -42 -63 -92 -121 -51 -57 -220 -248 -377
                                        -424 -156 -176 -329 -372 -385 -435 -56 -63 -210 -236 -341 -384 -132 -149
                                        -295 -333 -363 -410 -68 -78 -133 -149 -144 -158 -19 -17 -66 -18 -662 -19
                                        l-641 0 -196 -212 c-108 -117 -265 -286 -350 -377 -84 -91 -203 -219 -264
                                        -285 -344 -368 -463 -500 -459 -506 2 -4 703 -7 1558 -8 l1554 -2 109 123
                                        c121 136 224 254 543 618 117 135 234 268 259 295 25 28 87 97 136 155 50 57
                                        128 147 175 200 47 53 162 183 255 290 94 106 226 257 295 335 106 120 410
                                        467 741 845 46 53 147 167 224 255 281 319 315 359 313 366 -2 4 -151 175
                                        -333 380 -515 580 -1057 1193 -1170 1319 -56 63 -232 261 -390 440 -158 179
                                        -410 462 -559 629 -149 167 -280 315 -290 330 -11 14 -49 58 -85 97 -36 38
                                        -106 117 -156 174 -49 57 -113 129 -140 159 -28 31 -64 72 -80 91 -17 19 -59
                                        66 -95 105 -36 40 -101 113 -145 163 -44 51 -87 92 -95 92 -8 0 -51 -42 -95
                                        -92z" 
                                />
                            </g>
                        </svg>
                        <span class="font-sans-serif text-primary">Builder</span>
                </div>
            </a>
        </div>
        <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
            <div class="navbar-vertical-content scrollbar">
                <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                    <li class="nav-item mb-3">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Main</div>
                        </div>
                        <router-link class="nav-link" active-class="active" to="/payroll/dashboard" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-home"></span>
                                </span>
                                <span class="nav-link-text ps-1">Dashboard</span>
                            </div>
                        </router-link>
                    </li>
                    <li class="nav-item mb-3" v-if="user?.approver && user.approver === true && user.access_type_id == 6">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Approvals List</div>
                        </div>
                        <a class="nav-link dropdown-indicator" href="#appmenu" role="button" data-bs-toggle="collapse" :aria-expanded="$route.path.startsWith('/payroll/approvers-menu')" aria-controls="appmenu">
                            <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-check-circle"></span></span><span class="nav-link-text ps-1">Approvers Menu</span></div>
                        </a>
                        <ul class="nav collapse" :class="{ 'show': $route.path.startsWith('/payroll/approvers-menu') }" id="appmenu">
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/approvers-menu/applications-request">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Applications Request</span>
                                    </div>
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link class="nav-link" active-class="active" to="/payroll/approvers-menu/appcancellation">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Cancellation</span>
                                    </div>
                                </router-link>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item mb-3">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Payroll Processing</div>
                        </div>
                        <router-link class="nav-link" active-class="active" to="/payroll/pprocess/regular-cycle" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-sync-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">Regular Cycle</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/pprocess/special-pay" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-gift"></span>
                                </span>
                                <span class="nav-link-text ps-1">Special Pay</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/pprocess/thirteen-month" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-calendar-check"></span>
                                </span>
                                <span class="nav-link-text ps-1">13th Month Pay</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/pprocess/offcycle" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-history"></span>
                                </span>
                                <span class="nav-link-text ps-1">Retro Active</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/pprocess/final-pay" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-hand-holding-usd"></span>
                                </span>
                                <span class="nav-link-text ps-1">Final Pay</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/pprocess/year-end" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-calendar-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">Year End</span>
                            </div>
                        </router-link>
                    </li>
                    <li class="nav-item mb-3">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Entries</div>
                        </div>
                        <router-link class="nav-link" active-class="active" to="/payroll/pay-entries/entries" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-file-signature"></span>
                                </span>
                                <span class="nav-link-text ps-1">Payroll Entries</span>
                            </div>
                        </router-link>
                    </li>
                    <li class="nav-item mb-3">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Reports</div>
                        </div>
                        <router-link class="nav-link" active-class="active" to="/payroll/reports/tk-reports" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-clock"></span>
                                </span>
                                <span class="nav-link-text ps-1">Timekeeping Reports</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/reports/timesheet-adjustment" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-edit"></span>
                                </span>
                                <span class="nav-link-text ps-1">Timesheet Adjustment</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/reports/preports" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-file-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">Payroll Reports</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/reports/prooflist" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-list-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">Prooflist</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/reports/transaction-logs" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-exchange-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">Transaction Logs</span>
                            </div>
                        </router-link>
                    </li>
                    <li class="nav-item mb-3">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Government Routines</div>
                        </div>
                        <router-link class="nav-link" active-class="active" to="/payroll/gov-routines/sss" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-shield-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">SSS</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/gov-routines/philhealth" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-heartbeat"></span>
                                </span>
                                <span class="nav-link-text ps-1">Philhealth</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/gov-routines/pagibig" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-home"></span>
                                </span>
                                <span class="nav-link-text ps-1">Pagibig</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/gov-routines/bir" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-receipt"></span>
                                </span>
                                <span class="nav-link-text ps-1">BIR</span>
                            </div>
                        </router-link>
                    </li>
                    <li class="nav-item mb-3">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Maintenance</div>
                        </div>
                        <router-link class="nav-link" active-class="active" to="/payroll/maintenance/payroll-periods" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-calendar-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">Payroll Periods</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/maintenance/pay-group" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-users"></span>
                                </span>
                                <span class="nav-link-text ps-1">Payroll Groups</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/maintenance/bank-setup" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-university"></span>
                                </span>
                                <span class="nav-link-text ps-1">Bank List</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/maintenance/overtime-rates" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-business-time"></span>
                                </span>
                                <span class="nav-link-text ps-1">Overtime Rates</span>
                            </div>
                        </router-link>
                    </li>
                    <li class="nav-item mb-3">
                        <div class="row navbar-vertical-label-wrapper">
                            <div class="col-auto navbar-vertical-label">Account Classification</div>
                        </div>
                        <router-link class="nav-link" active-class="active" to="/payroll/acc-classification/loan-type" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-hand-holding"></span>
                                </span>
                                <span class="nav-link-text ps-1">Loan Types</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/acc-classification/transaction-class" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-exchange-alt"></span>
                                </span>
                                <span class="nav-link-text ps-1">Transaction Class</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/acc-classification/transaction-type" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-tags"></span>
                                </span>
                                <span class="nav-link-text ps-1">Transaction Types</span>
                            </div>
                        </router-link>
                        <router-link class="nav-link" active-class="active" to="/payroll/acc-classification/chart-of-account" role="button">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-chart-pie"></span>
                                </span>
                                <span class="nav-link-text ps-1">Accounting & ERP</span>
                            </div>
                        </router-link>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const props = defineProps({
    user: Object
});

const isNav = ref('vertical');

onMounted(() => {
    const getIsNav = localStorage.getItem('isNavPosition');
    if(getIsNav){
        isNav.value = getIsNav;
    }
});
</script>