<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <LoadingState :isVisible="isLoading" message="Loading roles…" />

    <HeaderBanner portal="admin" :breadcrumbs="[
      { label: 'Admin', link: '/admin/dashboard' },
      { label: 'User & Access Management' },
      { label: 'Role Management' }
    ]" title="Role Management"
      description="Define roles and the portals each one can access. The Sysadmin role is protected and cannot be modified."
      icon-class="mdi-shield-account-outline">
      <template #actions>
        <button type="button"
          class="flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-indigo-700 shadow-sm"
          @click="openCreateModal">
          <i class="mdi mdi-shield-plus-outline"></i>
          Add Role
        </button>
      </template>
    </HeaderBanner>

    <RoleManagementTable :rows="accessTypes" @edit="openEditModal" @delete="deleteRole" />

    <RoleFormModal :show="isCreateModalOpen" mode="create" :form="add" @close="closeCreateModal" @submit="createRole" />
    <RoleFormModal :show="isEditModalOpen" mode="edit" :form="edit" @close="closeEditModal" @submit="updateRole" />
  </div>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import { useRoleManagement } from '../composables/useRoleManagement';

import RoleManagementTable from '../components/RoleManagementTable.vue';
import RoleFormModal from '../components/RoleFormModal.vue';

const {
  isLoading,
  accessTypes,
  isCreateModalOpen,
  isEditModalOpen,
  add,
  edit,
  openCreateModal,
  closeCreateModal,
  openEditModal,
  closeEditModal,
  createRole,
  updateRole,
  deleteRole,
} = useRoleManagement();
</script>
