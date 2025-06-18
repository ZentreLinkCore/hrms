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
</style>
<template>
    <div class="page-content">
        <div class="mb-3 card">
            <div class="position-relative min-vh-25 mb-7 card-header">
                <div class="bg-holder rounded-3 rounded-bottom-0 bg-holder-blue"></div>
                <div class="avatar avatar-5xl avatar-profile position-relative"
                    @mouseenter="isHover = true"
                    @mouseleave="isHover = false"
                    @click="showProfileModal = true"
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
                        <button type="button" class="px-3 btn btn-falcon-primary btn-sm">Update Information</button>
                        <div class="border-dashed border-bottom my-4 d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Image Modal -->
        <div v-if="showProfileModal" class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5);" @click.self="showProfileModal = false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Profile Image Options</h5>
                        <button type="button" class="btn-close" @click="showProfileModal = false"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img :src="profileImage" class="img-thumbnail mb-3" style="max-width:120px">
                        <div>
                            <input type="file" ref="fileInput" accept="image/*" class="d-none" @change="onProfileImageChange" />
                            <button class="btn btn-primary me-2" @click="triggerFileInput">Update Profile Image</button>
                            <button class="btn btn-danger" @click="removeProfileImage">Remove Profile Image</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Modal -->
    </div>
</template>

<script setup>
import { onMounted, ref, computed } from "vue";
import { format } from 'date-fns';

const data = ref([]);
const isLoading = ref(false);
const selectedFile = ref(null);
const edit = ref({});
const showProfileModal = ref(false);
const isHover = ref(false);

async function getEmployeeProfile(params = {}) {
    isLoading.value = true;
    await axios.get("api/employee/profileDetails", { params }).then((res) => {
        data.value = res.data.user;
        edit.value = res.data.user;
        isLoading.value = false;
    });
}

const profileImage = computed(() => 
  selectedFile.value 
    ? URL.createObjectURL(selectedFile.value)
    : edit.value.profile 
      ? `/assets/images/profile/${edit.value.profile}`
      : '/assets/images/profile/default.webp'
);

function triggerFileInput() {
    fileInput.value.click();
}
const fileInput = ref(null);

function onProfileImageChange(event) {
    const file = event.target.files && event.target.files[0];
    if (file) {
        selectedFile.value = file;
        // TODO: Upload logic here (emit or call API)
        // After upload, you may want to refresh profile or close modal
        showProfileModal.value = false;
    }
}

function removeProfileImage() {
    selectedFile.value = null;
    edit.value.profile = null;
    // TODO: Call API to remove profile image on backend if needed
    showProfileModal.value = false;
}

onMounted(() => {
    getEmployeeProfile();
});
</script>