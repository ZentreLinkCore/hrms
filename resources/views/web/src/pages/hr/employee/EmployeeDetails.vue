<style lang="scss">
@import '/public/assets/scss/hr/emp_details.scss';
</style>

<template>
    <div class="page-content">
        <div class="view-account">
            <section class="module">
                <div class="card">
                    <div class="card-body card-module">
                        <div class="side-bar">
                            <div class="user-info">
                                <figure>
                                    <img :src="profileImage" class="img-profile rounded-circle" alt="profile">
                                    <div class="status online"></div>
                                </figure>
                                <div>
                                    <h5>{{ display.fname }} {{ display.mname ? `${display.mname.charAt(0)}.` : '' }} {{ display.lname }}</h5>                                        
                                    <span class="text-success badge rounded-pill border border-success">{{ display.position }}</span>
                                </div>
                            </div>
                            <div class="side-menu">
                                <ul class="nav" id="sidebarNav">
                                    <li :class="{ 'active': currentTab === 'personal' }" @click="changeTab('personal')">              
                                        <a class="d-flex align-items-center" href="#">
                                            <span class="icon-md bx bxs-user"></span> 
                                            <span class="d-none d-md-block ms-2">Personal Details</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'compensation' }" @click="changeTab('compensation')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bx-dollar-circle"></span> 
                                            <span class="d-none d-md-block ms-2">Compensation</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'benefits' }" @click="changeTab('benefits')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bx-gift"></span> 
                                            <span class="d-none d-md-block ms-2">Benefits</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'attachment' }" @click="changeTab('attachment')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bx-link-alt"></span>
                                            <span class="d-none d-md-block ms-2">Attachment</span>
                                        </a>
                                    </li>
                                </ul>
                                <hr>
                            </div>
                        </div>
                        <div class="content-panel">
                            <!-- <Spinner :isVisible="isLoading"/> -->
                            <form class="form-horizontal">
                                <fieldset class="fieldset">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5>Overview</h5>   
                                        <div>
                                            <a class="me-2" type="button">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-printer text-secondary icon-lg" data-darkreader-inline-stroke="" style="--darkreader-inline-stroke: currentColor;"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                            </a>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group" v-if="currentTab === 'personal'">
                                        <div class="card mb-3">
                                            <div class="card-header">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h4>Personal Information</h4>
                                                    <a href="#">
                                                        <i class='icon-sm bx bx-edit-alt'></i>
                                                        Edit
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12 mb-3">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <h5 class="mb-2">Employment Type</h5>
                                                                <div class="row">
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Employee Status:</p>
                                                                        <span class="text-secondary text-capitalize">
                                                                            <i :class="`bx bxs-circle me-2 ${edit.status == 1 ? 'text-success' : edit.status == 2 ? 'text-secondary' : 'text-danger' }`"></i>{{ edit.status_str ?? 'N/A' }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Account Type:</p>
                                                                        <span class="text-secondary">{{ edit.access_type ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Account Restriction:</p>
                                                                        <span class="text-secondary">Yes</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Data Privacy Concent:</p>
                                                                        <span class="text-secondary">Yes</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <div class="row">
                                                            <h5 class="mb-2">Personal Details</h5>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Empid:</p>
                                                                <span class="text-secondary">{{ edit.empid ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Name:</p>
                                                                <span class="text-secondary">{{ edit.fname }} {{ edit.mname ? `${edit.mname.charAt(0)}.` : '' }} {{ edit.lname }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Salutation:</p>
                                                                <span class="text-secondary">{{ edit.salutation ?? 'N/A'}}</span>
                                                            </div>  
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Nickname:</p>
                                                                <span class="text-secondary">{{ edit.nickname ?? 'N/A'}}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium">
                                                                    <i :class="`bx ${edit.gender === 'Male' ? 'bx-male-sign' :  edit.gender === 'Female' ? 'bx-female-sign' : 'bx-help-circle'} me-2`"></i>Gender:
                                                                </p>
                                                                <span class="text-secondary">{{ edit.gender ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-map-marker-outline me-2"></i>Birth Place:</p>
                                                                <span class="text-secondary">{{ edit.birth_place ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Birthday:</p>
                                                                <span class="text-secondary">{{ edit.bdate ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-user-plus me-2"></i>Age:</p>
                                                                <span class="text-secondary">{{ computedAge }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-unite me-2"></i>Civil Status:</p>
                                                                <span class="text-secondary">{{ edit.civil_status ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-group me-2"></i>Dependents:</p>
                                                                <span class="text-secondary">{{ edit.dependents ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Spouse:</p>
                                                                <span class="text-secondary">{{ edit.spouse ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-flag me-2"></i>Nationality:</p>
                                                                <span class="text-secondary">{{ edit.nationality_name ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-group me-2"></i>Religion:</p>
                                                                <span class="text-secondary">{{ edit.religion ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-plus-medical me-2"></i>Blood Type:</p>
                                                                <span class="text-secondary">{{ edit.bloodtype ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-move-vertical me-2"></i>Height:</p>
                                                                <span class="text-secondary">{{ edit.height ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-weight me-2"></i>Weight:</p>
                                                                <span class="text-secondary">{{ edit.weight ?? 'N/A' }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <h5 class="mb-2">Contact Information</h5>
                                                        <div class="row">
                                                            <div class="col-md-12 mb-3">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-map-marker-outline me-2"></i>Current Address:</p>
                                                                <span class="text-secondary">{{ edit.address || 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-envelope me-2"></i>Email:</p>
                                                                <span class="text-secondary">{{ edit.email || 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-phone me-2"></i>Contact #:</p>
                                                                <span class="text-secondary">{{ edit.contact_number || 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Contact Person:</p>
                                                                <span class="text-secondary">{{ edit.emergency_name || 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium"><i class="bx bx-phone me-2"></i>Emergency Contact #:</p>
                                                                <span class="text-secondary">{{ edit.emergency_number || 'N/A' }}</span>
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
                                                    <div class="col-md-12 mb-3">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <h5 class="mb-2">Job Information</h5>
                                                                <div class="row">
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-building me-2"></i>Classification:</p>
                                                                        <span class="text-secondary text-capitalize">{{ edit.unit ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Position:</p>
                                                                        <span class="text-secondary">{{ edit.position ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Head:</p>
                                                                        <span class="text-secondary">{{ edit.head ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Employment Type:</p>
                                                                        <span class="text-secondary">{{ edit.emptype ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Job Level:</p>
                                                                        <span class="text-secondary text-capitalize">{{ edit.joblvltype ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="mdi mdi-sync me-2"></i>Work Shift:</p>
                                                                        <span class="text-secondary">{{ edit.wshift ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="mdi mdi-account-sync-outline me-2"></i>Labor Type:</p>
                                                                        <span class="text-secondary">{{ edit.labortype ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="bx bx-user me-2"></i>Shift Type:</p>
                                                                        <span class="text-secondary">{{ edit.wshifttype ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Hire Date:</p>
                                                                        <span class="text-secondary">{{ edit.hire_date ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3">
                                                                        <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Regularization Date:</p>
                                                                        <span class="text-secondary">{{ edit.regular_date ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="col-md-3 mb-3" v-if="edit.status == 3">
                                                                        <p class="text-muted fw-medium"><i class="mdi mdi-calendar-blank me-2"></i>Separation Date:</p>
                                                                        <span class="text-secondary">{{ edit.separation_date ?? 'N/A' }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <h5 class="mb-2">Company Location</h5>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-map-marker-outline me-2"></i>Company:</p>
                                                                <span class="text-secondary">{{ edit.site_info?.name ?? 'N/A'}}</span>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-map-marker-outline me-2"></i>Region:</p>
                                                                <span class="text-secondary">{{ edit.site_info?.regDesc ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-6 mb-max-3">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-map-marker-outline me-2"></i>Province:</p>
                                                                <span class="text-secondary">{{ edit.site_info?.provDesc ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="text-muted fw-medium"><i class="mdi mdi-map-marker-outline me-2"></i>City/Municipality:</p>
                                                                <span class="text-secondary">{{ edit.site_info?.citymunDesc ?? 'N/A' }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" v-if="currentTab === 'compensation'">
                                        <div class="card mb-3">
                                            <div class="card-header">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h4>Compensation</h4>
                                                    <a href="#">
                                                        <i class='icon-sm bx bx-edit-alt'></i>
                                                        Edit
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" v-if="currentTab === 'benefits'">
                                        <div class="card mb-3">
                                            <div class="card-header">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h4>Benefits</h4>
                                                    <a href="#">
                                                        <i class='icon-sm bx bx-edit-alt'></i>
                                                        Edit
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" v-if="currentTab === 'attachment'">
                                        <div class="card mb-3">
                                            <div class="card-header">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h4>Attachment</h4>
                                                    <a href="#">
                                                        <i class='icon-sm bx bx-edit-alt'></i>
                                                        Edit
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                
                                            </div>
                                        </div>
                                    </div>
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
            </section>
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