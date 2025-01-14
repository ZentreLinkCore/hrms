<style scoped>
@import '/public/assets/css/hr/action_button.css';

.modal-content {
    margin-top: 150px;
}

.upload-form {
      display: flex;
      justify-content: center;
      text-align: center;
  }

  .form-group {
      display: flex;
      flex-direction: column;
      align-items: center;
  }

  @media (min-width: 768px) {
      .upload-form {
          justify-content: flex-end;
      }
  }

  .form-center {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    margin: 20px auto;
}

.file-input-small {
    width: 170px;
    padding: 5px;
    font-size: 10px;
    margin-top: 10px;
}

.profile-image {
    width: 115px;
    height: 115px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 10px;
}

.custom-disabled:disabled {
    background-color: transparent;
    opacity: 1;
    cursor: not-allowed;
}

.active-row {
  background-color: #16024957;
  font-weight: bold;
}

.bottom-border {
    border-bottom: 1px solid #ccc;
    padding: 5px;
}

.hover-text {
    transition: color 0.3s ease, transform 0.3s ease;
}


.hover-text:hover {
    color: #474f59d7;
    transform: scale(1.2);
    cursor: pointer;
}
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">EMPLOYEE ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Employee Profile</a></li>
                <li class="breadcrumb-item active" aria-current="page">Employee Details</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin">
                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card grid-view">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Details</h6>
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEdit"><span class="mdi mdi-pencil"></span> &nbsp; Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row position-relative">
                                    <div class="col-lg-4 chat-aside border-end-lg">
                                        <div class="aside-content">
                                            <div class="aside-header">
                                                <div class="table-responsive">
                                                    <h6 class="card-title mb-0">Information</h6>
                                                    <form id="signupForm" @submit.prevent="handleSubmit">
                                                        <div class="form-center">
                                                            <img :src="profileImage" alt="User" class="profile-image">
                                                        </div>
                                                        <div class="mb-3 d-flex">
                                                            <div class="col-md-6 me-2">
                                                                <label for="empid" class="form-label">EmpID</label>
                                                                <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.empid }}</p>
                                                                <input v-else id="empid" class="form-control inline-bottom" name="empid" v-model="edit.companyname" placeholder="Enter Company Name" />
                                                                <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="salutation" class="form-label">Salutation</label>
                                                                <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.salutation }}</p>
                                                                <input v-else id="salutation" class="form-control inline-bottom" name="salutation" v-model="edit.companyname" placeholder="Enter Company Name" />
                                                                <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Firstname</label>
                                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.fname }}</p>
                                                            <input v-else id="name" class="form-control inline-bottom" name="name" v-model="edit.companyname" placeholder="Enter Company Name" />
                                                            <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Middlename</label>
                                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.mname }}</p>
                                                            <input v-else id="name" class="form-control inline-bottom" name="name" v-model="edit.companyname" placeholder="Enter Company Name" />
                                                            <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Lastname</label>
                                                            <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.lname }}</p>
                                                            <input v-else id="name" class="form-control inline-bottom" name="name" v-model="edit.companyname" placeholder="Enter Company Name" />
                                                            <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                        </div>
                                                        <div class="mb-3 d-flex">
                                                            <div class="col-md-6 me-2">
                                                                <label for="empid" class="form-label">Suffix</label>
                                                                <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.suffix || 'N/A' }}</p>
                                                                <input v-else id="empid" class="form-control inline-bottom" name="empid" v-model="edit.companyname" placeholder="Enter Company Name" />
                                                                <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="salutation" class="form-label">Nickname</label>
                                                                <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.nickname || 'N/A' }}</p>
                                                                <input v-else id="salutation" class="form-control inline-bottom" name="salutation" v-model="edit.companyname" placeholder="Enter Company Name" />
                                                                <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 chat-content">
                                        <div class="d-flex justify-content-center p-3 rounded-bottom">
                                            <ul class="d-flex align-items-center m-0 p-0">
                                                <li class="d-flex align-items-center" @click="changeTab('contact_gov')">
                                                    <i class="me-1 icon-md mdi mdi-information-slab-box-outline"
                                                    :class="{ 'text-primary': currentTab === 'contact_gov' }">
                                                    </i>
                                                    <a class="pt-1px d-none d-md-block nav-link" 
                                                    :class="{ 'text-primary': currentTab === 'contact_gov' }" href="#">Personal Information</a>
                                                </li>
                                                <li class="ms-3 ps-3 border-start d-flex align-items-center"  @click="changeTab('address')">
                                                    <i class="me-1 icon-md mdi mdi-map-marker-outline"
                                                    :class="{ 'text-primary': currentTab === 'address' }">
                                                    </i>
                                                    <a class="pt-1px d-none d-md-block nav-link"
                                                    :class="{ 'text-primary': currentTab === 'address' }" href="#">Contact and Assignment</a>
                                                </li>
                                                <li class="ms-3 ps-3 border-start d-flex align-items-center" @click="changeTab('mission_vision')">
                                                    <i class="me-1 icon-md mdi mdi-account-star-outline"
                                                    :class="{ 'text-primary': currentTab === 'mission_vision' }">
                                                    </i>
                                                    <a class="pt-1px d-none d-md-block nav-link"
                                                    :class="{ 'text-primary': currentTab === 'mission_vision' }" href="#">Background Information</a>
                                                </li>
                                                <li class="ms-3 ps-3 border-start d-flex align-items-center" @click="changeTab('emp_handbook')">
                                                    <i class="me-1 icon-md mdi mdi-book-open-blank-variant"
                                                    :class="{ 'text-primary': currentTab === 'emp_handbook' }">
                                                    </i>
                                                    <a class="pt-1px d-none d-md-block nav-link"
                                                    :class="{ 'text-primary': currentTab === 'emp_handbook' }" href="#">Compensation and Benefits</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <hr class="my-4">
                                        <div class="chat-header border-bottom pb-2" v-if="currentTab === 'contact_gov'">
                                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                <h6 class="card-title mb-0">Contact Details</h6>
                                            </div>
                                            <!-- Contact Details Form -->
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Phone Number</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.cnumber || 'N/A' }}</p>
                                                    <input v-else id="cnumber" class="form-control inline-bottom" name="cnumber" v-model="edit.cnumber" placeholder="XXXX-XXX-XXXX" @input="formatPhoneNumber"/>
                                                    <span v-if="errors.cnumber" class="text-danger">{{ errors.cnumber }}</span> 
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Fax Number</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.fnumber || 'N/A' }}</p>
                                                    <input v-else id="fnumber" class="form-control inline-bottom" name="fnumber" v-model="edit.fnumber" placeholder="N/A" />
                                                    <span v-if="errors.fnumber" class="text-danger">{{ errors.fnumber }}</span>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Email</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.email || 'N/A' }}</p>
                                                    <input v-else id="email" class="form-control inline-bottom" name="email" v-model="edit.email" placeholder="N/A" />
                                                    <span v-if="errors.email" class="text-danger">{{ errors.email }}</span>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Website</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.website || 'N/A' }}</p>
                                                    <input v-else id="website" class="form-control inline-bottom" name="website" v-model="edit.website" placeholder="N/A" />
                                                    <span v-if="errors.website" class="text-danger">{{ errors.website }}</span>
                                                </div>
                                            </div>

                                            <hr class="my-4">

                                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                <h6 class="card-title mb-0">Government ID's</h6>
                                            </div>
                                            <!-- Government IDs Form -->
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">TIN</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">
                                                        {{ formatTIN(data.idbir) || 'N/A' }}
                                                    </p>
                                                    <input
                                                        v-else
                                                        id="idbir"
                                                        class="form-control inline-bottom"
                                                        name="idbir"
                                                        v-model="edit.idbir"
                                                        placeholder="XXX-XXX-XXX-XXX"
                                                        @input="formatInputTIN"
                                                    />
                                                    <span v-if="errors.idbir" class="text-danger">{{ errors.idbir }}</span>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">SSS</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ formatSSS(data.idsss) || 'N/A' }}</p>
                                                    <input
                                                        v-else
                                                        id="idsss"
                                                        class="form-control inline-bottom"
                                                        name="idsss"
                                                        v-model="edit.idsss"
                                                        placeholder="XX-XXXXXXX-X"
                                                        @input="formatInputSSS"
                                                    />
                                                    <span v-if="errors.idsss" class="text-danger">{{ errors.idsss }}</span>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Philhealth</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ formatPhilhealth(data.idhealth) || 'N/A' }}</p>
                                                    <input
                                                        v-else
                                                        id="idhealth"
                                                        class="form-control inline-bottom"
                                                        name="idhealth" v-model="edit.idhealth"
                                                        placeholder="XX-XXXXXXXXX-X"
                                                        @input="formatInputPhilhealth"
                                                    />
                                                    <span v-if="errors.idhealth" class="text-danger">{{ errors.idhealth }}</span>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Pag-ibig</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ formatPagIbig(data.idibig) || 'N/A' }}</p>
                                                    <input
                                                        v-else
                                                        id="idibig"
                                                        class="form-control inline-bottom"
                                                        name="idibig"
                                                        v-model="edit.idibig"
                                                        placeholder="XXXX-XXXX-XXXX"
                                                        @input="formatInputPagIbig"
                                                    />
                                                    <span v-if="errors.idibig" class="text-danger">{{ errors.idibig }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="chat-header border-bottom pb-2" v-if="currentTab === 'address'">
                                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                <h6 class="card-title mb-0">Address</h6>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                <label class="form-label">Unit No. and Building</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_bldg || 'N/A' }}</p>
                                                    <input v-else id="addr_bldg" class="form-control inline-bottom" name="addr_bldg" v-model="edit.addr_bldg" placeholder="N/A" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Street</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_street || 'N/A' }}</p>
                                                    <input v-else id="addr_street" class="form-control inline-bottom" name="addr_street" v-model="edit.addr_street" placeholder="N/A" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Baranggay</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_brgy || 'N/A' }}</p>
                                                    <input v-else id="addr_brgy" class="form-control inline-bottom" name="addr_brgy" v-model="edit.addr_brgy" placeholder="N/A" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">City</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_city || 'N/A' }}</p>
                                                    <input v-else id="addr_city" class="form-control inline-bottom" name="addr_city" v-model="edit.addr_city" placeholder="N/A" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Province</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_code || 'N/A' }}</p>
                                                    <input v-else id="addr_code" class="form-control inline-bottom" name="addr_prov" v-model="edit.addr_prov" placeholder="N/A" />
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Zip Code</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_code || 'N/A' }}</p>
                                                    <input v-else id="addr_code" class="form-control inline-bottom" name="addr_code" v-model="edit.addr_code" placeholder="N/A" />
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">RDO Code</label>
                                                    <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.rdo || 'N/A' }}</p>
                                                    <input v-else id="rdo" class="form-control inline-bottom" name="rdo" v-model="edit.rdo" placeholder="N/A" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="chat-header border-bottom pb-2" v-if="currentTab === 'mission_vision'">
                                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                <h6 class="card-title mb-0">Mission</h6>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <textarea id="maxlength-textarea" class="form-control" maxlength="1000" rows="8" placeholder="This textarea has a limit of 100 chars." v-model="data.mission"></textarea>
                                                </div>
                                            </div>

                                            <hr class="my-5">

                                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                <h6 class="card-title mb-0">Vision</h6>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <textarea id="maxlength-textarea" class="form-control" maxlength="1000" rows="8" placeholder="This textarea has a limit of 100 chars." v-model="data.vision"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="chat-header border-bottom pb-2" v-if="currentTab === 'emp_handbook'">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div class="col-md-6">
                                                    <!-- You can add other content here if needed -->
                                                </div>
                                                <div>
                                                    <button type="button" class="btn btn-outline-primary btn-icon-text" style="border: none;border-radius: 50%" data-bs-toggle="modal" data-bs-target="#addCompanyAttachment">
                                                        <i class="icon-lg mdi mdi-plus-circle"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div v-for="(at, index) in attachment" :key="at.company_id" @click="highlightRow(index)" class="col-xl-3 col-sm-6 mb-4">
                                                    <div class="card action-buttons">
                                                        <div class="card-body d-flex flex-column justify-content-center align-items-center" style="height: 225px; border-radius: 6px;" :class="{ 'active-row': activeRow === index }">
                                                            <div class="text-center mb-3 hover-text">
                                                                {{ at.doctype }}
                                                            </div>
                                                            <div style="display: flex;">
                                                                <a class="action-button pdf" :href="getAttachmentPath(at.attachment)" target="_blank" rel="noopener noreferrer" title="View PDF" v-if="at.attachment">
                                                                    <i class="mdi mdi-file-pdf-box"></i>
                                                                </a>
                                                                <a class="action-button delete" href="javascript:;" title="Delete" @click="deleteAttachment(at)">
                                                                    <i class="mdi mdi-delete"></i>
                                                                </a>
                                                                <a class="action-button upload" href="javascript:;" title="Edit" @click="editAttachment(at)">
                                                                    <i class="mdi mdi-upload"></i>
                                                                </a>
                                                            </div>
                                                            <div v-if="isEditingAttachment(at.id)">
                                                                <input class="form-control file-input-small" type="file" id="formFile" ref="fileInput" accept="application/pdf" @change="handleFileUpload($event, at)">
                                                            </div>
                                                            <div class="mt-3 d-inline-flex gap-2" v-if="isEditingAttachment(at.id)">
                                                                <a class="save1" href="javascript:;" title="Save" @click="uploadAttachment($event, at)">
                                                                    <i class="mdi mdi-content-save-check-outline"></i>
                                                                </a>
                                                                <a class="cancel1" href="javascript:;" title="Cancel" @click="cancelEditAttachment(at)">
                                                                    <i class="mdi mdi-cancel"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-3 modal-footer">
                                        <button @click="cancelEdit" v-if="canEdit" class="btn btn-danger">Cancel</button>
                                        <button v-if="canEdit" class="btn btn-primary" @click="handleSubmit">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addCompanyAttachment" tabindex="-1" aria-labelledby="addCompanyAttachmentLabel" aria-hidden="true">
        <div class="modal-dialog draggable-header">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCompanyAttachmentLabel">Create Statement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="handleAttachment">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mb-3" style="text-align: center;">
                                <input type="text"
                                    class="form-control"
                                    v-model="add.doctype"
                                    :placeholder="'Enter Document Type'"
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
                <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAttachment">
                    <i class="mdi mdi-plus-thick"></i>
                    Add
                </button>
            </div>
            </div>
        </div>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { onMounted, ref, computed, getCurrentInstance } from "vue";

const data = ref([]);
const fileInput = ref(null);
const attachment = ref({});
const isLoading = ref(false);
const isUploading = ref(false);

const selectedFile = ref(null);
const canEdit = ref(false);
const isEditingProfile = ref(false);
const editingAttachmentId = ref(null);
const isSpinner = ref(true);

const getAttachmentPath = (filename) => {
  return `/assets/documents/emp_handbook/${filename}`
};

const isEditingAttachment = (id) => {
    return editingAttachmentId.value === id;
};

const editAttachment = (attachment) => {
    editingAttachmentId.value = attachment.id;
};

const cancelEditAttachment = () => {
    editingAttachmentId.value = '';
};

const handleFileUpload = (event, attachment) => {
    fileInput.value = event.target;
};

const uploadAttachment = async (event, attachment) => {
    const file = fileInput.value.files[0];

    const formData = new FormData();
    formData.append('attachment', file);
    formData.append('id', attachment.id);
    formData.append('doctype', attachment.doctype);

    try {
        const res = await axios.post('api/hr/uploadAttachment', formData);
        
        if (res.data.success) {
            showAlert('success', 'Attachment Uploaded', `Attachment for ${attachment.doctype} uploaded!`);
            isSpinner.value = true;
            fetchEmployeeDetails();
            editingAttachmentId.value = '';
        } else {
            showAlert('error', 'Upload Failed', res.data.message || 'There was an issue with the upload.');
        }
    } catch (error) {
        showAlert('error', 'Upload Failed', error.response ? error.response.data.message : 'An unexpected error occurred.');
    }
};

const isSaved = ref(false);
const isSavedAttachement = ref(false);

const currentTab = ref('contact_gov');
const isDisabled = ref({
    'contact_gov': true,
    'address': true,
    'mission_vision': true,
    'emp_handbook': true,
})

const filterOptions = ref({
    industry : [],
});

const edit = ref({});

const add = ref({
    doctype : '',
});

const errors = ref({});
const originalData = ref({});

const activeRow = ref(null);

const highlightRow = (index) => {
  activeRow.value = index;
};

async function fetchEmployeeDetails(params = {}) {
    isLoading.value = true;
    try {
        const res = await axios.get("api/employee/employee_details", { params });
        data.value = res.data.employee_details;
        console.log(data.value);
        // attachment.value = res.data.attachment;
        edit.value = { ...data.value };
        originalData.value = { ...data.value };
        filterOptions.value = res.data.filter;
    } catch (err) {
        console.error("Error fetching company profile:", err);
    } finally {
        isLoading.value = false;
    }
}

onMounted(async () => {
    fetchEmployeeDetails();
    
    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;
    const addModal = document.getElementById('addCompanyAttachment');
    
    if (addModal) {
        makeDraggable(addModal);
    }
});

const formatTIN = (tin) => {
  if (!tin) return '';
  return tin.replace(/(\d{3})(\d{3})(\d{3})(\d{3})/, '$1-$2-$3-$4');
};

const formatInputTIN = (event) => {
    const input = event.target.value.replace(/\D/g, '');
    if (input.length <= 12) {
        edit.value.idbir = input.replace(/(\d{3})(\d{0,3})(\d{0,3})(\d{0,3})/, (_, g1, g2, g3, g4) => {
            return [g1, g2, g3, g4].filter(Boolean).join('-');
        });
    }
};

const formatSSS = (sss) => {
  if (!sss) return '';
  return sss.replace(/(\d{2})(\d{7})(\d{1})/, '$1-$2-$3');
};

const formatInputSSS = (event) => {
    const input = event.target.value.replace(/\D/g, '');
    if (input.length <= 10) {
        edit.value.idsss = input.replace(/(\d{2})(\d{0,7})(\d{0,1})/, (_, g1, g2, g3) => {
            return [g1, g2, g3].filter(Boolean).join('-');
        });
    }
};

const formatPhilhealth = (philhealth) => {
  if (!philhealth) return '';
  return philhealth.replace(/(\d{2})(\d{9})(\d{1})/, '$1-$2-$3');
};

const formatInputPhilhealth = (event) => {
    const input = event.target.value.replace(/\D/g, '');
    if (input.length <= 10) {
        edit.value.idhealth = input.replace(/(\d{2})(\d{0,9})(\d{0,1})/, (_, g1, g2, g3) => {
            return [g1, g2, g3].filter(Boolean).join('-');
        });
    }
};

const formatPagIbig = (pagibig) => {
  if (!pagibig) return '';
  return pagibig.replace(/(\d{4})(\d{4})(\d{4})/, '$1-$2-$3');
};

const formatInputPagIbig = (event) => {
    const input = event.target.value.replace(/\D/g, '');
    if (input.length <= 10) {
        edit.value.idibig = input.replace(/(\d{4})(\d{0,4})(\d{0,4})/, (_, g1, g2, g3) => {
            return [g1, g2, g3].filter(Boolean).join('-');
        });
    }
};

const formatPhoneNumber = () => {
    let number = edit.value.cnumber.trim();

    if (number.startsWith('+639')) {
        number = '09' + number.slice(4);
    }

    number = number.replace(/\D/g, '').slice(0, 11);

    if (number.length === 11) {
        edit.value.cnumber = `${number.slice(0, 4)}-${number.slice(4, 7)}-${number.slice(7)}`;
    } else {
        edit.value.cnumber = number;
    }
};

const validate = () => {
    errors.value = {}; // Clear previous errors

    // Validate company name
    if (!edit.value.companyname || edit.value.companyname.trim() === '') {
        errors.value.companyname = "Company name is required.";
    }

    // Validate industry
    if (!edit.value.idind || String(edit.value.idind).trim() === '') {
        errors.value.idind = "Industry is required.";
    }

    // Validate Unit Type
    if (!edit.value.unittype || String(edit.value.unittype).trim() === '') {
        errors.value.unittype = "Unit Type is required.";
    }

    // Validate Size
    if (!edit.value.idsize || String(edit.value.idsize).trim() === '') {
        errors.value.idsize = "Company Size is required.";
    }

    // Validate idbir
    if (!edit.value.idbir || edit.value.idbir.trim() === '') {
        edit.value.idbir = "N/A";
    } else if (edit.value.idbir.replace(/-/g, '').length > 12) {
        errors.value.idbir = "TIN Number cannot exceed 12 digits.";
    }

    // Validate idsss
    if (!edit.value.idsss || edit.value.idsss.trim() === '') {
        edit.value.idsss = "N/A";
    } else if (edit.value.idsss.replace(/-/g, '').length > 10) {
        errors.value.idsss = "SSS Number cannot exceed 10 digits.";
    }

    // Validate idhealth
    if (!edit.value.idhealth || edit.value.idhealth.trim() === '') {
        edit.value.idhealth = "N/A";
    } else if (edit.value.idhealth.replace(/-/g, '').length > 12) {
        errors.value.idhealth = "Philhealth Number cannot exceed 12 digits.";
    }

    // Validate idibig
    if (!edit.value.idibig || edit.value.idibig.trim() === '') {
        edit.value.idibig = "N/A";
    } else if (edit.value.idibig.replace(/-/g, '').length > 12) {
        errors.value.idibig = "Philhealth Number cannot exceed 12 digits.";
    }

    // Validate phone number
    if (!edit.value.cnumber || String(edit.value.cnumber).trim() === '') {
        edit.value.cnumber = "N/A";
    } else {
        const phonePattern = /^[\d-]+$/;
        if (!phonePattern.test(edit.value.cnumber) || edit.value.cnumber.length > 13) {
            errors.value.cnumber = "Phone number must only contain numbers and hyphens, and cannot exceed 11 characters.";
        }
    }

    // Validate Email
    if (!edit.value.email || String(edit.value.email).trim() === '') {
            edit.value.email = "N/A";
        } else {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(edit.value.email)) {
                errors.value.email = "Please enter a valid email address.";
            }
        }

    // Validate Website
    if (!edit.value.website || String(edit.value.website).trim() === '') {
        edit.value.website = "N/A";
    } else {
        const websitePattern = /^(https?:\/\/)?(www\.)?[a-zA-Z0-9-]+\.[a-zA-Z]{2,}([\/\w .-]*)*\/?$/;
        if (!websitePattern.test(edit.value.website)) {
            errors.value.website = "Please enter a valid website URL.";
        }
    }

    return Object.keys(errors.value).length === 0;
};

const profileImage = computed(() => 
  selectedFile.value 
    ? URL.createObjectURL(selectedFile.value)
    : edit.value.profile 
      ? `/assets/images/profile/${edit.value.profile}`
      : '/assets/images/profile/default.webp'
);

const uploadProfileImage = async () => {
  if (!selectedFile.value) return;
  const formData = new FormData();
  
  formData.append('profile_image', selectedFile.value);

  await axios.post("api/hr/uploadProfileImage", formData).then((res) => {
    showAlert('success', 'Update Image Successful', 'Company profile image updated!');
    
        isSpinner.value = true;
        fetchEmployeeDetails();
        isEditingProfile.value = false;
        selectedFile.value = null;
    })
};

const changeTab = (tab) => {
    currentTab.value = tab;
    isDisabled.value[tab] = true;
    errors.value = {};
}

function toggleEdit() {
    if (!canEdit.value) {
        edit.value = { ...data.value };
    }
    canEdit.value = !canEdit.value;
}


function cancelEdit() {
    edit.value = { ...originalData.value };
    canEdit.value = false;
}

async function saveData() {
    const res = await axios.post("api/hr/updateCompanyProfile", edit.value);
    if (res.data.success) {
        data.value = { ...edit.value };
        originalData.value = { ...edit.value };
        canEdit.value = false;
        showAlert('success', 'Success', res.data.message);
    } else {
        console.error("Update failed:", res.data.message);
        showAlert('error', 'Error', res.data.message);
    }
}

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

const handleSubmit = () => {
    if (validate()) {
        saveData();
    }
};

const handleAttachment = async () => {
    const fields = ['doctype'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) errors.value[field] = `${field.charAt(0).toUpperCase() + field.slice(1)} is required.`;
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    try {
        const { data } = await axios.post("api/hr/addCompanyAttachment", add.value);
        if (data.success) {
            add.value = { doctype: '',
                        };
            await fetchEmployeeDetails();
            $("#addCompanyAttachment").modal("hide");
            showAlert('success', 'Success!', data.message);
        } else {
            showAlert('error', 'Error!', data.message);
        }
    } catch (error) {
        showAlert('error', error.response?.status === 422 ? 'Validation Error' : error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the position. Please try again.');
    }
};

const deleteAttachment = async (attachment) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the attachment for company employee's handbook?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.post('/api/hr/deleteAttachment', {
                id: attachment.id,
                attachment: attachment.doctype
            });

            if (response.data.success) {
                await fetchEmployeeDetails();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting position:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the attachment.');
        }
    }
};
</script>