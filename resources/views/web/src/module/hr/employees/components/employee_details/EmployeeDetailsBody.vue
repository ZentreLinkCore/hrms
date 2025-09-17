<style>
.camera-overlay {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.4);
  opacity: 0;
  transition: opacity 0.3s ease;
  cursor: pointer;
}

.avatar:hover .camera-overlay,
.avatar:active .camera-overlay { /* add active for mobile */
  opacity: 1;
}

.visually-hidden {
  position: absolute;
  left: -9999px;
  width: 1px;
  height: 1px;
  opacity: 0;
}
</style>

<template>
    <div class="col-xl-3 pe-xl-0">
        <div class="sticky-sidebar">
            <div class="card sticky-top">
                <div class="card-body">
                    <div class="side-bar">
                        <div class="user-info">
                            <div class="avatar avatar-4xl text-center position-relative" @click="triggerUpload">
                                <img class="img-thumbnail img-fluid rounded-circle mb-3 shadow-sm" :src="profileImage" alt="Profile" />
                                <div class="camera-overlay position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center">
                                    <i class="fa fa-camera fs-4 text-white"></i>
                                </div>
                                <input type="file" ref="fileInput" class="visually-hidden" @change="handleFileChange" accept="image/*" />
                            </div>
                            <div v-if="isEditingProfile" class="my-3 d-flex gap-2 justify-content-center">
                                <button class="btn btn-sm btn-success" @click="changeProfile">Update</button>
                                <button class="btn btn-sm btn-secondary" @click="cancelPhoto">Cancel</button>
                            </div>
                            <div>
                                <p class="text-muted fw-medium m-0">{{ employeeDetails.empid }}</p>
                                <h5>{{ employeeDetails.fname }} {{ employeeDetails.mname ? `${employeeDetails.mname.charAt(0)}.` : '' }} {{ employeeDetails.lname }}</h5>
                                <span class="text-success badge rounded-pill border border-success">{{ employeeDetails.position }}</span>
                            </div>
                        </div>
                        <hr>
                        <employee-details-side-menu />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useApiRequest } from '../../script/useApiRequest';

// components
import EmployeeDetailsSideMenu from './EmployeeDetailsSideMenu.vue';

const apiRequest = useApiRequest();

const props = defineProps({
    data: {
        type: Object,
        required: true
    }
});

const selectedFile = ref(null);
const isEditingProfile = ref(false);
const fileInput = ref(null);

const employeeDetails = computed(() => {
    const displayData = {
        'empid': props.data.employee?.empid,
        'fname': props.data.employee?.fname,
        'lname': props.data.employee?.lname,
        'mname': props.data.employee?.mname,
        'position': props.data.employee?.position,
        'address': props.data.employee?.address,
        'email': props.data.employee?.email,
        'contact_number': props.data.employee?.contact_number,
        'gender': props.data.employee?.gender,
        'unit': props.data.employee?.unit,
        'status_str': props.data.employee?.status_str,
    };

    return displayData;

});

const profileImage = computed(() => 
  selectedFile.value 
    ? URL.createObjectURL(selectedFile.value)
    : props.data.employee?.profile 
      ? `/storage/profile/${props.data.employee.profile}`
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
    event.target.value = "";
  }
};

const cancelPhoto = () => {
  isEditingProfile.value = false;
};

const changeProfile = async () => {
  if (!selectedFile.value) return;
  const formData = new FormData();
  
  formData.append('empid', props.data.employee?.empid);
  formData.append('profile_image', selectedFile.value);

  await apiRequest.updateProfile(formData).then((res) => {
    Swal.fire({
        icon: 'success',
        title: 'Update Profile Successful',
        text: 'Employee details have been updated!',
        confirmButtonText: 'OK',
    }).then(() => {
        isEditingProfile.value = false;
    });
  })
};

</script>