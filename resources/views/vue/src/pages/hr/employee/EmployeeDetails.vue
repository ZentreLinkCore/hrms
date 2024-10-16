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

    .profile-container {
        position: relative;
        width: 100px;
        height: 100px;
    }

    .profile-image {
        width: 100%;
        border-radius: 50%;
    }

    .camera-icon {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background-color: rgba(0, 0, 0, 0.6);
        border-radius: 50%;
        width: 30px;  /* Fixed width */
        height: 30px; /* Fixed height */
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
        display: none;
    }

    .profile-container:hover .camera-icon {
        display: flex;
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

    .is-invalid {
        border-bottom-color: rgba(var(--bs-danger-rgb)) !important;
        animation: shake 0.3s ease;
    }

    @keyframes shake {
        0% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        50% { transform: translateX(5px); }
        75% { transform: translateX(-5px); }
        100% { transform: translateX(0); }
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
                                <form @submit.prevent="changeProfile">
                                    <div class="profile-container mx-auto">
                                        <img :src="profileImage" alt="User" class="profile-image">
                                        <div class="camera-icon" @click="triggerUpload" style="cursor: pointer;">
                                            <i class="mdi mdi-camera-outline"></i>
                                        </div>
                                        <input type="file" ref="fileInput" @change="handleFileChange" accept="image/*" style="display: none" />
                                    </div>
                                    <div class="mt-3">
                                        <h5 class="text-primary">{{ edit.empid }}</h5>
                                        <h5 class="text-primary">{{ edit.fname }} {{ edit.mname ? `${edit.mname.charAt(0)}.` : '' }} {{ edit.lname }}</h5>
                                        <p class="text-secondary mb-1">{{ edit.position }}</p>
                                    </div>
                                    <div class="mt-3" v-if="isEditingProfile">
                                        <button type="submit" class="btn btn-outline-primary">Update Picture</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-9 mt-3">
                                <div class="ms-1">
                                    <h4 class="card-title">201 Record</h4>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-google-maps me-2"></i>{{ edit.address || 'N/A'}}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-email-outline me-2"></i>{{ edit.email || 'N/A'}}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-phone-in-talk-outline me-2"></i>{{ edit.contact_number || 'N/A' }}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-briefcase me-2"></i>{{ edit.unit || 'N/A' }}</p>
                                    <p class="text-muted fw-medium" style="text-transform: capitalize;"><i class="me-2" :class="['mdi', 'mdi-circle',edit.status_str+'-dot']"></i>{{ edit.status_str }}</p>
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
                                                    <label for="empid" class="form-label">Empid<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.empid || 'N/A' }}</p>
                                                    <input v-else
                                                        type="text" 
                                                        v-model="edit.empid" 
                                                        :class="{'is-invalid': error.empid, 'inline-bottom': true}" 
                                                        class="form-control" 
                                                        v-mask="'#####'"
                                                        placeholder="Enter Employee ID" 
                                                        @input="clearError('empid')"
                                                    />
                                                    <small class="text-danger">{{ error.empid }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Employee Status<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" style="text-transform: capitalize;" v-if="isDisabledPersonalInfo">{{ edit.status_str || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="
                                                        { 1 : 'Active',
                                                          2 : 'Inactive',
                                                          3 : 'Resign',
                                                        }"
                                                        v-model="edit.status"
                                                        :placeholder="'Select Employee Status'"
                                                        @change="updateStatus()"
                                                        :error="error.status"
                                                        @clear-error="clearError('status')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Account Type<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.access_type || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="options.acctype" 
                                                        v-model="edit.access_type_id"
                                                        :placeholder="'Select Account Type'"
                                                        :error="error.access_type_id"
                                                        @clear-error="clearError('access_type_id')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="salutation" class="form-label">Salutation<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.salutation || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="
                                                        { 'Mr.' : 'Mr.',
                                                          'Ms.' : 'Ms.',
                                                          'Dr.' : 'Dr.',
                                                          'Engr.' : 'Engr.',
                                                          'Attr.' : 'Attr.',
                                                          'Hon.' : 'Hon.',
                                                          'Sec.' : 'Sec.',
                                                        }" 
                                                        v-model="edit.salutation"
                                                        :placeholder="'Select Salutation'"
                                                        :error="error.salutation"
                                                        @clear-error="clearError('salutation')">
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Firstname<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.fname || 'N/A' }}</p>
                                                    <input type="text" v-else 
                                                        v-model="edit.fname" 
                                                        :class="{'is-invalid': error.fname, 'inline-bottom': true}" 
                                                        class="form-control"
                                                        placeholder="Enter Firstname"
                                                        @input="clearError('fname')"
                                                    />
                                                    <small class="text-danger">{{ error.fname }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="lname" class="form-label">Lastname<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.lname || 'N/A' }}</p>
                                                    <input type="text" v-else 
                                                        v-model="edit.lname" 
                                                        :class="{'is-invalid': error.lname, 'inline-bottom': true}" 
                                                        class="form-control"
                                                        placeholder="Enter Lastname"
                                                        @input="clearError('lname')"
                                                    />
                                                    <small class="text-danger">{{ error.lname }}</small>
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
                                                    <label for="Gender" class="form-label">Gender<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.gender || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="{ 'Male': 'Male', 'Female': 'Female' }"
                                                        v-model="edit.gender"
                                                        :placeholder="'Select Gender'"
                                                        :error="error.gender"
                                                        @clear-error="clearError('gender')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Birthday<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.bdate || 'N/A' }}</p>
                                                    <flat-pickr v-else
                                                        type="text" 
                                                        v-model="edit.bdate" 
                                                        :class="{'is-invalid': error.bdate, 'inline-bottom': true}" 
                                                        class="form-control" 
                                                        @input="clearError('bdate')" 
                                                    />
                                                    <small class="text-danger">{{ error.bdate }}</small>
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
                                                    <label for="Civil Status" class="form-label">Civil Status<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.civil_status || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="
                                                        { 'Single' : 'Single',
                                                          'Married' : 'Married',
                                                          'Divorced' : 'Divorced',
                                                          'Separated' : 'Separated',
                                                          'Widowed' : 'Widowed',
                                                          'Annulled' : 'Annulled' 
                                                        }"
                                                        v-model="edit.civil_status"
                                                        :placeholder="'Select Civil Status'"
                                                        :error="error.civil_status"
                                                        @clear-error="clearError('civil_status')"
                                                    />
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
                                                    <label for="Nationality" class="form-label">Nationality<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.nationality_name || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        :options="options.nationality"
                                                        v-model="edit.nationality"
                                                        :placeholder="'Select Nationality'"
                                                        :error="error.nationality"
                                                        @clear-error="clearError('nationality')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="Religion" class="form-label">Religion<span class="text-danger"> *</span></label>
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
                                                           'Not Applicable' : 'Not Applicable' 
                                                         }"
                                                        v-model="edit.religion"
                                                        :placeholder="'Select Religion'"
                                                        :error="error.religion"
                                                        @clear-error="clearError('religion')"
                                                    />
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
                                                    <label for="fname" class="form-label">Current Address<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.address || 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-2" v-else>
                                                <div class="row">
                                                    <p class="mb-2">Current Address</p>
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-group">
                                                            <label for="Street" class="form-label">Street<span class="text-danger"> *</span></label>
                                                            <input type="text"
                                                                v-model="edit.addr_street" 
                                                                :class="{'is-invalid': error.addr_street, 'inline-bottom': true}" 
                                                                class="form-control"
                                                                placeholder="Enter Street"
                                                                @input="clearError('addr_street')"
                                                            />
                                                            <small class="text-danger">{{ error.addr_street }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-group">
                                                            <label for="Area" class="form-label">Area<span class="text-danger"> *</span></label>
                                                            <input type="text"
                                                                v-model="edit.addr_area" 
                                                                :class="{'is-invalid': error.addr_area, 'inline-bottom': true}" 
                                                                class="form-control"
                                                                placeholder="Enter Area"
                                                                @input="clearError('addr_area')"
                                                            />
                                                            <small class="text-danger">{{ error.addr_area }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-group">
                                                            <label for="City" class="form-label">City<span class="text-danger"> *</span></label>
                                                            <input type="text"
                                                                v-model="edit.addr_city" 
                                                                :class="{'is-invalid': error.addr_city, 'inline-bottom': true}" 
                                                                class="form-control"
                                                                placeholder="Enter City"
                                                                @input="clearError('addr_city')"
                                                            />
                                                            <small class="text-danger">{{ error.addr_city }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-group">
                                                            <label for="Province" class="form-label">Province<span class="text-danger"> *</span></label>
                                                            <input type="text"
                                                                v-model="edit.addr_prov" 
                                                                :class="{'is-invalid': error.addr_prov, 'inline-bottom': true}" 
                                                                class="form-control"
                                                                placeholder="Enter Province"
                                                                @input="clearError('addr_prov')"
                                                            />
                                                            <small class="text-danger">{{ error.addr_prov }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-group">
                                                            <label for="Postal Code" class="form-label">Postal Code<span class="text-danger"> *</span></label>
                                                            <input type="text"
                                                                v-model="edit.addr_code" 
                                                                :class="{'is-invalid': error.addr_code, 'inline-bottom': true}" 
                                                                class="form-control"
                                                                placeholder="Enter Postal Code"
                                                                @input="clearError('addr_code')"
                                                            />
                                                            <small class="text-danger">{{ error.addr_code }}</small>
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
                                                                    <label for="Street" class="form-label">Street<span class="text-danger"> *</span></label>
                                                                    <input type="text"
                                                                        v-model="edit.per_street" 
                                                                        :class="{'is-invalid': error.per_street, 'inline-bottom': true}" 
                                                                        class="form-control"
                                                                        placeholder="Enter Street"
                                                                        @input="clearError('per_street')"
                                                                    />
                                                                    <small class="text-danger">{{ error.per_street }}</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <div class="form-group">
                                                                    <label for="Area" class="form-label">Area<span class="text-danger"> *</span></label>
                                                                    <input type="text"
                                                                        v-model="edit.per_area" 
                                                                        :class="{'is-invalid': error.per_area, 'inline-bottom': true}" 
                                                                        class="form-control"
                                                                        placeholder="Enter Area"
                                                                        @input="clearError('per_area')"
                                                                    />
                                                                    <small class="text-danger">{{ error.per_area }}</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <div class="form-group">
                                                                    <label for="City" class="form-label">City<span class="text-danger"> *</span></label>
                                                                    <input type="text"
                                                                        v-model="edit.per_city" 
                                                                        :class="{'is-invalid': error.per_city, 'inline-bottom': true}" 
                                                                        class="form-control"
                                                                        placeholder="Enter City"
                                                                        @input="clearError('per_city')"
                                                                    />
                                                                    <small class="text-danger">{{ error.per_city }}</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <div class="form-group">
                                                                    <label for="Province" class="form-label">Province<span class="text-danger"> *</span></label>
                                                                    <input type="text"
                                                                        v-model="edit.per_prov" 
                                                                        :class="{'is-invalid': error.per_prov, 'inline-bottom': true}" 
                                                                        class="form-control"
                                                                        placeholder="Enter Province"
                                                                        @input="clearError('per_prov')"
                                                                    />
                                                                    <small class="text-danger">{{ error.per_prov }}</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <div class="form-group">
                                                                    <label for="Postal Code" class="form-label">Postal Code<span class="text-danger"> *</span></label>
                                                                    <input type="text"
                                                                        v-model="edit.per_code" 
                                                                        :class="{'is-invalid': error.per_code, 'inline-bottom': true}" 
                                                                        class="form-control"
                                                                        placeholder="Enter Postal Code"
                                                                        @input="clearError('per_code')"
                                                                    />
                                                                    <small class="text-danger">{{ error.per_code }}</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="email" class="form-label">Email<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.email || 'N/A'}}</p>
                                                    <input v-else
                                                        type="text" 
                                                        v-model="edit.email" 
                                                        :class="{'is-invalid': error.email, 'inline-bottom': true}" 
                                                        class="form-control" 
                                                        placeholder="Enter Email Address" 
                                                        @input="clearError('email')"
                                                    />
                                                    <small class="text-danger">{{ error.email }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="contact" class="form-label">Contact Number<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledPersonalInfo">{{ edit.contact_number || 'N/A' }}</p>
                                                    <input v-else
                                                        type="text" 
                                                        v-mask="'09#########'"
                                                        v-model="edit.contact_number" 
                                                        :class="{'is-invalid': error.contact_number, 'inline-bottom': true}" 
                                                        class="form-control" 
                                                        placeholder="09---------"
                                                        @input="clearError('contact_number')"
                                                    />
                                                    <small class="text-danger">{{ error.contact_number }}</small>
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
                                                    <label for="emergency_contact" class="form-label">Emergency Contact No.</label>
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
                                            <label for="units" class="form-label">Classification<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.unit || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.classification" 
                                                v-model="edit.unit_id"
                                                :placeholder="'Select Classification'"
                                                @change="changeUnit(edit.unit_id)"
                                                :error="error.unit_id"
                                                @clear-error="clearError('unit_id')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="position" class="form-label">Position<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.position || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.position" 
                                                v-model="edit.pos_id"
                                                :placeholder="'Select Position'"
                                                :error="error.pos_id"
                                                @clear-error="clearError('pos_id')"
                                            />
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
                                            <label for="emptype" class="form-label">Employment Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.emptype || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.empstat" 
                                                v-model="edit.emptype_id"
                                                :placeholder="'Select Type'"
                                                :error="error.emptype_id"
                                                 @clear-error="clearError('emptype_id')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="joblvl" class="form-label">Job Level<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.joblvltype || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.joblvl"
                                                v-model="edit.idlvl"
                                                :placeholder="'Select Job Level'"
                                                :error="error.idlvl"
                                                @clear-error="clearError('idlvl')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="workshift" class="form-label">Work Shift<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.wshift || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.wshift"
                                                v-model="edit.wshift_id"
                                                :placeholder="'Select Work Shift'"
                                                :error="error.wshift_id"
                                                @clear-error="clearError('wshift_id')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="labortype" class="form-label">Labor Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.labortype || 'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.labortypes"
                                                v-model="edit.laborid"
                                                :placeholder="'Select Labor'"
                                                :error="error.laborid"
                                                @clear-error="clearError('laborid')"
                                            />                                         
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="shifttype" class="form-label">Shift Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.wshifttype ||'N/A' }}</p>
                                            <custom-select v-else
                                                :options="options.shifttype"
                                                v-model="edit.wshifttype_id"
                                                :placeholder="'Select Shift Type'"
                                                :error="error.wshifttype_id"
                                                @clear-error="clearError('wshifttype_id')"
                                            />
                                        </div>
                                    </div>
                                    <div :class="edit.status == 3 ? 'col-md-4' : 'col-md-6'" class="mb-2">
                                        <div class="form-group">
                                            <label for="hdate" class="form-label">Hire Date<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.hire_date || 'N/A' }}</p>
                                            <flat-pickr v-else
                                                type="text" 
                                                v-model="edit.hire_date" 
                                                :class="{'is-invalid': error.hire_date, 'inline-bottom': true}" 
                                                class="form-control" 
                                                @input="clearError('hire_date')" 
                                            />
                                            <small class="text-danger">{{ error.hire_date }}</small>
                                        </div>
                                    </div>
                                    <div :class="edit.status == 3 ? 'col-md-4' : 'col-md-6'" class="mb-2">
                                        <div class="form-group">
                                            <label for="rdate" class="form-label">Regularization Date<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.regular_date || 'N/A' }}</p>
                                            <flat-pickr v-else
                                                type="text" 
                                                v-model="edit.regular_date" 
                                                :class="{'is-invalid': error.regular_date, 'inline-bottom': true}" 
                                                class="form-control" 
                                                @input="clearError('regular_date')" 
                                            />
                                            <small class="text-danger">{{ error.regular_date }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2" v-if="edit.status == 3">
                                        <div class="form-group">
                                            <label for="sdate" class="form-label">Separation Date</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.separation_date || 'N/A' }}</p>
                                            <flat-pickr type="text" v-model="edit.separation_date" class="form-control inline-bottom" v-else />
                                        </div>
                                    </div>
                                    <h4 class="card-title mt-3">Company Location</h4>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="company" class="form-label">Company<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabledAssignment">{{ edit.site_info.name }}</p>
                                            <custom-select v-else
                                                :options="options.site"
                                                v-model="edit.site"
                                                :placeholder="'Select Site'"
                                                @change="changeSite(edit.site)"
                                                :error="error.site"
                                                @clear-error="clearError('site')"
                                            />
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
const fileInput = ref(null);
const isEditingProfile = ref(false);
const selectedFile = ref(null);

async function fetchEmployeeDetails(){
    if(route.query.empid == 'softdev'){
        router.push({ name: 'hr_employees' });
    }

    const params = {
        empid: route.query.empid,
    }; 

    await axios.get("api/hr/getEmployeeDetails", { params }).then((res) => {

        addrFlag.value = res.data.employee.addr_flag == 1 ? 1 : 0;
        edit.value = res.data.employee;
        options.value = res.data.options;
        isLoading.value = false;

    }, function(error){
        if(error.status === 404){
            router.push({ name: 'hr_employees' });
            Swal.fire({
                icon: "warning",
                title: error.original.response.data.error,
            });
        }
    });
}

onMounted(async () => {
    fetchEmployeeDetails();
});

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

  await axios.post("api/hr/updateProfile", formData).then((res) => {
    Swal.fire({
        icon: 'success',
        title: 'Update Profile Successful',
        text: 'Employee details have been updated!',
        confirmButtonText: 'OK',
    }).then(() => {
        isLoading.value = true;
        fetchEmployeeDetails();
        isEditingProfile.value = false;
        selectedFile.value = null;
    });
  })
};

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
    fetchEmployeeDetails();
    error.value = [];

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

    if(currentTab.value == 'personal'){
        if (!edit.value.empid) {
            error.value.empid = 'Employee ID is required.';
            isValid = false;
        }

        if (!edit.value.status) {
            error.value.status = 'Employee Status is required.';
            isValid = false;
        }

        if (!edit.value.access_type_id) {
            error.value.access_type_id = 'Account Type is required.';
            isValid = false;
        }

        if (!edit.value.salutation) {
            error.value.salutation = 'Salutation is required.';
            isValid = false;
        }

        if (!edit.value.fname) {
            error.value.fname = 'Firstname is required.';
            isValid = false;
        }

        if (!edit.value.lname) {
            error.value.lname = 'Lastname is required.';
            isValid = false;
        }

        if (!edit.value.gender) {
            error.value.gender = 'Gender is required.';
            isValid = false;
        }

        if (!edit.value.bdate) {
            error.value.bdate = 'Birthdate is required.';
            isValid = false;
        }

        if (!edit.value.civil_status) {
            error.value.civil_status = 'Civil Status is required.';
            isValid = false;
        }

        if (!edit.value.nationality) {
            error.value.nationality = 'Nationality is required.';
            isValid = false;
        }

        if (!edit.value.religion) {
            error.value.religion = 'Religion is required.';
            isValid = false;
        }

        if (!edit.value.addr_street) {
            error.value.addr_street = 'Street is required.';
            isValid = false;
        }

        if (!edit.value.addr_area) {
            error.value.addr_area = 'Area is required.';
            isValid = false;
        }

        if (!edit.value.addr_city) {
            error.value.addr_city = 'City is required.';
            isValid = false;
        }

        if (!edit.value.addr_prov) {
            error.value.addr_prov = 'Province is required.';
            isValid = false;
        }

        if (!edit.value.addr_code) {
            error.value.addr_code = 'Code is required.';
            isValid = false;
        }

        if(!edit.value.addr_flag){
            if (!edit.value.per_street) {
                error.value.per_street = 'Street is required.';
                isValid = false;
            }

            if (!edit.value.per_area) {
                error.value.per_area = 'Area is required.';
                isValid = false;
            }

            if (!edit.value.per_city) {
                error.value.per_city = 'City is required.';
                isValid = false;
            }

            if (!edit.value.per_prov) {
                error.value.per_prov = 'Province is required.';
                isValid = false;
            }

            if (!edit.value.per_code) {
                error.value.per_code = 'Code is required.';
                isValid = false;
            }
        }

        if (!edit.value.email) {
            error.value.email = 'Email is required.';
            isValid = false;
        } else if (!/\S+@\S+\.\S+/.test(edit.value.email)) {
            error.value.email = 'Email is invalid.';
            isValid = false;
        }

        if (!edit.value.contact_number) {
            error.value.contact_number = 'Contact is required.';
            isValid = false;
        }

        if (!edit.value.contact_number) {
            error.value.contact_number = 'Contact number is required.';
            isValid = false;
        } else if (edit.value.contact_number.length !== 11) {
            error.value.contact_number = 'Contact number must be exactly 11 digits.';
            isValid = false;
        }
    }

    if(currentTab.value == 'assignment'){
        if (!edit.value.unit_id) {
            error.value.unit_id = 'Unit is required.';
            isValid = false;
        }

        if (!edit.value.pos_id) {
            error.value.pos_id = 'Position is required.';
            isValid = false;
        }

        if (!edit.value.emptype_id) {
            error.value.emptype_id = 'Employment Type is required.';
            isValid = false;
        }

        if (!edit.value.idlvl) {
            error.value.idlvl = 'Joblevel is required.';
            isValid = false;
        }

        if (!edit.value.wshift_id) {
            error.value.wshift_id = 'Work Shift is required.';
            isValid = false;
        }

        if (!edit.value.laborid) {
            error.value.laborid = 'Labor is required.';
            isValid = false;
        }

        if (!edit.value.wshifttype_id) {
            error.value.wshifttype_id = 'Shift Type is required.';
            isValid = false;
        }

        if (!edit.value.hire_date) {
            error.value.hire_date = 'Hire date is required.';
            isValid = false;
        }

        if (!edit.value.regular_date) {
            error.value.regular_date = 'Regular date is required.';
            isValid = false;
        }

        if (!edit.value.site) {
            error.value.site = 'Site is required.';
            isValid = false;
        }
    }

    return isValid;
}

function clearError(field) {
    error.value[field] = null;
}

const onSubmit = async () => {
    if (validate()) {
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
                axios.post("api/hr/updateEmployeesDetails", edit.value).then((res) => {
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
                    error.value.empid = e.validation.empid;
                    Swal.fire({
                        icon: 'error',
                        title: 'Update Failed',
                        text: 'Please Try Again',
                        confirmButtonText: 'Try Again',
                    });
                });
            }
        });
    }
};

const updateStatus = async () => {
    if (edit.value.status === 3) {
        let selectedDate = null;

        const { value: confirmed } = await Swal.fire({
            title: "Select Separation date",
            html: '<input type="text" id="flatpickr-input" class="swal2-input" placeholder="Select a date">',
            confirmButtonText: 'Update Status',
            didOpen: () => {
                flatpickr(Swal.getPopup().querySelector('#flatpickr-input'), {
                    dateFormat: "Y-m-d",
                    onChange: (selectedDates, dateStr) => {
                        selectedDate = dateStr;
                    }
                });
            },
            preConfirm: () => {
                if (!selectedDate) {
                    Swal.showValidationMessage("Please select a separation date");
                }
                return selectedDate;
            }
        });

        if (confirmed) {
            edit.value.currentTab = currentTab.value;
            const params = {
                'id' : edit.value.id,
                'status' : edit.value.status,
                'sdate' : confirmed,
            }

            axios.post("api/hr/updateEmployeesDetails", params).then((res) => {
                Swal.fire({
                    icon: 'success',
                    title: 'Update Successful',
                    text: 'Separation Date is '+confirmed,
                    confirmButtonText: 'OK',
                }).then(() => {
                    isLoading.value = true;
                    fetchEmployeeDetails();
                });
            });
        }
    }
};

const changeUnit = (id) => {
    const params = {
        id: id,
    }
    axios.post("api/hr/getHead", params).then((res) => {
        edit.value.head = res.data.head;
    });
};

const changeSite = (id) => {
    const params = {
        id: id,
    }
    axios.post("api/hr/site", params).then((res) => {
        console.log(res);
        edit.value.site_info = res.data;
    });
};

</script>