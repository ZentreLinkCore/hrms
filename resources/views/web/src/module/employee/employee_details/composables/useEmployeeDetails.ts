import { ref, reactive, computed, onMounted } from 'vue';
import { useEmployeeDetailsApi } from '../api/employee_details.api';
import type {
  UserProfile,
  BackgroundData,
  LeaveData,
  AllowanceData,
  DependentChild,
  ChangeRequestItem,
} from '../types/employee_details.types';

export function useEmployeeDetails() {
  const api = useEmployeeDetailsApi();

  const isLoading = ref(false);
  const isSubmitting = ref(false);

  // Data refs
  const user = ref<UserProfile>({ id: 0, empid: '', lname: '', fname: '', fullname: '' });
  const background = ref<BackgroundData>({});
  const leave = ref<LeaveData>({});
  const allowance = ref<AllowanceData>({});
  const dependents = ref<DependentChild[]>([]);

  // Modal Visibility State
  const modalStates = reactive({
    profileImage: false,
    compensationDetails: false,
    changeRequest: false,
    changeRequestHistory: false,
    dependents: false,
  });

  // Profile Image Upload State
  const selectedImageFile = ref<File | null>(null);
  const imageError = ref('');
  const isHoveringAvatar = ref(false);

  // Change Request Form State
  const changeReqForm = reactive({
    fname: '',
    lname: '',
    mname: '',
    suffix: '',
    nickname: '',
    mstatus: '',
    street: '',
    area: '',
    city: '',
    province: '',
    code: '',
    contact_number: '',
    phone_number: '',
    fax_number: '',
    email_add: '',
    emer_cont_name: '',
    emer_cont_num: '',
    remarks: '',
    children: [] as DependentChild[],
    file: null as File | null,
  });

  const formErrors = reactive({
    file: false,
    remarks: false,
  });

  // Computed Profile Image URL
  const profileImageSrc = computed(() => {
    if (selectedImageFile.value) {
      return URL.createObjectURL(selectedImageFile.value);
    }
    const pic = user.value.profile;
    if (!pic || pic.trim() === '') {
      return '/assets/images/profile/default.webp';
    }
    if (pic.startsWith('http://') || pic.startsWith('https://') || pic.startsWith('/') || pic.startsWith('data:')) {
      return pic;
    }
    return `/assets/images/profile/${pic}`;
  });

  async function loadProfile() {
    isLoading.value = true;
    try {
      const res = await api.getProfile();
      user.value = res.user || {};
      background.value = res.background || {};
      leave.value = res.leave || {};
      allowance.value = res.allowance || {};
      dependents.value = res.dependents || [];

      // Pre-fill change request form default values
      changeReqForm.fname = user.value.fname || '';
      changeReqForm.lname = user.value.lname || '';
      changeReqForm.mname = user.value.mname || '';
      changeReqForm.nickname = user.value.nickname || '';
      changeReqForm.mstatus = user.value.civil_status || '';
      changeReqForm.contact_number = user.value.contact_number || '';
      changeReqForm.email_add = user.value.email || '';
      changeReqForm.emer_cont_name = user.value.emergency_name || '';
      changeReqForm.emer_cont_num = user.value.emergency_number || '';
      changeReqForm.street = user.value.addr_street || '';
      changeReqForm.area = user.value.addr_area || '';
      changeReqForm.city = user.value.addr_city || '';
      changeReqForm.province = user.value.addr_prov || '';
      changeReqForm.code = user.value.addr_code || '';
      changeReqForm.children = JSON.parse(JSON.stringify(dependents.value));
    } catch (err) {
      console.error('Failed to load employee profile:', err);
    } finally {
      isLoading.value = false;
    }
  }

  // Dependent Helper Methods
  function addDependentChild() {
    changeReqForm.children.push({
      name: '',
      birthdate: '',
      age: 0,
    });
  }

  function removeDependentChild(index: number) {
    changeReqForm.children.splice(index, 1);
  }

  function calculateChildAge(child: DependentChild) {
    if (child.birthdate) {
      const birth = new Date(child.birthdate);
      const today = new Date();
      let age = today.getFullYear() - birth.getFullYear();
      const m = today.getMonth() - birth.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) {
        age--;
      }
      child.age = age >= 0 ? age : 0;
    }
  }

  // Profile Image Actions
  function onProfileImageSelected(event: Event) {
    imageError.value = '';
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
      const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
      if (!allowedTypes.includes(file.type)) {
        imageError.value = 'Only PNG, JPG, JPEG, or WEBP images are allowed.';
        target.value = '';
        return;
      }
      if (file.size > 5 * 1024 * 1024) {
        imageError.value = 'Maximum file size allowed is 5MB.';
        target.value = '';
        return;
      }
      selectedImageFile.value = file;
    }
  }

  async function submitProfileImageSave() {
    if (!selectedImageFile.value) return;
    isSubmitting.value = true;
    try {
      const formData = new FormData();
      formData.append('pic', selectedImageFile.value);
      await api.updateProfileImage(formData);
      modalStates.profileImage = false;
      selectedImageFile.value = null;
      await loadProfile();
    } catch (err) {
      console.error('Error uploading profile picture:', err);
    } finally {
      isSubmitting.value = false;
    }
  }

  async function submitProfileImageRemove() {
    isSubmitting.value = true;
    try {
      await api.updateProfileImage({ remove: true });
      selectedImageFile.value = null;
      modalStates.profileImage = false;
      await loadProfile();
    } catch (err) {
      console.error('Error removing profile image:', err);
    } finally {
      isSubmitting.value = false;
    }
  }

  // Change Request Submission
  async function submitChangeRequest() {
    formErrors.remarks = false;
    formErrors.file = false;

    if (!changeReqForm.remarks || !changeReqForm.remarks.trim()) {
      formErrors.remarks = true;
      return;
    }
    if (!changeReqForm.file) {
      formErrors.file = true;
      return;
    }

    isSubmitting.value = true;
    try {
      const formData = new FormData();
      formData.append('remarks', changeReqForm.remarks);
      formData.append('file', changeReqForm.file);

      const changes = [
        { field: 'fname', change_request: changeReqForm.fname },
        { field: 'lname', change_request: changeReqForm.lname },
        { field: 'mname', change_request: changeReqForm.mname },
        { field: 'mstatus', change_request: changeReqForm.mstatus },
        { field: 'contact_number', change_request: changeReqForm.contact_number },
        { field: 'email_add', change_request: changeReqForm.email_add },
        { field: 'dependents', change_request: JSON.stringify(changeReqForm.children) },
      ];
      formData.append('changes', JSON.stringify(changes));

      await api.submitChangeRequest(formData);

      modalStates.changeRequest = false;
      resetChangeReqForm();
      await loadProfile();
    } catch (err) {
      console.error('Error submitting change request:', err);
    } finally {
      isSubmitting.value = false;
    }
  }

  function resetChangeReqForm() {
    changeReqForm.remarks = '';
    changeReqForm.file = null;
    formErrors.remarks = false;
    formErrors.file = false;
  }

  function openModal(name: keyof typeof modalStates) {
    modalStates[name] = true;
  }

  function closeModal(name: keyof typeof modalStates) {
    modalStates[name] = false;
  }

  onMounted(() => {
    loadProfile();
  });

  return {
    isLoading,
    isSubmitting,
    user,
    background,
    leave,
    allowance,
    dependents,
    modalStates,
    openModal,
    closeModal,
    // Profile Image
    selectedImageFile,
    imageError,
    isHoveringAvatar,
    profileImageSrc,
    onProfileImageSelected,
    submitProfileImageSave,
    submitProfileImageRemove,
    // Change Request
    changeReqForm,
    formErrors,
    addDependentChild,
    removeDependentChild,
    calculateChildAge,
    submitChangeRequest,
    resetChangeReqForm,
    loadProfile,
  };
}
