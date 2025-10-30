<template>
    <form>
        <h4 class="fs-9 fw-bold mb-2">Employment Type</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="basic-form-employment-type">Employee Status</label>
                <select class="form-select inline-bottom" id="basic-form-employment-type" v-model="editEmployeeDetails.status" @change="clearError('status')">
                    <option selected value="">Select Employee Status</option>
                    <option value="1">Active</option>
                    <option value="2">Inactive</option>
                    <option value="3">Resigned</option>
                </select>
                <span v-if="error.status" class="text-danger">{{ error.status }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="account-type">Account Type</label>
                <select class="form-select inline-bottom" id="account-type" v-model="editEmployeeDetails.access_type_id" @change="clearError('access_type_id')">
                    <option selected value="">Select Account Type</option>
                    <option value="2">Manager</option>
                    <option value="3">Employee</option>
                    <option value="4">HR</option>
                    <option value="5">Timekeeping</option>
                    <option value="6">Payroll</option>
                    <option value="7">Admin</option>
                </select>
                <span v-if="error.access_type_id" class="text-danger">{{ error.access_type_id }}</span>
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
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.empid" @input="clearError('empid')" id="empid" type="text" placeholder="Enter Empid" />
                <span v-if="error.empid" class="text-danger">{{ error.empid }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="salutation">Salutation</label>
                <select class="form-select inline-bottom" id="salutation" v-model="editEmployeeDetails.salutation" @change="clearError('salutation')">
                    <option selected value="">Select Salutation</option>
                    <option value="Mr.">Mr.</option>
                    <option value="Ms.">Ms.</option>
                    <option value="Dr.">Dr.</option>
                    <option value="Engr.">Engr.</option>
                    <option value="Atty.">Atty.</option>
                    <option value="Hon.">Hon.</option>
                    <option value="Sec.">Sec.</option>
                </select>
                <span v-if="error.salutation" class="text-danger">{{ error.salutation }}</span>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="firstname">Firstname</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.fname" @input="clearError('fname')" id="firstname" type="text" placeholder="Enter Firstname" />
                <span v-if="error.fname" class="text-danger">{{ error.fname }}</span>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="lastname">Lastname</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.lname" @input="clearError('lname')" id="lastname" type="text" placeholder="Enter Lastname" />
                <span v-if="error.lname" class="text-danger">{{ error.lname }}</span>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="middlename">Middlename</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.mname" id="middlename" type="text" placeholder="Enter Middlename" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="nickname">Nickname</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.nickname" id="nickname" type="text" placeholder="Enter Nickname" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="gender">Gender</label>
                <select class="form-select inline-bottom" id="gender" v-model="editEmployeeDetails.gender" @input="clearError('gender')">
                    <option selected value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <span v-if="error.gender" class="text-danger">{{ error.gender }}</span>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label" for="birthplace">Birth Place</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.birth_place" id="birthplace" type="text" placeholder="Enter Birth Place" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="birthday">Birthday</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="editEmployeeDetails.bdate"
                    format="YYYY-MM-DD"
                    valueType="format"
                    placeholder="Select From"
                    :inputClass="'form-control inline-bottom'"
                    @change="clearError('bdate')"
                />
                <span v-if="error.bdate" class="text-danger">{{ error.bdate }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="age">Age</label>
                <input class="form-control inline-bottom" id="age" :value="computedAge" disabled type="text" placeholder="Enter Age" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="civil-status">Civil Status</label>
                <select class="form-select inline-bottom" id="civil-status" v-model="editEmployeeDetails.civil_status" @change="clearError('civil_status')">
                    <option selected value="">Select Civil Status</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Divorced">Divorced</option>
                    <option value="Separated">Separated</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Annulled">Annulled</option>
                </select>
                <span v-if="error.civil_status" class="text-danger">{{ error.civil_status }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="spouse">Spouse</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.spouse" id="spouse" type="text" placeholder="Enter Spouse" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="dependents">Dependents</label>
                <select class="form-select inline-bottom" id="dependents" v-model="editEmployeeDetails.dependents">
                    <option selected value="">Select Dependents</option>
                    <option value="0">None</option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                    <option value="6">Six</option>
                    <option value="7">Seven</option>
                    <option value="8">Eight</option>
                    <option value="9">Nine</option>
                    <option value="10">Ten</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="nationality">Nationality</label>
                <select class="form-select inline-bottom" id="nationality" v-model="editEmployeeDetails.nationality" @change="clearError('nationality')">
                    <option selected value="">Select Nationality</option>
                    <option v-for="(nationality, index) in options.nationality" :key="index" :value="nationality.id">{{ nationality.text }}</option>
                </select>
                <span v-if="error.nationality" class="text-danger">{{ error.nationality }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="religion">Religion</label>
                <select class="form-select inline-bottom" id="religion" v-model="editEmployeeDetails.religion" @change="clearError('religion')">
                    <option selected value="">Select Religion</option>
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
                <span v-if="error.religion" class="text-danger">{{ error.religion }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="blood-type">Blood Type</label>
                <select class="form-select inline-bottom" id="blood-type" v-model="editEmployeeDetails.bloodtype">
                    <option selected value="">Select Blood Type</option>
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
                <div class="d-flex">
                    <select class="form-select inline-bottom" id="height" v-model="editEmployeeDetails.height_ft">
                        <option selected="selected">--Ft--</option>
                        <option value="1ft">1ft</option>
                        <option value="2ft">2ft</option>
                        <option value="3ft">3ft</option>
                        <option value="4ft">4ft</option>
                        <option value="5ft">5ft</option>
                        <option value="6ft">6ft</option>
                        <option value="7ft">7ft</option>
                        <option value="8ft">8ft</option>
                        <option value="9ft">9ft</option>
                    </select>
                    <select class="form-select inline-bottom" id="weight" v-model="editEmployeeDetails.height_inch">
                        <option selected="selected">--In--</option>
                        <option value="0inch">0inch</option>
                        <option value="1inch">1inch</option>
                        <option value="2inch">2inch</option>
                        <option value="3inch">3inch</option>
                        <option value="4inch">4inch</option>
                        <option value="5inch">5inch</option>
                        <option value="6inch">6inch</option>
                        <option value="7inch">7inch</option>
                        <option value="8inch">8inch</option>
                        <option value="9inch">9inch</option>
                        <option value="10inch">10inch</option>
                        <option value="11inch">11inch</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="weight">Weight</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.weight" id="weight" type="text" placeholder="Enter Weight" />
            </div>
        </div>
        <h4 class="fs-9 fw-bold mb-2">Contact Information</h4>
        <div class="row mb-3">
            <div class="col-md-12">
                <p class="fw-bold mb-2">Current Address</p>
                <div class="row">
                    <div :class="[field.class, 'mb-2']" v-for="(field, index) in current_address" :key="index">
                        <label class="form-label" :for="field.model">{{ field.label }}</label>
                        <input class="form-control inline-bottom" v-model="editEmployeeDetails[field.model]" @input="clearError(field.model)" :id="field.model" type="text" :placeholder="field.placeholder" />
                        <span v-if="error[field.model]" class="text-danger">{{ error[field.model] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-check my-2">
                    <input class="form-check-input" type="checkbox" id="address" v-model="editEmployeeDetails.addr_flag" @click="togglePermanentAddress(editEmployeeDetails.addr_flag)" />
                    <label class="form-check-label m-0"> Same With Permanent Address </label>
                </div>
            </div>
            <div class="col-md-12" v-if="!editEmployeeDetails.addr_flag">
                <p class="fw-bold mb-2">Permanent Address</p>
                <div class="row">
                    <div :class="[field.class, 'mb-2']" v-for="(field, index) in permanent_address" :key="index">
                        <label class="form-label" :for="field.model">{{ field.label }}</label>
                        <input class="form-control inline-bottom" v-model="editEmployeeDetails[field.model]" @input="clearError(field.model)" :id="field.model" type="text" :placeholder="field.placeholder" />
                        <span v-if="error[field.model]" class="text-danger">{{ error[field.model] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.email" @input="clearError('email')" id="email" type="text" placeholder="Enter Email" />
                <span v-if="error.email" class="text-danger">{{ error.email }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="contact">Contact #</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.contact_number" id="contact" type="text" placeholder="Enter Contact #" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="contact-person">Contact Person</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.emergency_name" id="contact-person" type="text" placeholder="Enter Contact Person" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="emergency-contact">Emergency Contact #</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.emergency_number" id="emergency-contact" type="text" placeholder="Enter Emergency Contact #" />
            </div>
            <div class="col-md-12">
                <p class="fw-bold mb-2">ID Numbers</p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tin">tin_no</label>
                        <InputMask
                            id="tin"
                            mask="999-999-999"
                            v-model= "editEmployeeDetails.tin_no"
                            placeholder="123-456-789"
                            :class="'form-control inline-bottom'"
                             @complete="clearError('tin_no')" 
                        />
                        <span v-if="error.tin_no" class="text-danger">{{ error.tin_no }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tin-member-since">Member Since</label>
                        <v-date-picker style="width: 100% !important;"
                           v-model:value="editEmployeeDetails.tin_date"
                            format="YYYY-MM-DD"
                            valueType="format"
                            placeholder="Select From"
                            :inputClass="'form-control inline-bottom'"
                        />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="sss">SSS</label>
                        <InputMask
                            v-model="editEmployeeDetails.sss_no"
                            id="sss"
                            mask="99-9999999-9" 
                            placeholder="12-3456789-1"
                            :class="'form-control inline-bottom'"
                            @complete="clearError('sss_no')"
                        />
                        <span v-if="error.sss_no" class="text-danger">{{ error.sss_no }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="sss-member-since">Member Since</label>
                        <v-date-picker style="width: 100% !important;"
                            v-model:value="editEmployeeDetails.sss_date"
                            format="YYYY-MM-DD"
                            valueType="format"
                            placeholder="Select From"
                            :inputClass="'form-control inline-bottom'"
                        />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="pag-ibig">Pag-Ibig</label>
                        <InputMask
                            v-model="editEmployeeDetails.hdmf_no"
                            id="pag-ibig"
                            mask="9999-9999-9999" 
                            placeholder="1234-1234-1234"
                            :class="'form-control inline-bottom'"
                            @complete="clearError('hdmf_no')"
                        />
                        <span v-if="error.hdmf_no" class="text-danger">{{ error.hdmf_no }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="pag-ibig-member-since">Member Since</label>
                        <v-date-picker style="width: 100% !important;"
                            v-model:value="editEmployeeDetails.pag_ibig_date"
                            format="YYYY-MM-DD"
                            valueType="format"
                            placeholder="Select From"
                            :inputClass="'form-control inline-bottom'"
                        />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="philhealth">Philhealth</label>
                        <InputMask
                            v-model="editEmployeeDetails.philhealth_no" 
                            id="philhealth"
                            mask="9999-9999-9999" 
                            placeholder="1234-1234-1234" 
                            :class="'form-control inline-bottom'"
                            @complete="clearError('philhealth_no')"
                        />
                        <span v-if="error.philhealth_no" class="text-danger">{{ error.philhealth_no }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="philhealth-member-since">Member Since</label>
                        <v-date-picker style="width: 100% !important;"
                            v-model:value="editEmployeeDetails.philhealth_date"
                            format="YYYY-MM-DD"
                            valueType="format"
                            placeholder="Select From"
                            :inputClass="'form-control inline-bottom'"
                        />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="bank">Bank</label>
                        <select class="form-select inline-bottom" id="weight" v-model="editEmployeeDetails.bankid" @change="clearError('bankid')">
                            <option selected value="">Select Bank Type</option>
                            <option value="1">Security Bank</option>
                            <option value="2">BDO</option>
                        </select>
                        <span v-if="error.bankid" class="text-danger">{{ error.bankid }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="bank-account-no">Bank Account No</label>
                        <InputMask
                            v-model="editEmployeeDetails.bank_acc_no"
                            id="bank-account-no"
                            mask="9999-9999-99" 
                            placeholder="1234-1234-12" 
                            :class="'form-control inline-bottom'"
                            @complete="clearError('bank_acc_no')"
                        />
                        <span v-if="error.bank_acc_no" class="text-danger">{{ error.bank_acc_no }}</span>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="prc-license">PRC License</label>
                        <InputMask
                            v-model="editEmployeeDetails.prc_licence"
                            id="prc-license"
                            mask="9999999" 
                            placeholder="1234567"
                            :class="'form-control inline-bottom'"
                        />
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="drivers-license">Driver's License</label>
                        <InputMask
                            v-model="editEmployeeDetails.driver_licence"
                            id="drivers-license"
                            mask="aaaa-9999999" 
                            placeholder="AABB-CCDDDDD"
                            :class="'form-control inline-bottom'"
                        />
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="passport-number">Passport Number</label>
                        <InputMask
                            v-model="editEmployeeDetails.passport"
                            id="passport-number"
                            mask="a99999999" 
                            placeholder="L12345678"
                            :class="'form-control inline-bottom'"
                        />
                    </div>
                </div>
            </div>
        </div>
    </form>
</template>

<script setup>
import { ref, computed, watch, reactive } from 'vue';

const emit = defineEmits(['updateDetails']);

const props = defineProps({
    options: {
        type: Object,
        default: () => ({})
    },
    employeeDetails: {
        type: Object,
        default: () => ({})
    }
});

const editEmployeeDetails = ref({ ...props.employeeDetails });
const error = ref({});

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

const computedAge = computed(() => {
  if (!props.employeeDetails.bdate) return 'N/A';

  const today = new Date();
  const birthDate = new Date(props.employeeDetails.bdate);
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
        delete error.value[field]
    }
}

function validateForm() {
  const formData = editEmployeeDetails.value;
  const newErrors = {};
  if (!formData.empid) newErrors.empid = 'Empid is required';
  if (!formData.fname) newErrors.fname = 'Firstname is required';
  if (!formData.lname) newErrors.lname = 'Lastname is required';
  if (!formData.bdate) newErrors.bdate = 'Birthday is required';
  if (!formData.addr_street) newErrors.addr_street = 'Street is required';
  if (!formData.addr_area) newErrors.addr_area = 'Area is required';
  if (!formData.addr_city) newErrors.addr_city = 'City is required';
  if (!formData.addr_prov) newErrors.addr_prov = 'Province is required';
  if (!formData.addr_code) newErrors.addr_code = 'Postal Code is required';
  if (!formData.contact_number) newErrors.contact_number = 'Contact Number is required';
  if (!formData.email) newErrors.email = 'Email is required';
  else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(formData.email)) newErrors.email = 'Email is invalid';
  if (!formData.status) newErrors.status = 'Employee Status is required';
  if (!formData.salutation) newErrors.salutation = 'Salutation is required';
  if (!formData.access_type_id) newErrors.access_type_id = 'Account Type is required';
  if (!formData.gender) newErrors.gender = 'Gender is required';
  if (!formData.civil_status) newErrors.civil_status = 'Civil Status is required';
  if (!formData.nationality) newErrors.nationality = 'Nationality is required';
  if (!formData.religion) newErrors.religion = 'Religion is required';
  if (!formData.addr_flag) {
    if (!formData.per_street) newErrors.per_street = 'Permanent Street is required';
    if (!formData.per_area) newErrors.per_area = 'Permanent Area is required';
    if (!formData.per_city) newErrors.per_city = 'Permanent City is required';
    if (!formData.per_prov) newErrors.per_prov = 'Permanent Province is required';
    if (!formData.per_code) newErrors.per_code = 'Permanent Postal Code is required';
  }
  if (!formData.tin_no) newErrors.tin_no = 'TIN is required';
  if (!formData.sss_no) newErrors.sss_no = 'SSS is required';
  if (!formData.hdmf_no) newErrors.hdmf_no = 'HDMF is required';
  if (!formData.philhealth_no) newErrors.philhealth_no = 'PhilHealth is required';
  if (!formData.bankid) newErrors.bankid = 'Bank Name is required';
  if (!formData.bank_acc_no) newErrors.bank_acc_no = 'Bank Account Number is required';
  error.value = newErrors;
  return Object.keys(newErrors).length === 0 ? true : newErrors;
}

function togglePermanentAddress(isChecked) {
    if (isChecked) {
        ['per_street', 'per_area', 'per_city', 'per_code', 'per_prov'].forEach(f => {
            clearError(f);
            props.employeeDetails[f] = '';
        });
    }
}

defineExpose({ validateForm, error });

watch(() => props.employeeDetails, (newVal) => {
    props.employeeDetails.addr_flag = newVal.addr_flag ? true : false;

    if (!newVal.addr_flag) {
        ['per_street', 'per_area', 'per_city', 'per_code', 'per_prov'].forEach(f => {
            clearError(f);
            props.employeeDetails[f] = '';
        });
    }

    editEmployeeDetails.value = { ...newVal };
}, { immediate: true, deep: true });

watch(() => editEmployeeDetails.value, (newVal) => {
    emit('updateDetails', { ...newVal });
}, { deep: true });

</script>