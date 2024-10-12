<style scoped>
    .card {
        margin-bottom: 20px;
    }

    .pb-0 {
        padding-bottom: 0!important;
    }

    .font-size-16 {
        font-size: 16px!important;
    }
    .avatar-title {
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        background-color: #038edc;
        color: #fff;
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        font-weight: 500;
        height: 100%;
        -webkit-box-pack: center;
        -ms-flex-pack: center;
        justify-content: center;
        width: 100%;
    }

    .bg-soft-primary {
        background-color: rgba(3,142,220,.15)!important;
    }
    
    .rounded-circle {
        border-radius: 50%!important;
    }

    .avatar-group {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        padding-left: 12px;
    }

    .d-inline-block {
        display: inline-block!important;
    }

    .badge-soft-danger {
        color: #f34e4e;
        background-color: rgba(243,78,78,.1);
    }

    .badge-soft-warning {
        color: #f7cc53;
        background-color: rgba(247,204,83,.1);
    }

    .badge-soft-success {
        color: #51d28c;
        background-color: rgba(81,210,140,.1);
    }

    .avatar-group .avatar-group-item {
        margin-left: -14px;
        border: 2px solid #fff;
        border-radius: 50%;
        -webkit-transition: all .2s;
        transition: all .2s;
    }

    .avatar-sm {
        height: 2rem;
        width: 2rem;
    }

    .work-activity {
        position: relative;
        color: #74788d;
        padding-left: 5.5rem
    }

    .work-activity::before {
        content: "";
        position: absolute;
        height: 100%;
        top: 0;
        left: 66px;
        border-left: 1px solid rgba(3,142,220,.25)
    }

    .work-activity .work-item {
        position: relative;
        margin-bottom: 14px
    }

    .work-activity .work-item:last-of-type {
        padding-bottom: 0;
        margin-bottom: 0;
        border: none
    }

    .work-activity .work-item::after,.work-activity .work-item::before {
        position: absolute;
        display: block
    }

    .work-activity .work-item::before {
        content: attr(data-date);
        left: -157px;
        top: -3px;
        text-align: right;
        font-weight: 500;
        color: #74788d;
        font-size: 12px;
        min-width: 120px
    }

    .work-activity .work-item::after {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        left: -26px;
        top: 3px;
        background-color: #fff;
        border: 2px solid #038edc
    }

    .border-custom {
        border-right: var(--bs-border-width) var(--bs-border-style) var(--bs-border-color);
    }

    .bottom-border {
        border-bottom: 1px solid #ccc;
    }
    
    .inline-bottom {
        border-top: none !important;
        border-right: none !important;
        border-left: none !important;
        border-bottom: 1px solid #ccc !important;
        background-color: transparent !important;
        border-radius: 0 !important;
        outline: none !important;
        transition: border-color 0.3s ease;
    }

    .active-dot {
        color: green;
    }

    .inactive-dot {
        color: grey;
    }

    .resign-dot {
        color: red;
    }

    @media (max-width: 768px) {
        .border-custom {
            border-right: none;
        }
        .text-custom {
            margin-top: 1.5rem;
        }
    }
    
</style>

<template>
    <div class="page-content">
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item">Employees</li>
                <li class="breadcrumb-item active" aria-current="page">201 Record</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center border-custom">
                                <img src="https://bootdey.com/img/Content/avatar/avatar1.png" alt="Admin" class="rounded-circle" width="100">
                                <div class="mt-3">
                                    <h5 class="text-primary">{{ edit.empid }}</h5>
                                    <h5 class="text-primary">{{ edit.fname }} {{ edit.mname ? `${edit.mname.charAt(0)}.` : '' }} {{ edit.lname }}</h5>
                                    <p class="text-secondary mb-1">{{ edit.position }}</p>
                                </div>
                            </div>
                            <div class="col-md-9 mt-3">
                                <div class="ms-1">
                                    <h4 class="card-title">201 Record</h4>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-google-maps me-2"></i>{{ edit.address || 'N/A'}}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-email-outline me-2"></i>{{ edit.email || 'N/A'}}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-phone-in-talk-outline me-2"></i>{{ edit.contact_number || 'N/A' }}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-briefcase me-2"></i>{{ edit.unit || 'N/A' }}</p>
                                    <p class="text-muted fw-medium" style="text-transform: capitalize;"><i class="me-2" :class="['mdi', 'mdi-circle',edit.status+'-dot']"></i>{{ edit.status }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="d-flex justify-content-center p-3 rounded-bottom">
                        <ul class="d-flex align-items-center m-0 p-0">
                            <li class="d-flex align-items-center" @click="changeTab('personal')">
                                <i class="me-1 icon-md mdi mdi-account-outline"
                                   :class="{ 'text-primary': currentTab === 'personal' }">
                                </i>
                                <a class="pt-1px d-none d-md-block nav-link" 
                                   :class="{ 'text-primary': currentTab === 'personal' }" href="#">Personal Details</a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center"  @click="changeTab('id_numbers')">
                                <i class="me-1 icon-md mdi mdi-badge-account-horizontal"
                                   :class="{ 'text-primary': currentTab === 'id_numbers' }">
                                </i>
                                <a class="pt-1px d-none d-md-block nav-link"
                                   :class="{ 'text-primary': currentTab === 'id_numbers' }" href="#">ID Numbers</a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center" @click="changeTab('assignment')">
                                <i class="me-1 icon-md mdi mdi-account-multiple-outline"
                                   :class="{ 'text-primary': currentTab === 'assignment' }">
                                </i>
                                <a class="pt-1px d-none d-md-block nav-link"
                                   :class="{ 'text-primary': currentTab === 'assignment' }" href="#">Assignment</a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center" @click="changeTab('compensation')">
                                <i class="me-1 icon-md mdi mdi-currency-usd"
                                   :class="{ 'text-primary': currentTab === 'compensation' }">
                                </i>
                                <a class="pt-1px d-none d-md-block nav-link"
                                   :class="{ 'text-primary': currentTab === 'compensation' }" href="#">Compensation</a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center" @click="changeTab('benefits')">
                                <i class="me-1 icon-md mdi mdi-gift"
                                   :class="{ 'text-primary': currentTab === 'benefits' }">
                                </i>
                                <a class="pt-1px d-none d-md-block nav-link"
                                   :class="{ 'text-primary': currentTab === 'benefits' }" href="#">Benefits</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <!-- Personal Details -->
                    <div v-if="currentTab === 'personal'" class="tab-content p-4">
                        <div class="tab-pane active show" id="team-tab" role="tabpanel">
                            <div class="row">
                                <div class="col-md-12">
                                    <form @submit.prevent="onSubmit">
                                        <div class="row">
                                            <div class="d-flex">
                                                <div class="flex-grow-1 align-items-start">
                                                    <h4 class="card-title">Personal Information</h4>
                                                </div>
                                                <div class="dropdown">
                                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEditPersonalInfo">
                                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Firstname</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.fname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.fname" class="form-control mb-2 inline-bottom" v-else placeholder="Firstname">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="lname" class="form-label">Lastname</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.lname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.lname" class="form-control inline-bottom" v-else placeholder="Lastname">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Middlename</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.mname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.mname" class="form-control inline-bottom" v-else placeholder="Middlename">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="Suffix" class="form-label">Suffix</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.suffix || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="
                                                         { 'Jr.' : 'Jr.',
                                                           'Sr.' : 'Sr.',
                                                           'III' : 'III',
                                                           'IV' : 'IV',
                                                           'V' : 'V' 
                                                         }"
                                                        v-model="edit.suffix"
                                                        :placeholder="'Select Suffix'">
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Nickname</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.nickname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.nickname" class="form-control inline-bottom" v-else placeholder="Nickname">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="Gender" class="form-label">Gender</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.gender || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="{ 'Male': 'Male', 'Female': 'Female' }"
                                                        v-model="edit.gender"
                                                        :placeholder="'Select Gender'"
                                                        >
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Birthday</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.bdate || 'N/A' }}</p>
                                                    <flat-pickr type="text" v-model="edit.bdate" class="form-control inline-bottom" v-else />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Age</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ computedAge }}</p>
                                                    <input type="text" class="form-control inline-bottom" :value="computedAge" disabled v-else placeholder="Age">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Birth Place</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo" disabled>Danao City Hospital</p>
                                                    <input type="text" v-model="edit.birth_place" class="form-control inline-bottom" v-else placeholder="Birth Place">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="Civil Status" class="form-label">Civil Status</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.civil_status || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="
                                                        { 'Single' : 'Single',
                                                          'Married' : 'Married',
                                                          'Divorced' : 'Divorced',
                                                          'Separated' : 'Separated',
                                                          'Widowed' : 'Widowed',
                                                          'Annulled' : 'Annulled' }"
                                                        v-model="edit.civil_status"
                                                        :placeholder="'Select Civil Status'"
                                                        >
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Dependents</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.dependents || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.dependents" class="form-control inline-bottom" v-else placeholder="Dependents">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Spouse</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.spouse || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.spouse" class="form-control inline-bottom" v-else placeholder="Spouse">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="Nationality" class="form-label">Nationality</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.nationality_name || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="options.nationality"
                                                        v-model="edit.nationality"
                                                        :placeholder="'Select Nationality'"
                                                        >
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="Religion" class="form-label">Religion</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.religion || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="
                                                         { 'Aglipayan' : 'Aglipayan',
                                                           'Born Again Christian' : 'Born Again Christian',
                                                           'Baptism' : 'Baptism',
                                                           'Roman Catholic' : 'Roman Catholic',
                                                           'Evangelical' : 'Evangelical',
                                                           'Christian' : 'Christian',
                                                           'Iglesia ni Cristo' : 'Iglesia ni Cristo',
                                                           'Islam' : 'Islam',
                                                           'Mormon' : 'Mormon',
                                                           'Protestant' : 'Protestant',
                                                           'Not Applicable' : 'Not Applicable' }"
                                                        v-model="edit.religion"
                                                        :placeholder="'Select Religion'"
                                                        >
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Blood Type</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.bloodtype || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="
                                                            { 'A' : 'A',
                                                              'A+' : 'A+',
                                                              'A-' : 'A-',
                                                              'B' : 'B',
                                                              'B+' : 'B+',
                                                              'B-' : 'B-',
                                                              'AB' : 'AB',
                                                              'AB+' : 'AB+',
                                                              'AB-' : 'AB-',
                                                              'O' : 'O',
                                                              'O+' : 'O+',
                                                              'O-' : 'O-' }"
                                                        v-model="edit.bloodtype"
                                                        :placeholder="'Blood Type'"
                                                        >
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Height</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.height || 'N/A' }}</p>
                                                    <div class="d-flex" v-else>
                                                        <custom-select class="me-2"
                                                            :options="
                                                                  { 1 : '1ft',
                                                                    2 : '2ft',
                                                                    3 : '3ft',
                                                                    4 : '4ft',
                                                                    5 : '5ft',
                                                                    6 : '6ft',
                                                                    7 : '7ft',
                                                                    8 : '8ft',
                                                                    9 : '9ft',
                                                                    10 : '10ft' 
                                                                  }"
                                                             v-model="edit.height_ft"
                                                             :placeholder="'--Ft--'"
                                                            >
                                                        </custom-select>
                                                        <custom-select
                                                            :options="
                                                             { 0 : '0in',
                                                               1 : '1in',
                                                               2 : '2in',
                                                               3 : '3in',
                                                               4 : '4in',
                                                               5 : '5in',
                                                               6 : '6in',
                                                               7 : '7in',
                                                               8 : '8in',
                                                               9 : '9in',
                                                               10 : '10in',
                                                               11 : '11in' }"
                                                             v-model="edit.height_inch"
                                                             :placeholder="'--In--'"
                                                            >
                                                        </custom-select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Weight</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.weight || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.weight" class="form-control inline-bottom" v-else placeholder="Weight">
                                                </div>
                                            </div>
                                            <h4 class="card-title mt-3">Contact Information</h4>
                                            <div class="col-md-12 mb-2" v-if="isDisabledPersonalInfo" disabled>
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Current Address</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.address || 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-2" v-else>
                                                <div class="row">
                                                    <p class="mb-2">Current Address</p>
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-group">
                                                            <label for="Street" class="form-label">Street</label>
                                                            <input type="text" v-model="edit.addr_street" class="form-control inline-bottom" placeholder="Street">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-group">
                                                            <label for="Area" class="form-label">Area</label>
                                                            <input type="text" v-model="edit.addr_area" class="form-control inline-bottom" placeholder="Area">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-group">
                                                            <label for="City" class="form-label">City</label>
                                                            <input type="text" v-model="edit.addr_city" class="form-control inline-bottom" placeholder="City">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-group">
                                                            <label for="Province" class="form-label">Province</label>
                                                            <input type="text" v-model="edit.addr_prov" class="form-control inline-bottom" placeholder="Province">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-group">
                                                            <label for="Postal Code" class="form-label">Postal Code</label>
                                                            <input type="text" v-model="edit.addr_code" class="form-control inline-bottom" placeholder="Postal Code">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="address" v-model="addrFlag"/>
                                                            <label class="form-check-label" for="address"> Same With Permanent Address </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-2" v-if="!addrFlag">
                                                        <p class="mb-2">Permanent Address</p>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-2">
                                                                <div class="form-group">
                                                                    <label for="Street" class="form-label">Street</label>
                                                                    <input type="text" v-model="edit.per_street" class="form-control inline-bottom" placeholder="Street">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <div class="form-group">
                                                                    <label for="Area" class="form-label">Area</label>
                                                                    <input type="text" v-model="edit.per_area" class="form-control inline-bottom" placeholder="Area">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <div class="form-group">
                                                                    <label for="City" class="form-label">City</label>
                                                                    <input type="text" v-model="edit.per_city" class="form-control inline-bottom" placeholder="City">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <div class="form-group">
                                                                    <label for="Province" class="form-label">Province</label>
                                                                    <input type="text" v-model="edit.per_prov" class="form-control inline-bottom" placeholder="Province">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <div class="form-group">
                                                                    <label for="Postal Code" class="form-label">Postal Code</label>
                                                                    <input type="text" v-model="edit.per_code" class="form-control inline-bottom" placeholder="Postal Code">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Email</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.email || 'N/A'}}</p>
                                                    <input type="text" v-model="edit.email" class="form-control inline-bottom" v-else placeholder="Email" @input="clearError('email')">
                                                    <small class="text-danger">{{ error.email }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="lname" class="form-label">Contact Number</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.contact_number || 'N/A' }}</p>
                                                    <input type="text" v-mask="'09#########'" v-model="edit.contact_number" class="form-control inline-bottom" v-else placeholder="09---------">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Contact Person</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.emergency_name || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.emergency_name" class="form-control inline-bottom" v-else>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="lname" class="form-label">Emergency Contact No.</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.emergency_number || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.emergency_number" class="form-control inline-bottom" v-else placeholder="Emergency Contact No.">
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="!isDisabledPersonalInfo" class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                            <button type="button" class="btn btn-danger" @click="cancelEditPersonalInfo">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ID Numbers -->
                    <div v-if="currentTab === 'id_numbers'" class="tab-content p-4">
                        <div class="tab-pane active show" id="team-tab" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title mb-4">ID Numbers</h4>
                                </div>
                                <div class="dropdown">
                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" data-bs-toggle="modal" data-bs-target="#idNumbersModal">
                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">TIN</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">000-000-000</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Member Since</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">January 1, 2024</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">SSS</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">00-0000000-0</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Member Since</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">January 1, 2024</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Pag-Ibig</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">0000-0000-0000</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Member Since</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">January 1, 2024</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Philhealth</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">0000-0000-0000</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Member Since</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">January 1, 2024</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Bank</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Security Bank</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Bank Account No.</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">0000000000</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">PRC License</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Driver's License</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Passport Number</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- Assignment -->
                    <div v-if="currentTab === 'assignment'" class="tab-content p-4">
                        <div class="tab-pane active show" id="team-tab" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title mb-4">Assignment</h4>
                                </div>
                                <div class="dropdown">
                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEditAssignment">
                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                    </div>
                                </div>
                            </div>
                            <form @submit.prevent="onSubmit">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="units" class="form-label">Classification</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.unit || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.classification" 
                                                v-model="edit.unit_id"
                                                :placeholder="'Select Classification'"
                                                @change="changeUnit(edit.unit_id)">
                                            </custom-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="position" class="form-label">Position</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.position || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.position" 
                                                v-model="edit.pos_id"
                                                :placeholder="'Select Position'">
                                            </custom-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="head" class="form-label">Head</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.head || 'N/A' }}</p>
                                            <input type="text" v-model="edit.head" class="form-control inline-bottom" v-else placeholder="Head" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="emptype" class="form-label">Employment Type</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.emptype || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.empstat" 
                                                v-model="edit.emptype_id"
                                                :placeholder="'Select Type'">
                                            </custom-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="joblvl" class="form-label">Job Level</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.joblvltype || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.joblvl"
                                                v-model="edit.idlvl"
                                                :placeholder="'Select Job Level'">
                                            </custom-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="workshift" class="form-label">Work Shift</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.wshift || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.wshift"
                                                v-model="edit.wshift_id"
                                                :placeholder="'Select Work Shift'">
                                            </custom-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="labortype" class="form-label">Labor Type</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.labortype || 'N/A' }}</p>
                                            <custom-select
                                                v-else
                                                :options="options.labortypes"
                                                v-model="edit.laborid"
                                                :placeholder="'Select Labor'">
                                            </custom-select>
                                                                                        
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="shifttype" class="form-label">Shift Type</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.wshifttype ||'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.shifttype"
                                                v-model="edit.wshifttype_id"
                                                :placeholder="'Select Shift Type'">
                                            </custom-select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label for="hdate" class="form-label">Hire Date</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.hire_date || 'N/A' }}</p>
                                            <flat-pickr type="text" v-model="edit.hire_date" class="form-control inline-bottom" v-else />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label for="rdate" class="form-label">Regularization Date</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.regular_date || 'N/A' }}</p>
                                            <flat-pickr type="text" v-model="edit.regular_date" class="form-control inline-bottom" v-else />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label for="sdate" class="form-label">Separation Date</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.separation_date || 'N/A' }}</p>
                                            <flat-pickr type="text" v-model="edit.separation_date" class="form-control inline-bottom" v-else />
                                        </div>
                                    </div>
                                    <h4 class="card-title mt-3">Company Location</h4>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="company" class="form-label">Company</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.site_info.name }}</p>
                                            <custom-select v-else
                                                :options="options.site"
                                                v-model="edit.site"
                                                :placeholder="'Select Site'"
                                                @change="changeSite(edit.site)">
                                            </custom-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="company_region" class="form-label">Region</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.site_info.regDesc }}</p>
                                            <input type="text" v-model="edit.site_info.regDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="Region" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="province" class="form-label">Province</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.site_info.provDesc }}</p>
                                            <input type="text" v-model="edit.site_info.provDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="Province" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="city" class="form-label">City/Municipality</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.site_info.citymunDesc }}</p>
                                            <input type="text" v-model="edit.site_info.citymunDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="City/Municipality" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="!isDisabledAssignment" class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-danger" @click="cancelEditAssignment">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Compensation -->
                    <div v-if="currentTab === 'compensation'" class="tab-content p-4">
                        <div class="tab-pane active show" id="team-tab" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title mb-4">Compensation</h4>
                                </div>
                                <div class="dropdown">
                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Salary</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">500</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Effective Date</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Pay Group</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Remaining Period</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">With Service Charge</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Active</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">CBA</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Non-Member</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Days in a Month</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">26.08</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Release Through</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Bank</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Basic Pay</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Default</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Absences</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Default</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Lates</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Default</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Undertime</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Default</p>
                                    </div>
                                </div>
                                <h4 class="card-title mt-3">Manual Compensation</h4>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">SSS</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Default</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Period</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">SSS Amount</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">0.00</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Pag-ibig</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Default</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Period</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Pag-ibig Amount</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">0.00</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Philhealth</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Default</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Period</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Philhealth Amount</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">0.00</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Internal Revenue</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Table-Bases</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">Period</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">N/A</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="fname" class="form-label">With Previous Employer</label>
                                        <p class="text-muted fw-medium mb-2 bottom-border">Yes</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- Benefits -->
                    <div v-if="currentTab === 'benefits'" class="tab-content p-4">
                        <div class="tab-pane active show" id="team-tab" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title">Allowances</h4>
                                </div>
                                <div class="dropdown">
                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-condensed">
                                            <thead>
                                                <tr>
                                                    <th>Non-Taxable</th>
                                                    <th>Method</th>
                                                    <th>Amount</th>
                                                    <th>Period</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Allowance</td>
                                                    <td>Fixed</td>
                                                    <td>1000.00</td>
                                                    <td>2H</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <h4 class="card-title">Leaves Entitlement</h4>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-condensed">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Leaves</th>
                                                    <th class="text-center"><div>Entitlement</div>(Day/s)</th>
                                                    <th class="text-center"><div>Used</div>(Day/s)</th>
                                                    <th class="text-center"><div>Balance</div>(Day/s)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Sick Leave</td>
                                                    <td class="text-end">10</td>
                                                    <td class="text-end">0</td>
                                                    <td class="text-end">10</td>
                                                </tr>
                                                <tr>
                                                    <td>Vacation Leave</td>
                                                    <td class="text-end">10</td>
                                                    <td class="text-end">0</td>
                                                    <td class="text-end">10</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <!-- <div class="card">
                    <div class="card-body">
                        <div class="pb-2">
                            <h4 class="card-title mb-3">About</h4>
                            <p>Hi I'm Jansh, has been the industry's standard dummy text To an English
                                person, it will seem like
                                simplified.</p>
                            <ul class="ps-3 mb-0">
                                <li>it will seem like simplified.</li>
                                <li>To achieve this, it would be necessary to have uniform pronunciation</li>
                            </ul>
                        </div>
                        <hr>
                        <div class="pt-2">
                            <h4 class="card-title mb-4">My Skill</h4>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge badge-soft-secondary p-2">HTML</span>
                                <span class="badge badge-soft-secondary p-2">Bootstrap</span>
                                <span class="badge badge-soft-secondary p-2">Scss</span>
                                <span class="badge badge-soft-secondary p-2">Javascript</span>
                                <span class="badge badge-soft-secondary p-2">React</span>
                                <span class="badge badge-soft-secondary p-2">Angular</span>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="card">
                    <div class="card-body">
                        <div class="pb-2">
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title mb-3">Educational Background</h4>
                                </div>
                                <div class="dropdown">
                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                    </div>
                                </div>
                            </div>
                            <ul class="list-unstyled work-activity mb-0">
                                <li class="work-item" data-date="2006–12">
                                    <h6 class="mb-2">Primary – Graduated</h6>
                                    <p>Sandayong Sur Elementary School Sandayong Sur, Danao City.</p>
                                </li>
                                <li class="work-item" data-date="2012–18">
                                    <h6 class="mb-2">Secondary – Graduated</h6>
                                    <p>Northeastern Cebu Colleges Inc. P.G. Almendras St. Danao City</p>
                                </li>
                                <li class="work-item" data-date="2019–22">
                                    <h6 class="mb-2">Tertiary – Graduated</h6>
                                    <p class="mb-2">Northeastern Cebu Colleges Inc. Poblacion, Danao City, Cebu</p>
                                    <p>Bachelor of Science in Information Technology</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div>
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title mb-3">Work Experience</h4>
                                </div>
                                <div class="dropdown">
                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                    </div>
                                </div>
                            </div>
                            <ul class="list-unstyled work-activity mb-0">
                                <li class="work-item" data-date="2022-24">
                                    <h6 class="lh-base mb-2">Delsan Business Innovations Corporation</h6>
                                    <p class="mb-2">Warehouse 9, The Green Strip, S.E. Jayme st., Paknaan, Mandaue City, 6014 Cebu</p>
                                    <p>Software Developer</p>
                                </li>
                            </ul><!-- end ul -->
                        </div>
                    </div><!-- end card-body -->
                </div><!-- end card -->
            </div><!-- end col -->
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed, watch } from 'vue';
import { useRoute, useRouter } from "vue-router";
import Spinner from "@/src/components/Spinner.vue";

const route = useRoute();
const router = useRouter();
const currentTab = ref('personal');
const isDisabledPersonalInfo = ref(true);
const isDisabledAssignment = ref(true);
const isLoading = ref(true);
const addrFlag = ref(false);
const edit = ref({});
const error = ref({});
const options = ref([]);

async function fetchEmployeeDetails(){
    const params = {
        empid: route.query.empid,
    }; 

    await axios.get("api/getEmployeeDetails", { params }).then((res) => {

        addrFlag.value = res.data.employee.addr_flag == 1 ? true : false;
        edit.value = res.data.employee;
        options.value = res.data.options;
        isLoading.value = false;

    }, function(error){
        if(error.status === 404){
            router.push({ name: 'hr_employees' });
            swal.fire({
                icon: "warning",
                title: error.original.response.data.error,
            });
        }
    });
}

onMounted(async () => {
    fetchEmployeeDetails();
});

watch(addrFlag, (newValue) => {
  edit.value.addr_flag = newValue;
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
    isDisabledPersonalInfo.value = true;
    isDisabledAssignment.value = true;
}

// personal info
const toggleEditPersonalInfo = () => {
    isDisabledPersonalInfo.value = false;
};
const cancelEditPersonalInfo = () => {
    isDisabledPersonalInfo.value = true;
};

// assignment
const toggleEditAssignment = () => {
    isDisabledAssignment.value = false;
};
const cancelEditAssignment = () => {
    isDisabledAssignment.value = true;
};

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

function validate() {
    let isValid = true;

    if (!edit.value.email) {
        error.value.email = 'Email is required.';
        isValid = false;
    } else if (!/\S+@\S+\.\S+/.test(edit.value.email)) {
        error.value.email = 'Email is invalid.';
        isValid = false;
    }

    return isValid;
}

function clearError(field) {
    error.value[field] = '';
}

const onSubmit = async () => {
    if (validate()) {
        Swal.fire({
            title: 'Are you sure?',
            text: "you really want to update the employee details?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                edit.value.currentTab = currentTab.value;
                axios.post("api/updateEmployeesDetails", edit.value).then((res) => {

                    Swal.fire({
                        icon: 'success',
                        title: 'Update Successful',
                        text: 'Employee details have been updated!',
                        confirmButtonText: 'OK',
                    }).then(() => {
                        isLoading.value = true;
                        fetchEmployeeDetails();
                        currentTab.value = res.data.tab;
                    });
                }).catch((e) => {
                    error.value.email = e.validation.email;
                    Swal.fire({
                        icon: 'error',
                        title: 'Update Failed',
                        text: e.validation.email,
                        confirmButtonText: 'Try Again',
                    });
                });
            }
        });
    }
};

const changeUnit = (id) => {
    const params = {
        id: id,
    }
    axios.post("api/getHead", params).then((res) => {
        edit.value.head = res.data.head;
    });
};

const changeSite = (id) => {
    const params = {
        id: id,
    }
    axios.post("api/site", params).then((res) => {
        console.log(res);
        edit.value.site_info = res.data;
    });
};

</script>