<style>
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
        padding: .469rem .8rem !important;
        font-size: .875rem !important;
        color: var(--bs-body-color) !important;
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

    .trash-icon:hover {
        animation: shake 0.3s ease;
        animation-iteration-count: 1;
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
                                        <h5 class="text-primary">{{ display.empid }}</h5>
                                        <h5 class="text-primary">{{ display.fname }} {{ display.mname ? `${display.mname.charAt(0)}.` : '' }} {{ display.lname }}</h5>
                                        <p class="text-secondary mb-1">{{ display.position }}</p>
                                    </div>
                                    <div class="mt-3" v-if="isEditingProfile">
                                        <button type="submit" class="btn btn-outline-primary">Update Picture</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-9 mt-3">
                                <div class="ms-1">
                                    <h4 class="card-title">201 Record</h4>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-google-maps me-2"></i>{{ display.address || 'N/A'}}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-email-outline me-2"></i>{{ display.email || 'N/A'}}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-phone-in-talk-outline me-2"></i>{{ display.contact_number || 'N/A' }}</p>
                                    <p class="text-muted fw-medium mb-2"><i class="mdi mdi-briefcase me-2"></i>{{ display.unit || 'N/A' }}</p>
                                    <p class="text-muted fw-medium" style="text-transform: capitalize;"><i class="me-2" :class="['mdi', 'mdi-circle',display.status_str+'-dot']"></i>{{ display.status_str }}</p>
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
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEdit('personal')">
                                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="empid" class="form-label">Empid<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.empid || 'N/A' }}</p>
                                                    <input v-else
                                                        type="text" 
                                                        v-model="edit.empid" 
                                                        :class="{'is-invalid': error.empid, 'inline-bottom': true}" 
                                                        class="form-control" 
                                                        v-mask="'#####'"
                                                        placeholder="Enter Employee ID" 
                                                        v-validate="{ required: 'Empid is required', length: 5 }"
                                                        @input="clearError('empid')"
                                                    />
                                                    <span v-if="error.empid" class="error-message text-danger">{{ error.empid }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Employee Status<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" style="text-transform: capitalize;" v-if="isDisabled.personal">{{ edit.status_str || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        v-model="edit.status"
                                                        :options="
                                                        { 1 : 'Active',
                                                          2 : 'Inactive',
                                                          3 : 'Resign',
                                                        }"
                                                        :placeholder="'Select Employee Status'"
                                                        :validate="'Employee Status is required'"
                                                        @change="updateStatus()"
                                                        @clear-error="clearError('status')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Account Type<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.access_type || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        v-model="edit.access_type_id"
                                                        :options="options.acctype" 
                                                        :placeholder="'Select Account Type'"
                                                        :validate="'Account Type is required'"
                                                        @clear-error="clearError('access_type_id')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="salutation" class="form-label">Salutation<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.salutation || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        v-model="edit.salutation"
                                                        :options="
                                                        { 'Mr.' : 'Mr.',
                                                          'Ms.' : 'Ms.',
                                                          'Dr.' : 'Dr.',
                                                          'Engr.' : 'Engr.',
                                                          'Attr.' : 'Attr.',
                                                          'Hon.' : 'Hon.',
                                                          'Sec.' : 'Sec.',
                                                        }" 
                                                        :placeholder="'Select Salutation'"
                                                        :validate="'Salutation is required'"
                                                        @clear-error="clearError('salutation')">
                                                    </custom-select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Firstname<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.fname || 'N/A' }}</p>
                                                    <input type="text" v-else 
                                                        v-model="edit.fname" 
                                                        :class="{'is-invalid': error.fname, 'inline-bottom': true}" 
                                                        class="form-control"
                                                        placeholder="Enter Firstname"
                                                        v-validate="{ required: 'Firstname is required' }"
                                                        @input="clearError('fname')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="lname" class="form-label">Lastname<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.lname || 'N/A' }}</p>
                                                    <input type="text" v-else 
                                                        v-model="edit.lname" 
                                                        :class="{'is-invalid': error.lname, 'inline-bottom': true}" 
                                                        class="form-control"
                                                        placeholder="Enter Lastname"
                                                        v-validate="{ required: 'Lastname is required' }"
                                                        @input="clearError('lname')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Middlename</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.mname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.mname" class="form-control inline-bottom" v-else placeholder="Middlename">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="Suffix" class="form-label">Suffix</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.suffix || 'N/A' }}</p>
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
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.nickname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.nickname" class="form-control inline-bottom" v-else placeholder="Nickname">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="Gender" class="form-label">Gender<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.gender || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        v-model="edit.gender"
                                                        :options="{ 'Male': 'Male', 'Female': 'Female' }"
                                                        :placeholder="'Select Gender'"
                                                        :validate="'Gender is required'"
                                                        @clear-error="clearError('gender')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Birthday<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.bdate || 'N/A' }}</p>
                                                    <DatePicker v-else style="width: 100% !important;"
                                                        v-model="edit.bdate" 
                                                        dateFormat="yy-mm-dd" 
                                                        :inputClass="{'form-control inline-bottom': true, 'is-invalid': !edit.bdate}" 
                                                        v-validate="{ required: 'Birthday is required' }" 
                                                        @input="clearError('bdate')" 
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Age</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ computedAge }}</p>
                                                    <input type="text" class="form-control inline-bottom" :value="computedAge" disabled v-else placeholder="Age">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Birth Place</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal" disabled>Danao City Hospital</p>
                                                    <input type="text" v-model="edit.birth_place" class="form-control inline-bottom" v-else placeholder="Birth Place">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="Civil Status" class="form-label">Civil Status<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.civil_status || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        v-model="edit.civil_status"
                                                        :options="
                                                        { 'Single' : 'Single',
                                                          'Married' : 'Married',
                                                          'Divorced' : 'Divorced',
                                                          'Separated' : 'Separated',
                                                          'Widowed' : 'Widowed',
                                                          'Annulled' : 'Annulled' 
                                                        }"
                                                        :placeholder="'Select Civil Status'"
                                                        :validate="'Civil Status is required'"
                                                        @clear-error="clearError('civil_status')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Dependents</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.dependents || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.dependents" class="form-control inline-bottom" v-else placeholder="Dependents">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Spouse</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.spouse || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.spouse" class="form-control inline-bottom" v-else placeholder="Spouse">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="Nationality" class="form-label">Nationality<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.nationality_name || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        v-model="edit.nationality"
                                                        :options="options.nationality"
                                                        :placeholder="'Select Nationality'"
                                                        :validate="'Nationality is required'"
                                                        @clear-error="clearError('nationality')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="Religion" class="form-label">Religion<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.religion || 'N/A' }}</p>
                                                    <custom-select v-else
                                                        v-model="edit.religion"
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
                                                        :placeholder="'Select Religion'"
                                                        :validate="'Religion is required'"
                                                        @clear-error="clearError('religion')"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label for="mname" class="form-label">Blood Type</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.bloodtype || 'N/A' }}</p>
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
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.height || 'N/A' }}</p>
                                                    <div class="d-flex" v-else>
                                                        <custom-select class="w-50 me-2"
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
                                                        <custom-select class="w-50"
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
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.weight || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.weight" class="form-control inline-bottom" v-else placeholder="Weight">
                                                </div>
                                            </div>
                                            <h4 class="card-title mt-3">Contact Information</h4>
                                            <div class="col-md-12 mb-2" v-if="isDisabled.personal" disabled>
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Current Address<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.address || 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-2" v-else>
                                                <div class="row">
                                                    <p class="mb-2">Current Address</p>
                                                    <div :class="[field.class, 'mb-2']" v-for="(field, index) in current_address" :key="index">
                                                        <div class="form-group">
                                                            <label :for="field.name" class="form-label">{{ field.label }}<span class="text-danger"> *</span></label>
                                                            <input type="text"
                                                                v-model="edit[field.model]" 
                                                                :class="{'is-invalid': error[field.model], 'inline-bottom': true}" 
                                                                class="form-control"
                                                                :placeholder="field.placeholder"
                                                                v-validate="{ required: field.requiredMessage }"
                                                                @input="clearError(field.model)"
                                                            />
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
                                                            <div :class="[field.class, 'mb-2']" v-for="(field, index) in permanent_address" :key="index">
                                                                <div class="form-group">
                                                                    <label :for="field.name" class="form-label">{{ field.label }}<span class="text-danger"> *</span></label>
                                                                    <input type="text"
                                                                        :ref="(el) => { emptyFields[index] = el }"
                                                                        v-model="edit[field.model]" 
                                                                        :class="{'is-invalid': error[field.model], 'inline-bottom': true}" 
                                                                        class="form-control"
                                                                        :placeholder="field.placeholder"
                                                                        v-validate="{ required: field.requiredMessage }"
                                                                        @input="clearError(field.model)"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="email" class="form-label">Email<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.email || 'N/A'}}</p>
                                                    <input v-else
                                                        type="text" 
                                                        name="name"
                                                        v-model="edit.email" 
                                                        :class="{'is-invalid': error.email, 'inline-bottom': true}"
                                                        class="form-control" 
                                                        placeholder="Enter Email Address" 
                                                        v-validate="{ required: 'Email is required', email: true }"
                                                        @input="clearError('email')"
                                                    />
                                                    <span v-if="error.email" class="error-message text-danger">{{ error.email }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="contact" class="form-label">Contact Number<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.contact_number || 'N/A' }}</p>
                                                    <input v-else
                                                        type="text" 
                                                        v-mask="'09#########'"
                                                        v-model="edit.contact_number" 
                                                        :class="{'is-invalid': error.contact_number, 'inline-bottom': true}" 
                                                        class="form-control" 
                                                        placeholder="09---------"
                                                        v-validate="{ required: 'Contact Number is required' }"
                                                        @input="clearError('contact_number')"
                                                    />
                                                    <small class="text-danger">{{ error.contact_number }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="fname" class="form-label">Contact Person</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.emergency_name || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.emergency_name" class="form-control inline-bottom" v-else>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label for="emergency_contact" class="form-label">Emergency Contact No.</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.emergency_number || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.emergency_number" class="form-control inline-bottom" v-else placeholder="Emergency Contact No.">
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="!isDisabled.personal" class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                            <button type="button" class="btn btn-danger" @click="cancelEdit('personal')">Cancel</button>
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
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEdit('id_numbers')">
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
                                            <label for="tin" class="form-label">TIN<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.tin_no || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.tin_no" 
                                                class="form-control inline-bottom"
                                                placeholder="000-000-000"
                                                v-mask="'###-###-###'"
                                                v-validate="{ required: 'TIN Number is required' }"
                                                @input="clearError('tin_no')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="mname" class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.tin_date || 'N/A' }}</p>
                                            <flat-pickr v-else type="text" v-model="edit.tin_date" class="form-control inline-bottom" placeholder="Select Date" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">SSS<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.sss_no || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.sss_no" 
                                                class="form-control inline-bottom"
                                                placeholder="00-00000000-0"
                                                v-mask="'##-#######-#'"
                                                v-validate="{ required: 'SSS Number is required' }"
                                                @input="clearError('sss_no')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="mname" class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.sss_date || 'N/A' }}</p>
                                            <flat-pickr v-else type="text" v-model="edit.sss_date" class="form-control inline-bottom" placeholder="Select Date" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">Pag-Ibig<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.hdmf_no || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.hdmf_no" 
                                                class="form-control inline-bottom"
                                                placeholder="0000-0000-0000"
                                                v-mask="'####-####-####'"
                                                v-validate="{ required: 'Pag-Ibig Number is required' }"
                                                @input="clearError('hdmf_no')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="mname" class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.pag_ibig_date || 'N/A' }}</p>
                                            <flat-pickr v-else type="text" v-model="edit.pag_ibig_date" class="form-control inline-bottom" placeholder="Select Date" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">Philhealth<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.philhealth_no || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.philhealth_no" 
                                                class="form-control inline-bottom"
                                                placeholder="0000-0000-0000"
                                                v-mask="'####-####-####'"
                                                v-validate="{ required: 'Philhealth Number is required' }"
                                                @input="clearError('philhealth_no')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="mname" class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.philhealth_date || 'N/A' }}</p>
                                            <flat-pickr v-else type="text" v-model="edit.philhealth_date" class="form-control inline-bottom" placeholder="Select Date" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">Bank<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.banktype || 'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.bankid"
                                                :options="options.banktypes"
                                                :placeholder="'Select Bank'"
                                                :validate="'Bank is required'"
                                                @clear-error="clearError('bank_name')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">Bank Account No.<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.bank_acc_no || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.bank_acc_no" 
                                                class="form-control inline-bottom"
                                                placeholder="0000000000000"
                                                v-mask="'#############'"
                                                v-validate="{ required: 'Philhealth Number is required' }"
                                                @input="clearError('bank_acc_no')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">PRC License</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.prc_licence || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.prc_licence" 
                                                class="form-control inline-bottom"
                                                placeholder="Select PRC License"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">Driver's License</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.driver_licence || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.driver_licence" 
                                                class="form-control inline-bottom"
                                                placeholder="Select Driver License"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label for="tin" class="form-label">Passport Number</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.passport || 'N/A' }}</p>
                                            <input type="text" v-else 
                                                v-model="edit.passport" 
                                                class="form-control inline-bottom"
                                                placeholder="Select Passport"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div v-if="!isDisabled.id_numbers" class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-danger" @click="cancelEdit('id_numbers')">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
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
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEdit('assignment')">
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
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.unit || 'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.unit_id"
                                                :options="options.classification" 
                                                :placeholder="'Select Classification'"
                                                :validate="'Classification is required'"
                                                @change="changeUnit(edit.unit_id)"
                                                @clear-error="clearError('unit_id')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="position" class="form-label">Position<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.position || 'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.pos_id"
                                                :options="options.position" 
                                                :placeholder="'Select Position'"
                                                :validate="'Position is required'"
                                                @clear-error="clearError('pos_id')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="head" class="form-label">Head</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.head || 'N/A' }}</p>
                                            <input type="text" v-model="edit.head" class="form-control inline-bottom" v-else placeholder="Head" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="emptype" class="form-label">Employment Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.emptype || 'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.emptype_id"
                                                :options="options.empstat" 
                                                :placeholder="'Select Type'"
                                                :validate="'Employment Type is required'"
                                                @clear-error="clearError('emptype_id')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="joblvl" class="form-label">Job Level<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.joblvltype || 'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.idlvl"
                                                :options="options.joblvl"
                                                :placeholder="'Select Job Level'"
                                                :validate="'Job Level is required'"
                                                @clear-error="clearError('idlvl')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="workshift" class="form-label">Work Shift<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.wshift || 'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.wshift_id"
                                                :options="options.wshift"
                                                :placeholder="'Select Work Shift'"
                                                :validate="'Work Shift is required'"
                                                @clear-error="clearError('wshift_id')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="labortype" class="form-label">Labor Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.labortype || 'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.laborid"
                                                :options="options.labortypes"
                                                :placeholder="'Select Labor'"
                                                :validate="'Labor Type is required'"
                                                @clear-error="clearError('laborid')"
                                            />                                         
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="shifttype" class="form-label">Shift Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.wshifttype ||'N/A' }}</p>
                                            <custom-select v-else
                                                v-model="edit.wshifttype_id"
                                                :options="options.shifttype"
                                                :placeholder="'Select Shift Type'"
                                                :validate="'Shift Type is required'"
                                                @clear-error="clearError('wshifttype_id')"
                                            />
                                        </div>
                                    </div>
                                    <div :class="edit.status == 3 ? 'col-md-4' : 'col-md-6'" class="mb-2">
                                        <div class="form-group">
                                            <label for="hdate" class="form-label">Hire Date<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.hire_date || 'N/A' }}</p>
                                            <flat-pickr v-else
                                                type="text" 
                                                v-model="edit.hire_date" 
                                                :class="{'is-invalid': error.hire_date, 'inline-bottom': true}" 
                                                class="form-control" 
                                                v-validate="{ required: 'Hire Date is required' }"
                                                @input="clearError('hire_date')" 
                                            />
                                        </div>
                                    </div>
                                    <div :class="edit.status == 3 ? 'col-md-4' : 'col-md-6'" class="mb-2">
                                        <div class="form-group">
                                            <label for="rdate" class="form-label">Regularization Date<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.regular_date || 'N/A' }}</p>
                                            <flat-pickr v-else
                                                type="text" 
                                                v-model="edit.regular_date" 
                                                :class="{'is-invalid': error.regular_date, 'inline-bottom': true}" 
                                                class="form-control"
                                                v-validate="{ required: 'Regularization Date is required' }"
                                                @input="clearError('regular_date')" 
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2" v-if="edit.status == 3">
                                        <div class="form-group">
                                            <label for="sdate" class="form-label">Separation Date</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.separation_date || 'N/A' }}</p>
                                            <flat-pickr type="text" v-model="edit.separation_date" class="form-control inline-bottom" v-else />
                                        </div>
                                    </div>
                                    <h4 class="card-title mt-3">Company Location</h4>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="company" class="form-label">Company<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.site_info.name }}</p>
                                            <custom-select v-else
                                                v-model="edit.site"
                                                :options="options.site"
                                                :placeholder="'Select Site'"
                                                :validate="'Company is required'"
                                                @change="changeSite(edit.site)"
                                                @clear-error="clearError('site')"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="company_region" class="form-label">Region</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.site_info.regDesc }}</p>
                                            <input type="text" v-model="edit.site_info.regDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="Region" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="province" class="form-label">Province</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.site_info.provDesc }}</p>
                                            <input type="text" v-model="edit.site_info.provDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="Province" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label for="city" class="form-label">City/Municipality</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.site_info.citymunDesc }}</p>
                                            <input type="text" v-model="edit.site_info.citymunDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="City/Municipality" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="!isDisabled.assignment" class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-danger" @click="cancelEdit('assignment')">Cancel</button>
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
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" data-bs-toggle="modal" data-bs-target="#addEducationalModal">
                                        <i class="icon-sm me-2 mdi mdi-plus-circle-outline"></i> <span class="">Add</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" data-bs-toggle="modal" data-bs-target="#updateeducationalModal">
                                        <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                        <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                </div>
                            </div>
                        </div>
                        <div v-if="Array.isArray(background.education) && background.education.length > 0">
                            <ul class="list-unstyled work-activity mb-0" v-for="(field, index) in background.education" :key="index">
                                <li class="work-item pb-3" :data-date="field.from + '-' + field.to.toString().slice(-2)">
                                    <h6 class="mb-2">{{ field.lvl }} – Graduated</h6>
                                    <p :class="{ 'mb-2': field.course }">{{ field.school }}</p>
                                    <p v-if="field.course">{{ field.course }}</p>
                                </li>
                            </ul>
                        </div>
                        <div v-else class="pb-2">
                            <p class="text-center text-muted">No educational background has been added yet.</p>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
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
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" data-bs-toggle="modal" data-bs-target="#experienceModal">
                                        <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                        <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                </div>
                            </div>
                        </div>
                        <div v-if="Array.isArray(background.experience) && background.experience.length > 0">
                            <ul class="list-unstyled work-activity mb-0" v-for="(field, index) in background.experience" :key="index">
                                <li class="work-item pb-3" :data-date="field.to ? field.from + '-' + field.to.toString().slice(-2) : field.from">
                                    <h6 class="lh-base mb-2">{{ field.company }}</h6>
                                    <p class="mb-2">{{ field.address }}</p>
                                    <p>{{ field.position }}</p>
                                </li>
                            </ul>
                        </div>
                        <div v-else class="pb-2">
                            <p class="text-center text-muted">No work experience has been added yet.</p>
                        </div>
                    </div><!-- end card-body -->
                </div><!-- end card -->
            </div><!-- end col -->
        </div>

        <div class="modal fade" id="addEducationalModal" tabindex="-1" aria-labelledby="educationalModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Educational Background</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <form @submit.prevent="handleSubmitBackground">
                    <div class="modal-body">
                        <div class="mb-2">
                            <div class="row" v-for="(form, index) in formFields" :key="index">
                                <div class="col-md-2 mb-2">
                                    <div class="d-flex">
                                        <div class="w-50 me-2">
                                            <label for="from" class="form-label">From</label>
                                            <input type="text" 
                                                    v-model="form.from" 
                                                    class="form-control inline-bottom" 
                                                    placeholder="From"
                                            />
                                        </div>
                                        <div class="w-50">
                                            <label for="to" class="form-label">To</label>
                                            <input type="text" 
                                                    v-model="form.to" 
                                                    class="form-control inline-bottom" 
                                                    placeholder="To"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label for="lvl" class="form-label">School Level<span class="text-danger"> *</span></label>
                                    <custom-select
                                        v-model="form.lvl"
                                        :options="
                                        { 'Primary' : 'Primary',
                                        'Secondary' : 'Secondary',
                                        'Tertiary' : 'Tertiary',
                                        }"
                                        :placeholder="'Empty'"
                                        :validate="'School Level is required'"
                                        @change="() => schoolLevel(form.lvl)"
                                        @clear-error="clearError('lvl')"
                                    />
                                </div>
                                <div :class="['mb-2', course ? 'col-md-4' : 'col-md-8']">
                                    <label for="lvl" class="form-label">School<span class="text-danger"> *</span></label>
                                    <div class="d-md-flex">
                                        <input type="text" 
                                            :ref="(el) => { emptyFields[index] = el }"
                                            :class="{'me-md-3 mb-1 mb-md-0': !course}"
                                            v-model="form.school" 
                                            class="form-control inline-bottom" 
                                            placeholder="Enter School Name" 
                                            v-validate="{ required: 'School Name is required' }"
                                            @input="clearError('school')"
                                        />
                                        <div v-if="!course" class="trash-icon">
                                            <i class="icon-xl mdi mdi-trash-can-outline cursor-pointer text-danger float-md-none float-end" @click="removeField(index)"></i>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="course" class="col-md-3 mb-2">
                                    <label for="course" class="form-label">Course<span class="text-danger"> *</span></label>
                                    <div class="d-md-flex flex-column">
                                        <input
                                            type="text" 
                                            v-model="form.course" 
                                            class="form-control inline-bottom me-md-3 mb-1 mb-md-0" 
                                            placeholder="Enter Course" 
                                            v-validate="{ required: 'Course is required' }"
                                            @input="clearError('school')"
                                        />
                                        
                                    </div>
                                </div>
                                <div class="col-md-1 trash-icon">
                                    <label for="course" class="form-label">Course<span class="text-danger"> *</span></label>
                                    <i class="icon-xl mdi mdi-trash-can-outline cursor-pointer text-danger float-md-none float-end" @click="removeField(index)"></i>
                                </div>
                            </div>
                            <div class="text-right d-flex justify-content-end">
                                <i class="icon-xl mdi mdi-plus-circle-outline cursor-pointer" @click="addNewField(index)"></i>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-icon-text">
                            Add
                        </button>
                    </div>
                </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="experienceModal" tabindex="-1" aria-labelledby="experienceModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Work History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2" v-for="(field, index) in background.experience" :key="index">
                        <div class="row">
                            <div class="col-md-2 mb-2">
                                <div class="d-flex">
                                    <div class="w-50 me-2">
                                        <label for="from" class="form-label">From</label>
                                        <input type="text" 
                                                v-model="field.from" 
                                                class="form-control inline-bottom" 
                                                placeholder="From"
                                        />
                                    </div>
                                    <div class="w-50">
                                        <label for="to" class="form-label">To</label>
                                        <input type="text" 
                                                v-model="field.to" 
                                                class="form-control inline-bottom" 
                                                placeholder="To"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="lvl" class="form-label">Company<span class="text-danger"> *</span></label>
                                <input
                                    type="text" 
                                    v-model="field.company" 
                                    class="form-control inline-bottom" 
                                    placeholder="Enter School Name" 
                                    v-validate="{ required: 'School Name is required' }"
                                    @input="clearError('school')"
                                />
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="lvl" class="form-label">Address<span class="text-danger"> *</span></label>
                                <input
                                    type="text" 
                                    v-model="field.address" 
                                    class="form-control inline-bottom" 
                                    placeholder="Enter Address" 
                                    v-validate="{ required: 'Address is required' }"
                                    @input="clearError('address')"
                                />
                            </div>
                            <div class="col-md-2 mb-2">
                                <label for="course" class="form-label">Position<span class="text-danger"> *</span></label>
                                <input
                                    type="text" 
                                    v-model="field.position" 
                                    class="form-control inline-bottom" 
                                    placeholder="Enter position" 
                                    v-validate="{ required: 'Position is required' }"
                                    @input="clearError('position')"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text">
                        Update
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed, watch, reactive } from 'vue';
import { useRoute, useRouter } from "vue-router";
import Spinner from "@/src/components/Spinner.vue";

const route = useRoute();
const router = useRouter();
const currentTab = ref('personal');
const isDisabled = ref({
    'personal': true,
    'assignment': true,
    'id_numbers': true,
})

const isLoading = ref(true);
const addrFlag = ref(false);
const emptyFields = ref([]);
const display = ref({});
const edit = ref({
    to: null,
    from: null,
});
const background = ref({});
const error = ref({});
const options = ref([]);
const fileInput = ref(null);
const isEditingProfile = ref(false);
const selectedFile = ref(null);
const date = ref(null);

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


async function fetchEmployeeDetails(){
    // if(route.query.empid == 'softdev'){
    //     router.push({ name: 'hr_employees' });
    // }

    const params = {
        empid: route.query.empid,
    }; 

    await axios.get("api/hr/getEmployeeDetails", { params }).then((res) => {

        addrFlag.value = res.data.employee.addr_flag === 1 ? true : false;
        edit.value = res.data.employee;
        background.value = res.data.background;

        console.log(res.data.background);
        display.value = {
            'empid': res.data.employee.empid,
            'fname': res.data.employee.fname,
            'lname': res.data.employee.lname,
            'mname': res.data.employee.mname,
            'position': res.data.employee.position,
            'address': res.data.employee.address,
            'email': res.data.employee.email,
            'contact_number': res.data.employee.contact_number,
            'unit': res.data.employee.unit,
            'status_str': res.data.employee.status_str,
        };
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
}

const toggleEdit = (tab) => {
    isDisabled.value[tab] = false;
}

const cancelEdit = (tab) => {
    isDisabled.value[tab] = true;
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

function clearError(field) {
    if(error.value[field]){
        error.value[field] = null;
    }
}

const onSubmit = async () => {

    let hasError = false;

    const errorMessage = document.querySelector('.error-message');
    if (errorMessage) {
        hasError = true;
    }

    emptyFields.value.forEach((input, index) => {
        if (input) {
            input.dispatchEvent(new Event('input'));
            const errorMessage = input.nextElementSibling;
            if (errorMessage && errorMessage.classList.contains('error-message')) {
                hasError = true;
            }
        }
    });

    if (hasError) {
        Swal.fire({
            title: 'Warning!',
            text: 'Please fill in required fields.',
            icon: 'warning',
            confirmButtonText: 'OK',
        });
        return;
    }
    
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
                    isDisabled.value[res.data.tab] = true;
                });
            }).catch((e) => {
                error.value.email = e.validation.email;
                error.value.empid = e.validation.empid;

                const obj = Object.keys(e.validation);
                if (obj.length > 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Field Already Taken',
                        text: 'The specified field has already been taken. Please choose a different value.',
                        confirmButtonText: 'Okay',
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Field Already Taken',
                        text: e.validation[obj[0]],
                        confirmButtonText: 'Okay',
                    });
                }
            });
        }
    });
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
        edit.value.site_info = res.data;
    });
};

const course = ref(false);
const formFields = reactive([
    { from: '', to: '', lvl: '', school: '', course: '' }
]);

function schoolLevel(form) {
    console.log(form);
    if (form === 'Tertiary') {
        course.value = true || false;
    } else {
        course.value = false;
    }
}

const addNewField = () => {
    course.value = false;
    formFields.push({ from: '', to: '', lvl: '', school: '', course: '' });
};

const removeField = (index) => {
    formFields.splice(index, 1);
};

const handleSubmitBackground = async () => {

    let hasError = false;

    const errorMessage = document.querySelector('.error-message');
    if (errorMessage) {
        hasError = true;
    }

    emptyFields.value.forEach((input, index) => {
        if (input) {
            input.dispatchEvent(new Event('input'));
            const errorMessage = input.nextElementSibling;
            if (errorMessage && errorMessage.classList.contains('error-message')) {
                hasError = true;
            }
        }
    });

    if (hasError) {
        Swal.fire({
            title: 'Warning!',
            text: 'Please fill in required fields.',
            icon: 'warning',
            confirmButtonText: 'OK',
        });
        return;
    }
    // console.log(formFields);
}

</script>