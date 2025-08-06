<style scoped>
@import '/public/assets/css/payroll/main_payroll.css';
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">PAYROLL ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Maintenance</a></li>
                <li class="breadcrumb-item active" aria-current="page">Payroll Periods</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="aside-body mb-3">
                            <ul class="nav nav-tabs mt-3" role="tablist">
                                <li class="nav-item" @click="changeTab('payroll_period')">
                                    <a class="nav-link active" id="payrollPeriod" data-bs-toggle="tab" role="tab" aria-selected="true">
                                    <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                        <p class="d-none d-sm-block">Payroll Periods</p>
                                    </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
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
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addPayPeriod">
                                        <span class="mdi mdi-plus"></span> &nbsp; Add
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#uploadPayPeriod">
                                        <span class="mdi mdi-upload"></span> &nbsp; Upload
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportPayPeriod"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" v-if="currentTab === 'payroll_period'">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">Period</th>
                                        <th class="custom-th">Cut-off Start</th>
                                        <th class="custom-th">Cut-off End</th>
                                        <th class="custom-th">Pay Date</th>
                                        <th class="custom-th">Contribution</th>
                                        <th class="custom-th">Period Type</th>
                                        <th class="custom-th">Status</th>
                                        <th class="custom-th" style="text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="isLoading">
                                        <td style="text-align: center"></td>
                                    </tr>
                                    <tr v-else-if="totalItems == 0">
                                        <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                    </tr>
                                    <tr v-else v-for="pp in data.data" :key="pp.paydate">
                                        <td>{{ pp.period }}</td>
                                        <td>{{ pp.period_start }}</td>
                                        <td>{{ pp.period_end }}</td>
                                        <td>{{ pp.paydate }}</td>
                                        <td>{{ pp.contribution }}</td>
                                        <td>{{ pp.periodtype }}</td>
                                        <td>
                                            <div>
                                                <span class="status-indicator"
                                                    :class="{
                                                            'status-active': pp.statname === 'Open',
                                                            'status-disabled': pp.statname === 'Processed'
                                                        }">
                                                        {{ pp.statname }}
                                                </span>
                                            </div>
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <a class="action-button edit" @click="editPayPeriod(pp)" data-bs-toggle="modal" data-bs-target="#editPayPeriod" title="Update">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a class="action-button delete" href="javascript:;" @click="deletePayPeriod(pp)" title="Delete">
                                                    <i class="mdi mdi-delete"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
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
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchFilterLabel">Search</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text" v-model="filter.startdate" class="form-control inline-bottom" :placeholder="'Select Cut-off Start'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text" v-model="filter.enddate" class="form-control inline-bottom" :placeholder="'Select Cut-off End'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text" v-model="filter.paydate" class="form-control inline-bottom" :placeholder="'Select Pay Date'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.status"
                                        :options="[
                                            {value: 1, label: 'Processed'}, 
                                            {value: 0, label: 'Open'}]" 
                                        :placeholder="'Select Status'" 
                                    />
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

        <!-- Add Modal -->
        <div class="modal fade" id="addPayPeriod" tabindex="-1" aria-labelledby="addPayPeriodLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPayPeriodLabel">Create Payroll Period</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddPayPeriod">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.period"
                                        :placeholder="'Enter Period'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text" v-model="add.startdate" class="form-control inline-bottom" :placeholder="'Select Cut-off Start'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text" v-model="add.enddate" class="form-control inline-bottom" :placeholder="'Select Cut-off End'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text" v-model="add.paydate" class="form-control inline-bottom" :placeholder="'Select Pay Date'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text" v-model="add.monthend" class="form-control inline-bottom" :placeholder="'Select Month End'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.yearend"
                                        :placeholder="'Enter Year End'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.hascontri"
                                        :options="[
                                            {value: 1, label: 'No Contribution'}, 
                                            {value: 2, label: 'Has Contrbution'}]" 
                                        :placeholder="'Select Contribution Status'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.period_type"
                                        :options="[
                                            {value: 1, label: '1st Half'}, 
                                            {value: 2, label: '2nd Half'}, 
                                            {value: 3, label: 'Monthly'}]" 
                                        :placeholder="'Select Period Type'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <flat-pickr type="text"
                                        v-model="add.grace_hour"
                                        class="form-control inline-bottom"
                                        :config="{
                                            enableTime: true,
                                            dateFormat: 'Y-m-d H:i:S', 
                                            time_24hr: false,
                                            allowInput: true,
                                            altInput: true
                                        }"
                                        :placeholder="'Select Grace Period'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.daysno"
                                        :placeholder="'Enter No. of Days'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.headno"
                                        :placeholder="'Enter No. of Headcounts'"
                                    />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" data-bs-dismiss="modal">
                        <i class="mdi mdi-cancel"></i>
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddPayPeriod">
                        <i class="mdi mdi-plus-thick"></i>
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Update Modal -->
        <div class="modal fade" id="editPayPeriod" tabindex="-1" aria-labelledby="editPayPeriodLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editPayPeriodLabel">Update Payroll Periods</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="period" style="display: flex; justify-content: left;">Period</label>
                                    <input id="period" type="text" class="form-control" v-model="edit.period">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="pstart" style="display: flex; justify-content: left;">Period Start</label>
                                    <flat-pickr type="text" v-model="edit.startdate" class="form-control inline-bottom" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="pend" style="display: flex; justify-content: left;">Period End</label>
                                    <flat-pickr type="text" v-model="edit.enddate" class="form-control inline-bottom" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="paydate" style="display: flex; justify-content: left;">Pay Date</label>
                                    <flat-pickr type="text" v-model="edit.paydate" class="form-control inline-bottom" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="monthdend" style="display: flex; justify-content: left;">Month End</label>
                                    <flat-pickr type="text" v-model="edit.month_end" class="form-control inline-bottom" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="yearend" style="display: flex; justify-content: left;">Year End</label>
                                    <CSelect 
                                        v-model="edit.year_end"
                                        :options="[
                                            {value: 2024, label: '2024'}, 
                                            {value: 2025, label: '2025'}, 
                                            {value: 2026, label: '2026'}, 
                                            {value: 2027, label: '2027'}, 
                                            {value: 2028, label: '2028'}, 
                                            {value: 2029, label: '2029'}, 
                                            {value: 2030, label: '2030'}]" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="contri" style="display: flex; justify-content: left;">Contribution</label>
                                    <CSelect 
                                        v-model="edit.hascontri"
                                        :options="[
                                            {value: 1, label: 'No Contribution'}, 
                                            {value: 2, label: 'Has Contrbution'}]" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="periodtype" style="display: flex; justify-content: left;">Period Type</label>
                                    <CSelect 
                                        v-model="edit.period_type"
                                        :options="[
                                            {value: 1, label: '1st Half'}, 
                                            {value: 2, label: '2nd Half'}, 
                                            {value: 3, label: 'Monthly'}]" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="graceperiod" style="display: flex; justify-content: left;">Grace Period</label>
                                    <flat-pickr type="text"
                                        v-model="edit.grace_hour"
                                        class="form-control inline-bottom"
                                        :config="{
                                            enableTime: true,
                                            dateFormat: 'Y-m-d H:i:S', 
                                            time_24hr: false,
                                            allowInput: true,
                                            altInput: true
                                        }"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="daysno" style="display: flex; justify-content: left;">No. of Days</label>
                                    <input id="daysno" type="text" class="form-control" v-model="edit.daysno">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3 border p-2 rounded">
                                    <label for="headno" style="display: flex; justify-content: left;">Head Counts</label>
                                    <input id="headno" type="text" class="form-control" v-model="edit.headno">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" data-bs-dismiss="modal" @click="handleReset">
                        <i class="mdi mdi-cancel"></i>
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="savePayrollPeriod">
                        <i class="mdi mdi-content-save-outline"></i>
                        Save
                    </button>
                </div>
                </div>
            </div>
        </div>
        
        <!-- Upload Modal -->
        <div class="modal fade" id="uploadPayPeriod" tabindex="-1" aria-labelledby="uploadPayPeriodLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadPayPeriodLabel">Upload Files</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input
                            type="file"
                            ref="fileInput"
                            class="dropify"
                            data-max-file-size="10M"
                            data-allowed-file-extensions="xls xlsx csv"
                            @change="handleFileChange"
                        />
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success me-auto" @click="exportTemplate">
                            Download Template
                        </button>
                        <button type="button" class="btn btn-info" @click="previewFile" :disabled="!selectedFile">
                            Preview
                        </button>
                        <button type="button" class="btn btn-primary" @click="uploadFile" :disabled="!selectedFile">
                            Upload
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
                    Payroll Period
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">PERIOD</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">CUT-OFF START</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">CUT-OFF END</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">PAY DATE</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">CONTRIBUTION</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">PERIOD TYPE</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">GRACE PERIOD</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="pp in data.data" :key="pp.paydate">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pp.period }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pp.period_start }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pp.period_end }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pp.paydate }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pp.contribution }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pp.periodtype }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pp.grace_hour }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Template Sample -->
        <div id="templateContainer" class="print-only">
            <table id="tempsample" style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">PERIOD</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">PERIOD START</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">PERIOD END</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">PAYDATE</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">MONTH END</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">YEAR END</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">CONTRIBUTION</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">PERIOD TYPE</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">GRACE PERIOD</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">NO OF DAYS</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">HEADCOUNTS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">24</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">2025-01-01</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">2025-01-15</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">2025-01-20</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">2025-01-31</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">2025</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">1</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">1</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">2025-01-18 12:00:00</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">26</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">100</td>
                    </tr>
                </tbody>
            </table>

            <table id="sheet2temp">
                <tbody>
                    <tr>
                        <td colspan="2">CONTRIBUTION</td>
                    </tr>
                    <tr>
                        <td>ID</td>
                        <td>Name</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>No Contrbution</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Has Contrbution</td>
                    </tr>
                    <tr></tr>
                    <tr>
                        <td>ID</td>
                        <td>Name</td>
                    </tr>
                    <tr>
                        <td colspan="2">PERIOD TYPE</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>1st Half</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>2nd Half</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Monthly</td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td>Instruction: Please use ID upon entry from "CONTRIBUTION" and "PERIOD TYPE" field from `Pay Period Temp` sheet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Preview Modal -->
        <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl custom-modal-width draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="previewModalLabel">File Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div v-if="fileType === 'image'">
                            <img :src="filePreview" alt="Preview Image" class="img-fluid" />
                        </div>
                        <div v-else-if="fileType === 'pdf'">
                            <iframe :src="filePreview" width="100%" height="500px"></iframe>
                        </div>
                        <div v-else-if="fileType === 'csv'" style="max-height: 500px; overflow-y: auto;">
                            <table class="table table-bordered"  style="border-collapse: collapse;">
                                <thead style="position: sticky; top: 0; background: #1a1a2e; z-index: 10;">
                                    <tr>
                                        <th v-for="(header, index) in csvHeaders" :key="index">{{ header }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-primary" v-for="(row, index) in csvData" :key="index">
                                        <td v-for="(cell, cellIndex) in row" :key="cellIndex">{{ cell }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else>
                            <p>No preview available for this file type.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import * as XLSX from "xlsx";
import 'dropify';
import 'dropify/dist/css/dropify.css';
import $ from 'jquery';
import "jquery-ui-dist/jquery-ui";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const printContent = inject('printContent');

const fileInput = ref(null);
const selectedFile = ref(null);
const isFileSelected = ref(null);
const filePreview = ref("");
const fileType = ref("");
const csvHeaders = ref([]);
const csvData = ref([]);

const add = ref({
    period : '',
    startdate : '',
    enddate : '',
    paydate : '',
    monthend : '',
    yearend : '',
    hascontri : '',
    period_type : '',
    grace_hour : '',
    daysno : '',
    headno : '',
});

const edit = ref({
    id : '',
    period : '',
    startdate :  '',
    enddate :  '',
    paydate : '',
    month_end : '',
    year_end : '',
    hascontri : '',
    period_type : '',
    grace_hour : '',
    daysno : '',
    headno : '',
});

const errors = ref({
    period : '',
    startdate :  '',
    enddate :  '',
    paydate : '',
    month_end : '',
    year_end : '',
    hascontri : '',
    period_type : '',
    grace_hour : '',
    daysno : '',
    headno : '',
});

const filter = ref({
    startdate : '',
    enddate : '',
    paydate : ''
});

async function getPayrollPeriod(params = {}) {
    isLoading.value = true;

    await axios.get("api/payroll/payPeriod", { params }).then((res) => {
        data.value = res.data.payrollperiod;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
            
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getPayrollPeriod();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['searchFilter', 'addPayPeriod', 'editPayPeriod', 'uploadPayPeriod', 'previewModal'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });

    const dropifyInstance = $(".dropify").dropify({
        messages: {
        default: "Drag and drop a file here or click to upload",
        replace: "Drag and drop or click to replace",
        remove: "Remove",
        },
    });

    dropifyInstance.on("dropify.error.fileSize", () => {
        showAlert("error", "File Too Large", "The file size exceeds the 10MB limit!");
    });

    dropifyInstance.on("dropify.error.fileExtension", () => {
        showAlert("error", "Invalid File Type", "Only XLS, XLSX, and CSV files are allowed!");
    });

    $(".dropify").on("change", handleFileChange);
});

const handleFileChange = (event) => {
  if (event.target.files.length > 0) {
    selectedFile.value = event.target.files[0];
  } else {
    selectedFile.value = null;
  }
};

const previewFile = async () => {
    if (!selectedFile.value) {
        alert("No File Selected. Please select a file before previewing.");
        return;
    }

    const file = selectedFile.value;
    const fileExtension = file.name.split(".").pop().toLowerCase();

    if (["png", "jpg", "jpeg"].includes(fileExtension)) {
        fileType.value = "image";
        filePreview.value = URL.createObjectURL(file);
    } else if (fileExtension === "pdf") {
        fileType.value = "pdf";
        filePreview.value = URL.createObjectURL(file);
    } else if (["csv", "xls", "xlsx"].includes(fileExtension)) {
        fileType.value = "csv";
        const reader = new FileReader();
        reader.onload = (e) => {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, { type: "array" });
            const sheetName = workbook.SheetNames[0];
            const sheet = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });

            if (!sheet.length) {
                console.error("No data found in the Excel file.");
                alert("The selected file is empty or could not be read.");
                return;
            }

            csvHeaders.value = sheet[0] || [];

            const dateColumns = ["PERIOD START", "PERIOD END", "PAYDATE", "MONTH END"];
            const dateTimeColumns = ["GRACE PERIOD"];

            const columnIndexes = {
                dateIndexes: dateColumns.map(col => csvHeaders.value.indexOf(col)).filter(index => index !== -1),
                dateTimeIndexes: dateTimeColumns.map(col => csvHeaders.value.indexOf(col)).filter(index => index !== -1)
            };

            csvData.value = sheet.slice(1, 500).map((row) => {
                columnIndexes.dateIndexes.forEach(index => {
                    if (row[index]) {
                        row[index] = formatDate(row[index]); 
                    }
                });

                columnIndexes.dateTimeIndexes.forEach(index => {
                    if (row[index]) {
                        row[index] = formatDateTime(row[index]); 
                    }
                });

                return row;
            });

            const previewModal = new bootstrap.Modal(document.getElementById("previewModal"));
            previewModal.show();
        };
        reader.readAsArrayBuffer(file);
    } else {
        fileType.value = "unknown";
        filePreview.value = "";
    }
};

const excelSerialToJSDate = (serial) => {
    if (!serial || isNaN(serial)) return serial;

    const excelEpoch = new Date(Date.UTC(1899, 11, 30));
    const date = new Date(excelEpoch.getTime() + serial * 86400000);

    return date;
};

const formatGracePeriod = (value) => {
    if (!isNaN(value)) {
        const date = excelSerialToJSDate(value);
        return date.toISOString().replace("T", " ").split(".")[0];
    }
    return value;
};


const formatDate = (value) => {
    if (!isNaN(value)) {
        const date = excelSerialToJSDate(value);
        return date.toISOString().split("T")[0];
    }
    return value;
};

const formatDateTime = (value) => {
    if (!isNaN(value)) {
        const date = excelSerialToJSDate(value);
        return date.toISOString().replace("T", " ").split(".")[0];
    }
    return value;
};


const expectedHeaders = ["PERIOD", "PERIOD START", "PERIOD END", "PAYDATE", "MONTH END", "YEAR END", "CONTRIBUTION", "PERIOD TYPE", "GRACE PERIOD", "NO OF DAYS", "HEADCOUNTS"];

const uploadFile = async () => {
    if (!fileInput.value.files.length) {
        showAlert("error", "No File Selected", "Please select a file before uploading.");
        return;
    }

    const file = fileInput.value.files[0];
    const fileExtension = file.name.split(".").pop().toLowerCase();

    if (!["csv", "xls", "xlsx"].includes(fileExtension)) {
        showAlert("error", "Invalid File Type", "Please upload a valid Excel or CSV file.");
        return;
    }

    const reader = new FileReader();
    reader.onload = async (e) => {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: "array" });
        const sheetName = workbook.SheetNames[0];
        const sheet = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });

        if (!sheet.length) {
            showAlert("error", "Invalid File", "The selected file is empty.");
            return;
        }

        const uploadedHeaders = sheet[0].map(header => header.trim().toUpperCase());

        if (!validateHeaders(uploadedHeaders, expectedHeaders)) {
            showAlert("error", "Invalid File Format", "The uploaded file does not match the required template.");
            return;
        }

        const formData = new FormData();
        formData.append("file", file);

        const response = await axios.post("/api/payroll/uploadPayPeriod", formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });

        if (response.data.success) {
            showAlert("success", "Upload Successful", response.data.message);
            isFileSelected.value = false;
            $(".dropify").data("dropify").clearElement();
            $("#uploadPayPeriod").modal("hide");
            await getPayrollPeriod();
        } else {
            await handleUploadError(response.data);
        }
    };
    reader.readAsArrayBuffer(file);
};


const validateHeaders = (uploaded, expected) => {
    return expected.every(header => uploaded.includes(header));
};

const handleUploadError = async (responseData) => {
    let errorMessage = responseData.message;

    let showError = await Swal.fire({
        title: "Upload Failed",
        text: errorMessage,
        icon: "error",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Show Error",
        cancelButtonText: "OK",
        reverseButtons: true,
        didOpen: () => {
            $(".swal2-popup").draggable({
                handle: ".swal2-title",
                containment: "body",
            });
        },
    });

    if (showError.isConfirmed && responseData.duplicates && responseData.duplicates.length > 0) {
        let duplicateMessage = `<div style="max-height: 500px; overflow-y: auto;">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Row</th>
                        <th>Period Start</th>
                        <th>Period End</th>
                        <th>Pay Date</th>
                        <th>Error</th>
                    </tr>
                </thead>
                <tbody>`;

        responseData.duplicates.forEach((row) => {
            duplicateMessage += `
                <tr>
                    <td>${row.row}</td>
                    <td>${row.period_start}</td>
                    <td>${row.period_end}</td>
                    <td>${row.paydate}</td>
                    <td>${row.error}</td>
                </tr>`;
        });

        duplicateMessage += `</tbody></table></div>`;

        await Swal.fire({
            title: "Error Logs",
            html: duplicateMessage,
            width: "700px",
            didOpen: () => {
                $(".swal2-popup").draggable({
                    handle: ".swal2-title",
                    containment: "body",
                });
            },
        });
    }
};

const currentTab = ref('payroll_period');
const isDisabled = ref({
    'payroll_period': true,
});

const changeTab = (tab) => {
    currentTab.value = tab;
    getPayrollPeriod();
    isDisabled.value[tab] = true;
    errors.value = {};
}

const formatDateCells = (sheet, dateColumns) => {
    if (!sheet["!ref"]) return;

    const range = XLSX.utils.decode_range(sheet["!ref"]);

    for (let R = range.s.r; R <= range.e.r; ++R) {
        for (let C of dateColumns) {
            const cellAddress = XLSX.utils.encode_cell({ r: R, c: C });
            const cell = sheet[cellAddress];

            if (cell && cell.t === "n") { 
                const dateValue = new Date((cell.v - 25569) * 86400000);
                if (!isNaN(dateValue.getTime())) {
                    cell.v = dateValue.toISOString().split("T")[0];
                    cell.t = "s";
                    cell.w = cell.v;
                }
            }
        }
    }
};

const exportTable = (tableId, filename, sheetName) => {
    const table = document.getElementById(tableId);
    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: sheetName });
        const sheet = workbook.Sheets[sheetName];

        formatDateCells(sheet, [1, 2, 3, 4]);

        XLSX.writeFile(workbook, filename);
    } else {
        console.error(`Table with ID '${tableId}' not found!`);
    }
};

const exportPayPeriod = () => exportTable("printTable", "PayPeriod.xlsx", "payroll_period");

const exportTemplate = () => {
    const payPeriodTable = document.getElementById("tempsample");
    const sheet2TemplateTable = document.getElementById("sheet2temp");

    if (!payPeriodTable || !sheet2TemplateTable) {
        console.error("One or more tables are missing!");
        return;
    }

    const payPeriodSheet = XLSX.utils.table_to_sheet(payPeriodTable);
    const referenceSheet = XLSX.utils.table_to_sheet(sheet2TemplateTable);

    formatDateCells(payPeriodSheet, [1, 2, 3, 4]);
    formatDateCells(referenceSheet, []);

    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, payPeriodSheet, "Pay Period Temp");
    XLSX.utils.book_append_sheet(workbook, referenceSheet, "Reference");

    XLSX.writeFile(workbook, "PayPeriodTemp.xlsx");
};

async function handleSearch() {
    const urlData = {
        startdate: filter.value.startdate,
        enddate: filter.value.enddate,
        paydate: filter.value.paydate,
        status: filter.value.status
    };
    await getPayrollPeriod(urlData);
}

const handleAddPayPeriod = async () => {
    const fields = ['period', 'startdate', 'enddate', 'paydate', 'monthend', 'yearend', 'hascontri', 'period_type', 'grace_hour', 'daysno', 'headno'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) {
            if (field === 'period') errors.value[field] = 'Period is required.';
            if (field === 'startdate') errors.value[field] = 'Start Date is required.';
            if (field === 'enddate') errors.value[field] = 'End Date is required.';
            if (field === 'paydate') errors.value[field] = 'Pay Date is required.';
            if (field === 'monthend') errors.value[field] = 'Month End is required.';
            if (field === 'yearend') errors.value[field] = 'Year End is required.';
            if (field === 'hascontri') errors.value[field] = 'Contrubtion Status is required.';
            if (field === 'period_type') errors.value[field] = 'Period Type is required.';
            if (field === 'grace_hour') errors.value[field] = 'Grace Period is required.';
            if (field === 'daysno') errors.value[field] = 'No. of Days is required.';
            if (field === 'headno') errors.value[field] = 'Headcounts is required.';
        }
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    const { data } = await axios.post("api/payroll/payPeriod", add.value);
    if (data.success) {
        add.value = { 
                        period : '',
                        startdate : '',
                        enddate : '',
                        paydate : '',
                        monthend : '',
                        yearend : '',
                        hascontri : '',
                        period_type : '',
                        grace_hour : '',
                        daysno : '',
                        headno : '',
                    };
        await getPayrollPeriod();
        $("#addPayPeriod").modal("hide");
        
        showAlert('success', 'Success!', data.message);
    } else {
        if (data.message.startdate){
            showAlert('error', 'Error!', 'Start date already exist');
        }else if(data.message.enddate){
            showAlert('error', 'Error!', 'End date already exist.');
        }else{
            showAlert('error', 'Error!', 'Pay date already exist.');
        }
    }
};


async function handleReset() {
    filter.value.startdate = '';
    filter.value.enddate = '';
    filter.value.paydate = '';
    filter.value.status = '';
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getPayrollPeriod(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getPayrollPeriod(urlData);
}

let originalData = {};

const editPayPeriod = (pperiod) => {
    originalData = { ...pperiod };

    edit.value.id = pperiod.id;
    edit.value.period = pperiod.period;
    edit.value.startdate = pperiod.period_start;
    edit.value.enddate = pperiod.period_end;
    edit.value.paydate = pperiod.paydate;
    edit.value.month_end = pperiod.month_end;
    edit.value.year_end = pperiod.year_end;
    edit.value.hascontri = pperiod.hascontri;
    edit.value.period_type = pperiod.period_type;
    edit.value.grace_hour = pperiod.grace_hour;
    edit.value.daysno = pperiod.daysno;
    edit.value.headno = pperiod.headno;
};

const savePayrollPeriod = async () => {
    const response = await axios.put(`/api/payroll/payPeriod/${edit.value.id}`, {
        id: edit.value.id,
        period: edit.value.period,
        startdate: edit.value.startdate,
        enddate: edit.value.enddate,
        paydate: edit.value.paydate,
        month_end: edit.value.month_end,
        year_end: edit.value.year_end,
        hascontri: edit.value.hascontri,
        period_type: edit.value.period_type,
        grace_hour: edit.value.grace_hour,
        daysno: edit.value.daysno,
        headno: edit.value.headno
    }, {
        headers: {
            'Content-Type': 'application/json'
        }
    });

    if (response.data.success) {
        edit.value = {
            id: '',
            period: '',
            startdate: '',
            enddate: '',
            paydate: '',
            month_end: '',
            year_end: '',
            hascontri: '',
            period_type: '',
            grace_hour: '',
            daysno: '',
            headno: ''
        };
        await getPayrollPeriod();
        $('#editPayPeriod').modal('hide');
        showAlert('success', 'Success', response.data.message);
    } else {
        if (response.data.message.startdate){
            showAlert('error', 'Error!', 'Start date already exist');
        }else if(response.data.message.enddate){
            showAlert('error', 'Error!', 'End date already exist.');
        }else{
            showAlert('error', 'Error!', 'Pay date already exist.');
        }
    }
};

// Alert for add and update
const showAlert = (icon, title, text) => {
    Swal.fire({
        icon,
        title,
        text,
        width: '250px',
        timer: 3000,
        didOpen: () => Object.assign(Swal.getPopup().style, {
            position: 'fixed',
            top: '175px',
            borderRadius: '8px',
            fontSize: '12px',
            zIndex: '9999'
        })
    });
};

const deletePayPeriod = async (pperiod) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the period with pay out date of "${pperiod.paydate}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.delete(`/api/payroll/payPeriod/${pperiod.id}`);

            if (response.data.success) {
                await getPayrollPeriod();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting payroll period:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the payroll period.');
        }
    }
};
</script>