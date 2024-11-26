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
            <div class="col-lg-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Information</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><span class="mdi mdi-pencil"></span> &nbsp; Edit</a>
                                </div>
                            </div>
                        </div>
                        <form id="signupForm">
                            <div class="mb-3">
                                <img :src="profileImage" alt="User" class="profile-image">
                                <div class="camera-icon cursor-pointer" @click="triggerUpload">
                                    <i class="mdi mdi-camera-outline"></i>
                                </div>
                                <input class="form-control" type="file" id="formFile">
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name<span class="text-danger"> *</span></label>
                                <input id="name" class="form-control" name="name" type="text">
                            </div>
                            <div class="mb-3">
                                <label for="industry" class="form-label">Industry<span class="text-danger"> *</span></label>
                                <input id="industry" class="form-control" name="industry" type="text">
                            </div>
                            <div class="mb-3">
                                <label for="type" class="form-label">Type<span class="text-danger"> *</span></label>
                                <select class="form-select" name="type" id="type">
                                    <option selected disabled>Select type</option>
                                    <option>Public</option>
                                    <option>Private</option>
                                    <option>Non-Profi</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="size" class="form-label">Size<span class="text-danger"> *</span></label>
                                <select class="form-select" name="size" id="size">
                                    <option selected disabled>Select size</option>
                                    <option>1-49</option>
                                    <option>50-99</option>
                                    <option>100-299</option>
                                    <option>200-399</option>
                                    <option>400-499</option>
                                    <option>500-599</option>
                                </select>
                            </div>
							<div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                <button type="button" class="btn btn-danger">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
						</form>
					</div>
				</div>
            </div>
            <div class="col-lg-8">
                <div class="row">
                    <!-- Contact Details -->
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Contact Details</h6>
                                </div>
                                <!-- Contact Details Form -->
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label">Phone Number<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" />
                                    </div>
                                    <div class="col">
                                        <label class="form-label">Fax Number<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label">Email<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="email" />
                                    </div>
                                    <div class="col">
                                        <label class="form-label">Website<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" />
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Government IDs -->
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <h6 class="card-title mb-0">Government ID's</h6>
                                </div>
                                <!-- Government IDs Form -->
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label">TIN<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" />
                                    </div>
                                    <div class="col">
                                        <label class="form-label">SSS<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label">Philhealth<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" />
                                    </div>
                                    <div class="col">
                                        <label class="form-label">Pag-ibig<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" />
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
                                <input class="form-control mb-4 mb-md-0" data-inputmask="'alias': 'datetime'" data-inputmask-inputformat="dd/mm/yyyy"/>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Street<span class="text-danger"> *</span></label>
                                <input class="form-control" data-inputmask="'alias': 'datetime'" data-inputmask-inputformat="hh:mm tt" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Baranggay<span class="text-danger"> *</span></label>
                                <input class="form-control mb-4 mb-md-0" data-inputmask="'alias': 'datetime'" data-inputmask-inputformat="dd/mm/yyyy"/>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City<span class="text-danger"> *</span></label>
                                <input class="form-control" data-inputmask="'alias': 'datetime'" data-inputmask-inputformat="hh:mm tt" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Province<span class="text-danger"> *</span></label>
                                <input class="form-control mb-4 mb-md-0" data-inputmask="'alias': 'datetime'" data-inputmask-inputformat="dd/mm/yyyy"/>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Zip Code<span class="text-danger"> *</span></label>
                                <input class="form-control" data-inputmask="'alias': 'datetime'" data-inputmask-inputformat="hh:mm tt" />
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
                                                            <tr @click="viewStatement(li)">
                                                                <td>
                                                                    <div>Code of Conduct Cover</div>
                                                                    <div>
                                                                        <input class="form-control" type="file" id="formFile">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr @click="viewStatement(li)">
                                                                <td>
                                                                    <div>Aknowledgement</div>
                                                                    <div>
                                                                        <input class="form-control" type="file" id="formFile">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr @click="viewStatement(li)">
                                                                <td>
                                                                    <div>Code of Discipline Part 1</div>
                                                                    <div>
                                                                        <input class="form-control" type="file" id="formFile">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr @click="viewStatement(li)">
                                                                <td>
                                                                    <div>Code of Discipline Part 2</div>
                                                                    <div>
                                                                        <input class="form-control" type="file" id="formFile">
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
import * as XLSX from "xlsx";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref(10);

const totalItems = ref([]);
const columnCount = ref([]);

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

async function fetchHiredDates(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/companyProfile", { params }).then((res) => {
        data.value = res.data.company;
        console.log(data.value);
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    fetchHiredDates();
});

async function handleReset() {
    filter.value.employee = '';
    filter.value.position = '';
    filter.value.units= '';
    filter.value.hiredfrom= '';
    filter.value.hiredto= '';
    await fetchHiredDates();
};

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await fetchHiredDates(urlData);
}

</script>