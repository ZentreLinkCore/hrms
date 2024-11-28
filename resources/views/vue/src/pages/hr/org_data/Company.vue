<style scoped>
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

/* Customize file input */
.file-input-small {
    width: 200px; /* Adjust the width as needed */
    padding: 5px;
    font-size: 12px;
    margin-top: 10px; /* Add spacing between elements */
}

/* Customize profile image */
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
  background-color: #5856d1; /* Highlight color */
  font-weight: bold; /* Optional for emphasis */
}
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Organizational Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Company</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin">
                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card grid-view">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Company Profile</h6>
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><span class="mdi mdi-pencil"></span> &nbsp; Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row position-relative">
                                    <div class="col-lg-4 chat-aside border-end-lg">
                                        <div class="aside-content">
                                            <div class="aside-header">
                                                <div class="table-responsive">
                                                    <h6 class="card-title mb-0">Information</h6>
                                                    <form id="signupForm">
                                                        <div class="form-center">
                                                            <img 
                                                                :src="profileImage" 
                                                                alt="User Profile" 
                                                                class="profile-image"
                                                                @error="profileImage = '/assets/images/logo-sub-mini.png'" 
                                                            >
                                                            <input 
                                                                class="form-control file-input-small" 
                                                                type="file" 
                                                                id="formFile" 
                                                                @change="uploadProfileImage"
                                                            >
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Name<span class="text-danger"> *</span></label>
                                                            <input 
                                                                id="name" 
                                                                class="form-control custom-disabled" 
                                                                name="name" 
                                                                type="text" 
                                                                v-model="data.companyname" 
                                                                :disabled="!canEdit" 
                                                                placeholder="N/A"
                                                            >
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="industry" class="form-label">Industry<span class="text-danger"> *</span></label>
                                                            <input
                                                                id="industry"
                                                                class="form-control custom-disabled"
                                                                name="industry"
                                                                type="text"
                                                                v-model="data.indname"
                                                                :disabled="!canEdit" 
                                                                placeholder="N/A"
                                                            >
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="type" class="form-label">Type<span class="text-danger"> *</span></label>
                                                            <input
                                                                id="type"
                                                                class="form-control custom-disabled"
                                                                name="type"
                                                                type="text"
                                                                v-model="data.unittype_desc"
                                                                :disabled="!canEdit" 
                                                                placeholder="N/A"
                                                            >
                                                            <!-- <select class="form-select" name="type" id="type">
                                                                <option selected disabled>Select type</option>
                                                                <option>Public</option>
                                                                <option>Private</option>
                                                                <option>Non-Profi</option>
                                                            </select> -->
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="size" class="form-label">Size<span class="text-danger"> *</span></label>
                                                            <input
                                                                id="size"
                                                                class="form-control custom-disabled"
                                                                name="size"
                                                                type="text"
                                                                v-model="data.size"
                                                                :disabled="!canEdit" 
                                                                placeholder="N/A"
                                                            >
                                                            <!-- <select class="form-select" name="size" id="size">
                                                                <option selected disabled>Select size</option>
                                                                <option>1-49</option>
                                                                <option>50-99</option>
                                                                <option>100-299</option>
                                                                <option>200-399</option>
                                                                <option>400-499</option>
                                                                <option>500-599</option>
                                                            </select> -->
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 chat-content">
                                        <div class="chat-header border-bottom pb-2">
                                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                <h6 class="card-title mb-0">Contact Details</h6>
                                            </div>
                                            <!-- Contact Details Form -->
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Phone Number<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="cnumber"
                                                        class="form-control custom-disabled"
                                                        name="cnumber"
                                                        type="text"
                                                        v-model="data.cnumber"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Fax Number<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="fnumber"
                                                        class="form-control custom-disabled"
                                                        name="fnumber"
                                                        type="text"
                                                        v-model="data.fnumber"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Email<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="email"
                                                        class="form-control custom-disabled"
                                                        name="email"
                                                        type="text"
                                                        v-model="data.email"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Website<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="website"
                                                        class="form-control custom-disabled"
                                                        name="website"
                                                        type="text"
                                                        v-model="data.website"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                            </div>

                                            <hr class="my-5">

                                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                <h6 class="card-title mb-0">Government ID's</h6>
                                            </div>
                                            <!-- Government IDs Form -->
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">TIN<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="idbir"
                                                        class="form-control custom-disabled"
                                                        name="idbir"
                                                        type="text"
                                                        v-model="data.idbir"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">SSS<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="idsss"
                                                        class="form-control custom-disabled"
                                                        name="idsss"
                                                        type="text"
                                                        v-model="data.idsss"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="form-label">Philhealth<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="idhealth"
                                                        class="form-control custom-disabled"
                                                        name="idhealth"
                                                        type="text"
                                                        v-model="data.idhealth"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Pag-ibig<span class="text-danger"> *</span></label>
                                                    <input
                                                        id="idibig"
                                                        class="form-control custom-disabled"
                                                        name="idibig"
                                                        type="text"
                                                        v-model="data.idibig"
                                                        :disabled="!canEdit" 
                                                        placeholder="N/A"
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-3 modal-footer">
                                        <button type="button" class="btn btn-danger">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			<div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Address</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><span class="mdi mdi-pencil"></span> &nbsp; Edit</a>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Unit No. and Building<span class="text-danger"> *</span></label>
                                <input
                                    id="addr_bldg"
                                    class="form-control custom-disabled"
                                    name="addr_bldg"
                                    type="text"
                                    v-model="data.addr_bldg"
                                    :disabled="!canEdit" 
                                    placeholder="N/A"
                                >
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Street<span class="text-danger"> *</span></label>
                                <input
                                    id="addr_street"
                                    class="form-control custom-disabled"
                                    name="addr_street"
                                    type="text"
                                    v-model="data.addr_street"
                                    :disabled="!canEdit" 
                                    placeholder="N/A"
                                >
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Baranggay<span class="text-danger"> *</span></label>
                                <input
                                    id="addr_brgy"
                                    class="form-control custom-disabled"
                                    name="addr_brgy"
                                    type="text"
                                    v-model="data.addr_brgy"
                                    :disabled="!canEdit" 
                                    placeholder="N/A"
                                >
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City<span class="text-danger"> *</span></label>
                                <input
                                    id="addr_city"
                                    class="form-control custom-disabled"
                                    name="addr_city"
                                    type="text"
                                    v-model="data.addr_city"
                                    :disabled="!canEdit" 
                                    placeholder="N/A"
                                >
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Province<span class="text-danger"> *</span></label>
                                <input
                                    id="addr_prov"
                                    class="form-control custom-disabled"
                                    name="addr_prov"
                                    type="text"
                                    v-model="data.addr_prov"
                                    :disabled="!canEdit" 
                                    placeholder="N/A"
                                >
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Zip Code<span class="text-danger"> *</span></label>
                                <input
                                    id="addr_code"
                                    class="form-control custom-disabled"
                                    name="addr_code"
                                    type="text"
                                    v-model="data.addr_code"
                                    :disabled="!canEdit" 
                                    placeholder="N/A"
                                >
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">RDO Code<span class="text-danger"> *</span></label>
                                <input class="form-control" data-inputmask="'alias': 'datetime'" data-inputmask-inputformat="hh:mm tt" />
                            </div>
                        </div>
                        <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                            <button type="button" class="btn btn-danger">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-4 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Short Profile</h6>
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><span class="mdi mdi-pencil"></span> &nbsp; Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <textarea id="maxlength-textarea" class="form-control" maxlength="100" rows="8" placeholder="This textarea has a limit of 100 chars."></textarea>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Mission</h6>
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><span class="mdi mdi-pencil"></span> &nbsp; Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <textarea id="maxlength-textarea" class="form-control" maxlength="100" rows="8" placeholder="This textarea has a limit of 100 chars."></textarea>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Vision</h6>
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><span class="mdi mdi-pencil"></span> &nbsp; Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <textarea id="maxlength-textarea" class="form-control" maxlength="100" rows="8" placeholder="This textarea has a limit of 100 chars."></textarea>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card grid-view">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Employee's Handbook</h6>
                                </div>
                                <div class="row position-relative">
                                    <div class="col-lg-4 chat-aside border-end-lg">
                                        <div class="aside-content">
                                            <div class="aside-header">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th class="custom-th" style="text-align: center; vertical-align: middle">Statement</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-group-divider">
                                                            <tr v-for="(item, index) in statements" :key="index" @click="highlightRow(index)">
                                                                <td :class="{ 'active-row': activeRow === index }">
                                                                <div>{{ item.title }}</div>
                                                                <div>
                                                                    <input class="form-control file-input-small" type="file" id="formFile" />
                                                                </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 chat-content" style="height: 700px">
                                        <div class="chat-header border-bottom pb-2">
                                            <div class="d-flex justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <i data-feather="corner-up-left" id="backToChatList" class="icon-lg me-2 ms-n2 text-secondary d-lg-none"></i>
                                                    <div>
                                                        <span style="font-size: 34px;" class="mdi mdi-file-document-outline"></span>
                                                        <span style="font-size: 24px; padding-left: 10px;">View</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center me-n1">
                                                    <a class="me-3" type="button" data-bs-toggle="tooltip" data-bs-title="Download PDF file" @click="printContent('printLicences')">
                                                        <span style="font-size: 34px;" class="mdi mdi-briefcase-download-outline"></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="chat-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th class="custom-th" style="text-align: center">Document</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-group-divider">
                                                        <tr>
                                                            <td>
                                                                <div></div>
                                                            </td>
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
                </div>
            </div>
        </div>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { onMounted, ref } from "vue";

const data = ref([]);
const display = ref([]);
const isLoading = ref(false);

const profileImage = ref('/assets/images/logo-sub-mini.png');
const selectedFile = ref(null);
const canEdit = ref(false);

const filter = ref({
    hiredfrom : '',
    hiredto : '',
});
const filterOptions = ref({
    employees : [],
    positions : [],
    units : [],
});

const edit = ref([]);

const activeRow = ref(null);
const statements = ref([
  { title: "Code of Conduct Cover" },
  { title: "Acknowledgement" },
  { title: "Code of Discipline Part 1" },
  { title: "Code of Discipline Part 2" },
]);

const highlightRow = (index) => {
  activeRow.value = index;
};

async function fetchCompany(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/companyProfile", { params }).then((res) => {
        data.value = res.data.company;
        
        profileImage.value = data.value.profile ? data.value.profile : '/assets/images/logo-sub-mini.png';

        // display.value = {
        //     'employername' : res.data.company.employername,
        //     'rdo' : res.data.company.rdo,
        //     'companyname' : res.data.company.companyname,
        //     'profile' : res.data.company.profile,
        //     'cnumber' : res.data.company.cnumber,
        //     'fnumber' : res.data.company.fnumber,
        //     'email' : res.data.company.email,
        //     'idtype' : res.data.company.idtype,
        //     'idind' : res.data.company.idind,
        //     'idsize' : res.data.company.idsize,
        //     'website' : res.data.company.website,
        //     'idbir' : res.data.company.idbir,
        //     'idsss' : res.data.company.idsss,
        //     'idibig' : res.data.company.idibig,
        //     'idhealth' : res.data.company.idhealth,
        //     'addr_bldg' : res.data.company.addr_bldg,
        //     'addr_street' : res.data.company.addr_street,
        //     'addr_brgy' : res.data.company.addr_brgy,
        //     'addr_city' : res.data.company.addr_city,
        //     'addr_prov' : res.data.company.addr_prov,
        //     'addr_code' : res.data.company.addr_code,
        //     'mission' : res.data.company.mission,
        //     'vision' : res.data.company.vision,
        // }

        console.log(display.value);
        filterOptions.value = res.data.filter;
        isLoading.value = false;
    })
}

onMounted(async () => {
    fetchCompany();
});

// const profileImage = computed(() => 
//   selectedFile.value 
//     ? URL.createObjectURL(selectedFile.value)
//     : edit.value.profile 
//       ? `/assets/images/profile/${edit.value.profile}`
//       : '/assets/images/profile/SUB.png'
// );

async function uploadProfileImage(event) {
    const file = event.target.files[0];
    if (file) {
        const formData = new FormData();
        formData.append('image', file);

        try {
            const res = await axios.post("api/hr/uploadProfileImage", formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });

            if (res.data.imageUrl) {
                // Update profileImage with the new URL
                profileImage.value = `${res.data.imageUrl}?t=${Date.now()}`; // Add a timestamp to force refresh
            } else {
                console.error('No image URL returned by the server');
            }
        } catch (error) {
            console.error('Error uploading image:', error);
        }
    }
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await fetchCompany(urlData);
}

</script>