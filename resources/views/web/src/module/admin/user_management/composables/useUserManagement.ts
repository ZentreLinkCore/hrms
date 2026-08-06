import { computed, onMounted, ref } from 'vue';
import { useToast } from 'vue-toastification';
import Swal from 'sweetalert2';
import { useUserManagementApi } from '../api/user_management.api';

export function useUserManagement() {
  const toast = useToast();
  const api = useUserManagementApi();

  const isLoading = ref<boolean>(false);
  const users = ref<Record<string, any>>({ data: [] });
  const filter = ref<Record<string, any>>({ access_types: [], units: [] });

  const searchQuery = ref('');
  const accessTypeFilter = ref('');
  const statusFilter = ref('');
  const entriesPerPage = ref('10');

  const isCreateModalOpen = ref<boolean>(false);
  const isRoleModalOpen = ref<boolean>(false);
  const isStatusModalOpen = ref<boolean>(false);
  const isResetPasswordModalOpen = ref<boolean>(false);
  const activeRow = ref<any>(null);

  const emptyNewUser = () => ({
    fname: '',
    lname: '',
    mname: '',
    email: '',
    access_type_id: '',
    generate_password: true,
    password: '',
  });
  const newUser = ref(emptyNewUser());

  async function getUsers(params: Record<string, any> = {}) {
    isLoading.value = true;
    try {
      const res = await api.getUsers({
        search: searchQuery.value,
        access_type: accessTypeFilter.value,
        status: statusFilter.value,
        entries: entriesPerPage.value,
        ...params,
      });
      users.value = res.users;
      filter.value = res.filter;
    } catch (err) {
      console.error('Error fetching users:', err);
      toast.error('Unable to load user accounts.');
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(() => {
    getUsers();
  });

  const stats = computed(() => {
    const rows = users.value?.data ?? [];
    return {
      total: users.value?.total ?? rows.length,
      active: rows.filter((u: any) => u.status === 1).length,
      inactive: rows.filter((u: any) => u.status !== 1).length,
    };
  });

  const pageNumbers = computed(() => {
    const total = users.value?.last_page || 1;
    const current = users.value?.current_page || 1;
    const pages = [];
    const maxVisible = 5;
    let start = Math.max(1, current - Math.floor(maxVisible / 2));
    let end = Math.min(total, start + maxVisible - 1);
    if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);
    for (let i = start; i <= end; i++) pages.push(i);
    return pages;
  });

  async function changePage(page: number) {
    await getUsers({ page });
  }

  async function applyFilters() {
    await getUsers();
  }

  function openCreateModal() {
    newUser.value = emptyNewUser();
    isCreateModalOpen.value = true;
  }
  function closeCreateModal() {
    isCreateModalOpen.value = false;
  }

  async function createUser() {
    try {
      const res = await api.createUser(newUser.value);
      closeCreateModal();
      await getUsers();
      if (res?.data?.generated_password) {
        await Swal.fire({
          title: 'User account created',
          html: `Temporary password:<br><code class="text-lg font-bold">${res.data.generated_password}</code><br><br>Copy this now — it will not be shown again.`,
          icon: 'success',
        });
      } else {
        toast.success('User account created successfully.');
      }
    } catch (err: any) {
      console.error('Error creating user:', err);
      toast.error(err?.response?.data?.message || 'Unable to create user account.');
    }
  }

  function openRoleModal(row: any) {
    activeRow.value = { ...row, access_type_id: row.access_type_id ?? '' };
    isRoleModalOpen.value = true;
  }
  function closeRoleModal() {
    isRoleModalOpen.value = false;
    activeRow.value = null;
  }

  async function updateRole() {
    if (!activeRow.value) return;
    try {
      await api.updateUser(activeRow.value.id, {
        type: 'role',
        access_type_id: activeRow.value.access_type_id,
      });
      closeRoleModal();
      await getUsers();
      toast.success('Role updated successfully.');
    } catch (err: any) {
      console.error('Error updating role:', err);
      toast.error(err?.response?.data?.message || 'Unable to update role.');
    }
  }

  function openStatusModal(row: any) {
    activeRow.value = { ...row, status: row.status ?? 1, separation_date: '' };
    isStatusModalOpen.value = true;
  }
  function closeStatusModal() {
    isStatusModalOpen.value = false;
    activeRow.value = null;
  }

  async function updateStatus() {
    if (!activeRow.value) return;
    try {
      await api.updateUser(activeRow.value.id, {
        type: 'status',
        status: activeRow.value.status,
        separation_date: activeRow.value.separation_date,
      });
      closeStatusModal();
      await getUsers();
      toast.success('Status updated successfully.');
    } catch (err: any) {
      console.error('Error updating status:', err);
      toast.error(err?.response?.data?.message || 'Unable to update status.');
    }
  }

  function openResetPasswordModal(row: any) {
    activeRow.value = { ...row, generate_password: true, password: '' };
    isResetPasswordModalOpen.value = true;
  }
  function closeResetPasswordModal() {
    isResetPasswordModalOpen.value = false;
    activeRow.value = null;
  }

  async function resetPassword() {
    if (!activeRow.value) return;
    try {
      const res = await api.resetPassword(activeRow.value.id, {
        generate_password: activeRow.value.generate_password,
        password: activeRow.value.password,
      });
      closeResetPasswordModal();
      if (res?.generated_password) {
        await Swal.fire({
          title: 'Password reset',
          html: `New temporary password:<br><code class="text-lg font-bold">${res.generated_password}</code><br><br>Copy this now — it will not be shown again.`,
          icon: 'success',
        });
      } else {
        toast.success('Password reset successfully.');
      }
    } catch (err: any) {
      console.error('Error resetting password:', err);
      toast.error(err?.response?.data?.message || 'Unable to reset password.');
    }
  }

  return {
    isLoading,
    users,
    filter,
    searchQuery,
    accessTypeFilter,
    statusFilter,
    entriesPerPage,
    stats,
    pageNumbers,
    newUser,
    activeRow,
    isCreateModalOpen,
    isRoleModalOpen,
    isStatusModalOpen,
    isResetPasswordModalOpen,
    getUsers,
    changePage,
    applyFilters,
    openCreateModal,
    closeCreateModal,
    createUser,
    openRoleModal,
    closeRoleModal,
    updateRole,
    openStatusModal,
    closeStatusModal,
    updateStatus,
    openResetPasswordModal,
    closeResetPasswordModal,
    resetPassword,
  };
}
