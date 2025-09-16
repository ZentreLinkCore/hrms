<template>
    <div class="col-xl-3 pe-xl-0">
        <div class="sticky-sidebar">
            <div class="card sticky-top">
                <div class="card-body">
                    <div class="side-bar">
                        <div class="user-info">
                            <div class="avatar avatar-4xl text-center">
                                <img class="img-thumbnail img-fluid rounded-circle mb-3 shadow-sm" :src="profileImage"
                                    alt="Profile" />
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
import EmployeeDetailsSideMenu from './EmployeeDetailsSideMenu.vue';

const props = defineProps({
    data: {
        type: Object,
        required: true
    }
});

const selectedFile = ref(null);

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
      ? `/assets/images/profile/${props.data.employee?.profile}`
      : '/assets/images/profile/default.webp'
);

</script>