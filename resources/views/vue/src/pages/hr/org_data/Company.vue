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
    background-color: #5856d1;
    font-weight: bold;
  }
  
  .bottom-border {
      border-bottom: 1px solid #ccc;
      padding: 5px;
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
                                                              <div v-if="isUploading" class="spinner-border text-primary mt-2" role="status">
                                                                  <span class="visually-hidden">Loading...</span>
                                                              </div>
                                                              <input class="form-control file-input-small" type="file" id="formFile"  @change="handleFileChange" :disabled="isUploading">
                                                              <div class="mt-3" v-if="isEditingProfile && !isSaved">
                                                                  <button type="submit" class="btn btn-outline-primary" :disabled="isUploading" @click="saveProfile">Save</button>
                                                              </div>
                                                          </div>
                                                          <div class="mb-3">
                                                          <label for="name" class="form-label">Name<span class="text-danger"> *</span></label>
                                                          <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.companyname }}</p>
                                                          <input v-else id="name" class="form-control inline-bottom" name="name" v-model="edit.companyname" placeholder="N/A" />
                                                          <span v-if="errors.companyname" class="text-danger">{{ errors.companyname }}</span>
                                                      </div>
                                                          <div class="mb-3">
                                                              <label for="industry" class="form-label">Industry<span class="text-danger"> *</span></label>
                                                              <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.indname || 'N/A' }}</p>
                                                              <CSelect v-else
                                                                  v-model="edit.idind"
                                                                  :options="filterOptions.industry" 
                                                              />
                                                          </div>
                                                          <div class="mb-3">
                                                              <label for="type" class="form-label">Type<span class="text-danger"> *</span></label>
                                                              <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.unittype_desc || 'N/A' }}</p>
                                                              <CSelect v-else 
                                                                  v-model="edit.unittype"
                                                                  :options="[{value:1, label:'Public'},{value:2, label:'Private'},{value:3, label:'Non-Profit'}]"
                                                                  :placeholder="'Select Company Type'"
                                                              />
                                                          </div>
                                                          <div class="mb-3">
                                                              <label for="size" class="form-label">Size<span class="text-danger"> *</span></label>
                                                              <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.size || 'N/A' }}</p>
                                                              <CSelect v-else 
                                                                  v-model="edit.idsize"
                                                                  :options="[{value:1, label:'1-49'},{value:2, label:'50-99'},{value:3, label:'100-299'},{value:4, label:'200-399'},{value:5, label:'400-499'},{value:6, label:'500-599'}]"
                                                                  :placeholder="'Select Company Type'"
                                                              />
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
                                                      <i class="me-1 icon-md  mdi mdi-book-open-blank-variant"
                                                      :class="{ 'text-primary': currentTab === 'contact_gov' }">
                                                      </i>
                                                      <a class="pt-1px d-none d-md-block nav-link" 
                                                      :class="{ 'text-primary': currentTab === 'contact_gov' }" href="#">Contact and Government Details</a>
                                                  </li>
                                                  <li class="ms-3 ps-3 border-start d-flex align-items-center"  @click="changeTab('address')">
                                                      <i class="me-1 icon-md mdi mdi-map-marker-outline"
                                                      :class="{ 'text-primary': currentTab === 'address' }">
                                                      </i>
                                                      <a class="pt-1px d-none d-md-block nav-link"
                                                      :class="{ 'text-primary': currentTab === 'address' }" href="#">Address</a>
                                                  </li>
                                                  <li class="ms-3 ps-3 border-start d-flex align-items-center" @click="changeTab('mission_vision')">
                                                      <i class="me-1 icon-md mdi mdi-account-star-outline"
                                                      :class="{ 'text-primary': currentTab === 'mission_vision' }">
                                                      </i>
                                                      <a class="pt-1px d-none d-md-block nav-link"
                                                      :class="{ 'text-primary': currentTab === 'mission_vision' }" href="#">Mission/Vision</a>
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
                                                      <label class="form-label">Phone Number<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.cnumber || 'N/A' }}</p>
                                                      <input v-else id="cnumber" class="form-control inline-bottom" name="cnumber" v-model="edit.cnumber" placeholder="N/A" />
                                                  </div>
                                                  <div class="col">
                                                      <label class="form-label">Fax Number<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.fnumber || 'N/A' }}</p>
                                                      <input v-else id="fnumber" class="form-control inline-bottom" name="fnumber" v-model="edit.fnumber" placeholder="N/A" />
                                                  </div>
                                              </div>
                                              <div class="row mb-3">
                                                  <div class="col">
                                                      <label class="form-label">Email<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.email || 'N/A' }}</p>
                                                      <input v-else id="email" class="form-control inline-bottom" name="email" v-model="edit.email" placeholder="N/A" />
                                                  </div>
                                                  <div class="col">
                                                      <label class="form-label">Website<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.website || 'N/A' }}</p>
                                                      <input v-else id="website" class="form-control inline-bottom" name="website" v-model="edit.website" placeholder="N/A" />
                                                  </div>
                                              </div>
  
                                              <hr class="my-4">
  
                                              <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                  <h6 class="card-title mb-0">Government ID's</h6>
                                              </div>
                                              <!-- Government IDs Form -->
                                              <div class="row mb-3">
                                                  <div class="col">
                                                      <label class="form-label">TIN<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.idbir || 'N/A' }}</p>
                                                      <input v-else id="idbir" class="form-control inline-bottom" name="idbir" v-model="edit.idbir" placeholder="N/A" />
                                                  </div>
                                                  <div class="col">
                                                      <label class="form-label">SSS<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.idsss || 'N/A' }}</p>
                                                      <input v-else id="idsss" class="form-control inline-bottom" name="idsss" v-model="edit.idsss" placeholder="N/A" />
                                                  </div>
                                              </div>
                                              <div class="row mb-3">
                                                  <div class="col">
                                                      <label class="form-label">Philhealth<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.idhealth || 'N/A' }}</p>
                                                      <input v-else id="idhealth" class="form-control inline-bottom" name="idhealth" v-model="edit.idhealth" placeholder="N/A" />
                                                  </div>
                                                  <div class="col">
                                                      <label class="form-label">Pag-ibig<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.idibig || 'N/A' }}</p>
                                                      <input v-else id="idibig" class="form-control inline-bottom" name="idibig" v-model="edit.idibig" placeholder="N/A" />
                                                  </div>
                                              </div>
                                          </div>
                                          <div class="chat-header border-bottom pb-2" v-if="currentTab === 'address'">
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
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_bldg || 'N/A' }}</p>
                                                      <input v-else id="addr_bldg" class="form-control inline-bottom" name="addr_bldg" v-model="edit.addr_bldg" placeholder="N/A" />
                                                  </div>
                                                  <div class="col-md-6">
                                                      <label class="form-label">Street<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_street || 'N/A' }}</p>
                                                      <input v-else id="addr_street" class="form-control inline-bottom" name="addr_street" v-model="edit.addr_street" placeholder="N/A" />
                                                  </div>
                                              </div>
                                              <div class="row mb-3">
                                                  <div class="col">
                                                      <label class="form-label">Baranggay<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_brgy || 'N/A' }}</p>
                                                      <input v-else id="addr_brgy" class="form-control inline-bottom" name="addr_brgy" v-model="edit.addr_brgy" placeholder="N/A" />
                                                  </div>
                                                  <div class="col-md-6">
                                                      <label class="form-label">City<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_city || 'N/A' }}</p>
                                                      <input v-else id="addr_city" class="form-control inline-bottom" name="addr_city" v-model="edit.addr_city" placeholder="N/A" />
                                                  </div>
                                              </div>
                                              <div class="row mb-3">
                                                  <div class="col">
                                                      <label class="form-label">Province<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_code || 'N/A' }}</p>
                                                      <input v-else id="addr_code" class="form-control inline-bottom" name="addr_prov" v-model="edit.addr_prov" placeholder="N/A" />
                                                  </div>
                                                  <div class="col-md-3">
                                                      <label class="form-label">Zip Code<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.addr_code || 'N/A' }}</p>
                                                      <input v-else id="addr_code" class="form-control inline-bottom" name="addr_code" v-model="edit.addr_code" placeholder="N/A" />
                                                  </div>
                                                  <div class="col-md-3">
                                                      <label class="form-label">RDO Code<span class="text-danger"> *</span></label>
                                                      <p class="text-muted fw-medium mb-2 bottom-border" v-if="!canEdit">{{ data.rdo || 'N/A' }}</p>
                                                      <input v-else id="rdo" class="form-control inline-bottom" name="rdo" v-model="edit.rdo" placeholder="N/A" />
                                                  </div>
                                              </div>
                                          </div>
                                          <div class="chat-header border-bottom pb-2" v-if="currentTab === 'mission_vision'">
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
                                                      <textarea id="maxlength-textarea" class="form-control" maxlength="100" rows="8" placeholder="This textarea has a limit of 100 chars." v-model="data.mission"></textarea>
                                                  </div>
                                              </div>
  
                                              <hr class="my-5">
  
                                              <div class="d-flex justify-content-between align-items-baseline mb-3">
                                                  <h6 class="card-title mb-0">Vision</h6>
                                              </div>
                                              <div class="row mb-3">
                                                  <div class="col">
                                                      <textarea id="maxlength-textarea" class="form-control" maxlength="100" rows="8" placeholder="This textarea has a limit of 100 chars." v-model="data.vision"></textarea>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="d-flex flex-wrap justify-content-end gap-2 mt-3 modal-footer">
                                          <button @click="cancelEdit" v-if="canEdit" class="btn btn-danger">Cancel</button>
                                          <button v-if="canEdit" class="btn btn-primary" @click="saveData">Save</button>
                                      </div>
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
  import { onMounted, ref, computed } from "vue";
  
  const data = ref([]);
  const isLoading = ref(false);
  const isUploading = ref(false);
  
  const selectedFile = ref(null);
  const canEdit = ref(false);
  const isEditingProfile = ref(false);
  const isSaved = ref(false);
  
  const currentTab = ref('contact_gov');
  
  const filterOptions = ref({
      industry : [],
  });
  
  const edit = ref({});
  const errors = ref({});
  const originalData = ref({});
  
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
  
  const validate = () => {
      errors.value = {}; // Clear previous errors
  
      // Validate company name
      if (!edit.value.companyname) {
          errors.value.companyname = "Company name is required.";
      } else if (edit.value.companyname.length > 255) {
          errors.value.companyname = "Company name cannot exceed 255 characters.";
      }
  
      // Validate email
      if (!edit.value.email) {
          errors.value.email = "Email is required.";
      } else if (!/\S+@\S+\.\S+/.test(edit.value.email)) {
          errors.value.email = "Email is invalid.";
      } else if (edit.value.email.length > 255) {
          errors.value.email = "Email cannot exceed 255 characters.";
      }
  
      // Add other field validations similarly...
  
      return Object.keys(errors.value).length === 0; // Return true if no errors
  };
  
  async function fetchCompany(params = {}) {
      isLoading.value = true;
      try {
          const res = await axios.get("api/hr/companyProfile", { params });
          data.value = res.data.company;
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
      fetchCompany();
  });
  
  const profileImage = computed(() => 
    selectedFile.value 
      ? URL.createObjectURL(selectedFile.value)
      : edit.value.profile 
        ? `/assets/images/profile/${edit.value.profile}`
        : '/assets/images/profile/company_revised.webp'
  );
  
  const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
      selectedFile.value = file;
      isEditingProfile.value = true;
    }
  };
  
  const uploadProfileImage = async () => {
    if (!selectedFile.value) return;
    const formData = new FormData();
    
    formData.append('profile_image', selectedFile.value);
  
    await axios.post("api/hr/uploadProfileImage", formData).then((res) => {
      showAlert('success', 'Update Image Successful', 'Company profile image updated!');
      
          isSpinner.value = true;
          fetchCompany();
          isEditingProfile.value = false;
          selectedFile.value = null;
      })
  };
  
  const saveProfile = () => {
    isUploading.value = true;
  
    uploadProfileImage();
  
    setTimeout(() => {
      isUploading.value = false;
      isSaved.value = true;
    }, 2000);
  };
  
  const changeTab = (tab) => {
      currentTab.value = tab;
      isDisabled.value[tab] = true;
      error.value = {};
  }
  
  async function updateEntries(entries) {
      let filterValue = filter.value;
      const urlData = { entries , ...filterValue };
      await fetchCompany(urlData);
  }
  
  // Enable edit mode
  function toggleEdit() {
      if (!canEdit.value) {
          edit.value = { ...data.value };
      }
      canEdit.value = !canEdit.value;
  
      console.log('Can edit :', edit.value);
  }
  
  // Cancel edit and revert changes
  function cancelEdit() {
      edit.value = { ...originalData.value };
      canEdit.value = false;
  }
  
  // Save changes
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
  
  </script>