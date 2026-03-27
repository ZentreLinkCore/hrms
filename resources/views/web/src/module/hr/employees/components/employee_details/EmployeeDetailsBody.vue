<template>
    <div class="space-y-6">
        <!-- Quick Profile Card -->
        <div class="bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl rounded-3xl border border-slate-200/60 dark:border-slate-800/60 p-6 shadow-xl shadow-slate-200/20 dark:shadow-none transition-all duration-300 hover:shadow-2xl">
            <div class="flex flex-col items-center text-center space-y-4">
                <!-- Avatar with Camera Overlay -->
                <div class="relative group/avatar" @click="triggerUpload">
                    <div class="w-28 h-28 rounded-[2rem] p-1 bg-gradient-to-tr from-teal-500 to-indigo-500 shadow-lg">
                        <img 
                            class="w-full h-full object-cover rounded-[1.8rem] bg-white dark:bg-slate-900 shadow-inner" 
                            :src="profileImage" 
                            alt="Profile" 
                        />
                    </div>
                    <div class="absolute inset-1 rounded-[1.8rem] bg-slate-900/40 opacity-0 group-hover/avatar:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px] cursor-pointer">
                        <i class="mdi mdi-camera text-2xl text-white"></i>
                    </div>
                    <input type="file" ref="fileInput" class="hidden" @change="handleFileChange" accept="image/*" />
                </div>

                <!-- Update Photo Actions -->
                <div v-if="isEditingProfile" class="flex items-center gap-2 animate-in zoom-in duration-300">
                    <button class="px-4 py-1.5 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-500/20" @click="changeProfile">Update</button>
                    <button class="px-4 py-1.5 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold hover:opacity-80 transition-all" @click="cancelPhoto">Cancel</button>
                </div>

                <!-- User Basics -->
                <div class="space-y-1 pt-2">
                    <h5 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                        {{ employeeDetails.fname }} {{ employeeDetails.lname }}
                    </h5>
                    <p class="text-xs font-mono font-bold text-slate-400 dark:text-slate-500 tracking-wider">
                        {{ employeeDetails.empid }}
                    </p>
                </div>

                <!-- Modern Badge Wrapper -->
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/5 dark:bg-teal-500/10 border border-teal-500/10">
                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500 shadow-[0_0_8px_rgba(20,184,166,0.6)]"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.1em] text-teal-600 dark:text-teal-400">
                        {{ employeeDetails.position }}
                    </span>
                </div>
            </div>

            <!-- Sidebar Navigation -->
            <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-800">
                <employee-details-side-menu />
            </div>
        </div>

        <!-- Quick Info Widget (Bento Style Sidebar Item) -->
        <div class="bg-indigo-600 rounded-[2.5rem] p-6 text-white shadow-2xl shadow-indigo-500/20 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <h6 class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60 mb-4">Contact Pulse</h6>
            <div class="space-y-4 relative z-10">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-lg">
                        <i class="mdi mdi-email-outline"></i>
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-[10px] font-bold text-white/50 uppercase">Email Address</p>
                        <p class="text-sm font-semibold truncate">{{ employeeDetails.email || 'not.set@company.com' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-lg">
                        <i class="mdi mdi-phone-outline"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-white/50 uppercase">Contact Number</p>
                        <p class="text-sm font-semibold tracking-tight">{{ employeeDetails.contact_number || '+63 --- --- ----' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useApiRequest } from '../../script/useApiRequest';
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

const employeeDetails = computed(() => ({
    empid: props.data.employee?.empid,
    fname: props.data.employee?.fname,
    lname: props.data.employee?.lname,
    mname: props.data.employee?.mname,
    position: props.data.employee?.position,
    email: props.data.employee?.email,
    contact_number: props.data.employee?.contact_number,
    status_str: props.data.employee?.status_str,
}));

const profileImage = computed(() => 
  selectedFile.value 
    ? URL.createObjectURL(selectedFile.value)
    : props.data.employee?.profile 
      ? props.data.employee.profile
      : '/assets/images/profile/default.webp'
);

const triggerUpload = () => fileInput.value.click();

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    selectedFile.value = file;
    isEditingProfile.value = true;
  }
};

const cancelPhoto = () => isEditingProfile.value = false;

const changeProfile = async () => {
  if (!selectedFile.value) return;
  const formData = new FormData();
  formData.append('empid', props.data.employee?.empid);
  formData.append('profile_image', selectedFile.value);

  await apiRequest.updateProfile(formData).then(() => {
    Swal.fire({
        icon: 'success',
        title: 'Profile Updated',
        text: 'Your fresh look has been saved!',
        confirmButtonText: 'Great!',
        confirmButtonColor: '#0d9488',
        customClass: {
            popup: 'rounded-[2rem]',
            confirmButton: 'rounded-xl px-6 py-2'
        }
    }).then(() => {
        isEditingProfile.value = false;
    });
  });
};
</script>