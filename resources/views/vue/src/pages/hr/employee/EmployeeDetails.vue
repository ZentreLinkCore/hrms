<style>
@import '/public/assets/css/hr/employee_details.css';
</style>

<template>
    <div class="page-content">
        <Spinner :isVisible="isSpinner"/>
        <Toast />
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
                                        <div class="camera-icon cursor-pointer" @click="triggerUpload">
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
                            <li class="ms-3 ps-3 border-start d-flex align-items-center" @click="changeTab('attachment')">
                                <i class="me-1 icon-md mdi mdi-attachment"
                                   :class="{ 'text-primary': currentTab === 'attachment' }">
                                </i>
                                <a class="pt-1px d-none d-md-block nav-link"
                                   :class="{ 'text-primary': currentTab === 'attachment' }" href="#">Attachment</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <!-- Personal Details -->
                    <Loading :isVisible="isLoading" v-if="isLoadingFormSetup === 'info'"/>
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
                                                    <label class="form-label">Empid<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.empid || 'N/A' }}</p>
                                                    <InputMask v-else 
                                                        v-model="edit.empid" 
                                                        :class="[`form-control inline-bottom ${error.empid ? 'is-invalid-value' :'' }`]"
                                                        mask="99999" 
                                                        placeholder="#####" 
                                                        @complete="clearError('empid')" />
                                                    <span v-if="error.empid" class="error-message text-danger">Empid is Required</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Employee Status<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" style="text-transform: capitalize;" v-if="isDisabled.personal">{{ edit.status_str || 'N/A' }}</p>
                                                    <CSelect v-else 
                                                        v-model="edit.status"
                                                        :options="[{value:1, label:'Active'},{value:2, label:'Inactive'},{value:3, label:'Resign'}]"
                                                        :placeholder="'Select Employee Status'"
                                                        :validate="error.status"
                                                        @change="updateStatus()"
                                                        @clear-error="clearError('status')" />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Account Type<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.access_type || 'N/A' }}</p>                                                    
                                                    <CSelect v-else
                                                        v-model="edit.access_type_id"
                                                        :options="options.acctype"
                                                        :placeholder="'Select Account Type'"
                                                        :validate="error.access_type_id"
                                                        @clear-error="clearError('access_type_id')" />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Salutation<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.salutation || 'N/A' }}</p>
                                                    <CSelect v-else
                                                        v-model="edit.salutation"
                                                        :options="['Mr.', 'Ms.', 'Dr.', 'Engr.', 'Attr.', 'Hon.', 'Sec.']"
                                                        :placeholder="'Select Salutation'"
                                                        :validate="error.salutation"
                                                        @clear-error="clearError('salutation')" />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Firstname<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.fname || 'N/A' }}</p>
                                                    <input type="text" v-else 
                                                        v-model="edit.fname" 
                                                        :class="{'is-invalid-value': error.fname, 'inline-bottom': true}" 
                                                        class="form-control"
                                                        placeholder="Enter Firstname"
                                                        @input="clearError('fname')"
                                                    />
                                                    <span v-if="error.fname" class="error-message text-danger">Firstname is Required</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Lastname<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.lname || 'N/A' }}</p>
                                                    <input type="text" v-else 
                                                        v-model="edit.lname" 
                                                        :class="{'is-invalid-value': error.lname, 'inline-bottom': true}" 
                                                        class="form-control"
                                                        placeholder="Enter Lastname"
                                                        @input="clearError('lname')"
                                                    />
                                                    <span v-if="error.lname" class="error-message text-danger">Lastname is Required</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Middlename</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.mname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.mname" class="form-control inline-bottom" v-else placeholder="Middlename">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Suffix</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.suffix || 'N/A' }}</p>
                                                    <CSelect v-else
                                                        :options="['Jr.','Sr.','III','IV','V']"
                                                        v-model="edit.suffix"
                                                        :placeholder="'Select Suffix'" />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Nickname</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.nickname || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.nickname" class="form-control inline-bottom" v-else placeholder="Nickname">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Gender<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.gender || 'N/A' }}</p>
                                                    <CSelect v-else
                                                        v-model="edit.gender"
                                                        :options="['Male','Female']"
                                                        :placeholder="'Select Gender'"
                                                        :validate="error.gender"
                                                        @clear-error="clearError('gender')" />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Birthday<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.bdate || 'N/A' }}</p>
                                                    <v-date-picker v-else style="width: 100% !important;"
                                                        v-model:value="edit.bdate"
                                                        format="YYYY-MM-DD"
                                                        valueType="format"
                                                        placeholder="Select From"
                                                        :inputClass="[`form-control inline-bottom ${error.bdate ? 'is-invalid-value' :'' }`]"
                                                        @change="clearError('bdate')"
                                                    />
                                                    <span v-if="error.bdate" class='text-danger error-message'>Birthday is Required</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Age</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ computedAge }}</p>
                                                    <input type="text" class="form-control inline-bottom" :value="computedAge" disabled v-else placeholder="Age">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Birth Place</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal" disabled>Danao City Hospital</p>
                                                    <input type="text" v-model="edit.birth_place" class="form-control inline-bottom" v-else placeholder="Birth Place">
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Civil Status<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.civil_status || 'N/A' }}</p>
                                                    <CSelect v-else
                                                        v-model="edit.civil_status"
                                                        :options="['Single','Married','Divorced','Separated','Widowed','Annulled']"
                                                        :placeholder="'Select Civil Status'"
                                                        :validate="error.civil_status"
                                                        @clear-error="clearError('civil_status')" />
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Dependents</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.dependents || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.dependents" class="form-control inline-bottom" v-else placeholder="Dependents">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Spouse</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.spouse || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.spouse" class="form-control inline-bottom" v-else placeholder="Spouse">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Nationality<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.nationality_name || 'N/A' }}</p>
                                                    <CSelect v-else
                                                        v-model="edit.nationality"
                                                        :options="options.nationality"
                                                        :placeholder="'Select Nationality'"
                                                        :validate="error.nationality"
                                                        @clear-error="clearError('nationality')" />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Religion<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.religion || 'N/A' }}</p>
                                                    <CSelect v-else
                                                        v-model="edit.religion"
                                                        :options="['Aglipayan','Born Again Christian','Baptism','Roman Catholic','Evangelical','Christian','Iglesia ni Cristo','Islam','Mormon','Protestant','Not Applicable']"
                                                        :placeholder="'Select Religion'"
                                                        :validate="error.religion"
                                                        @clear-error="clearError('religion')" />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Blood Type</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.bloodtype || 'N/A' }}</p>
                                                    <CSelect v-else
                                                        :options="['A','A+','A-','B','B+','B-','AB','AB+','AB-','O','O+','O-']"
                                                        v-model="edit.bloodtype"
                                                        :placeholder="'Blood Type'" />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Height</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.height || 'N/A' }}</p>
                                                    <div class="d-flex" v-else>
                                                        <CSelect class="w-50 me-2"
                                                            v-model="edit.height_ft"
                                                            :options="['1ft','2ft','3ft','4ft','5ft','6ft','7ft','8ft','9ft','10ft']"
                                                            :placeholder="'--Ft--'" />
                                                        <CSelect class="w-50"
                                                            v-model="edit.height_inch"
                                                            :options="['0inch','1inch','2inch','3inch','4inch','5inch','6inch','7inch','8inch','9inch','10inch','11inch']"
                                                            :placeholder="'--In--'" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Weight</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.weight || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.weight" class="form-control inline-bottom" v-else placeholder="Weight">
                                                </div>
                                            </div>
                                            <h4 class="card-title mt-3">Contact Information</h4>
                                            <div class="col-md-12 mb-2" v-if="isDisabled.personal" disabled>
                                                <div class="form-group">
                                                    <label class="form-label">Current Address<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.address || 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-2" v-else>
                                                <div class="row">
                                                    <p class="mb-2">Current Address</p>
                                                    <div :class="[field.class, 'mb-2']" v-for="(field, index) in current_address" :key="index">
                                                        <div class="form-group">
                                                            <label class="form-label">{{ field.label }}<span class="text-danger"> *</span></label>
                                                            <input type="text"
                                                                v-model="edit[field.model]" 
                                                                :class="{'is-invalid-value': error[field.model], 'inline-bottom': true}" 
                                                                class="form-control"
                                                                :placeholder="field.placeholder"
                                                                @input="clearError(field.model)"
                                                            />
                                                            <span v-if="error[field.model]" class="error-message text-danger">{{ field.requiredMessage }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="address" v-model="addrFlag" @change="resetError(addrFlag)"/>
                                                            <label class="form-check-label"> Same With Permanent Address </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-2" v-if="!addrFlag">
                                                        <p class="mb-2">Permanent Address</p>
                                                        <div class="row">
                                                            <div :class="[field.class, 'mb-2']" v-for="(field, index) in permanent_address" :key="index">
                                                                <div class="form-group">
                                                                    <label class="form-label">{{ field.label }}<span class="text-danger"> *</span></label>
                                                                    <input type="text"
                                                                        :ref="(el) => { emptyFields[index] = el }"
                                                                        v-model="edit[field.model]" 
                                                                        :class="{'is-invalid-value': error[field.model], 'inline-bottom': true}" 
                                                                        class="form-control"
                                                                        :placeholder="field.placeholder"
                                                                        @input="clearError(field.model)"
                                                                    />
                                                                    <span v-if="error[field.model]" class="error-message text-danger">{{ field.requiredMessage }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Email<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.email || 'N/A'}}</p>
                                                    <input v-else
                                                        type="text" 
                                                        name="name"
                                                        v-model="edit.email" 
                                                        :class="{'is-invalid-value': error.email, 'inline-bottom': true}"
                                                        class="form-control" 
                                                        placeholder="Enter Email Address" 
                                                        @input="clearError('email')"
                                                    />
                                                    <span v-if="error.email" class="error-message text-danger">{{ error.email }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Contact Number<span class="text-danger"> *</span></label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.contact_number || 'N/A' }}</p>
                                                    <InputMask v-else 
                                                        v-model="edit.contact_number" 
                                                        :class="[`form-control inline-bottom ${error.contact_number ? 'is-invalid-value' :'' }`]"
                                                        mask="99999999999" 
                                                        placeholder="09123456789" 
                                                        @complete="clearError('contact_number')" />
                                                    <span v-if="error.contact_number" class="error-message text-danger">Contact Number is Required</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Contact Person</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.personal">{{ edit.emergency_name || 'N/A' }}</p>
                                                    <input type="text" v-model="edit.emergency_name" class="form-control inline-bottom" v-else>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-group">
                                                    <label class="form-label">Emergency Contact No.</label>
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
                                            <label class="form-label">TIN<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.tin_no || 'N/A' }}</p>
                                            <InputMask v-else 
                                                v-model="edit.tin_no" 
                                                :class="[`form-control inline-bottom ${error.tin_no ? 'is-invalid-value' :'' }`]"
                                                mask="999-999-999" 
                                                placeholder="123-456-789" 
                                                @complete="clearError('tin_no')" />
                                            <span v-if="error.tin_no" class="error-message text-danger">TIN Number is Required</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.tin_date || 'N/A' }}</p>
                                            <v-date-picker v-else style="width: 100% !important;"
                                                v-model:value="edit.tin_date"
                                                format="YYYY-MM-DD"
                                                valueType="format"
                                                placeholder="Select From"
                                                :inputClass="'form-control inline-bottom'"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">SSS<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.sss_no || 'N/A' }}</p>
                                            <InputMask v-else 
                                                v-model="edit.sss_no" 
                                                :class="[`form-control inline-bottom ${error.sss_no ? 'is-invalid-value' :'' }`]"
                                                mask="99-9999999-9" 
                                                placeholder="12-3456789-1" 
                                                @complete="clearError('sss_no')" />
                                            <span v-if="error.sss_no" class="error-message text-danger">SSS Number is Required</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.sss_date || 'N/A' }}</p>
                                            <v-date-picker v-else style="width: 100% !important;"
                                                v-model:value="edit.sss_date"
                                                format="YYYY-MM-DD"
                                                valueType="format"
                                                placeholder="Select From"
                                                :inputClass="'form-control inline-bottom'"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Pag-Ibig<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.hdmf_no || 'N/A' }}</p>
                                            <InputMask v-else 
                                                v-model="edit.hdmf_no" 
                                                :class="[`form-control inline-bottom ${error.hdmf_no ? 'is-invalid-value' :'' }`]"
                                                mask="9999-9999-9999" 
                                                placeholder="1234-1234-1234" 
                                                @complete="clearError('hdmf_no')" />
                                            <span v-if="error.hdmf_no" class="error-message text-danger">Pag-Ibig Number is Required</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.pag_ibig_date || 'N/A' }}</p>
                                            <v-date-picker v-else style="width: 100% !important;"
                                                v-model:value="edit.pag_ibig_date"
                                                format="YYYY-MM-DD"
                                                valueType="format"
                                                placeholder="Select From"
                                                :inputClass="'form-control inline-bottom'"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Philhealth<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.philhealth_no || 'N/A' }}</p>
                                            <InputMask v-else 
                                                v-model="edit.philhealth_no" 
                                                :class="[`form-control inline-bottom ${error.philhealth_no ? 'is-invalid-value' :'' }`]"
                                                mask="9999-9999-9999" 
                                                placeholder="1234-1234-1234" 
                                                @complete="clearError('philhealth_no')" />
                                            <span v-if="error.philhealth_no" class="error-message text-danger">Philhealth Number is Required</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Member Since</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.philhealth_date || 'N/A' }}</p>
                                            <v-date-picker v-else style="width: 100% !important;"
                                                v-model:value="edit.philhealth_date"
                                                format="YYYY-MM-DD"
                                                valueType="format"
                                                placeholder="Select From"
                                                :inputClass="'form-control inline-bottom'"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Bank<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.banktype || 'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.bankid"
                                                :options="options.banktypes"
                                                :placeholder="'Select Bank'"
                                                :validate="error.bankid"
                                                @clear-error="clearError('bank_name')" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Bank Account No.<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.bank_acc_no || 'N/A' }}</p>    
                                            <InputMask v-else 
                                                v-model="edit.bank_acc_no" 
                                                :class="[`form-control inline-bottom ${error.bank_acc_no ? 'is-invalid-value' :'' }`]"
                                                mask="9999-9999-99" 
                                                placeholder="1234-1234-12" 
                                                @complete="clearError('bank_acc_no')" />
                                            <span v-if="error.bank_acc_no" class="error-message text-danger">Bank Account Number is Required</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">PRC License</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.prc_licence || 'N/A' }}</p>
                                            <InputMask v-else 
                                                v-model="edit.prc_licence" 
                                                class="form-control inline-bottom"
                                                mask="9999999" 
                                                placeholder="1234567" />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Driver's License</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.driver_licence || 'N/A' }}</p>
                                            <InputMask v-else 
                                                v-model="edit.driver_licence" 
                                                class="form-control inline-bottom"
                                                mask="aaaa-9999999" 
                                                placeholder="AABB-CCDDDDD" />
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Passport Number</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.id_numbers">{{ edit.passport || 'N/A' }}</p>
                                            <InputMask v-else 
                                                v-model="edit.passport" 
                                                class="form-control inline-bottom"
                                                mask="a99999999" 
                                                placeholder="L12345678" />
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
                                            <label class="form-label">Classification<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.unit || 'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.unit_id"
                                                :options="options.classification" 
                                                :placeholder="'Select Classification'"
                                                :validate="error.unit_id"
                                                @change="changeUnit(edit.unit_id)"
                                                @clear-error="clearError('unit_id')" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Position<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.position || 'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.pos_id"
                                                :options="options.position" 
                                                :placeholder="'Select Position'"
                                                :validate="error.pos_id"
                                                @clear-error="clearError('pos_id')" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Head</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.head || 'N/A' }}</p>
                                            <input type="text" v-model="edit.head" class="form-control inline-bottom" v-else placeholder="Head" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Employment Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.emptype || 'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.emptype_id"
                                                :options="options.empstat" 
                                                :placeholder="'Select Type'"
                                                :validate="error.emptype_id"
                                                @clear-error="clearError('emptype_id')" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Job Level<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.joblvltype || 'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.idlvl"
                                                :options="options.joblvl"
                                                :placeholder="'Select Job Level'"
                                                :validate="error.idlvl"
                                                @clear-error="clearError('idlvl')" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Work Shift<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.wshift || 'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.wshift_id"
                                                :options="options.wshift"
                                                :placeholder="'Select Work Shift'"
                                                :validate="error.wshift_id"
                                                @clear-error="clearError('wshift_id')" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Labor Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.labortype || 'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.laborid"
                                                :options="options.labortypes"
                                                :placeholder="'Select Labor'"
                                                :validate="error.laborid"
                                                @clear-error="clearError('laborid')" />                                         
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Shift Type<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.wshifttype ||'N/A' }}</p>
                                            <CSelect v-else
                                                v-model="edit.wshifttype_id"
                                                :options="options.shifttype"
                                                :placeholder="'Select Shift Type'"
                                                :validate="error.wshifttype_id"
                                                @clear-error="clearError('wshifttype_id')" />
                                        </div>
                                    </div>
                                    <div :class="edit.status == 3 ? 'col-md-4' : 'col-md-6'" class="mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Hire Date<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.hire_date || 'N/A' }}</p>
                                            <v-date-picker v-else style="width: 100% !important;"
                                                v-model:value="edit.hire_date"
                                                format="YYYY-MM-DD"
                                                valueType="format"
                                                placeholder="Select From"
                                                :inputClass="[`form-control inline-bottom ${error.hire_date ? 'is-invalid-value' :'' }`]"
                                            />
                                            <span v-if="error.hire_date" class='text-danger error-message'>{{ error.hire_date }}</span>
                                        </div>
                                    </div>
                                    <div :class="edit.status == 3 ? 'col-md-4' : 'col-md-6'" class="mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Regularization Date<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.regular_date || 'N/A' }}</p>
                                            <v-date-picker v-else style="width: 100% !important;"
                                                v-model:value="edit.regular_date"
                                                format="YYYY-MM-DD"
                                                valueType="format"
                                                placeholder="Select Regularization Date"
                                                :inputClass="[`form-control inline-bottom ${error.regular_date ? 'is-invalid-value' :'' }`]"
                                            />
                                            <span v-if="error.regular_date" class='text-danger error-message'>{{ error.regular_date }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2" v-if="edit.status == 3">
                                        <div class="form-group">
                                            <label class="form-label">Separation Date</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.separation_date || 'N/A' }}</p>
                                            <v-date-picker v-else style="width: 100% !important;"
                                                v-model:value="edit.separation_date"
                                                format="YYYY-MM-DD"
                                                valueType="format"
                                                placeholder="Select Separation Date"
                                                inputClass="form-control inline-bottom"
                                            />
                                        </div>
                                    </div>
                                    <h4 class="card-title mt-3">Company Location</h4>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Company<span class="text-danger"> *</span></label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.site_info.name }}</p>
                                            <CSelect v-else
                                                v-model="edit.site"
                                                :options="options.site"
                                                :placeholder="'Select Site'"
                                                :validate="error.site"
                                                @change="changeSite(edit.site)"
                                                @clear-error="clearError('site')" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Region</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.site_info.regDesc }}</p>
                                            <input type="text" v-model="edit.site_info.regDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="Region" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Province</label>
                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="isDisabled.assignment">{{ edit.site_info.provDesc }}</p>
                                            <input type="text" v-model="edit.site_info.provDesc" class="form-control inline-bottom" value="N/A" v-else placeholder="Province" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">City/Municipality</label>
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
                            <div class="d-flex justify-content-end">
                                <div class="dropdown">
                                    <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEdit('compensation')">
                                            <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                            <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                    </div>
                                </div>
                            </div>
                                <div class="row mt-3" v-if="isDisabled.compensation">
                                    <div class="col-md-12">
                                        <div class="card" style="background-color: var(--bs-card-box) !important; border: 1px solid #ccc;">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h4 class="card-title mb-4">Compensation</h4>
                                                    </div>
                                                    <div>
                                                        <span class="badge bg-success cursor-pointer" @click="togglePasswordVisibility('salaryhistory')">Show Salary History</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Salary</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.salary }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Effective Date</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ format(new Date(edit.salary_effective_date), 'MMMM d, yyyy') }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Paygroup</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.paygrp }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Remaining Period</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.remaining_period }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Service Charge</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.sc_stat == 1 ? 'Active' : 'Inactive' }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">CBA</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.cba || 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Days in a Month</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.daysmonth }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Release Through</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.payrelease }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Basic Pay</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.basicpay }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Absences</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.absences }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Lates</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.lates }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-muted mb-2">Undertime</p>
                                                        <p class="text-muted fw-medium mb-2 bottom-border">{{ edit.undertime }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="card" style="background-color: var(--bs-card-box) !important; border: 1px solid #ccc;">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h4 class="card-title mb-4">Manual Compensation</h4>
                                                    </div>
                                                </div>
                                                <div class="ms-1">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="card" style="border: 1px solid #ccc;">
                                                                <div class="card-body">
                                                                    <div class="ms-1">
                                                                        <p class="text-muted fw-medium mb-2">SSS: {{ edit.sss_type }}</p>
                                                                        <p class="text-muted fw-medium mb-2">Period: {{ edit.sss_period_type ? edit.sss_period_type : 'No Deduction' }}</p>
                                                                        <p class="text-muted fw-medium mb-2">SSS Amount: {{ isNaN(Number(edit.sss_amount)) ? '0.00' : Number(edit.sss_amount).toFixed(2) }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="card" style="border: 1px solid #ccc;">
                                                                <div class="card-body">
                                                                    <div class="ms-1">
                                                                        <p class="text-muted fw-medium mb-2">Pag-ibig: {{ edit.ibig_type }}</p>
                                                                        <p class="text-muted fw-medium mb-2">Period: {{ edit.ibig_period_type ? edit.ibig_period_type : 'No Deduction' }}</p>
                                                                        <p class="text-muted fw-medium mb-2">Pag-ibig Amount: {{ isNaN(Number(edit.ibig_amount)) ? '0.00' : Number(edit.ibig_amount).toFixed(2) }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="card" style="border: 1px solid #ccc;">
                                                                <div class="card-body">
                                                                    <div class="ms-1">
                                                                        <p class="text-muted fw-medium mb-2">Philhealth: {{ edit.philhealth_type }}</p>
                                                                        <p class="text-muted fw-medium mb-2">Period: {{ edit.philhealth_period_type ? edit.philhealth_period_type : 'No Deduction' }}</p>
                                                                        <p class="text-muted fw-medium mb-2">Philhealth Amount: {{ isNaN(Number(edit.philhealth_amount)) ? '0.00' : Number(edit.philhealth_amount).toFixed(2) }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="card" style="border: 1px solid #ccc;">
                                                                <div class="card-body">
                                                                    <div class="ms-1">
                                                                        <p class="text-muted fw-medium mb-2">Internal Revenue: {{ edit.internal_revenue }}</p>
                                                                        <p class="text-muted fw-medium mb-2">Period: {{ edit.internal_revenue_period_type ? edit.internal_revenue_period_type : 'Is Deducted' }}</p>
                                                                        <p class="text-muted fw-medium mb-2">With Previous Employer: {{ edit.prev_employer == 1 ? 'Yes' : 'No'}}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <form @submit.prevent="onSubmit" v-if="!isDisabled.compensation">
                                    <h4 class="card-title">Compensation</h4>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <label class="form-label">Salary<span class="text-danger"> *</span></label>
                                                <div class="input-icon-right">
                                                    <InputNumber v-if="showSalary" 
                                                        v-model="edit.salary"
                                                        inputClass="form-control inline-bottom"
                                                        :minFractionDigits="2" 
                                                        :maxFractionDigits="5" fluid
                                                    />
                                                    <input v-else type="password" v-model="edit.salary" class="inline-bottom form-control" disabled/>
                                                    <i :class="`icon-lg mdi ${showSalary ? 'mdi-eye' : 'mdi-eye-off'}`" @click="togglePasswordVisibility('updatesalaryhistor')"></i>
                                                </div>
                                                <span v-if="error.salary" class="error-message text-danger">Salary is Required</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <label class="form-label">Effective Date</label>
                                                <v-date-picker style="width: 100% !important;"
                                                    v-model:value="edit.salary_effective_date"
                                                    format="YYYY-MM-DD"
                                                    valueType="format"
                                                    placeholder="Select Effective Date"
                                                    inputClass="form-control inline-bottom"
                                                />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <p>Pay Group <span class="text-danger"> *</span></p>
                                                <CSelect
                                                    v-model="edit.idpaygrp"
                                                    :options="options.paygrp"
                                                    :placeholder="'Select Employee Status'"
                                                    :validate="error.idpaygrp"
                                                    @clear-error="clearError('idpaygrp')" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <p>With Service Charge</p>
                                                <div class="mt-2">
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" v-model="edit.sc_stat" class="form-check-input" name="service_charge" value="1">
                                                        <p>Active</p>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" v-model="edit.sc_stat" class="form-check-input" name="service_charge" value="0">
                                                        <p>Inactive</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <p>CBA</p>
                                                    <CSelect
                                                        v-model="edit.cba"
                                                        :options="['Non Member', 'Member', 'Agency Paying', 'Confi']"
                                                        :placeholder="'Select CBA'" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <p>Release Through <span class="text-danger"> *</span></p>
                                                <CSelect
                                                    v-model="edit.payrelease"
                                                    :options="['Bank', 'Cash']"
                                                    :placeholder="'Select Type'"
                                                    :validate="error.payrelease"
                                                    @clear-error="clearError('payrelease')" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <p>Basic Pay</p>
                                                <CSelect
                                                    v-model="edit.idbasicpay"
                                                    :options="options.paytypes"
                                                    :placeholder="'Select Type'" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <p>Absences</p>
                                                <CSelect
                                                    v-model="edit.idabsences"
                                                    :options="options.paytypes"
                                                    :placeholder="'Select Type'" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <p>Lates</p>
                                                <CSelect
                                                    v-model="edit.idlates"
                                                    :options="options.paytypes"
                                                    :placeholder="'Select Type'" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <p>Undertime</p>
                                                <CSelect
                                                    v-model="edit.idundertime"
                                                    :options="options.paytypes"
                                                    :placeholder="'Select Type'" />
                                            </div>
                                        </div>
                                    </div>
                                    <h4 class="card-title mt-3">Manual Compensation</h4>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex justify-content-between gap-3">
                                                <div class="flex-grow-1">
                                                    <p>SSS</p>
                                                    <CSelect
                                                        v-model="edit.sss_type_id"
                                                        :options="options.govtypes"
                                                        :placeholder="'Select Type'" />
                                                </div>
                                                <div>
                                                    <p>Period</p>
                                                    <div class="d-flex gap-3 mt-3">
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.sss_type_arr" class="form-check-input" id="check1HSSS" value="1">
                                                            <label class="form-check-label" for="check1HSSS">1H</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.sss_type_arr" class="form-check-input" id="check2HSSS" value="2">
                                                            <label class="form-check-label" for="check2HSSS">2H</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">SSS Amount</label>
                                            <InputNumber :disabled="edit.sss_type_id !== 4"
                                                v-model="edit.sss_amount"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex justify-content-between gap-3">
                                                <div class="flex-grow-1">
                                                    <p>Pag-ibig</p>
                                                    <CSelect
                                                        v-model="edit.ibig_type_id"
                                                        :options="options.govtypes"
                                                        :placeholder="'Select Type'" />
                                                </div>
                                                <div>
                                                    <p>Period</p>
                                                    <div class="d-flex gap-3 mt-3">
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.ibig_type_arr" class="form-check-input" id="check1HIbig" value="1">
                                                            <label class="form-check-label" for="check1HIbig">1H</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.ibig_type_arr" class="form-check-input" id="check2HIbig" value="2">
                                                            <label class="form-check-label" for="check2HIbig">2H</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Pag-ibig Amount</label>
                                            <InputNumber :disabled="edit.ibig_type_id !== 4"
                                                v-model="edit.ibig_amount"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex justify-content-between gap-3">
                                                <div class="flex-grow-1">
                                                    <p>Philhealth</p>
                                                    <CSelect
                                                        v-model="edit.philhealth_type_id"
                                                        :options="options.govtypes"
                                                        :placeholder="'Select Type'" />
                                                </div>
                                                <div>
                                                    <p>Period</p>
                                                    <div class="d-flex gap-3 mt-3">
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.philhealth_type_arr" class="form-check-input" id="check1HPH" value="1">
                                                            <label class="form-check-label" for="check1HPH">1H</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.philhealth_type_arr" class="form-check-input" id="check2HPH" value="2">
                                                            <label class="form-check-label" for="check2HPH">2H</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Philhealth Amount</label>
                                            <InputNumber :disabled="edit.philhealth_type_id !== 4"
                                                v-model="edit.philhealth_amount"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex justify-content-between gap-3">
                                                <div class="flex-grow-1">
                                                    <p>Internal Revenue</p>
                                                    <CSelect
                                                        v-model="edit.internal_revenue"
                                                        :options="['Table-Based', 'Annualized']"
                                                        :placeholder="'Select Type'" />
                                                </div>
                                                <div>
                                                    <p>Period</p>
                                                    <div class="d-flex gap-3 mt-3">
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.internal_revenue_type_arr" class="form-check-input" id="check1HIR" value="1">
                                                            <label class="form-check-label" for="check1HIR">1H</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" v-model="edit.internal_revenue_type_arr" class="form-check-input" id="check2HIR" value="2">
                                                            <label class="form-check-label" for="check2HIR">2H</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">With Previous Employer</label>
                                            <div class="d-flex">
                                                <div class="form-check mt-2 me-4">
                                                    <input type="checkbox" class="form-check-input" v-model="checkPrevEmployer" @change="showModal('prevEmployer')">
                                                    <p>Yes</p>
                                                </div>
                                                <div class="mt-2" v-if="edit.prev_employer === 1">
                                                    <span class="badge bg-success cursor-pointer" @click="showModal('updatePrevEmployer')">Show Previous Employer</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="!isDisabled.compensation" class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                        <button type="button" class="btn btn-danger" @click="cancelEdit('compensation')">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                        </div>
                    </div>

                    <!-- Benefits -->
                    <div v-if="currentTab === 'benefits'" class="tab-content p-4">
                        <div class="tab-pane active show" id="team-tab" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title">Allowances</h4>
                                </div>
                                <div>
                                    <span class="badge bg-success cursor-pointer" @click="showModal('allowances')">Add Allowances</span>
                                </div>
                            </div>
                            <div class="row mb-4" v-if="Array.isArray(allowances) && allowances.length > 0">
                                <div class="col-md-4" v-for="(form, index) in allowances" :key="index">
                                    <div class="card" style="border: 1px solid #ccc;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <label class="fs-11px fw-bolder mb-0 text-uppercase">Non-Taxable:</label>
                                                <div class="dropdown">
                                                    <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal icon-lg text-secondary pb-3px"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="removeBenefitsAndLeaves('allowance', form.id)"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash icon-sm me-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-2 14H7L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><line x1="9" y1="3" x2="15" y2="3"></line><line x1="10" y1="3" x2="10" y2="6"></line><line x1="14" y1="3" x2="14" y2="6"></line></svg> <span class="">Delete</span></a>
                                                        <a class="dropdown-item d-flex align-items-center" id="allowance" href="javascript:;" @click="showModal('updateallowance', form.id)"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-git-branch icon-sm me-2"><line x1="6" y1="3" x2="6" y2="15"></line><circle cx="18" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><path d="M18 9a9 9 0 0 1-9 9"></path></svg> <span class="">Update</span></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-secondary">{{ form.type }}</p>
                                            <div class="mt-1">
                                                <label class="fs-11px fw-bolder mb-0 text-uppercase">Method:</label>
                                                <p class="text-secondary">{{ form.method }}</p>
                                            </div>
                                            <div class="mt-1">
                                                <label class="fs-11px fw-bolder mb-0 text-uppercase">Amount:</label>
                                                <p class="text-secondary">{{ formatAmount(form.amount) }}</p>
                                            </div>
                                            <div class="mt-1">
                                                <label class="fs-11px fw-bolder mb-0 text-uppercase">Period:</label>
                                                <p class="text-secondary">{{ form.period || 'Not Set' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else>
                                <p class="text-center text-muted">No records found for Allowances.</p>
                            </div>
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title">Leaves Entitlement</h4>
                                </div>
                                <div>
                                    <span class="badge bg-success cursor-pointer" @click="showModal('leaves')">Add Leaves</span>
                                </div>
                            </div>
                            <div class="row" v-if="Array.isArray(leaves) && leaves.length > 0">
                                <div class="col-md-4" v-for="(form, index) in leaves" :key="index">
                                    <div class="card" style="border: 1px solid #ccc;">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-end mb-1">
                                                <div class="dropdown">
                                                    <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal icon-lg text-secondary pb-3px"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="removeBenefitsAndLeaves('leaves', form.id)"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash icon-sm me-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-2 14H7L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><line x1="9" y1="3" x2="15" y2="3"></line><line x1="10" y1="3" x2="10" y2="6"></line><line x1="14" y1="3" x2="14" y2="6"></line></svg> <span class="">Delete</span></a>
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="showModal('updateleaves', form.id)"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-git-branch icon-sm me-2"><line x1="6" y1="3" x2="6" y2="15"></line><circle cx="18" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><path d="M18 9a9 9 0 0 1-9 9"></path></svg> <span class="">Update</span></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ms-1">
                                                <h4 class="card-title text-center" style="font-size: 15px;">{{ form.leavetype }}</h4>
                                                <p class="text-center" style="font-weight:bold; font-size: 35px;">{{ form.balance }}</p>
                                                <p class="text-center mb-3" style="font-size: 15px;">Days Available</p>
                                                <p class="text-muted fw-medium mb-2">Used(Day/s): {{ form.used }}</p>
                                                <p class="text-muted fw-medium mb-2">Pending(Day/s): {{ form.pending }}</p>
                                                <p class="text-muted fw-medium mb-2">Entitlement(Day/s): {{ form.entitle }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else>
                                <p class="text-center text-muted">No records found for Leave Entitlements.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Attachment -->
                    <div v-if="currentTab === 'attachment'" class="tab-content p-4">
                        <div class="tab-pane active show" id="team-tab" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 align-items-start">
                                    <h4 class="card-title">Attachments</h4>
                                </div>
                            </div>
                            <form @submit.prevent="uploadDocument">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Document Type</label>
                                                <CSelect 
                                                    v-model="uploadattachments.doctype"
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
                                                    :placeholder="'Select Document Type'" 
                                                />
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Filename</label>
                                                <input class="form-control" type="file" id="formFile" ref="fileInput" accept="application/pdf"  @change="handleFileUpload">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <button type="submit" class="btn btn-primary btn-icon-text">
                                        Upload
                                    </button>
                                </div>
                            </form>
                            <div class="table-responsive w-100 mb-3">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Document Type</th>
                                            <th>Filename</th>
                                            <th class="text-center">Date Upload</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="Array.isArray(attachments.data) && attachments.data.length > 0">
                                        <tr v-for="(form, index) in attachments.data" :key="index">
                                            <td>{{ index+1 }}</td>
                                            <td>{{ form.doc_type }}</td>
                                            <td>
                                                <a :href="`/attachments/${form.filename}`" class="nav-link text-body">
                                                    <span class="mdi mdi-file-outline"></span>
                                                    {{ form.filename }}
                                                </a>
                                            </td>
                                            <td class="text-center">{{ format(new Date(form.created_at), 'yyyy-mm-dd') }}</td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-xs" @click="removeAttachment(form.id)">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                <p class="text-center text-muted">No records found for Attachments.</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <Pagination
                                :data="{ from: attachments.from ?? 0, to: attachments.to ?? 0, total: attachments.total ?? 0 }"
                                :currentPage="attachments.current_page ?? 1"
                                :totalPages="attachments.last_page ?? 1"
                                :limit="3"
                                @page-changed="changePage"
                            />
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
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="showModal('education')">
                                        <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Update</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                        <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                </div>
                            </div>
                        </div>
                        <div v-if="Array.isArray(display.education) && display.education.length > 0">
                            <ul class="list-unstyled work-activity mb-0" v-for="(field, index) in display.education" :key="index">
                                <li class="work-item pb-3" :data-date="field.from + '-' + field.to.toString().slice(-2)">
                                    <h6 class="mb-2">{{ field.lvl }} – Graduated</h6>
                                    <p>{{ field.school }}</p>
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
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="showModal('experience')">
                                        <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Update</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                        <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                </div>
                            </div>
                        </div>
                        <div v-if="Array.isArray(display.experience) && display.experience.length > 0">
                            <ul class="list-unstyled work-activity mb-0" v-for="(field, index) in display.experience" :key="index">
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

        <div class="modal fade" id="salaryHistoryModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Salary History</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup === 'bg'"/>
                        <div class="table-responsive">
                            <table class="table table-compressed">
                                <thead>
                                    <tr>
                                        <th class="text-center">Amount</th>
                                        <th class="text-center">Effective Date</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(form, index) in salhis" :key="index">
                                        <td>{{ isNaN(Number(form.amount)) ? '0.00' : Number(form.amount).toFixed(2) }}</td>
                                        <td>{{ format(new Date(form.effective_date), 'MMMM d, yyyy') }}</td>
                                        <td><span :class="`badge ${ form.status == 'Current' ? 'bg-success' : form.status == 'Pending' ? 'bg-info' : 'bg-secondary' }`">{{ form.status }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="click" class="btn btn-primary btn-icon-text" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="prevEmployerModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Previous Employer Info</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup === 'bg'"/>
                        <div class="row">
                            <div class="col-md-8 mb-2">
                                <p>Employer Name</p>
                                <input type="text" v-model="prev.employer" class="form-control inline-bottom">
                            </div>
                            <div class="col-md-4 mb-2">
                                <p>TIN ID</p>
                                <InputMask
                                    v-model="prev.tin" 
                                    class="form-control inline-bottom"
                                    mask="999-999-999" 
                                    placeholder="123-456-789" />
                            </div>
                            <div class="col-md-8 mb-2">
                                <p>Registered Address</p>
                                <input type="text" v-model="prev.registered_address" class="form-control inline-bottom">
                            </div>
                            <div class="col-md-4 mb-2">
                                <p>Zip Code</p>
                                <input type="text" v-model="prev.zip_code" class="form-control inline-bottom">
                            </div>
                        </div>

                        <div class="table-responsive mt-3">
                            <table class="table table-compressed">
                                <thead>
                                    <tr>
                                        <th style="text-align:center"> Gross<br>Income </th>
                                        <th style="text-align:center"> Taxable<br>Income </th>
                                        <th style="text-align:center"> Non-Taxable<br>Income </th>
                                        <th style="text-align:center"> Additional<br>Exclusion </th>
                                        <th style="text-align:center"> 13th Month<br>Pay </th>
                                        <th style="text-align:center"> De Minimis<br>Benefits </th>
                                        <th style="text-align:center"> Tax<br>Withheld </th>
                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    <tr>
                                        <td>
                                            <InputNumber
                                                v-model="prev.gross"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </td>
                                        <td>
                                            <InputNumber
                                                v-model="prev.taxable"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </td>
                                        <td>
                                            <InputNumber
                                                v-model="prev.nontax"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </td>
                                        <td>
                                            <InputNumber
                                                v-model="prev.additional"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </td>
                                        <td>
                                            <InputNumber
                                                v-model="prev.month13th"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </td>
                                        <td>
                                            <InputNumber
                                                v-model="prev.deminimis"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </td>
                                        <td>
                                            <InputNumber
                                                v-model="prev.taxwithheld"
                                                inputClass="form-control inline-bottom"
                                                :minFractionDigits="2" 
                                                :maxFractionDigits="5" fluid
                                            />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="click" class="btn btn-primary btn-icon-text" @click="confirmPrevEmployer">
                            Confirm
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
                                    v-model="addbenefits.idtype"
                                    :options="options.allowances || []"
                                    :placeholder="'Select Allowance'"
                                    :validate="error.idtype"
                                    @clear-error="clearError('idtype')" />
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <span>Method</span>
                                <CSelect
                                    v-model="addbenefits.idmethod"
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
                                    v-model="addbenefits.amount"
                                    :inputClass="[`form-control text-end inline-bottom ${error.amount ? 'is-invalid-value' :'' }`]"
                                    :minFractionDigits="2" 
                                    :maxFractionDigits="5" fluid
                                    @input="clearError('allowance_amount')"
                                />
                                <span v-if="error.amount" class="error-message text-danger">{{ error.amount }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p>Period</p>
                            <div class="d-flex gap-3 mt-3">
                                <div class="form-check">
                                    <input type="checkbox" v-model="addbenefits.period" class="form-check-input" id="check1H" value="1">
                                    <label class="form-check-label" for="check1HIR">1H</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" v-model="addbenefits.period" class="form-check-input" id="check2H" value="2">
                                    <label class="form-check-label" for="check2HIR">2H</label>
                                </div>
                                <span v-if="error.period" class="error-message text-danger">{{ error.period }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitBenefitsAndLeaves('allowance')">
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
                    <Loading :isVisible="isLoading" v-if="isLoadingFormSetup === 'bg'"/>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <span>Non-Taxable</span>
                                <CSelect
                                    v-model="updateAllowance.idtype"
                                    :options="options.allowances || []"
                                    :placeholder="'Select Allowance'"
                                    :validate="error.idtype"
                                    @clear-error="clearError('idtype')" />
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <span>Method</span>
                                <CSelect
                                    v-model="updateAllowance.idmethod"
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
                                    v-model="updateAllowance.amount"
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
                                    <input type="checkbox" v-model="updateAllowance.period" class="form-check-input" id="check1H" value="1">
                                    <label class="form-check-label" for="check1HIR">1H</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" v-model="updateAllowance.period" class="form-check-input" id="check2H" value="2">
                                    <label class="form-check-label" for="check2HIR">2H</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleUpdateBenefitsAndLeaves('allowance')">
                        Submit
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
                                        v-model="addleaves.idleave"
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
                                        v-model="addleaves.entitle"
                                        :class="[`form-control text-end inline-bottom ${error.entitle ? 'is-invalid-value' :'' }`]"
                                        @input="clearError('entitle')"
                                    />
                                    <span v-if="error.entitle" class="error-message text-danger">{{ error.entitle }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitBenefitsAndLeaves('leaves')">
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
                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup === 'bg'"/>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <div class="form-group">
                                    <span>Leave types</span>
                                    <CSelect
                                        v-model="updateLeaves.idleave"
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
                                        v-model="updateLeaves.entitle"
                                        :class="[`form-control text-end inline-bottom ${error.entitle ? 'is-invalid-value' :'' }`]"
                                        @input="clearError('entitle')"
                                    />
                                    <span v-if="error.entitle" class="error-message text-danger">{{ error.entitle }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleUpdateBenefitsAndLeaves('leaves')">
                            Update
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="educationalModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Educational Background</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup === 'bg'"/>
                        <div class="mb-2" v-if="Array.isArray(background.education)">
                            <div class="row" v-for="(form, index) in background.education" :key="index">
                                <div class="col-md-7 mb-2">
                                    <div class="d-flex">
                                        <div class="me-4">
                                            <label class="form-label">From</label>
                                            <v-date-picker style="width: 100% !important;"
                                                v-model:value="form.from"
                                                type="year"
                                                format="YYYY"
                                                valueType="format"
                                                placeholder="Select From"
                                                :inputClass="[`form-control inline-bottom ${error[index]?.from ? 'is-invalid-value' :'' }`]"
                                                @change="clearFieldError('from', index)"
                                            />
                                            <span v-if="error[index]?.from" class="text-danger">{{ error[index].from }}</span>
                                        </div>
                                        <div>
                                            <label class="form-label">To</label>
                                            <v-date-picker style="width: 100% !important;"
                                                v-model:value="form.to"
                                                type="year"
                                                format="YYYY"
                                                valueType="format"
                                                placeholder="Select To"
                                                :inputClass="[`form-control inline-bottom ${error[index]?.to ? 'is-invalid-value' :'' }`]"
                                                @change="clearFieldError('to', index)"
                                            />
                                            <span v-if="error[index]?.to" class="text-danger">{{ error[index].to }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 mb-2">
                                    <label class="form-label">School Level<span class="text-danger"> *</span></label>
                                    <CSelect v-model="form.lvl"
                                        :options="['Primary','Secondary','Tertiary']"
                                        :placeholder="'Select School Level'"
                                        :validate="error[index]?.lvl" />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">School<span class="text-danger"> *</span></label>
                                    <div class="form-group">
                                        <input type="text" 
                                            v-model="form.school" 
                                            placeholder="Enter School Name"
                                            class="form-control"
                                            :class="{'is-invalid-value': error[index]?.school, 'inline-bottom': true}" 
                                            @input="clearFieldError('school', index)" 
                                        />
                                        <span v-if="error[index]?.school" class="text-danger">{{ error[index].school }}</span>
                                    </div>
                                </div>
                                <div class="text-right d-flex justify-content-end">
                                    <i class="icon-xl mdi mdi-trash-can-outline cursor-pointer text-danger" @click="removeField(index, 'education')"></i>
                                </div>
                            </div>
                            <div class="mb-2" v-if="background.education.length == 0">
                                <p class="text-center text-muted">No educational background has been added yet.</p>
                            </div>
                            <div class="text-right d-flex justify-content-end mt-2">
                                <i class="icon-xl mdi mdi-plus-circle-outline cursor-pointer" @click="addNewField('education')"></i>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitBackground">
                            Update
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="experienceModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Work History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <Loading :isVisible="isLoading" v-if="isLoadingFormSetup === 'bg'"/>
                    <div class="mb-2" v-if="Array.isArray(background.experience)">
                        <div class="row" v-for="(field, index) in background.experience" :key="index">
                            <div class="col-md-6 mb-2">
                                <div class="d-flex">
                                    <div class="me-4">
                                        <label class="form-label">From</label>
                                        <v-date-picker style="width: 100% !important;"
                                            v-model:value="field.from"
                                            type="year"
                                            format="YYYY"
                                            valueType="format"
                                            placeholder="Select From"
                                            :inputClass="[`form-control inline-bottom ${error[index]?.fromexperience ? 'is-invalid-value' :'' }`]"
                                            @change="clearFieldError('fromexperience', index)"
                                        />
                                        <span v-if="error[index]?.fromexperience" class="text-danger">{{ error[index].fromexperience }}</span>
                                    </div>
                                    <div>
                                        <label class="form-label">To</label>
                                        <v-date-picker style="width: 100% !important;"
                                            v-model:value="field.to"
                                            type="year"
                                            format="YYYY"
                                            valueType="format"
                                            placeholder="Select To"
                                            :inputClass="[`form-control inline-bottom ${error[index]?.toexperience ? 'is-invalid-value' :'' }`]"
                                            @change="clearFieldError('toexperience', index)"
                                        />
                                        <span v-if="error[index]?.toexperience" class="text-danger">{{ error[index].toexperience }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Company<span class="text-danger"> *</span></label>
                                <input type="text" 
                                    v-model="field.company" 
                                    placeholder="Enter School Name" 
                                    class="form-control" 
                                    :class="{'is-invalid-value': error[index]?.company, 'inline-bottom': true}" 
                                    @input="clearFieldError('company', index)" 
                                />
                                <span v-if="error[index]?.company" class="text-danger">{{ error[index].company }}</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Address<span class="text-danger"> *</span></label>
                                <input
                                    type="text" 
                                    v-model="field.address" 
                                    placeholder="Enter Address"
                                    class="form-control" 
                                    :class="{'is-invalid-value': error[index]?.address, 'inline-bottom': true}" 
                                    @input="clearFieldError('address', index)" 
                                />
                                <span v-if="error[index]?.address" class="text-danger">{{ error[index].address }}</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Position<span class="text-danger"> *</span></label>
                                <input
                                    type="text" 
                                    v-model="field.position"
                                    placeholder="Enter position"  
                                    class="form-control" 
                                    :class="{'is-invalid-value': error[index]?.position, 'inline-bottom': true}" 
                                    @input="clearFieldError('position', index)" 
                                />
                                <span v-if="error[index]?.position" class="text-danger">{{ error[index].position }}</span>
                            </div>
                            <div class="text-right d-flex justify-content-end">
                                <i class="icon-xl mdi mdi-trash-can-outline cursor-pointer text-danger" @click="removeField(index, 'experience')"></i>
                            </div>
                        </div>
                        <div class="mb-2" v-if="background.experience.length == 0">
                            <p class="text-center text-muted">No work experience has been added yet.</p>
                        </div>
                        <div class="text-right d-flex justify-content-end mt-2">
                            <i class="icon-xl mdi mdi-plus-circle-outline cursor-pointer" @click="addNewField('experience')"></i>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text" @click.prevent="handleSubmitExperience">
                        Update
                    </button>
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

const toast = useToast();
const route = useRoute();
const router = useRouter();
const currentTab = ref('personal');
const isDisabled = ref({
    'personal': true,
    'assignment': true,
    'id_numbers': true,
    'compensation': true,
    'benefits': true,
    'attachment': true,
})

const isSpinner = ref(true);
const isLoading = ref(false);
const isLoadingFormSetup = ref(null);
const addrFlag = ref(false);
const emptyFields = ref([]);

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
const allowances = ref({});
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
        console.log(background.value);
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
            'unit': res.data.employee.unit,
            'status_str': res.data.employee.status_str,
            'education': JSON.parse(JSON.stringify(res.data.background.education)),
            'experience': JSON.parse(JSON.stringify(res.data.background.experience)),
        };
        options.value = res.data.options;
        isSpinner.value = false;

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

const validateForm = (formData, type) => {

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

    if(currentTab.value == 'benefits'){
        if(type == 'allowance'){
            if (!formData.value.idtype) newErrors.idtype = 'Non-Taxable is required';
            if (!formData.value.idmethod) newErrors.idmethod = 'Method is required';
            if (!formData.value.amount) newErrors.amount = 'Amount is required';   
        }
        if(type == 'leaves'){
            if (!formData.value.idleave) newErrors.idleave = 'Leave type is required';
            if (!formData.value.entitle) newErrors.entitle = 'Entitlement is required';   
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
                isLoading.value = true;
                isLoadingFormSetup.value = 'info';

                const params = {
                    data : edit.value,
                    prev : prev.value
                }

                axios.post("api/hr/employeeDetails/updateEmployeesDetails", params).then((res) => {

                    if(res.data.attachment_flag === 0){
                        fetchEmployeeDetails().then(() => {
                            isLoading.value = false;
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
                        isLoading.value = false;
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
            isLoading.value = true;
            isLoadingFormSetup.value = 'info';
            axios.post("api/hr/employeeDetails/updateEmployeesDetails", params).then(() => {
                fetchEmployeeDetails().then(() => {
                    isLoading.value = false;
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

const addNewField = (field) => {
    if(field == 'education') background.value.education.push({ from: '', to: '', lvl: '', school: '' });
    if(field == 'experience') background.value.experience.push({ from: '', to: '', company: '', address: '', position: '' });
};

const clearFieldError = (field, index) => {
    if (error.value[index]) {
        delete error.value[index][field]
    }
}

const removeField = (index, field) => {

    let ids = 0;
    let checkExisting = false;
    let fieldtitle;

    if (field === 'education' && background.value.education[index]['id']) {
        ids = background.value.education[index]['id'];
        checkExisting = true;
        fieldtitle = 'This Education Background already registered.';
    }
    if (field === 'experience' && background.value.experience[index]['id']) {
        ids = background.value.experience[index]['id'];
        checkExisting = true;
        fieldtitle = 'This Work Experience already registered.';
    }

    if(checkExisting){
        Swal.fire({
            title: fieldtitle,
            text: "Are you sure you want to delete this background details?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                isLoading.value = true;

                const params = {
                    'type' : field,
                    'ids' : ids
                }

                axios.post("api/hr/employeeDetails/deleteBackground", params).then((res) => {
                    fetchEmployeeDetails().then(() => {
                        isLoading.value = false;
                    })
                });
            }
        });
    }else{
        if(field === 'education') background.value.education.splice(index, 1);
        if(field === 'experience') background.value.experience.splice(index, 1);
        delete error.value[index];
    }
};

const handleSubmitBackground = () => {
    const newErrors = background.value.education.map((form) => {
        const errors = {};

        if (!form.from) errors.from = "From is required";
        if (!form.to) errors.to = "To is required";
        if (!form.lvl) errors.lvl = "School Level is required";
        if (!form.school) errors.school = "School is required";

        return errors;
    });

    const filteredErrors = newErrors.filter(error => Object.keys(error).length > 0);

    error.value = newErrors;

    if (filteredErrors.length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before saving.', 
            life: 3000 
        });
    }else{
        Swal.fire({
            title: 'Are you sure?',
            text: 'you want to save this background?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        }).then( async (result) => {
            if (result.isConfirmed) {

                const params = {
                    data : background.value.education,
                    idacct : edit.value.id,
                }

                isLoading.value = true;
                await axios.post("api/hr/employeeDetails/submitEducation", params).then((res) => {
                    fetchEmployeeDetails().then(() => {
                        isLoading.value = false;
                    })
                }).catch((e) => {
                    console.log(e);
                });
            }
        });
    }
}

const handleSubmitExperience = () => {
    const newErrors = background.value.experience.map((field) => {
        const errors = {};

        if (!field.from) errors.fromexperience = "From is required";
        if (!field.to) errors.toexperience = "To is required";
        if (!field.company) errors.company = "Company is required";
        if (!field.address) errors.address = "Address is required";
        if (!field.position) errors.position = "Position is required";

        return errors;
    });

    const filteredErrors = newErrors.filter(error => Object.keys(error).length > 0);

    error.value = newErrors;

    if (filteredErrors.length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before saving.', 
            life: 3000 
        });
    }else{
        Swal.fire({
            title: 'Are you sure?',
            text: 'you want to save this background?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        }).then( async (result) => {
            if (result.isConfirmed) {

                const params = {
                    data : background.value.experience,
                    idacct : edit.value.id,
                }

                isLoading.value = true;
                await axios.post("api/hr/employeeDetails/submitExperience", params).then(() => {
                    fetchEmployeeDetails().then(() => {
                        isLoading.value = false;
                    })
                }).catch((e) => {
                    console.log(e);
                });
            }
        });
    }
}

const checkPrevEmployer = ref(false);
const salhis = ref([]);
const updateAllowance = ref({});
const updateLeaves = ref({});
const showModal = (type, id) => {
    if(type == 'education') $('#educationalModal').modal('show');
    if(type == 'experience') $('#experienceModal').modal('show');
    if(type == 'allowances') {
        $('#allowancesModal').modal('show');
        addbenefits.value = {
            allowance_amount: 0.00,
            period: []
        };
    }else if(type == 'updateallowance'){
        $('#updateallowanceModal').modal('show');
        isLoading.value = true;
        isLoadingFormSetup.value = 'bg';

        let params = {
            'type' : type,
            'id' : id
        }

        axios.post("api/hr/employeeDetails/showBenefits", params).then((res) => {
            isLoading.value = false;
            updateAllowance.value =  res.data.allowance;
            console.log(updateAllowance.value);
        });
    }else if (type == 'leaves'){
        $('#leavesModal').modal('show');
        addleaves.value = {
            entitle: 0,
        };
    }else if(type == 'updateleaves'){
        $('#updateleavesModal').modal('show');
        isLoading.value = true;
        isLoadingFormSetup.value = 'bg';

        let params = {
            'type' : type,
            'id' : id
        }

        axios.post("api/hr/employeeDetails/showLeaves", params).then((res) => {
            isLoading.value = false;
            updateLeaves.value =  res.data.leaves;
        });
    }else if(type == 'prevEmployer'){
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
    }else if(type == 'updatePrevEmployer') {
        $('#prevEmployerModal').modal('show');
        isLoading.value = true;
        isLoadingFormSetup.value = 'bg';
        let params = {
            idacct : edit.value.id,
        }
        axios.post("api/hr/employeeDetails/showprevEmployer", params).then((res) => {
            isLoading.value = false;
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
    }else{
        isLoading.value = true;
        isLoadingFormSetup.value = 'bg';
        fetchEmployeeDetails().then(() => {
            isLoading.value = false;
        })
    }
    error.value = [];
}

const confirmPrevEmployer = () => {
    edit.value.prev_employer = 1;
    $('#prevEmployerModal').modal('hide');
}

const addbenefits = ref({
    period: [],
    allowance_amount: 0.00,
});

const addleaves = ref({
    entitle: 0,
});

const handleSubmitBenefitsAndLeaves = async (type) => {
    
    let paramstype;
    let submitdata = {};
    if(type == 'allowance'){
       paramstype = addbenefits;
       addbenefits.value.idacct = edit.value.id;
       submitdata = addbenefits.value;
    }
    if(type == 'leaves'){
       paramstype = addleaves
       addleaves.value.idacct = edit.value.id;
       submitdata = addleaves.value;
    }
    
    const validationErrors = validateForm(paramstype, type);
    
    if (Object.keys(validationErrors).length > 0) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please complete all required fields before updating.', 
            life: 3000 
        });
        error.value = validationErrors;
    } else { 
        let params = {
            'type' : type,
            'data' : submitdata
        }

        isLoading.value = true;
        isLoadingFormSetup.value = 'info';
        $('#allowancesModal').modal('hide');
        $('#leavesModal').modal('hide');
        await axios.post("api/hr/employeeDetails/addBenefitsAndLeaves", params).then((res) => {
            addbenefits.value = {
                allowance_amount: 0.00,
                period: []
            };
            fetchEmployeeDetails().then(() => {
                isLoading.value = false;
                toast.add({ 
                    severity: 'success', 
                    summary: 'Success Message', 
                    detail: res.data.message, 
                    life: 3000 
                });
            })
        }).catch((e) => {
            addbenefits.value = {
                allowance_amount: 0.00,
                period: []
            };
            isLoading.value = false;
            toast.add({ 
                severity: 'warn', 
                summary: 'Warning', 
                detail: e.original.response.data.message, 
                life: 3000 
            });
        });
    }
}

const removeBenefitsAndLeaves = (type, id) => {
        
    const swalMap = {
        allowance: {
            text: 'You want to delete this Allowance?',
        },
        leaves: {
            text: 'You want to delete this Leaves?',
        },
    };
    
    const swalText = swalMap[type]?.text || '';
    
    
    Swal.fire({
        title: "Are you sure",
        text: swalText,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            isLoading.value = true;
            isLoadingFormSetup.value = 'info';
            $('#allowancesModal').modal('hide');

            let params = {
                'type' : type,
                'id' : id
            }
            axios.post("api/hr/employeeDetails/deleteBenefitsAndLeaves", params).then((res) => {
                fetchEmployeeDetails().then(() => {
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success', 
                        detail: res.data.message, 
                        life: 3000 
                    });
                    isLoading.value = false;
                })
            });
        }
    });
}

const handleUpdateBenefitsAndLeaves = async (type) => {

    const updateMap = {
        allowance: {
            data: updateAllowance.value,
            params: updateAllowance,
            message: 'You want to update this Allowance?',
        },
        leaves: {
            data: updateLeaves.value,
            params: updateLeaves,
            message: 'You want to update this Leave?',
        },
    };

    const updateData = updateMap[type]?.data || {};
    const paramstype = updateMap[type]?.params || {};
    const textMessage = updateMap[type]?.message || '';

    const validationErrors = validateForm(paramstype, type);
    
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
            title: "Are you sure",
            text: textMessage,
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
                isLoading.value = true;
                isLoadingFormSetup.value = 'info';

                let params = {
                    'type' : type,
                    'data' : updateData
                }
                axios.post("api/hr/employeeDetails/updateBenefitsAndLeaves", params).then((res) => {
                    fetchEmployeeDetails().then(() => {
                        isLoading.value = false;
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

const handleFileUpload = (event) => {
  const file = event.target.files[0];
  uploadattachments.value.file = file;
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

  isLoading.value = true;
  isLoadingFormSetup.value = 'info';
  axios.post("api/hr/employeeDetails/uploadAttachment", formData).then((res) => {
    fetchEmployeeDetails().then(() => {
        uploadattachments.value = { doctype: null, file: null };
        if (fileInput.value) fileInput.value.value = '';
        isLoading.value = false;
        toast.add({ 
            severity: 'success', 
            summary: 'Success', 
            detail: res.data.message, 
            life: 3000 
        });
    })
  });
};

const removeAttachment = async (id) => {
    Swal.fire({
        title: 'Are you sure?',
        text: "You really want to delete this Attachment?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            
            isLoading.value = true;
            isLoadingFormSetup.value = 'info';
            
            axios.delete("api/hr/employeeDetails/deleteAttachment/"+id).then((res) => {
                fetchEmployeeDetails().then(() => {
                    isLoading.value = false;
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

async function changePage(page) {
    isLoading.value = true;
    isLoadingFormSetup.value = 'info';
    await fetchEmployeeDetails({ page, type: 'attachments' }).then(() => {
        isLoading.value = false;
    });
}

onMounted(async () => {
    await fetchEmployeeDetails();
});

</script>