import { onMounted, ref } from 'vue';
import { useToast } from 'vue-toastification';
import Swal from 'sweetalert2';
import { useRoleManagementApi } from '../api/role_management.api';

const PORTAL_FLAGS = [
  'employees_portal_access',
  'manager_portal_access',
  'hr_portal_access',
  'tk_portal_access',
  'payroll_portal_access',
  'adm_portal_access',
];

const emptyRole = () => ({
  type: '',
  employees_portal_access: false,
  manager_portal_access: false,
  hr_portal_access: false,
  tk_portal_access: false,
  payroll_portal_access: false,
  adm_portal_access: false,
});

export function useRoleManagement() {
  const toast = useToast();
  const api = useRoleManagementApi();

  const isLoading = ref<boolean>(false);
  const accessTypes = ref<any[]>([]);

  const isCreateModalOpen = ref<boolean>(false);
  const isEditModalOpen = ref<boolean>(false);
  const add = ref(emptyRole());
  const edit = ref<any>({});

  async function getAccessTypes() {
    isLoading.value = true;
    try {
      const res = await api.getAccessTypes();
      accessTypes.value = res.access_types ?? [];
    } catch (err) {
      console.error('Error fetching roles:', err);
      toast.error('Unable to load roles.');
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(() => {
    getAccessTypes();
  });

  function openCreateModal() {
    add.value = emptyRole();
    isCreateModalOpen.value = true;
  }
  function closeCreateModal() {
    isCreateModalOpen.value = false;
  }

  function openEditModal(row: any) {
    edit.value = { id: row.id, type: row.type };
    PORTAL_FLAGS.forEach((flag) => {
      edit.value[flag] = !!row[flag];
    });
    isEditModalOpen.value = true;
  }
  function closeEditModal() {
    isEditModalOpen.value = false;
    edit.value = {};
  }

  async function createRole() {
    try {
      await api.createAccessType(add.value);
      closeCreateModal();
      await getAccessTypes();
      toast.success('Role created successfully.');
    } catch (err: any) {
      console.error('Error creating role:', err);
      toast.error(err?.response?.data?.message || 'Unable to create role.');
    }
  }

  async function updateRole() {
    if (!edit.value.id) return;
    try {
      await api.updateAccessType(edit.value.id, edit.value);
      closeEditModal();
      await getAccessTypes();
      toast.success('Role updated successfully.');
    } catch (err: any) {
      console.error('Error updating role:', err);
      toast.error(err?.response?.data?.message || 'Unable to update role.');
    }
  }

  async function deleteRole(row: any) {
    const result = await Swal.fire({
      title: 'Are you sure?',
      text: `Delete the role "${row.type}"? This cannot be undone.`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#e11d48',
      cancelButtonColor: '#64748b',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel',
    });

    if (result.isConfirmed) {
      try {
        await api.deleteAccessType(row.id);
        await getAccessTypes();
        toast.success('Role deleted successfully.');
      } catch (err: any) {
        console.error('Error deleting role:', err);
        toast.error(err?.response?.data?.message || 'Unable to delete role.');
      }
    }
  }

  return {
    isLoading,
    accessTypes,
    isCreateModalOpen,
    isEditModalOpen,
    add,
    edit,
    getAccessTypes,
    openCreateModal,
    closeCreateModal,
    openEditModal,
    closeEditModal,
    createRole,
    updateRole,
    deleteRole,
  };
}
