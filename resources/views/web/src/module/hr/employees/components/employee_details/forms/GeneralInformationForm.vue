<template>
    <form>
        <h4 class="fs-9 fw-bold mb-2">Employment Type</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="basic-form-employment-type">Employee Status</label>
                <select class="form-select" id="basic-form-employment-type">
                    <option selected="selected">Select Employee Status</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Resigned">Resigned</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="account-type">Account Type</label>
                <select class="form-select" id="account-type">
                    <option selected="selected">Select Account Type</option>
                    <option value="Employee">Employee</option>
                    <option value="Manager">Manager</option>
                    <option value="HR">HR</option>
                    <option value="Timekeeping">Timekeeping</option>
                    <option value="Payroll">Payroll</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Account Restriction</label>
                <div class="d-flex gap-4 align-items-start">
                    <div>
                        <label class="form-label">Hold Account</label>
                        <div class="form-check">
                            <input class="form-check-input" id="account-restriction" type="checkbox" value="" />
                            <label class="form-check-label" for="account-restriction">Yes</label>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Suspend Account</label>
                        <div class="form-check">
                            <input class="form-check-input" id="suspend-account" type="checkbox" value="" />
                            <label class="form-check-label" for="suspend-account">Yes</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Data Privacy Consent</label>
                <div class="d-flex gap-4 align-items-start">
                    <div class="form-check">
                        <input class="form-check-input" id="yes" type="radio" name="data-privacy" checked="checked" />
                        <label class="form-check-label mb-0" for="yes">Yes</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" id="no" type="radio" name="data-privacy" />
                        <label class="form-check-label mb-0" for="no">No</label>
                    </div>
                </div>
                <input class="form-control" type="file" />
            </div>
        </div>
        <h4 class="fs-9 fw-bold mb-2">Personal Details</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="empid">Empid</label>
                <input class="form-control" id="empid" type="text" placeholder="Enter Empid" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="salutation">Salutation</label>
                <select class="form-select" id="salutation">
                    <option selected="selected">Select Salutation</option>
                    <option value="Mr.">Mr.</option>
                    <option value="Ms.">Ms.</option>
                    <option value="Dr.">Dr.</option>
                    <option value="Engr.">Engr.</option>
                    <option value="Atty.">Atty.</option>
                    <option value="Hon.">Hon.</option>
                    <option value="Sec.">Sec.</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="firstname">Firstname</label>
                <input class="form-control" id="firstname" type="text" placeholder="Enter Firstname" />
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="lastname">Lastname</label>
                <input class="form-control" id="lastname" type="text" placeholder="Enter Lastname" />
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="middlename">Middlename</label>
                <input class="form-control" id="middlename" type="text" placeholder="Enter Middlename" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="nickname">Nickname</label>
                <input class="form-control" id="nickname" type="text" placeholder="Enter Nickname" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="gender">Gender</label>
                <select class="form-select" id="gender">
                    <option selected="selected">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label" for="birthplace">Birth Place</label>
                <input class="form-control" id="birthplace" type="text" placeholder="Enter Birth Place" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="birthday">Birthday</label>
                <input class="form-control" id="birthday" type="text" placeholder="Enter Birthday" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="age">Age</label>
                <input class="form-control" id="age" type="text" placeholder="Enter Age" />
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="civil-status">Civil Status</label>
                <select class="form-select" id="civil-status">
                    <option selected="selected">Select Civil Status</option>
                    <option value="single">Single</option>
                    <option value="married">Married</option>
                    <option value="divorced">Divorced</option>
                    <option value="separated">Separated</option>
                    <option value="widowed">Widowed</option>
                    <option value="annulled">Annulled</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="spouse">Spouse</label>
                <input class="form-control" id="spouse" type="text" placeholder="Enter Spouse" />
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="dependents">Dependents</label>
                <select class="form-select" id="dependents">
                    <option selected="selected">Select Dependents</option>
                    <option value="none">None</option>
                    <option value="one">One</option>
                    <option value="two">Two</option>
                    <option value="three">Three</option>
                    <option value="four">Four</option>
                    <option value="five">Five</option>
                    <option value="six">Six</option>
                    <option value="seven">Seven</option>
                    <option value="eight">Eight</option>
                    <option value="nine">Nine</option>
                    <option value="ten">Ten</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="nationality">Nationality</label>
                <select class="form-select" id="nationality">
                    <option selected="selected">Select Nationality</option>
                    <option value="british">British</option>
                    <option value="filipino">Filipino</option>
                    <option value="german">German</option>
                    <option value="korean">Korean</option>
                    <option value="american">American</option>
                    <option value="taiwanese">Taiwanese</option>
                    <option value="chinese">Chinese</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="religion">Religion</label>
                <select class="form-select" id="religion">
                    <option selected="selected">Select Religion</option>
                    <option value="Aglipayan">Aglipayan</option>
                    <option value="Born Again Christian">Born Again Christian</option>
                    <option value="Baptist">Baptist</option>
                    <option value="Roman Catholic">Roman Catholic</option>
                    <option value="Evangelical">Evangelical</option>
                    <option value="Christian">Christian</option>
                    <option value="Iglesia ni Cristo">Iglesia ni Cristo</option>
                    <option value="Islam">Islam</option>
                    <option value="Mormon">Mormon</option>
                    <option value="Orthodox">Orthodox</option>
                    <option value="Protestant">Protestant</option>
                    <option value="Not Applicable">Not Applicable</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="religion">Religion</label>
                <select class="form-select" id="religion">
                    <option selected="selected">Select Religion</option>
                    <option value="Aglipayan">Aglipayan</option>
                    <option value="Born Again Christian">Born Again Christian</option>
                    <option value="Baptist">Baptist</option>
                    <option value="Roman Catholic">Roman Catholic</option>
                    <option value="Evangelical">Evangelical</option>
                    <option value="Christian">Christian</option>
                    <option value="Iglesia ni Cristo">Iglesia ni Cristo</option>
                    <option value="Islam">Islam</option>
                    <option value="Mormon">Mormon</option>
                    <option value="Orthodox">Orthodox</option>
                    <option value="Protestant">Protestant</option>
                    <option value="Not Applicable">Not Applicable</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="blood-type">Blood Type</label>
                <select class="form-select" id="blood-type">
                    <option selected="selected">Select Blood Type</option>
                    <option value="A">A</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B">B</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB">AB</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O">O</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="height">Height</label>
                <select class="form-select" id="height">
                    <option selected="selected">--Ft--</option>
                    <option value="1">1ft</option>
                    <option value="2">2ft</option>
                    <option value="3">3ft</option>
                    <option value="4">4ft</option>
                    <option value="5">5ft</option>
                    <option value="6">6ft</option>
                    <option value="7">7ft</option>
                    <option value="8">8ft</option>
                    <option value="9">9ft</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="weight">Weight</label>
                <select class="form-select" id="weight">
                    <option selected="selected">--In--</option>
                    <option value="0">0in</option>
                    <option value="1">1in</option>
                    <option value="2">2in</option>
                    <option value="3">3in</option>
                    <option value="4">4in</option>
                    <option value="5">5in</option>
                    <option value="6">6in</option>
                    <option value="7">7in</option>
                    <option value="8">8in</option>
                    <option value="9">9in</option>
                    <option value="10">10in</option>
                    <option value="11">11in</option>
                </select>
            </div>
        </div>
        <h4 class="fs-9 fw-bold mb-2">Contact Information</h4>
        <div class="row mb-3">
            <div class="col-md-12">
                <p class="fw-bold mb-2">Current Address</p>
                <div class="row">
                    <div :class="[field.class, 'mb-2']" v-for="(field, index) in current_address" :key="index">
                        <label class="form-label" :for="field.model">{{ field.label }}</label>
                        <input class="form-control" :id="field.model" type="text" :placeholder="field.placeholder" />
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-check my-2">
                    <input class="form-check-input" type="checkbox" id="address" v-model="addrFlag" @change="resetAddress(addrFlag)" />
                    <label class="form-check-label m-0"> Same With Permanent Address </label>
                </div>
            </div>
            <div class="col-md-12" v-if="!addrFlag">
                <p class="fw-bold mb-2">Permanent Address</p>
                <div class="row">
                    <div :class="[field.class, 'mb-2']" v-for="(field, index) in permanent_address" :key="index">
                        <label class="form-label" :for="field.model">{{ field.label }}</label>
                        <input class="form-control" :id="field.model" type="text" :placeholder="field.placeholder" />
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" type="text" placeholder="Enter Email" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="contact">Contact #</label>
                <input class="form-control" id="contact" type="text" placeholder="Enter Contact #" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="contact-person">Contact Person</label>
                <input class="form-control" id="contact-person" type="text" placeholder="Enter Contact Person" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="emergency-contact">Emergency Contact #</label>
                <input class="form-control" id="emergency-contact" type="text" placeholder="Enter Emergency Contact #" />
            </div>
        </div>
    </form>
</template>

<script setup>
import { ref } from 'vue';

const addrFlag = ref(false);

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
]

const resetAddress = (field) => {
    if(!field){
        error.value['per_street'] = false;
        error.value['per_area'] = false;
        error.value['per_city'] = false;
        error.value['per_prov'] = false;
        error.value['per_code'] = false;
    }
}
</script>