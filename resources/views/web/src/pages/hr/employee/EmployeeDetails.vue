<style lang="scss">
@use '/public/assets/scss/hr/emp_details.scss';

.bg-card {
    background-image: url('/public/assets/images/illustrations/reports-bg.png');
}
</style>

<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/reports-greeting.png" alt="" />
                        <div class="ms-x1">
                        <h6 class="mb-1 text-primary">Welcome to</h6>
                        <h4 class="mb-0 text-primary fw-bold">201 Record <span class="text-info fw-medium">Overview</span></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="view-account">
            <div class="card fs-10">
                <div class="card-body card-module">
                    <div class="side-bar bg-body-tertiary">
                        <div class="user-info">
                            <figure>
                                <img :src="profileImage" class="img-profile rounded-circle" alt="profile">
                                <div class="status online"></div>
                            </figure>
                            <div>
                                <p class="text-muted fw-medium">{{ display.empid }}</p>
                                <h5>{{ display.fname }} {{ display.mname ? `${display.mname.charAt(0)}.` : '' }} {{ display.lname }}</h5>                                        
                                <span class="text-success badge rounded-pill border border-success">{{ display.position }}</span>
                            </div>
                        </div>
                        <div class="side-menu">
                            <ul class="nav" id="sidebarNav">
                                <li :class="{ 'active': currentTab === 'general' }" @click="changeTab('general')">              
                                    <a class="d-flex align-items-center" href="#">
                                        <span class="icon-md bx bxs-user"></span> 
                                        <span class="d-none d-md-block ms-2">General Information</span>
                                    </a>
                                </li>
                                <li :class="{ 'active': currentTab === 'remuneration' }" @click="changeTab('remuneration')">
                                    <a href="#" class="d-flex align-items-center">
                                        <span class="icon-md bx bx-dollar-circle"></span> 
                                        <span class="d-none d-md-block ms-2">Remuneration</span>
                                    </a>
                                </li>
                                <li :class="{ 'active': currentTab === 'documents' }" @click="changeTab('documents')">
                                    <a href="#" class="d-flex align-items-center">
                                        <span class="icon-md bx bx-envelope"></span>
                                        <span class="d-none d-md-block ms-2">Documents</span>
                                    </a>
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>
                    <div class="content-panel bg-body-tertiary">
                        <!-- <Spinner :isVisible="isLoading"/> -->
                        <form class="form-horizontal">
                            <fieldset class="fieldset">
                                <div class="bg-body-card rounded-3 shadow-sm card-view-height">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <div class="pe-5">
                                            <p class="mb-0 fs-10 fw-semi-bold text-600 text-nowrap">View and manage a list of 201 records, including key details and updates.</p>
                                        </div>   
                                        <button class="btn btn-falcon-default btn-sm" type="button">
                                            <span class="fas fa-print" data-fa-transform="shrink-3"></span>
                                            <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Print</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="card overflow-hidden mt-3">
                                    <div class="card-header border-bottom">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h5 class="mb-0">General Information</h5>
                                            </div>
                                            <div class="col">
                                                <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                                                    <button class="btn btn-falcon-default btn-sm me-2" type="button">
                                                        <span class="far fa-edit" data-fa-transform="shrink-3"></span>
                                                        <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Edit</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="employment-type" role="tabpanel" aria-labelledby="employment-type-tab">
                                                <div class="row mx-0 border-bottom p-3">
                                                    <div class="col-md-12 mb-3" v-for="(row, index) in form_details.personal" :key="index">
                                                        <h5 class="fs-10 mb-2">{{ row.header }}</h5>
                                                        <div class="row">
                                                            <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                                                <div class="text-muted fw-medium mb-max-2">
                                                                    <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label }}:</div>
                                                                    <span :class="field.spanClass">
                                                                        <i v-if="field.label === 'Employee Status'" class="me-1" :class="['mdi', 'mdi-circle', edit.status == 1 ? 'text-success' : edit.status == 2 ? 'text-secondary' : 'text-danger' ]"></i>
                                                                        {{ field.value ?? 'N/A' }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <h6 class="fs-10 mb-2">ID Numbers</h6>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>TIN: <span class="text-secondary">{{ edit.tin_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.tin_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>SSS: <span class="text-secondary">{{ edit.sss_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.sss_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PAG-IBIG: <span class="text-secondary">{{ edit.hdmf_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.pag_ibig_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Philhealth: <span class="text-secondary">{{ edit.philhealth_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.philhealth_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-max-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PRC License: <span class="text-secondary">{{ edit.prc_licence ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Driver's License: <span class="text-secondary">{{ edit.driver_licence ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Passport Number.: <span class="text-secondary">{{ edit.passport ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bxs-bank me-2"></i>Bank: <span class="text-secondary">{{ edit.banktype ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Bank Account No.: <span class="text-secondary">{{ edit.bank_acc_no ?? 'N/A' }}</span></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="id-numbers" role="tabpanel" aria-labelledby="id-numbers-tab">
                                                <div class="row mx-0 border-bottom p-3">
                                                    <div class="col-md-12 mb-3">
                                                        <h6 class="fs-10 mb-2">ID Numbers</h6>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>TIN: <span class="text-secondary">{{ edit.tin_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.tin_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>SSS: <span class="text-secondary">{{ edit.sss_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.sss_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PAG-IBIG: <span class="text-secondary">{{ edit.hdmf_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.pag_ibig_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Philhealth: <span class="text-secondary">{{ edit.philhealth_no ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.philhealth_date ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 mb-max-3">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>PRC License: <span class="text-secondary">{{ edit.prc_licence ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Driver's License: <span class="text-secondary">{{ edit.driver_licence ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Passport Number.: <span class="text-secondary">{{ edit.passport ?? 'N/A' }}</span></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bxs-bank me-2"></i>Bank: <span class="text-secondary">{{ edit.banktype ?? 'N/A' }}</span></p>
                                                                <p class="text-muted fw-medium mb-0"><i class="bx bx-id-card me-2"></i>Bank Account No.: <span class="text-secondary">{{ edit.bank_acc_no ?? 'N/A' }}</span></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card overflow-hidden mt-3">
                                    <div class="card-header border-bottom">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h5 class="mb-0">Assignment</h5>
                                            </div>
                                            <div class="col">
                                                <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                                                    <button class="btn btn-falcon-default btn-sm me-2" type="button">
                                                        <span class="far fa-edit" data-fa-transform="shrink-3"></span>
                                                        <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Edit</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="employment-type" role="tabpanel" aria-labelledby="employment-type-tab">
                                                <div class="row mx-0 border-bottom p-3">
                                                    <div :class="`col-md-12 ${row.header === 'Job Information' ? 'mb-3' : ''}`" v-for="(row, index) in form_details.assignment" :key="index">
                                                        <h5 class="fs-10 mb-2">{{ row.header }}</h5>
                                                        <div class="row">
                                                            <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                                                <div class="text-muted fw-medium mb-max-2">
                                                                    <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label }}:</div>
                                                                    <span :class="field.spanClass">{{ field.value ?? 'N/A' }}</span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 mb-md-2" v-if="edit.status == 3 && row.header === 'Job Information'">
                                                                <div class="text-muted fw-medium mb-max-2">
                                                                    <div class="me-2"><i class="mdi mdi-calendar-blank me-2 me-2"></i>Separation Date:</div>
                                                                    <span class="text-secondary">{{ edit.separation_date ?? 'N/A' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- <div class="form-group" v-if="currentTab === 'general'">
                                    <div class="p-3 bg-body-tertiary rounded-3 border position-relative">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="fs-8 fw-semi-bold">General Information</h5>
                                            <button class="btn btn-falcon-default btn-sm" type="button">
                                                <span class="fas fa-print" data-fa-transform="shrink-3"></span>
                                                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Print</span>
                                            </button>
                                        </div>
                                        <hr>
                                        
                                        <div class="row">
                                            <div class="col-md-12 mb-3" v-for="(row, index) in form_details.personal" :key="index">
                                                <h5 class="mb-2">{{ row.header }}</h5>
                                                <div class="row">
                                                    <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                                        <div class="text-muted fw-medium mb-max-2">
                                                            <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label }}:</div>
                                                            <span :class="field.spanClass">
                                                                <i v-if="field.label === 'Employee Status'" class="me-1" :class="['mdi', 'mdi-circle', edit.status == 1 ? 'text-success' : edit.status == 2 ? 'text-secondary' : 'text-danger' ]"></i>
                                                                {{ field.value ?? 'N/A' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <h5 class="mb-2">ID Numbers</h5>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>TIN: <span class="text-secondary">{{ edit.tin_no ?? 'N/A' }}</span></p>
                                                        <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.tin_date ?? 'N/A' }}</span></p>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>SSS: <span class="text-secondary">{{ edit.sss_no ?? 'N/A' }}</span></p>
                                                        <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.sss_date ?? 'N/A' }}</span></p>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>PAG-IBIG: <span class="text-secondary">{{ edit.hdmf_no ?? 'N/A' }}</span></p>
                                                        <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.pag_ibig_date ?? 'N/A' }}</span></p>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>Philhealth: <span class="text-secondary">{{ edit.philhealth_no ?? 'N/A' }}</span></p>
                                                        <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Member Since: <span class="text-secondary">{{ edit.philhealth_date ?? 'N/A' }}</span></p>
                                                    </div>
                                                    <div class="col-md-6 mb-max-3">
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>PRC License: <span class="text-secondary">{{ edit.prc_licence ?? 'N/A' }}</span></p>
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>Driver's License: <span class="text-secondary">{{ edit.driver_licence ?? 'N/A' }}</span></p>
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>Passport Number.: <span class="text-secondary">{{ edit.passport ?? 'N/A' }}</span></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="text-muted fw-medium"><i class="bx bxs-bank me-2"></i>Bank: <span class="text-secondary">{{ edit.banktype ?? 'N/A' }}</span></p>
                                                        <p class="text-muted fw-medium"><i class="bx bx-id-card me-2"></i>Bank Account No.: <span class="text-secondary">{{ edit.bank_acc_no ?? 'N/A' }}</span></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h4>Assignment</h4>
                                                <a href="#">
                                                    <i class='icon-sm bx bx-edit-alt'></i>
                                                    Edit
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div :class="`col-md-12 ${row.header === 'Job Information' ? 'mb-3' : ''}`" v-for="(row, index) in form_details.assignment" :key="index">
                                                    <h5 class="mb-2">{{ row.header }}</h5>
                                                    <div class="row">
                                                        <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                                            <div class="text-muted fw-medium mb-max-2">
                                                                <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label }}:</div>
                                                                <span :class="field.spanClass">{{ field.value ?? 'N/A' }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-md-2" v-if="edit.status == 3 && row.header === 'Job Information'">
                                                            <div class="text-muted fw-medium mb-max-2">
                                                                <div class="me-2"><i class="mdi mdi-calendar-blank me-2 me-2"></i>Separation Date:</div>
                                                                <span class="text-secondary">{{ edit.separation_date ?? 'N/A' }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group" v-if="currentTab === 'remuneration'">
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h4>Remuneration</h4>
                                                <a href="#">
                                                    <i class='icon-sm bx bx-edit-alt'></i>
                                                    Edit
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mb-3" v-for="(row, index) in form_details.compesation" :key="index">
                                                    <h5 class="mb-2">{{ row.header }}</h5>
                                                    <div class="row">
                                                        <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                                            <div class="text-muted fw-medium mb-max-2">
                                                                <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label }}:</div>
                                                                <span v-if="field.label !== 'Salary'" :class="field.spanClass">{{ field.value ?? 'N/A' }}</span>
                                                                <div v-else class="d-flex justify-content-between align-items-center">
                                                                    <span :class="field.spanClass">{{ field.value ?? 'N/A' }}</span>
                                                                    <a type="button" class="badge bg-success" @click="showModal('salary')">
                                                                        <i class="btn-icon-prepend bx bx-lock-alt"></i>
                                                                        Show Salary
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8 mb-3">
                                                    <h5 class="mb-2">Manual Compensation</h5>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>SSS: <span class="text-secondary">{{ edit.sss_type ?? 'N/A' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Period: <span class="text-secondary">{{ edit.sss_period_type ? edit.sss_period_type : 'No Deduction' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="bx bx-dollar me-2"></i>SSS Amount: <span class="text-secondary">{{ isNaN(Number(edit.sss_amount)) ? '0.00' : Number(edit.sss_amount).toFixed(2) }}</span></p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Pag-ibig: <span class="text-secondary">{{ edit.ibig_type ?? 'N/A' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Period: <span class="text-secondary">{{ edit.ibig_period_type ? edit.ibig_period_type : 'No Deduction' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="bx bx-dollar me-2"></i>Pag-ibig Amount: <span class="text-secondary">{{ isNaN(Number(edit.ibig_amount)) ? '0.00' : Number(edit.ibig_amount).toFixed(2) }}</span></p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Philhealth: <span class="text-secondary">{{ edit.philhealth_type ?? 'N/A' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Period: <span class="text-secondary">{{ edit.philhealth_period_type ? edit.philhealth_period_type : 'No Deduction' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="bx bx-dollar me-2"></i>Philhealth Amount: <span class="text-secondary">{{ isNaN(Number(edit.philhealth_amount)) ? '0.00' : Number(edit.philhealth_amount).toFixed(2) }}</span></p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Internal Revenue: <span class="text-secondary">{{ edit.internal_revenue ?? 'N/A' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Period: <span class="text-secondary">{{ edit.internal_revenue_period_type ? edit.internal_revenue_period_type : 'Is Deducted' }}</span></p>
                                                            <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>With Previous Employer: <span class="text-secondary">{{ edit.prev_employer == 1 ? 'Yes' : 'No'}}</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <h5 class="mb-2">Benefits</h5>
                                                    <div class="tab-pane active show" id="team-tab" role="tabpanel">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <div class="me-2 text-muted fw-medium">Allowances</div>
                                                            <a type="button" class="badge bg-success" @click="showModal('allowances')">Add Allowances</a>
                                                        </div>
                                                        <table-component
                                                            :title="'Allowances'"
                                                            :header="['Type', 'Method', 'Amount', 'Period', 'Action']"
                                                            :body="['type', 'method', 'amount', 'period', 
                                                                {   
                                                                    type: 'button', 
                                                                    buttons: [
                                                                        { 
                                                                            label: 'Update', 
                                                                            icon: 'bx bx-edit-alt', 
                                                                            class: 'btn-primary', 
                                                                            action: (row) => showModal('updateallowance', row)
                                                                        },
                                                                        { 
                                                                            label: 'Delete', 
                                                                            icon: 'bx bx-trash-alt', 
                                                                            class: 'btn-danger', 
                                                                            action: (row) => deleteRowType('allowance', row.id)
                                                                        }
                                                                    ]
                                                                }
                                                            ]"
                                                            :addClass="{ method:'text-center', amount:'text-end', period:'text-center', button:'text-center' }"
                                                            :formatType="{ amount: 'amount' }"
                                                            :data="allowances.data"
                                                            :pagination="{ 
                                                                current_page: allowances.current_page ?? 0,
                                                                from: allowances.from ?? 0,
                                                                to: allowances.to ?? 0,
                                                                last_page: allowances.last_page ?? 0,
                                                                per_page: allowances.per_page ?? 0,
                                                                total: allowances.total ?? 0,
                                                                limit: 3,
                                                                page_changed: (page) => changePage(page, 'allowances')
                                                            }"
                                                            @search="(filter, type) => filterDataTable(filter, type, 'allowances')"
                                                            :isLoading="isLoading.allowance">
                                                        </table-component>
                                                        <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                                            <div class="me-2 text-muted fw-medium">Leaves Entitlement</div>
                                                            <a type="button" class="badge bg-success" @click="showModal('leave')">Add Leaves</a>
                                                        </div>
                                                        <table-component
                                                            :title="'Leaves Entitlement'"
                                                            :header="['Leaves', 'Entitlement<br>(Day/s)', 'Used<br>(Day/s)', 'Balance<br>(Day/s)', 'Action']"
                                                            :body="['leavetype', 'entitle', 'used', 'balance', 
                                                                { 
                                                                    type: 'button', 
                                                                    buttons: [
                                                                        { 
                                                                            label: 'Update', 
                                                                            icon: 'bx bx-edit-alt', 
                                                                            class: 'btn-primary', 
                                                                            action: (row) => showModal('updateleaves', row)
                                                                        },
                                                                        { 
                                                                            label: 'Delete', 
                                                                            icon: 'bx bx-trash-alt', 
                                                                            class: 'btn-danger', 
                                                                            action: (row) => deleteRowType('leave', row.id)
                                                                        }
                                                                    ]
                                                                }
                                                            ]"
                                                            :addClass="{ type:'align-middle', method:'text-center align-middle', amount:'text-end align-middle', period:'text-center align-middle', button:'text-center' }"
                                                            :formatType="{ amount: 'amount' }"
                                                            :data="leaves.data"
                                                            :pagination="{ 
                                                                current_page: leaves.pagination.current_page ?? 0,
                                                                from: leaves.pagination.from ?? 0,
                                                                to: leaves.pagination.to ?? 0,
                                                                last_page: leaves.pagination.last_page ?? 0,
                                                                per_page: leaves.pagination.per_page ?? 0,
                                                                total: leaves.pagination.total ?? 0,
                                                                limit: 3,
                                                                page_changed: (page) => changePage(page, 'leaves_entitlement')
                                                            }"
                                                            @search="(filter, type) => filterDataTable(filter, type, 'leaves_entitlement')"
                                                            :isLoading="isLoading.leave">
                                                        </table-component>
                                                    </div>
                                                </div>
                                            </div>  
                                        </div>
                                    </div>
                                    
                                    <div class="modal fade" id="salaryModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered" style="width: 400px;">
                                            <div class="modal-content">
                                                <div class="modal-header" v-if="!showSalary">
                                                    <h5 class="modal-title">Salary</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                                </div>
                                                <div v-else>
                                                    <div class="d-flex align-items-center justify-content-between fs-16px" style="padding: var(--bs-modal-header-padding); border-bottom: var(--bs-modal-header-border-width) solid var(--bs-modal-header-border-color);">
                                                        <div class="d-flex align-items-center" @click="showSalary = false">
                                                            <span class='icon-xl bx bxs-chevron-left cursor-pointer'></span>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <p class="fs-6">Salary History</p>
                                                        </div>
                                                        <div>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row" v-if="!showSalary">
                                                        <div class="col-md-12 mb-2">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <div class="fw-medium">
                                                                    <div class="text-muted fs-12px">SALARY</div>
                                                                    <span class="fs-4 fw-bolder">{{ salhis.salary }}</span>
                                                                </div>
                                                                <div class="d-grid gap-2">
                                                                    <button type="button" class="btn btn-success btn-sm" @click="showSalary = true">Show Salary History</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <div class="fw-medium">
                                                                <div class="text-muted fs-12px">EFFECTIVE DATE</div>
                                                                <span class="fs-4 fw-bolder">{{ salhis.effective_date }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-check form-check-inline">
                                                                <input type="checkbox" class="form-check-input" id="checkInlineChecked">
                                                                <label class="form-check-label" for="checkInlineChecked">
                                                                    Remember Password
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-else>
                                                        <form @submit.prevent="filterDataTable(filter.search, 'search', 'salhis')">
                                                            <div class="input-group mb-2">
                                                                <input class="form-control" v-model='filter.search' type="text" placeholder="Search...">
                                                                <button class="btn btn-icon border bg-transparent" type="submit" id="button-search-addon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                                                </button>
                                                            </div>
                                                        </form>
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-center align-middle">Amount</th>
                                                                    <th class="text-center align-middle">Effective Date</th>
                                                                    <th class="text-center align-middle">Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(form, index) in salhis.data" :key="index">
                                                                    <td class="text-center align-middle">{{ form.amount }}</td>
                                                                    <td class="text-center align-middle">{{ form.effective_date }}</td>
                                                                    <td class="text-center align-middle"><span :class="`badge ${ form.status == 1 ? 'bg-success' : form.status == 2 ? 'bg-info' : 'bg-secondary' }`">{{ form.stat_str }}</span></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <div class="row mt-2">
                                                            <div class="col-sm-12 mb-2">
                                                                <div class="text-center">
                                                                    Showing: <b>{{ salhis.from }}-{{ salhis.to }}</b> of <b>{{ salhis.total }}</b> result
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12">
                                                                <div class="d-flex justify-content-center">
                                                                    <center-pagination
                                                                        :data="{ from: salhis.from, to: salhis.to, total: salhis.total }"
                                                                        :currentPage="salhis.current_page || 1" 
                                                                        :totalPages="salhis.last_page || 1" 
                                                                        :limit="3"
                                                                        @page-changed="(page) => changePage(page, 'salhis')">
                                                                    </center-pagination>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary btn-icon-text" data-bs-dismiss="modal">
                                                        Close
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="modal fade" id="allowancesModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Allowance</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <span>Non-Taxable</span>
                                                            <CSelect
                                                                v-model="addForm.allowance.idtype"
                                                                :options="options.allowances ?? []"
                                                                :placeholder="'Select Allowance'"
                                                                :validate="error.idtype"
                                                                @clear-error="clearError('idtype')" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <span>Method</span>
                                                            <CSelect
                                                                v-model="addForm.allowance.idmethod"
                                                                :options="options.allowance_method || []"
                                                                :placeholder="'Select Method'"
                                                                :validate="error.idmethod"
                                                                @clear-error="clearError('idmethod')" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <span>Amount</span>
                                                            <InputNumber
                                                                v-model="addForm.allowance.amount"
                                                                :inputClass="[`form-control text-end inline-bottom ${error.amount ? 'is-invalid-value' :'' }`]"
                                                                :minFractionDigits="2" 
                                                                :maxFractionDigits="5" fluid
                                                                @input="clearError('amount')"
                                                            />
                                                            <span v-if="error.amount" class="error-message text-danger">{{ error.amount }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <p>Period</p>
                                                        <div class="d-flex gap-3 mt-3">
                                                            <div class="form-check">
                                                                <input type="checkbox" v-model="addForm.allowance.period_arr" class="form-check-input" id="check1H" value="1" @change="clearError('period_arr')">
                                                                <label class="form-check-label" for="check1HIR">1H</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input type="checkbox" v-model="addForm.allowance.period_arr" class="form-check-input" id="check2H" value="2" @change="clearError('period_arr')">
                                                                <label class="form-check-label" for="check2HIR">2H</label>
                                                            </div>
                                                        </div>
                                                        <span v-if="error.period_arr" class="error-message text-danger">{{ error.period_arr }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitTableRow('allowance', addForm.allowance)">
                                                    Submit
                                                </button>
                                            </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="updateallowanceModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Allowance</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <span>Non-Taxable</span>
                                                            <CSelect
                                                                v-model="updateForm.allowance.idtype"
                                                                :options="options.allowances ?? []"
                                                                :placeholder="'Select Allowance'"
                                                                :validate="error.idtype"
                                                                @clear-error="clearError('idtype')" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <span>Method</span>
                                                            <CSelect
                                                                v-model="updateForm.allowance.idmethod"
                                                                :options="options.allowance_method || []"
                                                                :placeholder="'Select Method'"
                                                                :validate="error.idmethod"
                                                                @clear-error="clearError('idmethod')" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <span>Amount</span>
                                                            <InputNumber
                                                                v-model="updateForm.allowance.amount"
                                                                :inputClass="[`form-control text-end inline-bottom ${error.amount ? 'is-invalid-value' :'' }`]"
                                                                :minFractionDigits="2" 
                                                                :maxFractionDigits="5" fluid
                                                                @input="clearError('amount')"
                                                            />
                                                            <span v-if="error.amount" class="error-message text-danger">{{ error.amount }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <p>Period</p>
                                                        <div class="d-flex gap-3 mt-3">
                                                            <div class="form-check">
                                                                <input type="checkbox" v-model="updateForm.allowance.period_arr" class="form-check-input" id="check1H" value="1" @change="clearError('period_arr')">
                                                                <label class="form-check-label" for="check1HIR">1H</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input type="checkbox" v-model="updateForm.allowance.period_arr" class="form-check-input" id="check2H" value="2" @change="clearError('period_arr')">
                                                                <label class="form-check-label" for="check2HIR">2H</label>
                                                            </div>
                                                        </div>
                                                        <span v-if="error.period_arr" class="error-message text-danger">{{ error.period_arr }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleUpdateTableRow('allowance', updateForm.allowance)">
                                                    Update
                                                </button>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="modal fade" id="leavesModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Leaves</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-8 mb-3">
                                                            <div class="form-group">
                                                                <span>Leave types</span>
                                                                <CSelect
                                                                    v-model="addForm.leave.idleave"
                                                                    :options="options.leaves || []"
                                                                    :placeholder="'Select Leaves'"
                                                                    :validate="error.idleave"
                                                                    @clear-error="clearError('idleave')" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <div class="form-group">
                                                                <span>Entitlement(Day/s)</span>
                                                                <InputText v-keyfilter.int 
                                                                    v-model="addForm.leave.entitle"
                                                                    :class="[`form-control text-end inline-bottom ${error.entitle ? 'is-invalid-value' :'' }`]"
                                                                    @input="clearError('entitle')"
                                                                />
                                                                <span v-if="error.entitle" class="error-message text-danger">{{ error.entitle }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitTableRow('leave', addForm.leave)">
                                                        Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="modal fade" id="updateleavesModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Leaves</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-8 mb-3">
                                                            <div class="form-group">
                                                                <span>Leave types</span>
                                                                <CSelect
                                                                    v-model="updateForm.leave.idleave"
                                                                    :options="options.leaves || []"
                                                                    :placeholder="'Select Leaves'"
                                                                    :validate="error.idleave"
                                                                    @clear-error="clearError('idleave')" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <div class="form-group">
                                                                <span>Entitlement(Day/s)</span>
                                                                <InputText v-keyfilter.int 
                                                                    v-model="updateForm.leave.entitle"
                                                                    :class="[`form-control text-end inline-bottom ${error.entitle ? 'is-invalid-value' :'' }`]"
                                                                    @input="clearError('entitle')"
                                                                />
                                                                <span v-if="error.entitle" class="error-message text-danger">{{ error.entitle }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleUpdateTableRow('leave', updateForm.leave)">
                                                        Update
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group" v-if="currentTab === 'documents'">
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h4>Documents</h4>
                                                <a href="#">
                                                    <i class='icon-sm bx bx-edit-alt'></i>
                                                    Edit
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <h5 class="mb-2">Attachments</h5>
                                                    <form @submit.prevent="handleSubmitTableRow('attachment', addForm.attachment)">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <div class="form-group">
                                                                    <label class="form-label">Document Type</label>
                                                                    <c-select 
                                                                        v-model="addForm.attachment.doctype"
                                                                        :options="[
                                                                            'Marriage Contract',
                                                                            'Barangay Clearance',
                                                                            'Birth Certificate',
                                                                            'Community Tax Certificate',
                                                                            'Diploma',
                                                                            'Drug Test Result',
                                                                            'Employment Contract',
                                                                            'Laboratory Result',
                                                                            'NBI Clearance',
                                                                            'BIR 2316'
                                                                        ]"
                                                                        :placeholder="'Select Document Type'">
                                                                    </c-select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <div class="form-group">
                                                                    <label class="form-label">Filename</label>
                                                                    <input class="form-control" type="file" id="formFile" ref="fileInput" accept="application/pdf"  @change="handleFileUpload">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <button type="submit" class="btn btn-success text-center btn-xs mx-1">
                                                                    <i class="btn-icon-prepend mdi mdi-tray-arrow-up icon-inherit"></i>
                                                                    Upload
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <table-component
                                                        :title="'Attachments'"
                                                        :header="['#', 'Document Type', 'Filename', 'Date Upload', 'Action']"
                                                        :body="[
                                                            'index',
                                                            'doc_type',
                                                            { type: 'link', link: 'storage/attachments', column: 'filename' },
                                                            'created_at',
                                                            {   
                                                                type: 'button',
                                                                buttons: [
                                                                    { 
                                                                        label: 'Delete', 
                                                                        icon: 'bx bx-trash-alt', 
                                                                        class: 'btn-danger', 
                                                                        action: (row) => deleteRowType('attachment', row.id)
                                                                    }
                                                                ]
                                                            }
                                                        ]"
                                                        :addClass="{ created_at:'text-center', button:'text-center' }"
                                                        :formatType="{ date: 'created_at' }"
                                                        :data="attachments.data"
                                                        :pagination="{ 
                                                            current_page: attachments.current_page ?? 0,
                                                            from: attachments.from ?? 0,
                                                            to: attachments.to ?? 0,
                                                            last_page: attachments.last_page ?? 0,
                                                            per_page: attachments.per_page ?? 0,
                                                            total: attachments.total ?? 0,
                                                            limit: 3,
                                                            page_changed: (page) => changePage(page, 'attachments')
                                                        }"
                                                        @search="(filter, type) => filterDataTable(filter, type, 'attachments')"
                                                        :isLoading="isLoading.attachment">
                                                    </table-component>
                                                </div>
                                                <div class="col-md-12">
                                                    <h5 class="mb-2">Background</h5>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <div class="me-2 text-muted fw-medium">Educational Background</div>
                                                        <a type="button" class="badge bg-success" @click="showModal('education')">Add Education</a>
                                                    </div>
                                                    <table-component
                                                        :title="'Educational Background'"
                                                        :header="['#', 'Educational<br>Attainment', 'School', 'School Year<br>(From - To)', 'Action']"
                                                        :body="[
                                                            'index',
                                                            'lvl',
                                                            'school',
                                                            { 
                                                                type: 'custom',
                                                                custom: function(row) {
                                                                    return row.from + '-' + row.to;
                                                                }
                                                            },
                                                            {   
                                                                type: 'button', 
                                                                buttons: [
                                                                    { 
                                                                        label: 'Update', 
                                                                        icon: 'bx bx-edit-alt', 
                                                                        class: 'btn-primary', 
                                                                        action: (row) => showModal('updateEducational', row)
                                                                    },
                                                                    { 
                                                                        label: 'Delete', 
                                                                        icon: 'bx bx-trash-alt', 
                                                                        class: 'btn-danger', 
                                                                        action: (row) => deleteRowType('education', row.id)
                                                                    }
                                                                ]
                                                            }
                                                        ]"
                                                        :addClass="{ index:'text-center', custom:'text-center', button:'text-center' }"
                                                        :data="background.education.data"
                                                        :pagination="{ 
                                                            current_page: background.education.current_page ?? 0,
                                                            from: background.education.from ?? 0,
                                                            to: background.education.to ?? 0,
                                                            last_page: background.education.last_page ?? 0,
                                                            per_page: background.education.per_page ?? 0,
                                                            total: background.education.total ?? 0,
                                                            limit: 3,
                                                            page_changed: (page) => changePage(page, 'educational_background')
                                                        }"
                                                        @search="(filter, type) => filterDataTable(filter, type, 'educational_background')"
                                                        :isLoading="isLoading.education">
                                                    </table-component>
                                                    <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                                            <div class="me-2 text-muted fw-medium">Employment History</div>
                                                            <a type="button" class="badge bg-success" @click="showModal('experience')">Add Employment History</a>
                                                        </div>
                                                    <table-component
                                                        :title="'Employment History'"
                                                        :header="['#', 'Company', 'Position', 'Year<br>(from-to)', 'Action']"
                                                        :body="[
                                                            'index',
                                                            'company',
                                                            'position',
                                                            'from_to',
                                                            {   
                                                                type: 'button', 
                                                                buttons: [
                                                                    { 
                                                                        label: 'Update', 
                                                                        icon: 'bx bx-edit-alt', 
                                                                        class: 'btn-primary', 
                                                                        action: (row) => showModal('updateEmpHistory', row)
                                                                    },
                                                                    { 
                                                                        label: 'Delete', 
                                                                        icon: 'bx bx-trash-alt', 
                                                                        class: 'btn-danger', 
                                                                        action: (row) => deleteRowType('experience', row.id)
                                                                    }
                                                                ]
                                                            }
                                                        ]"
                                                        :addClass="{ index:'text-center', custom:'text-center', button:'text-center' }"
                                                        :data="background.experience.data"
                                                        :pagination="{ 
                                                            current_page: background.experience.current_page ?? 0,
                                                            from: background.experience.from ?? 0,
                                                            to: background.experience.to ?? 0,
                                                            last_page: background.experience.last_page ?? 0,
                                                            per_page: background.experience.per_page ?? 0,
                                                            total: background.experience.total ?? 0,
                                                            limit: 3,
                                                            page_changed: (page) => changePage(page, 'employment_history')
                                                        }"
                                                        @search="(filter, type) => filterDataTable(filter, type, 'employment_history')"
                                                        :isLoading="isLoading.experience">
                                                    </table-component>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="educationalModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Educational Background</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-2">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-2">
                                                                <label class="form-label">From</label>
                                                                <v-date-picker style="width: 100% !important;"
                                                                    v-model:value="addForm.education.from"
                                                                    type="year"
                                                                    format="YYYY"
                                                                    valueType="format"
                                                                    placeholder="Select From"
                                                                    :inputClass="[`form-control inline-bottom ${error.from ? 'is-invalid-value' :'' }`]"
                                                                    @change="clearError('from')"
                                                                />
                                                                <span v-if="error.from" class="text-danger">{{ error.from }}</span>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label class="form-label">To</label>
                                                                <v-date-picker style="width: 100% !important;"
                                                                    v-model:value="addForm.education.to"
                                                                    type="year"
                                                                    format="YYYY"
                                                                    valueType="format"
                                                                    placeholder="Select To"
                                                                    :inputClass="[`form-control inline-bottom ${error.to ? 'is-invalid-value' :'' }`]"
                                                                    @change="clearError('to')"
                                                                />
                                                                <span v-if="error.to" class="text-danger">{{ error.to }}</span>
                                                            </div>
                                                            <div class="col-md-12 mb-2">
                                                                <label class="form-label">School Level<span class="text-danger"> *</span></label>
                                                                <CSelect v-model="addForm.education.lvl"
                                                                    :options="['Primary','Secondary','Tertiary']"
                                                                    :placeholder="'Select School Level'"
                                                                    :validate="error.lvl" />
                                                            </div>
                                                            <div class="col-md-12">
                                                                <label class="form-label">School<span class="text-danger"> *</span></label>
                                                                <div class="form-group">
                                                                    <input type="text" 
                                                                        v-model="addForm.education.school" 
                                                                        placeholder="Enter School Name"
                                                                        class="form-control"
                                                                        :class="{'is-invalid-value': error.school, 'inline-bottom': true}" 
                                                                        @input="clearError('school')" 
                                                                    />
                                                                    <span v-if="error.school" class="text-danger">{{ error.school }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitTableRow('education', addForm.education)">
                                                        Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="updateEducationalModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Educational Background</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-2">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-2">
                                                                <label class="form-label">From</label>
                                                                <v-date-picker style="width: 100% !important;"
                                                                    v-model:value="updateForm.education.from"
                                                                    type="year"
                                                                    format="YYYY"
                                                                    valueType="format"
                                                                    placeholder="Select From"
                                                                    :inputClass="[`form-control inline-bottom ${error.from ? 'is-invalid-value' :'' }`]"
                                                                    @change="clearError('from')"
                                                                />
                                                                <span v-if="error.from" class="text-danger">{{ error.from }}</span>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">To</label>
                                                                <v-date-picker style="width: 100% !important;"
                                                                    v-model:value="updateForm.education.to"
                                                                    type="year"
                                                                    format="YYYY"
                                                                    valueType="format"
                                                                    placeholder="Select To"
                                                                    :inputClass="[`form-control inline-bottom ${error.to ? 'is-invalid-value' :'' }`]"
                                                                    @change="clearError('to')"
                                                                />
                                                                <span v-if="error.to" class="text-danger">{{ error.to }}</span>
                                                            </div>
                                                            <div class="col-md-12 mb-2">
                                                                <label class="form-label">School Level<span class="text-danger"> *</span></label>
                                                                <CSelect v-model="updateForm.education.lvl"
                                                                    :options="['Primary','Secondary','Tertiary']"
                                                                    :placeholder="'Select School Level'"
                                                                    :validate="error.lvl" />
                                                            </div>
                                                            <div class="col-md-12">
                                                                <label class="form-label">School<span class="text-danger"> *</span></label>
                                                                <div class="form-group">
                                                                    <input type="text" 
                                                                        v-model="updateForm.education.school" 
                                                                        placeholder="Enter School Name"
                                                                        class="form-control"
                                                                        :class="{'is-invalid-value': error.school, 'inline-bottom': true}" 
                                                                        @input="clearError('school')" 
                                                                    />
                                                                    <span v-if="error.school" class="text-danger">{{ error.school }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary btn-icon-text" @click.prevent="handleUpdateTableRow('education', updateForm.education)">
                                                        Update
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="experienceModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Add Employment History</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label">From</label>
                                                        <v-date-picker style="width: 100% !important;"
                                                            v-model:value="addForm.experience.from"
                                                            type="year"
                                                            format="YYYY"
                                                            valueType="format"
                                                            placeholder="Select From"
                                                            :inputClass="[`form-control inline-bottom ${error.from ? 'is-invalid-value' :'' }`]"
                                                            @change="clearError('from')"
                                                        />
                                                        <span v-if="error.from" class="text-danger">{{ error.from }}</span>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label">To</label>
                                                        <v-date-picker style="width: 100% !important;"
                                                            v-model:value="addForm.experience.to"
                                                            type="year"
                                                            format="YYYY"
                                                            valueType="format"
                                                            placeholder="Select To"
                                                            :inputClass="[`form-control inline-bottom ${error.to ? 'is-invalid-value' :'' }`]"
                                                            @change="clearError('to')"
                                                        />
                                                        <span v-if="error.to" class="text-danger">{{ error.to }}</span>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label class="form-label">Company<span class="text-danger"> *</span></label>
                                                        <input type="text" 
                                                            v-model="addForm.experience.company" 
                                                            placeholder="Enter School Name" 
                                                            class="form-control" 
                                                            :class="{'is-invalid-value': error.company, 'inline-bottom': true}" 
                                                            @input="clearError('company')" 
                                                        />
                                                        <span v-if="error.company" class="text-danger">{{ error.company }}</span>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label class="form-label">Address<span class="text-danger"> *</span></label>
                                                        <input
                                                            type="text" 
                                                            v-model="addForm.experience.address" 
                                                            placeholder="Enter Address"
                                                            class="form-control" 
                                                            :class="{'is-invalid-value': error.address, 'inline-bottom': true}" 
                                                            @input="clearError('address')" 
                                                        />
                                                        <span v-if="error.address" class="text-danger">{{ error.address }}</span>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label class="form-label">Position<span class="text-danger"> *</span></label>
                                                        <input
                                                            type="text" 
                                                            v-model="addForm.experience.position"
                                                            placeholder="Enter position"  
                                                            class="form-control" 
                                                            :class="{'is-invalid-value': error.position, 'inline-bottom': true}" 
                                                            @input="clearError('position')" 
                                                        />
                                                        <span v-if="error.position" class="text-danger">{{ error.position }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitTableRow('experience', addForm.experience)">
                                                    Submit
                                                </button>
                                            </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="updateExperienceModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Employment History</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label">From</label>
                                                        <v-date-picker style="width: 100% !important;"
                                                            v-model:value="updateForm.experience.from"
                                                            type="year"
                                                            format="YYYY"
                                                            valueType="format"
                                                            placeholder="Select From"
                                                            :inputClass="[`form-control inline-bottom ${error.from ? 'is-invalid-value' :'' }`]"
                                                            @change="clearError('from')"
                                                        />
                                                        <span v-if="error.from" class="text-danger">{{ error.from }}</span>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label">To</label>
                                                        <v-date-picker style="width: 100% !important;"
                                                            v-model:value="updateForm.experience.to"
                                                            type="year"
                                                            format="YYYY"
                                                            valueType="format"
                                                            placeholder="Select To"
                                                            :inputClass="[`form-control inline-bottom ${error.to ? 'is-invalid-value' :'' }`]"
                                                            @change="clearError('to')"
                                                        />
                                                        <span v-if="error.to" class="text-danger">{{ error.to }}</span>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label class="form-label">Company<span class="text-danger"> *</span></label>
                                                        <input type="text" 
                                                            v-model="updateForm.experience.company" 
                                                            placeholder="Enter School Name" 
                                                            class="form-control" 
                                                            :class="{'is-invalid-value': error.company, 'inline-bottom': true}" 
                                                            @input="clearError('company')" 
                                                        />
                                                        <span v-if="error.company" class="text-danger">{{ error.company }}</span>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label class="form-label">Address<span class="text-danger"> *</span></label>
                                                        <input
                                                            type="text" 
                                                            v-model="updateForm.experience.address" 
                                                            placeholder="Enter Address"
                                                            class="form-control" 
                                                            :class="{'is-invalid-value': error.address, 'inline-bottom': true}" 
                                                            @input="clearError('address')" 
                                                        />
                                                        <span v-if="error.address" class="text-danger">{{ error.address }}</span>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label class="form-label">Position<span class="text-danger"> *</span></label>
                                                        <input
                                                            type="text" 
                                                            v-model="updateForm.experience.position"
                                                            placeholder="Enter position"  
                                                            class="form-control" 
                                                            :class="{'is-invalid-value': error.position, 'inline-bottom': true}" 
                                                            @input="clearError('position')" 
                                                        />
                                                        <span v-if="error.position" class="text-danger">{{ error.position }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleUpdateTableRow('experience', updateForm.experience)">
                                                    Update
                                                </button>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            </fieldset>
                        </form>
                        <!-- <form class="form-horizontal" v-else>
                            <fieldset class="fieldset">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5>General Details</h5>                                        
                                        <p class="text-secondary fs-12px">Update your photo & personal details here</p>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-light btn-xs me-1" @click.prevent="isDisabled.personal = true">Cancel</button>
                                        <button type="button" class="btn btn-primary btn-xs">Update</button>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group">
                                    <div class="row gx-5">
                                    </div>
                                </div>
                            </fieldset>
                        </form> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed, watch, reactive, createApp } from 'vue';
import { useRoute, useRouter } from "vue-router";
import VDatePicker from 'vue-datepicker-next';
import { format } from 'date-fns';
import { useToast } from "primevue/usetoast";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const toast = useToast();
const route = useRoute();
const router = useRouter();
const currentTab = ref('general');
const isDisabled = ref({
    'general': true,
    'remuneration': true,
    'documents': true,
})

const isSpinner = ref(true);
const isLoading = ref({
    'allowance': false,
    'leave': false,
    'attachment': false,
    'education': false,
    'experience': false,
});
const isLoadingFormSetup = ref(null);
const addrFlag = ref(false);
const filter = ref({
    search: '',
});

const display = ref({});
const prev = ref({
    gross: 0.00,
    taxable: 0.00,
    nontax: 0.00,
    additional: 0.00,
    month13th: 0.00,
    deminimis: 0.00,
    taxwithheld: 0.00,
});
const edit = ref({
    salary: 0.00,
});
const background = ref({});
const allowances = ref([]);
const leaves = ref([]);
const error = ref({});
const options = ref([]);
const fileInput = ref(null);
const isEditingProfile = ref(false);
const selectedFile = ref(null);
const uploadattachments = ref({});
const attachments = ref({});

const current_address = [
    { class: 'col-md-6', name: 'Street', model: 'addr_street', label: 'Street', placeholder: 'Enter Street', requiredMessage: 'Street is required' },
    { class: 'col-md-6', name: 'Area', model: 'addr_area', label: 'Area', placeholder: 'Enter Area', requiredMessage: 'Area is required' },
    { class: 'col-md-4', name: 'City', model: 'addr_city', label: 'City', placeholder: 'Enter City', requiredMessage: 'City is required' },
    { class: 'col-md-4', name: 'Province', model: 'addr_prov', label: 'Province', placeholder: 'Enter Province', requiredMessage: 'Province is required' },
    { class: 'col-md-4', name: 'Postal Code', model: 'addr_code', label: 'Postal Code', placeholder: 'Enter Postal Code', requiredMessage: 'Postal Code is required' },
];

const permanent_address = [
    { class: 'col-md-6', name: 'Street', model: 'per_street', label: 'Street', placeholder: 'Enter Street', requiredMessage: 'Street is required' },
    { class: 'col-md-6', name: 'Area', model: 'per_area', label: 'Area', placeholder: 'Enter Area', requiredMessage: 'Area is required' },
    { class: 'col-md-4', name: 'City', model: 'per_city', label: 'City', placeholder: 'Enter City', requiredMessage: 'City is required' },
    { class: 'col-md-4', name: 'Province', model: 'per_prov', label: 'Province', placeholder: 'Enter Province', requiredMessage: 'Province is required' },
    { class: 'col-md-4', name: 'Postal Code', model: 'per_code', label: 'Postal Code', placeholder: 'Enter Postal Code', requiredMessage: 'Postal Code is required' },
];

const form_details = ref([]);
async function fetchEmployeeDetails(pages = {}){
    if(route.query.empid == 'softdev'){
        router.push({ name: 'hr_employees' });
    }

    const params = {
        empid: route.query.empid,
        pages,
    }; 

    await axios.get("api/hr/getEmployeeDetails", { params }).then((res) => {
        addrFlag.value = res.data.employee.addr_flag === 1 ? true : false;
        edit.value = res.data.employee;
        edit.value.salary = res.data.employee.salary.replace(/./g, '•');
        background.value = res.data.background;
        allowances.value = res.data.allowances;
        leaves.value = res.data.leaves;
        attachments.value = res.data.attachments;
        checkPrevEmployer.value = res.data.employee.prev_employer === 1 ? true : false;

        display.value = {
            'empid': res.data.employee.empid,
            'fname': res.data.employee.fname,
            'lname': res.data.employee.lname,
            'mname': res.data.employee.mname,
            'position': res.data.employee.position,
            'address': res.data.employee.address,
            'email': res.data.employee.email,
            'contact_number': res.data.employee.contact_number,
            'gender': res.data.employee.gender,
            'unit': res.data.employee.unit,
            'status_str': res.data.employee.status_str,
            'education': JSON.parse(JSON.stringify(res.data.background.education)),
            'experience': JSON.parse(JSON.stringify(res.data.background.experience)),
        };
        options.value = res.data.options;
        isSpinner.value = false;

        const name = res.data.employee.fname+' '+(res.data.employee.mname ? res.data.employee.mname.charAt(0)+'.' : '')+' '+res.data.employee.lname;
        const gender = res.data.employee.gender === 'Male' ? 'bx bx-male-sign' : res.data.employee.gender === 'Female' ? 'bx bx-female-sign' : 'bx bx-help-circle';

        form_details.value.personal = [
            {
                header: 'Employment Type',
                type: [
                    { 'label': 'Employee Status', 'col': 'col-md-3', 'value': res.data.employee.status_str, 'icon': 'bx bx-user', 'spanClass': 'text-secondary text-capitalize' }, 
                    { 'label': 'Account Type', 'col': 'col-md-3', 'value': res.data.employee.access_type, 'icon': 'bx bx-user', 'spanClass': 'text-secondary' }, 
                    { 'label': 'Account Restriction', 'col': 'col-md-3', 'value': 'Yes', 'icon': 'bx bx-user', 'spanClass': 'text-secondary' }, 
                    { 'label': 'Data Privacy Concent', 'col': 'col-md-3', 'value': 'Yes', 'icon': 'bx bx-user', 'spanClass': 'text-secondary'}
                ],
            },
            {
                header: 'Personal Details',
                type: [
                    {'label': 'Empid', 'col': 'col-md-3', 'value': res.data.employee.empid, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Name', 'col': 'col-md-3', 'value': name, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Salutation', 'col': 'col-md-3', 'value': res.data.employee.salutation, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Nickname', 'col': 'col-md-3', 'value': res.data.employee.nickname, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Gender', 'col': 'col-md-3', 'value': res.data.employee.gender, 'icon': gender, 'spanClass': 'text-secondary'},
                    {'label': 'Birth Place', 'col': 'col-md-3', 'value': res.data.employee.birth_place, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Birthday', 'col': 'col-md-3', 'value': res.data.employee.bdate, 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                    {'label': 'Age', 'col': 'col-md-3', 'value': computedAge.value, 'icon': 'bx bx-user-plus', 'spanClass': 'text-secondary'},
                    {'label': 'Civil Status', 'col': 'col-md-3', 'value': res.data.employee.civil_status, 'icon': 'bx bx-unite', 'spanClass': 'text-secondary'},
                    {'label': 'Dependents', 'col': 'col-md-3', 'value': res.data.employee.dependents, 'icon': 'bx bx-group', 'spanClass': 'text-secondary'},
                    {'label': 'Spouse', 'col': 'col-md-3', 'value': res.data.employee.spouse, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Nationality', 'col': 'col-md-3', 'value': res.data.employee.nationality_name, 'icon': 'bx bx-flag', 'spanClass': 'text-secondary'},
                    {'label': 'Religion', 'col': 'col-md-3', 'value': res.data.employee.religion, 'icon': 'bx bx-group', 'spanClass': 'text-secondary'},
                    {'label': 'Blood Type', 'col': 'col-md-3', 'value': res.data.employee.bloodtype, 'icon': 'bx bx-plus-medical', 'spanClass': 'text-secondary'},
                    {'label': 'Height', 'col': 'col-md-3', 'value': res.data.employee.height, 'icon': 'bx bx-move-vertical', 'spanClass': 'text-secondary'},
                    {'label': 'Weight', 'col': 'col-md-3', 'value': res.data.employee.weight, 'icon': 'mdi mdi-weight', 'spanClass': 'text-secondary'},
                ],
            },
            {
                header: 'Contact Information',
                type: [
                    {'label': 'Current Address', 'col': 'col-md-12', 'value': res.data.employee.address, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Email', 'col': 'col-md-6', 'value': res.data.employee.email, 'icon': 'bx bx-envelope', 'spanClass': 'text-secondary'},
                    {'label': 'Contact #', 'col': 'col-md-6', 'value': res.data.employee.contact_number, 'icon': 'bx bx-phone', 'spanClass': 'text-secondary'},
                    {'label': 'Contact Person', 'col': 'col-md-6', 'value': res.data.employee.emergency_name, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Emergency Contact #', 'col': 'col-md-6', 'value': res.data.employee.emergency_number, 'icon': 'bx bx-phone', 'spanClass': 'text-secondary'},
                ],
            },
        ];

        form_details.value.assignment = [
            {
                header: 'Job Information',
                type: [
                    {'label': 'Classification', 'col': 'col-md-3', 'value': res.data.employee.unit, 'icon': 'bx bx-building', 'spanClass': 'text-secondary'},
                    {'label': 'Position', 'col': 'col-md-3', 'value': res.data.employee.position, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Head', 'col': 'col-md-3', 'value': res.data.employee.head, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Employment Type', 'col': 'col-md-3', 'value': res.data.employee.emptype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Job Level', 'col': 'col-md-3', 'value': res.data.employee.joblvltype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Work Shift', 'col': 'col-md-3', 'value': res.data.employee.wshift, 'icon': 'mdi mdi-sync', 'spanClass': 'text-secondary'},
                    {'label': 'Labor Type', 'col': 'col-md-3', 'value': res.data.employee.labortype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Shift Type', 'col': 'col-md-3', 'value': res.data.employee.wshifttype, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Hire Date', 'col': 'col-md-3', 'value': res.data.employee.hire_date, 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                    {'label': 'Regularization Date', 'col': 'col-md-3', 'value': res.data.employee.regular_date, 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                ],
            },
            {
                header: 'Company Location',
                type: [
                    {'label': 'Company', 'col': 'col-md-6', 'value': res.data.employee.site_info?.name, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Region', 'col': 'col-md-6', 'value': res.data.employee.site_info?.regDesc, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'Province', 'col': 'col-md-6', 'value': res.data.employee.site_info?.provDesc, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                    {'label': 'City/Municipality', 'col': 'col-md-6', 'value': res.data.employee.site_info?.citymunDesc, 'icon': 'mdi mdi-map-marker-outline', 'spanClass': 'text-secondary'},
                ],
            },
        ];

        form_details.value.compesation = [
            {
                header: 'Compensation',
                type: [
                    {'label': 'Salary', 'col': 'col-md-3', 'value': res.data.employee.salary, 'icon': 'bx bx-dollar', 'spanClass': 'text-secondary'},
                    {'label': 'Effective Date', 'col': 'col-md-3', 'value': (format(new Date(res.data.employee.salary_effective_date), 'MMMM d, yyyy')), 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                    {'label': 'Paygroup', 'col': 'col-md-3', 'value': res.data.employee.paygrp, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Remaining Period', 'col': 'col-md-3', 'value': res.data.employee.remaining_period, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Service Charge', 'col': 'col-md-3', 'value': res.data.employee.sc_stat, 'icon': 'bx bx-dollar-circle', 'spanClass': 'text-secondary'},
                    {'label': 'CBA', 'col': 'col-md-3', 'value': res.data.employee.cba, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Days in a Month', 'col': 'col-md-3', 'value': res.data.employee.daysmonth, 'icon': 'bx bx-moon', 'spanClass': 'text-secondary'},
                    {'label': 'Release Through', 'col': 'col-md-3', 'value': res.data.employee.payrelease, 'icon': 'bx bx-dollar-circle', 'spanClass': 'text-secondary'},
                    {'label': 'Basic Pay', 'col': 'col-md-3', 'value': res.data.employee.basicpay, 'icon': 'bx bx-dollar-circle', 'spanClass': 'text-secondary'},
                    {'label': 'Absences', 'col': 'col-md-3', 'value': res.data.employee.absences, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Lates', 'col': 'col-md-3', 'value': res.data.employee.lates, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Undertime', 'col': 'col-md-3', 'value': res.data.employee.undertime, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                ],
            },
        ]

    }, function(error){
        if(error.status === 404){
            router.push({ name: 'hr_employees' });
            toast.add({ 
                severity: 'warn', 
                summary: 'Warning', 
                detail: error.original.response.data.error, 
                life: 3000 });
        }
    });
}

const profileImage = computed(() => 
  selectedFile.value 
    ? URL.createObjectURL(selectedFile.value)
    : edit.value.profile 
      ? `/assets/images/profile/${edit.value.profile}`
      : '/assets/images/profile/default.webp'
);

const triggerUpload = () => {
  fileInput.value.click();
};

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    selectedFile.value = file;
    isEditingProfile.value = true;
  }
};

const changeProfile = async () => {
  if (!selectedFile.value) return;
  const formData = new FormData();
  
  formData.append('empid', edit.value.empid);
  formData.append('profile_image', selectedFile.value);

  await axios.post("api/hr/employeeDetails/updateProfile", formData).then((res) => {
    Swal.fire({
        icon: 'success',
        title: 'Update Profile Successful',
        text: 'Employee details have been updated!',
        confirmButtonText: 'OK',
    }).then(() => {
        isSpinner.value = true;
        fetchEmployeeDetails();
        isEditingProfile.value = false;
        selectedFile.value = null;
    });
  })
};

watch(addrFlag, (newValue) => {
  edit.value.addr_flag = newValue == true ? 1 : 0;
  if (!newValue) {
    edit.value.per_street = '';
    edit.value.per_area = '';
    edit.value.per_city = '';
    edit.value.per_code = '';
    edit.value.per_prov = '';
  }
});

const changeTab = (tab) => {
    currentTab.value = tab;
    isDisabled.value[tab] = true;
    error.value = {};
}

const toggleEdit = (tab) => {
    isDisabled.value[tab] = false;
}

const cancelEdit = (tab) => {
    isDisabled.value[tab] = true;
    error.value = [];
    showSalary.value = false;
    fetchEmployeeDetails();
}

const computedAge = computed(() => {
  if (!edit.value.bdate) return 'N/A';

  const today = new Date();
  const birthDate = new Date(edit.value.bdate);
  let age = today.getFullYear() - birthDate.getFullYear();
  const monthDifference = today.getMonth() - birthDate.getMonth();

  // Adjust age if the birthday hasn't happened yet this year
  if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {
    age--;
  }

  return age;
});

function formatAmount(amount) {
  return new Intl.NumberFormat('en-US', {
    style: 'decimal',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(Number(amount));
}

const showSalary = ref(false);
const togglePasswordVisibility = async (type) => {
    
    if(showSalary.value){
        fetchEmployeeDetails().then(() => {
            showSalary.value = false;
        });
        return;
    }
    
    await Swal.fire({
        title: "Enter password to Access Salary",
        input: "password",
        inputLabel: "Password",
        inputPlaceholder: "Enter password",
        inputAttributes: {
            maxlength: "10",
            autocapitalize: "off",
            autocorrect: "off"
        },
        showCancelButton: true,
        confirmButtonText: "Submit",
        showLoaderOnConfirm: true,
        preConfirm: async (password) => {
            if (!password) {
                Swal.showValidationMessage('Please enter a password');
                return false;
            }

            const data = {
                password: password,
                idacct: edit.value.id,
            }

            await axios.post("api/hr/employeeDetails/showSalary", data).then((res) => {
                if(type == 'salaryhistory'){
                    $('#salaryHistoryModal').modal('show');
                    salhis.value = res.data.salary_history;
                    edit.value.salary = res.data.salary;
                }
                
                edit.value.salary = Number(res.data.salary).toFixed(2);
                showSalary.value = true;
            }).catch((e) => {
                Swal.showValidationMessage(e.original.response.data.message);
            });
        }
    });
}

function clearError(field) {
    if(error.value[field]){
        delete error.value[field]
    }
}

const resetError = (field) => {
    if(!field){
        error.value['per_street'] = false;
        error.value['per_area'] = false;
        error.value['per_city'] = false;
        error.value['per_prov'] = false;
        error.value['per_code'] = false;
    }
}

const validateForm = (type, formData) => {

    const newErrors = {};

    if(currentTab.value == 'personal'){

        if (!formData.value.empid) newErrors.empid = true;
        if (!formData.value.fname) newErrors.fname = true;
        if (!formData.value.lname) newErrors.lname = true;
        if (!formData.value.bdate) newErrors.bdate = true;
        if (!formData.value.addr_street) newErrors.addr_street = true;
        if (!formData.value.addr_area) newErrors.addr_area = true;
        if (!formData.value.addr_city) newErrors.addr_city = true;
        if (!formData.value.addr_prov) newErrors.addr_prov = true;
        if (!formData.value.addr_code) newErrors.addr_code = true;
        if (!formData.value.contact_number) newErrors.contact_number = true;
        if (!addrFlag.value){
            if (!formData.value.per_street) newErrors.per_street = true;
            if (!formData.value.per_area) newErrors.per_area = true;
            if (!formData.value.per_city) newErrors.per_city = true;
            if (!formData.value.per_prov) newErrors.per_prov = true;
            if (!formData.value.per_code) newErrors.per_code = true;
        }

        if (!formData.value.email) newErrors.email = 'Email is required';
        else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(formData.value.email)) newErrors.email = 'Email is invalid';
        
        if (!formData.value.status) newErrors.status = 'Employee Status is required';
        if (!formData.value.salutation) newErrors.salutation = 'Salutation is required';
        if (!formData.value.access_type_id) newErrors.access_type_id = 'Account Type is required';
        if (!formData.value.gender) newErrors.gender = 'Gender is required';
        if (!formData.value.civil_status) newErrors.civil_status = 'Civil Status is required';
        if (!formData.value.nationality) newErrors.nationality = 'Nationality is required';
        if (!formData.value.religion) newErrors.religion = 'Religion is required';
    }

    if(currentTab.value == 'id_numbers'){
        if (!formData.value.tin_no) newErrors.tin_no = true;
        if (!formData.value.sss_no) newErrors.sss_no = true;
        if (!formData.value.hdmf_no) newErrors.hdmf_no = true;
        if (!formData.value.philhealth_no) newErrors.philhealth_no = true;
        if (!formData.value.bankid) newErrors.bankid = 'Bank Name is required';
        if (!formData.value.bank_acc_no) newErrors.bank_acc_no = true;
    }

    if(currentTab.value == 'assignment'){
        if (!formData.value.unit_id) newErrors.unit_id = 'Classification is required';
        if (!formData.value.pos_id) newErrors.pos_id = 'Position is required';
        if (!formData.value.emptype_id) newErrors.emptype_id = 'Employment Type is required';
        if (!formData.value.idlvl) newErrors.idlvl = 'Job Level is required';
        if (!formData.value.wshift_id) newErrors.wshift_id = 'Work Shift is required';
        if (!formData.value.laborid) newErrors.laborid = 'Labor Type is required';
        if (!formData.value.hire_date) newErrors.hire_date = 'Hire Date is Required';
        if (!formData.value.regular_date) newErrors.regular_date = 'Regularization Date is required';
        if (!formData.value.wshifttype_id) newErrors.wshifttype_id = 'Shift Type is required';
        if (!formData.value.site) newErrors.site = 'Company is required';
    }
    
    if(currentTab.value == 'compensation'){
        if (!formData.value.idpaygrp) newErrors.idpaygrp = 'Paygroup is required';
        if (!formData.value.payrelease) newErrors.payrelease = 'Release Through is required';
    }

    if(currentTab.value == 'remuneration'){        
        if(type == 'allowance'){
            if (!formData.idtype) newErrors.idtype = 'Non-Taxable is required';
            if (!formData.idmethod) newErrors.idmethod = 'Method is required';
            if (!formData.amount) newErrors.amount = 'Amount is required';
            if (formData.period_arr.length == 0) newErrors.period_arr = 'Period is required';   
        }
        if(type == 'leave'){
            if (!formData.idleave) newErrors.idleave = 'Leave type is required';
            if (!formData.entitle) newErrors.entitle = 'Entitlement is required';   
        }
    }

    if(currentTab.value == 'documents'){
        if(type == 'education'){
            if (!formData.from) newErrors.from = 'From is required';
            if (!formData.to) newErrors.to = 'To is required';
            if (!formData.lvl) newErrors.lvl = 'School Level is required';
            if (!formData.school) newErrors.school = 'School is required';
        }
        if(type == 'experience'){
            if (!formData.from) newErrors.from = "From is required";
            if (!formData.to) newErrors.to = "To is required";
            if (!formData.company) newErrors.company = "Company is required";
            if (!formData.address) newErrors.address = "Address is required";
            if (!formData.position) newErrors.position = "Position is required";
        }
    }

    return newErrors;
}

const onSubmit = async () => {

    const validationErrors = validateForm(edit);
    
    if (Object.keys(validationErrors).length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before updating.', 
            life: 3000 
        });
        error.value = validationErrors;
    } else {
        Swal.fire({
            title: 'Are you sure?',
            text: "You really want to update the employee details?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {

                edit.value.currentTab = currentTab.value;
                isLoadingFormSetup.value = 'info';

                const params = {
                    data : edit.value,
                    prev : prev.value
                }

                axios.post("api/hr/employeeDetails/updateEmployeesDetails", params).then((res) => {

                    if(res.data.attachment_flag === 0){
                        fetchEmployeeDetails().then(() => {
                            toast.add({ 
                                severity: 'warn', 
                                summary: 'Warning', 
                                detail: 'Upload attachment first to submit Previous Employer Information', 
                                life: 3000 
                            });
                            currentTab.value = res.data.tab;
                            showSalary.value = false;
                            isDisabled.value[res.data.tab] = true;
                        })

                        return;
                    }

                    fetchEmployeeDetails().then(() => {
                        toast.add({ 
                            severity: 'success', 
                            summary: 'Success', 
                            detail: 'Employee details have been updated!', 
                            life: 3000 
                        });
                        currentTab.value = res.data.tab;
                        showSalary.value = false;
                        isDisabled.value[res.data.tab] = true;
                    })
                }).catch((e) => {

                    error.value.email = e.validation.email;
                    error.value.empid = e.validation.empid;

                    const obj = Object.keys(e.validation);
                    if (obj.length > 1) {
                        toast.add({ 
                            severity: 'warn', 
                            summary: 'Field Already Taken', 
                            detail: 'The specified field has already been taken. Please choose a different value.', 
                            life: 3000 
                        });
                    } else {
                        toast.add({ 
                            severity: 'warn', 
                            summary: 'Field Already Taken', 
                            detail: e.validation[obj[0]], 
                            life: 3000 
                        });
                    }
                });
            }
        });
    }
};

const updateStatus = async () => {
    if (edit.value.status === 3) {
        let selectedDate = null;

        const { value: confirmed } = await Swal.fire({
            title: "Select Separation Date",
            html: '<div id="datepicker-container"></div>',
            confirmButtonText: "Update Status",
            didOpen: () => {
                const app = createApp({
                    components: { VDatePicker },
                    setup() {
                        const sdate = ref(null);
                        const updateDate = (date) => {
                            selectedDate = date
                        };
                        return {
                            sdate,
                            updateDate,
                        };
                    },
                    template: `
                        <VDatePicker 
                            v-model:value="sdate" 
                            valueType="format"
                            format="YYYY-MM-DD"
                            inputClass="inline-bottom"
                            placeholder="YYYY-MM-DD"
                            @change="updateDate"
                        />
                    `,
                });
                app.mount('#datepicker-container');
            },
            preConfirm: () => {
                if (!selectedDate) {
                    Swal.showValidationMessage("Please select a separation date");
                }
                return selectedDate;
            },
        });

        if (confirmed) {
            edit.value.currentTab = currentTab.value;
            const params = {
                id: edit.value.id,
                status: edit.value.status,
                sdate: confirmed,
            };
            isLoadingFormSetup.value = 'info';
            axios.post("api/hr/employeeDetails/updateEmployeesDetails", params).then(() => {
                fetchEmployeeDetails().then(() => {
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success', 
                        detail: `Update Successful Separation Date is ${confirmed}`, 
                        life: 3000 
                    });
                });
            });
        }
    }
};

const changeUnit = (id) => {
    const params = {
        id: id,
    }
    axios.post("api/hr/employeeDetails/getHead", params).then((res) => {
        edit.value.head = res.data.head;
    });
};

const changeSite = (id) => {
    const params = {
        id: id,
    }
    axios.post("api/hr/employeeDetails/site", params).then((res) => {
        edit.value.site_info = res.data;
    });
};

const checkPrevEmployer = ref(false);
const salhis = ref([]);
const addForm = ref({
    allowance: { amount: 0.00, period_arr: [] },
    leave: { entitle: 0 },
    attachment: {},
    education: {},
    experience: {},
});

const updateForm = ref({
    allowance: {},
    leave: {},
    education: {},
    experience: {},
});
const showModal = (type, field = {}) => {
    
    const response = {};
    Object.entries(field).forEach(([key, value]) => {
        response[key] = value;
    });
    
    if (type == 'education') $('#educationalModal').modal('show');
    if (type == 'updateEducational') {        
        updateForm.value.education = response;
        $('#updateEducationalModal').modal('show');
    };

    if (type == 'experience') $('#experienceModal').modal('show');
    if (type == 'updateEmpHistory') {
        updateForm.value.experience = response;
        $('#updateExperienceModal').modal('show');
    }

    if (type == 'allowances') $('#allowancesModal').modal('show');
    if (type == 'updateallowance') {
        updateForm.value.allowance = response;
        $('#updateallowanceModal').modal('show');
    }
    
    if (type == 'leave') $('#leavesModal').modal('show');
    if (type == 'updateleaves') {
        $('#updateleavesModal').modal('show');
        updateForm.value.leave = response;
    } 
    
    if (type == 'prevEmployer') {
        if(checkPrevEmployer.value) {
            prev.value = {
                gross: 0.00,
                taxable: 0.00,
                nontax: 0.00,
                additional: 0.00,
                month13th: 0.00,
                deminimis: 0.00,
                taxwithheld: 0.00,
            };
            $('#prevEmployerModal').modal('show');
        }else{
            edit.value.prev_employer = 0;
        }
    }
    if (type == 'updatePrevEmployer') {
        $('#prevEmployerModal').modal('show');
        let params = {
            idacct : edit.value.id,
        }
        axios.post("api/hr/employeeDetails/showprevEmployer", params).then((res) => {
            prev.value = {
                employer: res.data.prev_employername,
                tin: res.data.prev_tin,
                registered_address: res.data.prev_regaddr,
                zip_code: res.data.prev_code,
                gross: res.data.prev_gross_amount,
                taxable: res.data.prev_taxincome,
                nontax: res.data.prev_nontaxincome,
                additional: res.data.prev_additional_exclusion,
                month13th: res.data.prev_13th_month_pay,
                deminimis: res.data.prev_deminimis,
                taxwithheld: res.data.prev_wtax,
            };

            console.log(res);
        }).catch((e) => {
            console.log(e);
        });
    }
    
    if (type == 'salary') {
        showSalaryVisibility();
        
    }
}

const showSalaryVisibility = async () => {
    await Swal.fire({
        title: "Enter password to Access Salary",
        input: "password",
        inputLabel: "Password",
        inputPlaceholder: "Enter password",
        inputAttributes: {
            maxlength: "10",
            autocapitalize: "off",
            autocorrect: "off"
        },
        showCancelButton: true,
        confirmButtonText: "Submit",
        showLoaderOnConfirm: true,
        preConfirm: async (password) => {
            if (!password) {
                Swal.showValidationMessage('Please enter a password');
                return false;
            }

            const data = {
                password: password,
                idacct: edit.value.id,
            }

            await axios.post("api/hr/employeeDetails/showSalary", data).then((res) => {
                $('#salaryModal').modal('show');
                salhis.value = res.data.salary_history;
                salhis.value.salary = res.data.salary;
                salhis.value.effective_date = res.data.effective_date;
            }).catch((e) => {
                Swal.showValidationMessage(e.original.response.data.message);
            });
        }
    });
}

const confirmPrevEmployer = () => {
    edit.value.prev_employer = 1;
    $('#prevEmployerModal').modal('hide');
}

const handleSubmitTableRow = async (type, field) => {
        
    let upperCase;
    if (type == 'education') {
        upperCase = 'Educational Background';
    } else if (type == 'experience') {
        upperCase = 'Employment History';
    } else {
        upperCase = type.charAt(0).toUpperCase() + type.slice(1);
    }

    const validationErrors = validateForm(type, field);
    
    if (Object.keys(validationErrors).length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before updating.', 
            life: 3000 
        });
        error.value = validationErrors;
    } else {
        Swal.fire({
            title: 'Are you sure',
            text: 'You want to save this '+upperCase+'?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, save it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {

                $('#allowancesModal').modal('hide');
                $('#leavesModal').modal('hide');
                $('#educationalModal').modal('hide');
                $('#experienceModal').modal('hide');
                
                isLoading.value[type] = true;

                let params = {};
                if(type == 'attachment'){                    
                    params  = new FormData();
                    params.append('type', type);
                    params.append('id', edit.value.id);
                    params.append('empid', edit.value.empid);
                    params.append('doctype', field.doctype);
                    params.append('file', field.file);
                }else{
                    params = {
                        'type' : type,
                        'data' : field,
                        'idacct' : edit.value.id
                    }
                }

                axios.post("api/hr/employeeDetails/addTableRow", params).then((res) => {
                    fetchEmployeeDetails().then(() => {                        
                        addForm.value = {
                            allowance: { amount: 0.00, period_arr: [] },
                            leave: { entitle: 0 },
                            attachment: {},
                            education: {},
                            experience: {},
                        };
                        if (fileInput.value) fileInput.value.value = '';
                        isLoading.value[type] = false;
                        toast.add({ 
                            severity: 'success', 
                            summary: 'Success', 
                            detail: res.data.message, 
                            life: 3000 
                        });
                    })
                }).catch((e) => {
                    isLoading.value[type] = false;
                    toast.add({ 
                        severity: 'warn', 
                        summary: 'Warning', 
                        detail: e.original.response.data.message, 
                        life: 3000 
                    });
                });
            }
        });
    }
}

const handleUpdateTableRow = async (type, field) => {

    let upperCase;
    if (type == 'education') {
        upperCase = 'Educational Background';
    } else if (type == 'experience') {
        upperCase = 'Employment History';
    } else {
        upperCase = type.charAt(0).toUpperCase() + type.slice(1);
    }

    const validationErrors = validateForm(type, field);
    
    if (Object.keys(validationErrors).length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before updating.', 
            life: 3000 
        });
        error.value = validationErrors;
    } else {
        Swal.fire({
            title: 'Are you sure',
            text: 'You want to update this '+upperCase+'?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {

                $('#updateallowanceModal').modal('hide');
                $('#updateleavesModal').modal('hide');
                $('#updateEducationalModal').modal('hide');
                $('#updateExperienceModal').modal('hide');

                isLoading.value[type] = true;

                let params = {
                    'type' : type,
                    'data' : field
                }

                axios.post("api/hr/employeeDetails/updateTableRowData", params).then((res) => {
                    fetchEmployeeDetails().then(() => {

                        isLoading.value[type] = false;
                        
                        toast.add({ 
                            severity: 'success', 
                            summary: 'Success', 
                            detail: res.data.message, 
                            life: 3000 
                        });
                    })
                });
            }
        });
    }
}

const deleteRowType = (type, id) => {

    let upperCase;
    if (type == 'education') {
        upperCase = 'Educational Background';
    } else if (type == 'experience') {
        upperCase = 'Employment History';
    } else {
        upperCase = type.charAt(0).toUpperCase() + type.slice(1);
    }
        
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this '+upperCase+'?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {

            isLoading.value[type] = true;

            let params = {
                'type' : type,
                'id' : id
            }

            $('#allowancesModal').modal('hide');
            axios.post("api/hr/employeeDetails/deleteRow", params).then((res) => {
                fetchEmployeeDetails().then(() => {
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success', 
                        detail: res.data.message, 
                        life: 3000 
                    });

                    isLoading.value[type] = false;
                })
            });
        }
    });
}

const handleFileUpload = (event) => {
  const file = event.target.files[0];
  addForm.value.attachment.file = file;
};

const uploadDocument = async () => {
  if (!uploadattachments.value.doctype || !uploadattachments.value.file) {
    toast.add({ 
        severity: 'warn', 
        summary: 'Warning', 
        detail: 'Please select a document type and upload a file.', 
        life: 3000 });
    return;
  }

  const formData = new FormData();
  formData.append('id', edit.value.id);
  formData.append('empid', edit.value.empid);
  formData.append('doctype', uploadattachments.value.doctype);
  formData.append('file', uploadattachments.value.file);

  isLoading.value.attachment = true;
  axios.post("api/hr/employeeDetails/uploadAttachment", formData).then((res) => {
    fetchEmployeeDetails().then(() => {
        uploadattachments.value = { doctype: null, file: null };
        if (fileInput.value) fileInput.value.value = '';
        isLoading.value.attachment = false;
        toast.add({ 
            severity: 'success', 
            summary: 'Success', 
            detail: res.data.message, 
            life: 3000 
        });
    })
  });
};

async function changePage(page, type) {
    const idacct = edit.value.id;
    await fetchTableData({ page, idacct, type });
}

async function filterDataTable(filter, filterType, type) {
    const idacct = edit.value.id;
    const params = { idacct };
    params[filterType] = filter;
    params['type'] = type;
        
    await fetchTableData(params);
}

const fetchTableData = async (params = {}) => {
    await axios.post("api/hr/employeeDetails/fetchTableData", params).then((res) => {
        if(params.type === 'allowances'){
            allowances.value = res.data.dataTable;
        }
        
        if(params.type === 'leaves_entitlement'){
            leaves.value = res.data.dataTable;
        }

        if(params.type === 'attachments'){
            attachments.value = res.data.dataTable;
        }
        
        if(params.type === 'educational_background'){            
            background.value.education = res.data.dataTable;
        }
        
        if(params.type === 'employment_history'){            
            background.value.experience = res.data.dataTable;
        }

        if(params.type === 'salhis'){            
            salhis.value = res.data.dataTable.salary_history;
            salhis.value.salary = res.data.dataTable.salary;
            salhis.value.effective_date = res.data.dataTable.effective_date;
        }
    })
}

onMounted(async () => {
    await fetchEmployeeDetails();
});

</script>