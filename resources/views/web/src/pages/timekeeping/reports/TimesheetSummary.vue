<style scoped>
@import '/public/assets/css/timekeeping/main_timekeeping.css';
</style>

<template>
    <div class="page-content">
        <Spinner :isVisible="isLoading"/>
        <div class="row align-items-center">
            <div class="col-md-6">
                <nav class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">TIMEKEEPER'S ACCESS</a></li>
                        <li class="breadcrumb-item"><a href="#">Reports</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Timesheet Summary</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-icon-text" @click="goBack">
                        <i class="icon-lg mdi mdi-arrow-left-bold-circle"></i>
                        Back
                    </button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Timesheet Summary</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printTable"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-file-excel-outline"></span> &nbsp; Export to Excel</a>
                                    <!-- <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportToPDF"><span class="mdi mdi-file-pdf-box"></span> &nbsp; Export to PDF</a> -->
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="d-flex align-items-center">
                                <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" class="form-select form-select-sm">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="500">500</option>
                                </select>
                                <label class="ms-2">entries</label>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="custom-th sticky-column" style="text-align: center; vertical-align: middle;">EmpID</th>
                                        <th rowspan="2" class="custom-th sticky-column" style="text-align: center; vertical-align: middle;">Employee Name</th>
                                        <th rowspan="2" class="custom-th" style="text-align: center; vertical-align: middle;">Business Unit</th>
                                        <th colspan="4" class="custom-th-tk-red" style="text-align: center; color: #f2473e;">Attendance</th>
                                        <th colspan="13" class="custom-th-tk-blue" style="text-align: center; color: #174de3;">Leaves (Days)</th>
                                        <th class="custom-th-tk-orange" style="text-align: center; color: #f39716;">OBT</th>
                                        <th colspan="7" class="custom-th-tk-green" style="text-align: center; color: #049119;">Overtime</th>
                                        <th colspan="6" class="custom-th-tk-violet" style="text-align: center; color: #3b0172;">Night Premium</th>
                                        <th colspan="6" class="custom-th-tk-dsky" style="text-align: center; color: #007fb6;">Night Premium Overtime</th>
                                        <th colspan="4" class="custom-th-tk-dorange" style="text-align: center; color: #c15700;">Holidays</th>
                                        <th colspan="3" class="custom-th-tk-pink" style="text-align: center; color: #aa00b0;">Adjustment Attendance</th>
                                        <th colspan="7" class="custom-th-tk-bluegreen" style="text-align: center; color: #00a083;">Adjustment Overtime</th>
                                        <th colspan="6" class="custom-th-tk-dlemon" style="text-align: center; color: #4c4f02ed;">Adjustment Night Premium</th>
                                        <th colspan="6" class="custom-th-tk-dgreen" style="text-align: center; color: #026019ed;">Adjustment Night Premium Overtime</th>
                                    </tr>
                                    <tr>
                                        <th class="custom-th-tk-red" style="text-align: center;">Work Hours</th>
                                        <th class="custom-th-tk-red" style="text-align: center;">Tardy</th>
                                        <th class="custom-th-tk-red" style="text-align: center;">Undertime</th>
                                        <th class="custom-th-tk-red" style="text-align: center;">Absent</th>
                                        <!-- Leaves -->
                                        <th class="custom-th-tk-blue" style="text-align: center;">LWOP</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">VL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">SL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">BDL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">EL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">EDO</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">CL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">BRVL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">ML</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">PL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">SPL</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">VAWC</th>
                                        <th class="custom-th-tk-blue" style="text-align: center;">MCL</th>
                                        <!-- OBT -->
                                        <th class="custom-th-tk-orange" style="text-align: center;">OBT</th>
                                        <!-- Overtime -->
                                        <th class="custom-th-tk-green" style="text-align: center;">Reg. OT</th>
                                        <th class="custom-th-tk-green" style="text-align: center;">RD</th>
                                        <th class="custom-th-tk-green" style="text-align: center;">OT RD</th>
                                        <th class="custom-th-tk-green" style="text-align: center;">OT SH</th>
                                        <th class="custom-th-tk-green" style="text-align: center;">OT LH</th>
                                        <th class="custom-th-tk-green" style="text-align: center;">OT RD SH</th>
                                        <th class="custom-th-tk-green" style="text-align: center;">OT RD LH</th>
                                        <!-- NP -->
                                        <th class="custom-th-tk-violet" style="text-align: center;">Reg. NP</th>
                                        <th class="custom-th-tk-violet" style="text-align: center;">NP RD</th>
                                        <th class="custom-th-tk-violet" style="text-align: center;">NP SH</th>
                                        <th class="custom-th-tk-violet" style="text-align: center;">NP LH</th>
                                        <th class="custom-th-tk-violet" style="text-align: center;">NP RD SH</th>
                                        <th class="custom-th-tk-violet" style="text-align: center;">NP RD LH</th>
                                        <!-- NPOT -->
                                        <th class="custom-th-tk-dsky" style="text-align: center;">Reg. NPOT</th>
                                        <th class="custom-th-tk-dsky" style="text-align: center;">NPOT RD</th>
                                        <th class="custom-th-tk-dsky" style="text-align: center;">NPOT SH</th>
                                        <th class="custom-th-tk-dsky" style="text-align: center;">NPOT LH</th>
                                        <th class="custom-th-tk-dsky" style="text-align: center;">NPOT RD SH</th>
                                        <th class="custom-th-tk-dsky" style="text-align: center;">NPOT RD LH</th>
                                        <!-- HOLIDAY -->
                                        <th class="custom-th-tk-dorange" style="text-align: center;">SH</th>
                                        <th class="custom-th-tk-dorange" style="text-align: center;">LH</th>
                                        <th class="custom-th-tk-dorange" style="text-align: center;">SHRD</th>
                                        <th class="custom-th-tk-dorange" style="text-align: center;">LHRD</th>
                                        <!-- ADJUSTMENT -->
                                        <th class="custom-th-tk-pink" style="text-align: center;">ADJ Tardy</th>
                                        <th class="custom-th-tk-pink" style="text-align: center;">ADJ Undertime</th>
                                        <th class="custom-th-tk-pink" style="text-align: center;">ADJ Absent</th>
                                        <!-- ADJ OT -->
                                        <th class="custom-th-tk-bluegreen" style="text-align: center;">Reg. OT</th>
                                        <th class="custom-th-tk-bluegreen" style="text-align: center;">RD</th>
                                        <th class="custom-th-tk-bluegreen" style="text-align: center;">OT RD</th>
                                        <th class="custom-th-tk-bluegreen" style="text-align: center;">OT SH</th>
                                        <th class="custom-th-tk-bluegreen" style="text-align: center;">OT LH</th>
                                        <th class="custom-th-tk-bluegreen" style="text-align: center;">OT RD SH</th>
                                        <th class="custom-th-tk-bluegreen" style="text-align: center;">OT RD LH</th>
                                        <!-- ADJ NP -->
                                        <th class="custom-th-tk-dlemon" style="text-align: center;">Reg. NP</th>
                                        <th class="custom-th-tk-dlemon" style="text-align: center;">NP RD</th>
                                        <th class="custom-th-tk-dlemon" style="text-align: center;">NP SH</th>
                                        <th class="custom-th-tk-dlemon" style="text-align: center;">NP LH</th>
                                        <th class="custom-th-tk-dlemon" style="text-align: center;">NP RD SH</th>
                                        <th class="custom-th-tk-dlemon" style="text-align: center;">NP RD LH</th>
                                        <!-- ADJ NPOT -->
                                        <th class="custom-th-tk-dgreen" style="text-align: center;">Reg. NPOT</th>
                                        <th class="custom-th-tk-dgreen" style="text-align: center;">NPOT RD</th>
                                        <th class="custom-th-tk-dgreen" style="text-align: center;">NPOT SH</th>
                                        <th class="custom-th-tk-dgreen" style="text-align: center;">NPOT DLH</th>
                                        <th class="custom-th-tk-dgreen" style="text-align: center;">NPOT RD SH</th>
                                        <th class="custom-th-tk-dgreen" style="text-align: center;">NPOT RD LH</th>
                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    <tr v-if="isLoading">
                                        <td style="text-align: center"></td>
                                    </tr>
                                    <tr v-else-if="totalItems == 0">
                                        <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                    </tr>
                                    <tr v-else v-for="emp in data.data" :key="emp.id">
                                        <td class="sticky-column" style="text-align: left">{{ emp.empid }}</td>
                                        <td class="sticky-column" style="text-align: left">{{ emp.lname }}</td>
                                        <td style="text-align: left">{{ emp.fname }}</td>
                                        <td style="text-align: left">{{ emp.mname }}</td>
                                        <td style="text-align: center">{{ emp.joblvl }}</td>
                                        <td style="text-align: center">{{ emp.gender }}</td>
                                        <td style="text-align: center">{{ emp.position }}</td>
                                        <td style="text-align: center">{{ emp.paygrp }}</td>
                                        <td style="text-align: center">{{ emp.hire_date }}</td>
                                        <td style="text-align: center">{{ emp.regular_date }}</td>
                                        <td style="text-align: center">{{ emp.separation_date }}</td>
                                        <td style="text-align: center">{{ emp.years_of_service }}</td>
                                        <td style="text-align: center">{{ emp.unit }}</td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center">{{ emp.sss_no }}</td>
                                        <td style="text-align: center">{{ emp.philhealth_no }}</td>
                                        <td style="text-align: center">{{ emp.hdmf_no }}</td>
                                        <td style="text-align: center">{{ emp.tin_no }}</td>
                                        <td style="text-align: center">{{ emp.bank_acc_no }}</td>
                                        <td style="text-align: center">{{ emp.emp_stat }}</td>
                                        <td style="text-align: center">{{ emp.acct_stat }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="background-color: rgb(117 111 116 / 93%);">Head Count: 90</td>
                                        <td style="background-color: rgb(117 111 116 / 93%); text-align: end;">Total</td>

                                        <!-- Grand Total Attendance -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- Leaves -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- OBT -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- Overtime -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- NP -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- NPOT -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- HOLIDAY -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- ADJUSTMENT -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- ADJ OT -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- ADJ NP -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>

                                        <!-- ADJ NPOT -->
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                        <td style="background-color: rgb(117 111 116 / 93%);">0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <Pagination
            :data="{ from: data.from, to: data.to, total: data.total }"
            :currentPage="data.current_page || 1"
            :totalPages="data.last_page || 1"
            :limit="3"
            :isLoading="isLoading"
            @page-changed="changePage"
        />

        <!-- Search Modal -->
        <div class="modal fade" id="searchFilter" tabindex="-1" aria-labelledby="searchFilterLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchFilterLabel">Search : Employee Masterlist</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.employees" v-model="filter.employee" :placeholder="'Select Employee'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.positions" v-model="filter.position" :placeholder="'Select Position'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.units" v-model="filter.units" :placeholder="'Select Classification'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3"> 
                                    <CSelect v-model="filter.empstat"
                                        :options="[
                                            {value :1, label:'Active'}, 
                                            {value :2, label:'Inactive'}, 
                                            {value :3, label:'Resign'}
                                        ]" 
                                        :placeholder="'Select Account Status'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.emptype" v-model="filter.emptype" :placeholder="'Select Employment Type'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.joblvl" v-model="filter.joblvl" :placeholder="'Select Job Level'" />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" @click="handleReset">
                        <i class="btn-icon-prepend" data-feather="refresh-ccw"></i>
                        Reset
                    </button>
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleSearch">
                        <i class="btn-icon-prepend" data-feather="search"></i>
                        Search
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Employee's Masterlist Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black;">Last Name</th>
                        <th style="text-align: center;border: 1px solid black;">First Name</th>
                        <th style="text-align: center;border: 1px solid black;">Middle Name</th>
                        <th style="text-align: center;border: 1px solid black;">Job Level</th>
                        <th style="text-align: center;border: 1px solid black;">Gender</th>
                        <th style="text-align: center;border: 1px solid black;">Position</th>
                        <th style="text-align: center;border: 1px solid black;">Pay Group</th>
                        <th style="text-align: center;border: 1px solid black;">Hire Date</th>
                        <th style="text-align: center;border: 1px solid black;">Regularization Date</th>
                        <th style="text-align: center;border: 1px solid black;">Separation Date</th>
                        <th style="text-align: center;border: 1px solid black;">Years in Service</th>
                        <th style="text-align: center;border: 1px solid black;">Classification</th>
                        <th style="text-align: center;border: 1px solid black;">Superior</th>
                        <th style="text-align: center;border: 1px solid black;">SSS No.</th>
                        <th style="text-align: center;border: 1px solid black;">PhilHealth No.</th>
                        <th style="text-align: center;border: 1px solid black;">Pag-ibig No.</th>
                        <th style="text-align: center;border: 1px solid black;">TIN No.</th>
                        <th style="text-align: center;border: 1px solid black;">Payroll Account</th>
                        <th style="text-align: center;border: 1px solid black;">Employment Type</th>
                        <th style="text-align: center;border: 1px solid black;">Employment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in data.data" :key="emp.id">
                        <td style="text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.lname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.fname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.mname }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.joblvl }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.gender }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.position }}</td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.hire_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.regular_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.separation_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.years_of_service }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.sss_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.philhealth_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.hdmf_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.tin_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.bank_acc_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.emp_stat }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.status }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import { useRouter } from "vue-router";
import * as XLSX from "xlsx";
// import jsPDF from "jspdf";  // Import jsPDF
// import html2canvas from "html2canvas";  // Import html2canvas to capture HTML

const router = useRouter();

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref(10);

const totalItems = ref([]);
const columnCount = ref([]);
const filter = ref([]);
const filterOptions = ref({
    employees : [],
    positions : [],
    units : [],
    emptype : [],
    joblvl : [],
});

const goBack = () => {
    router.back();
};

async function fetchEmployeeMasterlist(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/getEmployeeMasterlist", { params }).then((res) => {
        data.value = res.data.empmasterlists;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    fetchEmployeeMasterlist();
});

const printTable = () => {
  const printContent = document.getElementById('printTable');
  const newWindow = window.open('', '', 'width=1000,height=700');
  const style = document.querySelector('style')?.outerHTML || '';
  const link = document.querySelector('link')?.outerHTML || '';
  
  newWindow.document.write(`<html><head>${style}${link}</head><body>${printContent.outerHTML}</body></html>`);
  newWindow.document.close();
  newWindow.focus();
  newWindow.print();
};

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "Employee Masterlist" });
        
        XLSX.writeFile(workbook, "employee_masterlist.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

// const exportToPDF = () => {
//     const table = document.getElementById("pdfTable");

//     // Wait for the DOM to fully render
//     setTimeout(() => {
//         html2canvas(table, { useCORS: true }).then(canvas => {
//             const imgData = canvas.toDataURL("image/png", 1.0);

//             const pdf = new jsPDF('p', 'pt', 'a4');
//             const pageWidth = pdf.internal.pageSize.getWidth();
//             const pageHeight = pdf.internal.pageSize.getHeight();

//             const imgWidth = pageWidth;
//             const imgHeight = (canvas.height * pageWidth) / canvas.width;

//             let position = 0;
//             if (imgHeight > pageHeight) {
//                 let remainingHeight = imgHeight;
//                 while (remainingHeight > 0) {
//                     pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
//                     remainingHeight -= pageHeight;
//                     position -= pageHeight;
//                     if (remainingHeight > 0) {
//                         pdf.addPage();
//                     }
//                 }
//             } else {
//                 pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
//             }

//             pdf.save("employee_masterlist.pdf");
//         });
//     }, 500); // Delay to ensure all content is rendered
// };

async function handleSearch() {
    const urlData = {
        id: filter.value.employee,
        position: filter.value.position,
        units: filter.value.units,
        joblvl: filter.value.joblvl,
        empstat: filter.value.empstat,
        emptype: filter.value.emptype
    };
    await fetchEmployeeMasterlist(urlData);
}

async function handleReset() {
    filter.value.employee = '';
    filter.value.position = '';
    filter.value.units = '';
    filter.value.joblvl = '';
    filter.value.emptype = '';
    await fetchEmployeeMasterlist();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await fetchEmployeeMasterlist(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await fetchEmployeeMasterlist(urlData);
}
</script>