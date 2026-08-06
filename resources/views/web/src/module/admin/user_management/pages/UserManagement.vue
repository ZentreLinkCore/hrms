<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <LoadingState :isVisible="isLoading" message="Loading user accounts…" />

    <UserManagementHeader :stats="stats" @create="openCreateModal" />

    <UserManagementToolbar :search="searchQuery" :access-type="accessTypeFilter" :status="statusFilter"
      :access-types="filter.access_types" @update:search="searchQuery = $event" @search="applyFilters"
      @update:accessType="accessTypeFilter = $event; applyFilters()" @update:status="statusFilter = $event; applyFilters()" />

    <UserManagementTable :rows="users.data" @change-role="openRoleModal" @change-status="openStatusModal"
      @reset-password="openResetPasswordModal" />

    <UserManagementPagination :from="users.from ?? 0" :to="users.to ?? 0" :total="users.total ?? 0"
      :current-page="users.current_page ?? 1" :total-pages="users.last_page ?? 1" :page-numbers="pageNumbers"
      :is-loading="isLoading" @page-change="changePage" />

    <UserFormModal :show="isCreateModalOpen" :form="newUser" :access-types="filter.access_types"
      @close="closeCreateModal" @submit="createUser" />

    <RoleChangeModal :show="isRoleModalOpen" :row="activeRow" :access-types="filter.access_types"
      @close="closeRoleModal" @submit="updateRole" />

    <StatusChangeModal :show="isStatusModalOpen" :row="activeRow" @close="closeStatusModal" @submit="updateStatus" />

    <ResetPasswordModal :show="isResetPasswordModalOpen" :row="activeRow" @close="closeResetPasswordModal"
      @submit="resetPassword" />
  </div>
</template>

<script setup>
import LoadingState from '@/src/components/LoadingState.vue';
import { useUserManagement } from '../composables/useUserManagement';

import UserManagementHeader from '../components/UserManagementHeader.vue';
import UserManagementToolbar from '../components/UserManagementToolbar.vue';
import UserManagementTable from '../components/UserManagementTable.vue';
import UserManagementPagination from '../components/UserManagementPagination.vue';
import UserFormModal from '../components/UserFormModal.vue';
import RoleChangeModal from '../components/RoleChangeModal.vue';
import StatusChangeModal from '../components/StatusChangeModal.vue';
import ResetPasswordModal from '../components/ResetPasswordModal.vue';

const {
  isLoading,
  users,
  filter,
  searchQuery,
  accessTypeFilter,
  statusFilter,
  stats,
  pageNumbers,
  newUser,
  activeRow,
  isCreateModalOpen,
  isRoleModalOpen,
  isStatusModalOpen,
  isResetPasswordModalOpen,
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
} = useUserManagement();
</script>
