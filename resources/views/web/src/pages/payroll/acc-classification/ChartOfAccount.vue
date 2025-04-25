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
                <li class="breadcrumb-item"><a href="#">Account Classification</a></li>
                <li class="breadcrumb-item"><a href="#">Accounting and Enterprise Resource Planning (ERP)</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ getCurrentTabLabel(currentTab) }}</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="aside-body mb-3">
                            <ul class="nav nav-tabs mt-3" role="tablist">
                                <li class="nav-item" @click="changeTab('chart_of_account')">
                                    <a class="nav-link active" id="chartofaccount" data-bs-toggle="tab" role="tab" aria-selected="true">
                                    <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                        <i data-feather="map" class="icon-sm me-sm-2 me-lg-0 me-xl-2 mb-md-1 mb-xl-0"
                                        :class="{ 'text-primary': currentTab === 'chart_of_account' }"></i>
                                        <p class="d-none d-sm-block">Chart of Accounts</p>
                                    </div>
                                    </a>
                                </li>
                                <li class="nav-item" @click="changeTab('sap_code')">
                                    <a class="nav-link" id="sapcode" data-bs-toggle="tab" role="tab" aria-selected="false">
                                    <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                        <i data-feather="package" class="icon-sm me-sm-2 me-lg-0 me-xl-2 mb-md-1 mb-xl-0"
                                        :class="{ 'text-primary': currentTab === 'sap_code' }"></i>
                                        <p class="d-none d-sm-block">SAP Code</p>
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
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal"
                                        :data-bs-target="getAddModalTarget">
                                        <span class="mdi mdi-plus"></span> &nbsp; Add
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal"
                                        :data-bs-target="getUploadModalTarget">
                                        <span class="mdi mdi-upload"></span> &nbsp; Upload
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent(getPrintId)">
                                        <span class="mdi mdi-printer-outline"></span> &nbsp; Print
                                    </a>
                                    <a v-if="currentTab === 'chart_of_account'" class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportChartofAccount"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a v-if="currentTab === 'sap_code'" class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportSAPCode"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal"
                                        :data-bs-target="getFilterModalTarget">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Chart of Accounts -->
                        <div class="table-responsive" v-if="currentTab === 'chart_of_account'">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">Code</th>
                                        <th class="custom-th">Description</th>
                                        <th class="custom-th">Type</th>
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
                                    <tr v-else v-for="c in data.data" :key="c.code">
                                        <td>
                                            <div v-if="edit.id !== c.id">{{ c.code }}</div>
                                            <div v-else>
                                                <input id="code" type="text" class="form-control" v-model="edit.code" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== c.id">{{ c.desc }}</div>
                                            <div v-else>
                                                <input id="coa_desc" type="text" class="form-control" v-model="edit.coa_desc" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== c.id">{{ c.type }}</div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.type"
                                                    :options="[
                                                        {value: 'Asset', label: 'Asset'}, 
                                                        {value: 'Expense', label: 'Expense'}, 
                                                        {value: 'Liability', label: 'Liability'}]" 
                                                    :placeholder="'Select Type'"
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== c.id">
                                                <span class="status-indicator"
                                                    :class="{
                                                            'status-active': c.statname === 'Active',
                                                            'status-disabled': c.statname === 'Disable'
                                                        }">
                                                        {{ c.statname }}
                                                </span>
                                            </div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.status"
                                                    :options="[
                                                        {value: 1, label: 'Active'}, 
                                                        {value: 0, label: 'Disable'}]" 
                                                    :placeholder="'Select Status'" 
                                                />
                                            </div>
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <template v-if="edit.id === c.id">
                                                    <a class="action-button save" href="javascript:;" @click="saveChartofAccount" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === columnCount.id ? saveChartofAccount() : editChartofAccount(c)" title="Update">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a class="action-button delete" href="javascript:;" @click="deleteChartofAccount(c)" title="Delete">
                                                        <i class="mdi mdi-delete"></i>
                                                    </a>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- SAP Codes -->
                        <div class="table-responsive" v-if="currentTab === 'sap_code'">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">SAP GL Code</th>
                                        <th class="custom-th">Description</th>
                                        <th class="custom-th">Chart of Accounts</th>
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
                                    <tr v-else v-for="sp in data.data" :key="sp.sapcodes">
                                        <td>
                                            <div v-if="edit.id !== sp.id">{{ sp.sapcodes }}</div>
                                            <div v-else>
                                                <input id="sapcode" type="text" class="form-control" v-model="edit.sapcodes" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== sp.id">{{ sp.desc }}</div>
                                            <div v-else>
                                                <input id="sap_desc" type="text" class="form-control" v-model="edit.sap_desc" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== sp.id">{{ sp.coa_desc }}</div>
                                            <div v-else>
                                                <CSelect :options="filterOptions.coa_desc" v-model="edit.coa" :placeholder="'Select Chart of Accounts'" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== sp.id">
                                                <span class="status-indicator"
                                                    :class="{
                                                            'status-active': sp.statname === 'Active',
                                                            'status-disabled': sp.statname === 'Disable'
                                                        }">
                                                        {{ sp.statname }}
                                                </span>
                                            </div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.status"
                                                    :options="[
                                                        {value: 1, label: 'Active'}, 
                                                        {value: 0, label: 'Disable'}]" 
                                                    :placeholder="'Select Status'" 
                                                />
                                            </div>
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <template v-if="edit.id === sp.id">
                                                    <a class="action-button save" href="javascript:;" @click="saveSAPCode" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === columnCount.id ? saveSAPCode() : editSAPCode(sp)" title="Update">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a class="action-button delete" href="javascript:;" @click="deleteSAPCode(sp)" title="Delete">
                                                        <i class="mdi mdi-delete"></i>
                                                    </a>
                                                </template>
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
        <!-- Chart of Account -->
        <div class="modal fade" id="searchCOA" tabindex="-1" aria-labelledby="searchCOALabel" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchCOALabel">Search</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.coa_desc" v-model="filter.coa_desc" :placeholder="'Select Description'" searchable/>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.type"
                                        :options="[
                                            {id: 'Asset', text: 'Asset'}, 
                                            {id: 'Expense', text: 'Expense'}, 
                                            {id: 'Liability', text: 'Liability'}]" 
                                        :placeholder="'Select Type'"
                                        searchable
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.status"
                                        :options="[
                                            {id: 1, text: 'Active'}, 
                                            {id: 0, text: 'Disable'}]" 
                                        :placeholder="'Select Status'"
                                        searchable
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
        <!-- SAP Code -->
        <div class="modal fade" id="searchSAPCode" tabindex="-1" aria-labelledby="searchSAPCodeLabel" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchSAPCodeLabel">Search</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.sap_code" v-model="filter.sap_code" :placeholder="'Select Description'" searchable/>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.coa_desc" v-model="filter.coa_desc" :placeholder="'Select Chart of Accounts'" searchable />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.status"
                                        :options="[
                                            {id: 1, text: 'Active'}, 
                                            {id: 0, text: 'Disable'}]" 
                                        :placeholder="'Select Status'" 
                                        searchable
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
        <!-- Chart of Account -->
        <div class="modal fade" id="addChartofAccount" tabindex="-1" aria-labelledby="addChartofAccountLabel" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addChartofAccountLabel">Create Chart of Accounts</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddChartofAccount">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.coa_desc"
                                        :placeholder="'Enter Chart of Account Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.code"
                                        :placeholder="'Enter Code'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.type"
                                        :options="[
                                            {id: 'Asset', text: 'Asset'}, 
                                            {id: 'Expense', text: 'Expense'}, 
                                            {id: 'Liability', text: 'Liability'}]" 
                                        :placeholder="'Select Type'" 
                                        searchable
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddChartofAccount">
                        <i class="mdi mdi-plus-thick"></i>
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>
        <!-- SAP Code -->
        <div class="modal fade" id="addSAPCode" tabindex="-1" aria-labelledby="addaddSAPCodeLabel" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addaddSAPCodeLabel">Create SAP Codes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddSAPCodes">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.sap_desc"
                                        :placeholder="'Enter SAP Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.sapcodes"
                                        :placeholder="'Enter SAP Code'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <CSelect :options="filterOptions.coa_desc" v-model="add.coa" :placeholder="'Select Chart of Accounts'" searchable/>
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddSAPCodes">
                        <i class="mdi mdi-plus-thick"></i>
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <!-- Chart of Accounts -->
        <div class="modal fade" :id="getUploadModalTarget.substring(1)" tabindex="-1" :aria-labelledby="`${getUploadModalTarget.substring(1)}Label`" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" :id="`${getUploadModalTarget.substring(1)}Label`">Upload Files</h5>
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
                        <button v-if="currentTab === 'chart_of_account'" type="button" class="btn btn-success me-auto" @click="exportTemplateCOA">
                            Download Template
                        </button>
                        <button v-if="currentTab === 'sap_code'" type="button" class="btn btn-success me-auto" @click="exportTemplateSAOPc">
                            Download Template
                        </button>
                        <button type="button" class="btn btn-info" @click="previewFile" :disabled="!selectedFile">
                            Preview
                        </button>
                        <button v-if="currentTab === 'chart_of_account'" type="button" class="btn btn-primary" @click="uploadFileCOA" :disabled="!selectedFile">
                            Upload
                        </button>
                        <button v-if="currentTab === 'sap_code'" type="button" class="btn btn-primary" @click="uploadFileSAPc" :disabled="!selectedFile">
                            Upload
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- For Print / Export / PDF -->
        <!-- Chart of Accounts -->
        <div id="printCOA" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Chart of Accounts
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 200px">Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="c in data.data" :key="c.code">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ c.code }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ c.desc }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ c.type }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- SAP Codes -->
        <div id="printSAPcode" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    SAP Codes
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 200px">SAP GL Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Chart of Accounts</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="sp in data.data" :key="sp.sapcodes">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ sp.sapcodes }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ sp.desc }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ sp.coa_desc }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Template Sample -->
        <!-- Chart of Account -->
        <div class="print-only">
            <table id="tempsample" style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">CODE</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">DESCRIPTION</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">TYPE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">000001</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">Overtime</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">Asset</td>
                    </tr>
                </tbody>
            </table>

            <table id="sheet2temp">
                <tbody>
                    <tr>
                        <td colspan="2">TYPE</td>
                    </tr>
                    <tr><td>Asset</td></tr>
                    <tr><td>Expense</td></tr>
                    <tr><td>Liability</td></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td>Instructions: Please select only one kind of type upon entry from "TYPE" field from `COA Temp` sheet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Chart of Account -->
        <!-- SAP Code -->
        <div class="print-only">
            <table id="tempsampleSAPc" style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">SAP CODES</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">DESCRIPTION</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">CHART OF ACCOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">100001</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">Overtime</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">1</td>
                    </tr>
                </tbody>
            </table>

            <table id="sheet2tempSAPc">
                <tbody>
                    <tr>
                        <td colspan="2">CHART OF ACCOUNT</td>
                    </tr>
                    <tr>
                        <td>ID</td>
                        <td>DESCRIPTION</td>
                    </tr>
                    <tr v-for="tc in filterOptions.coa_desc" :key="tc.value">
                        <td>{{ tc.value }}</td>
                        <td>{{ tc.label }}</td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td>Instructions: Please use ID upon entry from "CHART OF ACCOUNT" field from `SAP Code Temp` sheet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Preview Modal -->
        <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
            <div class="modal-dialog custom-modal-width draggable-header">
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
                            <table class="table table-bordered" style="border-collapse: collapse;">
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
import { onMounted, ref, computed, inject, getCurrentInstance } from "vue";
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

const fileInput = ref(null);
const selectedFile = ref(null);
const isFileSelected = ref(null);
const filePreview = ref("");
const fileType = ref("");
const csvHeaders = ref([]);
const csvData = ref([]);

const add = ref({
    // for Chart of Accounts
    code : '',
    coa_desc : '',
    type : '',
    status : '',

    // for SAP Codes
    sap_desc : '',
    sapcodes : '',
    coa : '',
});

const edit = ref({
    id : '',
    code : '',
    coa_desc:  '',
    type : '',
    status : ''
});

const errors = ref({
    code: '',
    coa_desc: '',
    type: '',
    status: ''
});

const filter = ref([]);

const filterOptions = ref({
    coa_desc : [],
    sap_code : [],
});

async function getChartofAccount(params = {}) {
    isLoading.value = true;

    await axios.get(getApiUrl.value, { params }).then((res) => {
        data.value = res.data[getDataKey.value] || {};
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        const filters = res.data[getFilterKey.value] || {};
        filterOptions.value.coa_desc = filters.coa_desc || [];
        filterOptions.value.sap_code = filters.sap_code || [];
        console.log(filterOptions.value);

        // Hide modals
        ["#searchCOA", "#searchSAPCode"].forEach(modalId => $(modalId).modal("hide"));
        isLoading.value = false;
    })
}

onMounted(async () => {
    getChartofAccount();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['searchCOA', 'searchSAPCode', 'addChartofAccount', 'addSAPCode', 'uploadChartofAccount'];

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

        csvHeaders.value = sheet[0] || [];
        csvData.value = sheet.slice(1, 500);
        };
        reader.readAsArrayBuffer(file);
    } else {
        fileType.value = "unknown";
        filePreview.value = "";
    }

    const previewModal = new bootstrap.Modal(document.getElementById("previewModal"));
    previewModal.show();
};

const uploadFileCOA = () => {
    uploadFile({
        expectedHeaders: ["CODE", "DESCRIPTION", "TYPE"],
        uploadUrl: "/api/payroll/uploadChartOfAccount",
        modalId: "#uploadChartofAccount",
        getData: getChartofAccount
    });
};

const uploadFileSAPc = () => {
    uploadFile({
        expectedHeaders: ["SAP CODES", "DESCRIPTION", "CHART OF ACCOUNT"],
        uploadUrl: "/api/payroll/uploadSapCodes",
        modalId: "#uploadSAPCode",
        getData: getChartofAccount
    });
};

const uploadFile = async ({ expectedHeaders, uploadUrl, modalId, getData }) => {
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
        const sheet = XLSX.utils.sheet_to_json(workbook.Sheets[workbook.SheetNames[0]], { header: 1 });

        if (!sheet.length) {
            showAlert("error", "Invalid File", "The selected file is empty.");
            return;
        }

        const uploadedHeaders = sheet[0].map(h => h.trim().toUpperCase());
        if (!validateHeaders(uploadedHeaders, expectedHeaders)) {
            showAlert("error", "Invalid File Format", "The uploaded file does not match the required template.");
            return;
        }

        const formData = new FormData();
        formData.append("file", file);

        const response = await axios.post(uploadUrl, formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });

        if (response.data.success) {
            showAlert("success", "Upload Successful", response.data.message);
            isFileSelected.value = false;
            $(".dropify").data("dropify").clearElement();
            $(modalId).modal("hide");
            await getData();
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
        title: "Duplicate Entries",
        text: errorMessage,
        icon: "warning",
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
        let duplicateMessage = `<div style="max-height: 1200px; overflow-y: auto;">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Row</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Error</th>
                    </tr>
                </thead>
                <tbody>`;

        responseData.duplicates.forEach((row) => {
            duplicateMessage += `
                <tr>
                    <td>${row.row}</td>
                    <td>${row.data.code}</td>
                    <td>${row.data.description}</td>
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

const currentTab = ref('chart_of_account');

const tabLabels = {
    chart_of_account: 'Chart of Accounts',
    sap_code: 'SAP Codes',
};

const isDisabled = ref(Object.fromEntries(Object.keys(tabLabels).map(tab => [tab, true])));

const getCurrentTabLabel = (tab) => tabLabels[tab] || '';

const changeTab = (tab) => {
    currentTab.value = tab;
    getChartofAccount();
    isDisabled.value[tab] = true;
    errors.value = {};
}

const printContent = inject('printContent');
const tabMap = {
        chart_of_account: {
            filterModal: '#searchCOA',
            addModal: '#addChartofAccount',
            uploadModal: '#uploadChartofAccount',
            printId: 'printCOA',
            sheet: 'ChartofAccount',
            file: 'ChartofAccount.xlsx',
            api: 'api/payroll/chartOfAccount',
            dataKey: "coa",
            filterKey: 'filtercoa' },
        sap_code: {
            filterModal: '#searchSAPCode',
            addModal: '#addSAPCode',
            uploadModal: '#uploadSAPCode',
            printId: 'printSAPcode',
            sheet: 'SAPCode',
            file: 'SAPCode.xlsx',
            api: 'api/payroll/sapCodes',
            dataKey: "sapcode",
            filterKey: 'filtersapcode' },
    };

const getPrintId = computed(() => tabMap[currentTab.value]?.printId || 'defaultPrintId');
const getAddModalTarget = computed(() => tabMap[currentTab.value]?.addModal || '#defaultAddModal');
const getUploadModalTarget = computed(() => tabMap[currentTab.value]?.uploadModal || '#defaultUploadModal');
const getFilterModalTarget = computed(() => tabMap[currentTab.value]?.filterModal || '#defaultFilterModal');
const getApiUrl = computed(() => tabMap[currentTab.value]?.api || 'api/default');
const getDataKey = computed(() => tabMap[currentTab.value]?.dataKey || 'defaultData');
const getFilterKey = computed(() => tabMap[currentTab.value]?.filterKey || 'defaultFilter');

const exportTable = (tableId, filename, sheetName) => {
    const table = document.getElementById(tableId);
    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: sheetName });
        XLSX.writeFile(workbook, filename);
    } else {
        console.error(`Table with ID '${tableId}' not found!`);
    }
};

const exportChartofAccount = () => exportTable("printCOA", "Chart of Account.xlsx", "coa");
const exportSAPCode = () => exportTable("printSAPcode", "SAP Codes.xlsx", "sap code");

const exportTemplateCOA = () => {
    const coaTable = document.getElementById("tempsample");
    const sheet2TemplateTable = document.getElementById("sheet2temp");

    const coaSheet = XLSX.utils.table_to_sheet(coaTable);
    const refTypeSheet = XLSX.utils.table_to_sheet(sheet2TemplateTable);

    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, coaSheet, "COA Temp");
    XLSX.utils.book_append_sheet(workbook, refTypeSheet, "Type Ref");

    XLSX.writeFile(workbook, "ChartofAccountTemp.xlsx");
}; 
const exportTemplateSAOPc = () => {
    const sapCodeTable = document.getElementById("tempsampleSAPc");
    const sheet2TemplateTable = document.getElementById("sheet2tempSAPc");

    const sapcSheet = XLSX.utils.table_to_sheet(sapCodeTable);
    const refCOASheet = XLSX.utils.table_to_sheet(sheet2TemplateTable);

    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, sapcSheet, "SAP Code Temp");
    XLSX.utils.book_append_sheet(workbook, refCOASheet, "COA Ref");

    XLSX.writeFile(workbook, "SAPCodeTemp.xlsx");
}; 

async function handleSearch() {
    const urlData = {
        desc: filter.value.coa_desc,
        type: filter.value.type,
        status: filter.value.status,
        sap_code: filter.value.sap_code,
    };
    await getChartofAccount(urlData);
}

const validateFields = (fields) => {
    errors.value = Object.fromEntries(fields.map(f => [f, '']));
    
    const valid = fields.every(field => {
        if (!add.value[field]) {
            errors.value[field] = `${field.replace('_', ' ')} is required.`;
        }
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
    }

    return valid;
};

const handleAdd = async ({
        url,
        fields,
        modalId,
        successMessage = "Added successfully!",
        resetFields = fields
    }) => {
        if (!validateFields(fields)) return;

        const { data } = await axios.post(url, add.value);
        if (data.success) {
            add.value = Object.fromEntries(resetFields.map(f => [f, '']));
            await getChartofAccount();
            $(`#${modalId}`).modal("hide");
            showAlert('success', 'Success!', successMessage);
        } else {
            if (data.message.code){
                showAlert('error', 'Error!', 'Code already exist');
            }else{
                showAlert('error', 'Error!', 'Description already exist.');
            }
        }
};

const handleAddChartofAccount = () => handleAdd({
    url: "api/payroll/chartOfAccount",
    fields: ['code', 'coa_desc', 'type'],
    modalId: "addChartofAccount",
    successMessage: "Chart of account added successfully!"
});

const handleAddSAPCodes = () => handleAdd({
    url: "api/payroll/sapCodes",
    fields: ['sap_desc', 'sapcodes', 'coa'],
    modalId: "addSAPCode",
    successMessage: "SAP Code added successfully!"
});

async function handleReset() {
    filter.value.coa_desc = '';
    filter.value.type = '';
    filter.value.status = '';
    filter.value.sap_code = '';
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getChartofAccount(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getChartofAccount(urlData);
}

let originalData = {};

const editData = (data, type) => {
    originalData = { ...data };

    edit.value.id = data.id;
    edit.value.status = data.status;

    if (type === 'coa') {
        edit.value.code = data.code;
        edit.value.coa_desc = data.desc;
        edit.value.type = data.type;
    } else if (type === 'sapcode') {
        edit.value.sapcodes = data.sapcodes;
        edit.value.sap_desc = data.desc;
        edit.value.coa = data.coaid;
    }
};

const editChartofAccount = (coa) => editData(coa, 'coa');
const editSAPCode = (sapcode) => editData(sapcode, 'sapcode');

const cancelEdit = () => {
    edit.value = {
        id: '',
        code: '',
        coa_desc: '',
        type: '',
        status: '',
        coa: '',
        sapcodes: '',
        sap_desc: '',
    };
};

const saveItem = async ({ url, fields, modalId, successMessage }) => {
    const payload = Object.fromEntries(fields.map(field => [field, edit.value[field]]));

    const response = await axios.put(url, payload, {
            headers: {
                'Content-Type': 'application/json'
            }
        });

    if (response.data.success) {
        edit.value = Object.fromEntries(fields.map(field => [field, '']));
        await getChartofAccount();
        $(`#${modalId}`).modal('hide');
        showAlert('success', 'Success', successMessage || response.data.message);
    } else {
        if (response.data.message.code){
            showAlert('error', 'Error!', 'Code already exist');
        }else{
            showAlert('error', 'Error!', 'Description already exist.');
        }
    }
};

const saveChartofAccount = () => saveItem({
    url: `/api/payroll/chartOfAccount/${edit.value.id}`,
    fields: ['id', 'code', 'coa_desc', 'type', 'status'],
    modalId: 'editChartofAccount',
    successMessage: 'Chart of account updated successfully!'
});

const saveSAPCode = () => saveItem({
    url: `/api/payroll/sapCodes/${edit.value.id}`,
    fields: ['id', 'sapcodes', 'sap_desc', 'coa', 'status'],
    modalId: 'editSAPCode',
    successMessage: 'SAP code updated successfully!'
});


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

const deleteItem = async ({ item, url, nameField, idField, successMessage }) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the "${item[nameField]}" business unit?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.delete(url);

            if (response.data.success) {
                await getChartofAccount();
                showAlert('success', 'Deleted!', successMessage || response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error(`Error deleting ${nameField}:`, error);
            showAlert('error', 'Error', `An error occurred while deleting the ${nameField}.`);
        }
    }
};

const deleteChartofAccount = (coa) => deleteItem({
    item: coa,
    url: `/api/payroll/chartOfAccount/${coa.id}`,
    nameField: 'desc',
    idField: 'id',
    successMessage: 'Chart of account deleted successfully!'
});

const deleteSAPCode = (sapcode) => deleteItem({
    item: sapcode,
    url: `/api/payroll/sapCodes/${sapcode.id}`,
    nameField: 'desc',
    idField: 'id',
    successMessage: 'SAP code deleted successfully!'
});

</script>