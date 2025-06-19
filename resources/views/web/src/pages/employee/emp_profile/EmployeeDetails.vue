<style scoped>
.camera-hover-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.4);
    border-radius: 50%;
    z-index: 2;
    transition: background 0.2s;
}
.camera-icon {
    font-size: 2rem;
    color: #fff;
    text-shadow: 0 0 6px rgba(0,0,0,0.8);
}
.fade-enter-active, .fade-leave-active {
    transition: opacity 0.2s;
}
.fade-enter-from, .fade-leave-to {
    opacity: 0;
}

.update-info-btn {
    position: absolute;
    bottom: 16px;
    right: 24px;
    z-index: 3;
    animation: fadeInBtn 0.5s;
}

@keyframes fadeInBtn {
  from { opacity: 0; transform: translateY(18px);}
  to   { opacity: 1; transform: translateY(0);}
}

.profile-modal-img {
    display: block;
    margin-left: auto;
    margin-right: auto;
    border-radius: 50% !important;
    width: 250px;
    height: 250px;
    object-fit: cover;
}
</style>
<template>
    <div class="page-content">
        <div class="mb-3 card">
            <div class="position-relative min-vh-25 mb-5 card-header">
                <div class="bg-holder rounded-3 rounded-bottom-0 bg-holder-blue"></div>
                <div class="avatar avatar-5xl avatar-profile position-relative"
                    @mouseenter="isHover = true"
                    @mouseleave="isHover = false"
                     @click="showModal('profileImageModal')"
                    style="cursor:pointer">
                    <img
                        class="rounded-circle img-thumbnail shadow-sm"
                        :src="profileImage"
                        alt="Profile"
                    >
                    <transition name="fade">
                        <div
                            v-if="isHover"
                            class="camera-hover-overlay d-flex justify-content-center align-items-center"
                            style="cursor:pointer"
                        >
                            <i class="fa fa-camera camera-icon"></i>
                        </div>
                    </transition>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <h4 class="mb-1">{{ data.fullname }}</h4>
                        <h5 class="fs-9 fw-normal">{{ data.position }}</h5>
                        <p class="text-500">{{ data.address }}</p>
                        <div class="border-dashed border-bottom my-4 d-lg-none"></div>
                    </div>
                </div>
            </div>
            <div class="update-info-btn">
                <button type="button" class="btn btn-falcon-default btn-sm">
                    <span class="fas fa-pencil" data-fa-transform="shrink-3"></span>
                    <span class="ms-1">Apply Change Request</span>
                </button>
            </div>
        </div>
        <div class="g-3 mb-3 row">
            <div class="col-12 col-lg-8">
                <div class="form-group">
                    <div class="card overflow-hidden mb-3">
                        <div class="card-header border-bottom">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <h5 class="mb-0">General Information</h5>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane active">
                                    <div class="row g-3 mx-0 border-bottom p-3">
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Personal Details</h4>
                                            <div class="row">
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Empid:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-user me-2"></i>
                                                        <span>Last Name:</span>
                                                        <div class="text-secondary me-1">{{ data.lname }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-user me-2"></i>
                                                        <span>First Name:</span>
                                                        <div class="text-secondary me-1">{{ data.fname }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-user me-2"></i>
                                                        <span>Middle Name:</span>
                                                        <div class="text-secondary me-1">{{ data.mname }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-user-circle me-2"></i>
                                                        <span>Salutation:</span>
                                                        <div class="text-secondary me-1">{{ data.salutation }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-user-circle me-2"></i>
                                                        <span>Nickname:</span>
                                                        <div class="text-secondary me-1">{{ data.nickname }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-venus me-2"></i>
                                                        <span>Gender:</span>
                                                        <div class="text-secondary me-1">{{ data.gender }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-map-marker me-2"></i>
                                                        <span>Birth Place:</span>
                                                        <div class="text-secondary me-1">{{ data.birth_place }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-birthday-cake me-2"></i>
                                                        <span>Birthday:</span>
                                                        <div class="text-secondary me-1">{{ data.bdate }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-user-plus me-2"></i>
                                                        <span>Age:</span>
                                                        <div class="text-secondary me-1">{{ data.age }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-life-ring me-2"></i>
                                                        <span>Marital Status:</span>
                                                        <div class="text-secondary me-1">{{ data.civil_status }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-users me-2"></i>
                                                        <span>Dependents:</span>
                                                        <div class="text-secondary me-1">{{ data.dependents }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-female me-2"></i>
                                                        <span>Spouse:</span>
                                                        <div class="text-secondary me-1">{{ data.dependents }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-flag me-2"></i>
                                                        <span>Nationality:</span>
                                                        <div class="text-secondary me-1">{{ data.dependents }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-building-o me-2"></i>
                                                        <span>Religion:</span>
                                                        <div class="text-secondary me-1">{{ data.dependents }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-plus me-2"></i>
                                                        <span>Bloodtype:</span>
                                                        <div class="text-secondary me-1">{{ data.dependents }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-arrows-v me-2"></i>
                                                        <span>Height:</span>
                                                        <div class="text-secondary me-1">{{ data.dependents }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-3 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-balance-scale me-2"></i>
                                                        <span>Weight:</span>
                                                        <div class="text-secondary me-1">{{ data.dependents }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Contact Information</h4>
                                        </div>
                                    </div>
                                    <!-- You can continue with more responsive rows below -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="sticky-top sticky-sidebar" style="top: 1rem;">
                    <div class="card overflow-hidden mb-3">
                        <div class="card-header border-bottom">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <h5 class="mb-0">Assignment</h5>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane active">
                                    <div class="row g-3 mx-0 border-bottom p-3">
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Job Information</h4>
                                            <div class="row">
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Employment Status:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Classification:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Position:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Job Level:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Reporting To:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Work Shift:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Labor Type:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Shift Type:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i class="fa fa-address-card me-2"></i>
                                                        <span>Date Hired:</span>
                                                        <div class="text-secondary me-1">{{ data.empid }}</div>
                                                    </div>
                                                </div>
                                            </div>  
                                            <div class="col-12">
                                                <h4 class="fs-8 fw-bold mb-2">Company Location</h4>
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

        <!-- Profile Image Modal -->
        <div class="modal fade" id="profileImageModal" tabindex="-1" aria-labelledby="profileImageModalLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profileImageModalLabel">Profile Image Options</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-center align-items-center">
                            <img
                                :src="profileImage"
                                class="img-thumbnail mb-3 profile-modal-img"
                                alt="Profile"
                                @click="triggerFileInput"
                                style="cursor:pointer"
                            >
                        </div>
                        <div>
                            <input type="file" ref="fileInput" accept="image/png,image/jpeg,image/jpg,image/webp" class="d-none" @change="onProfileImageChange" />
                        </div>
                        <small class="text-muted d-block mt-2 text-center">Click the image to change your profile picture.</small>
                        <div v-if="fileError" class="alert alert-danger mt-2 text-center py-2 px-3" style="font-size:0.95em;">
                            {{ fileError }}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger me-1 mb-1" @click="removeProfileImage">
                            <span class="fas fa-trash me-1" data-fa-transform="shrink-3"></span>Remove
                        </button>
                        <button type="button" class="btn btn-primary me-1 mb-1" @click="triggerFileInput">
                            <span class="fas fa-pencil me-1" data-fa-transform="shrink-3"></span>Change
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed, getCurrentInstance } from "vue";
import { format } from 'date-fns';

const data = ref([]);
const isLoading = ref(false);
const selectedFile = ref(null);
const edit = ref({});
const showProfileModal = ref(false);
const isHover = ref(false);
const fileError = ref("");

async function getEmployeeProfile(params = {}) {
    isLoading.value = true;
    await axios.get("api/employee/profileDetails", { params }).then((res) => {
        data.value = res.data.user;
        edit.value = { ...data.value };
        console.log(edit.value);
        isLoading.value = false;
    });
}

const showModal = (type, col) => {
    if(type === 'profileImageModal'){
        $("#profileImageModal").modal("show");
    }
}

const profileImage = computed(() => 
  selectedFile.value 
    ? URL.createObjectURL(selectedFile.value)
    : (edit.value.profile && edit.value.profile.trim() !== '')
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
        fetchCompany();
        isEditingProfile.value = false;
        selectedFile.value = null;
    })
};

const fileInput = ref(null);

function triggerFileInput() {
    fileInput.value && fileInput.value.click();
}

function onProfileImageChange(event) {
    fileError.value = "";
    const file = event.target.files && event.target.files[0];
    if (file) {
        const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
        const isAllowedType = allowedTypes.includes(file.type);
        const maxSize = 5 * 1024 * 1024;
        if (!isAllowedType) {
            fileError.value = "Only PNG, JPG, JPEG, or WEBP images are allowed.";
            event.target.value = "";
            return;
        }
        if (file.size > maxSize) {
            fileError.value = "Maximum file size allowed is 5MB.";
            event.target.value = "";
            return;
        }
        selectedFile.value = file;
        showProfileModal.value = false;
    }
}

function removeProfileImage() {
    selectedFile.value = null;
    edit.value.profile = null;
    showProfileModal.value = false;
}

onMounted(() => {
    getEmployeeProfile();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['profileImageModal'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
});
</script>