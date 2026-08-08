<template>
  <!-- Mobile View Fallback -->
  <EmployeeDetailsMobile v-if="isMobile" />

  <!-- Desktop / Main Responsive View Container -->
  <div v-else class="min-h-screen p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto space-y-6">
    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center text-xs text-slate-400 dark:text-slate-500 space-x-2 font-medium">
      <span>EMPLOYEE</span>
      <i class="mdi mdi-chevron-right text-slate-300 dark:text-slate-600"></i>
      <span class="text-amber-600 dark:text-amber-400 font-semibold">MY PROFILE DETAILS</span>
    </nav>

    <!-- Profile Header Card (Amber Banner + Avatar + Action Buttons) -->
    <ProfileHeaderCard
      :user="user"
      :profile-image-src="profileImageSrc"
      @open-profile-image-modal="openModal('profileImage')"
      @open-change-request-modal="openModal('changeRequest')"
      @open-history-modal="openModal('changeRequestHistory')"
    />

    <!-- Grid Layout: Main Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left Column (General Info & Background Qualification Cards) -->
      <div class="lg:col-span-2 space-y-6">
        <!-- General Information Card -->
        <GeneralInfoCard
          :user="user"
          @open-dependents-modal="openModal('dependents')"
        />

        <!-- Background & Qualifications Sub-tabbed Tables Card -->
        <BackgroundTabsCard
          :background="background"
        />
      </div>

      <!-- Right Column (Assignment & Compensation Cards) -->
      <div class="space-y-6">
        <!-- Job Assignment & Site Location Card -->
        <AssignmentCard
          :user="user"
        />

        <!-- Compensation & Leave Entitlements Card -->
        <CompensationCard
          :leave-data="leave"
          @open-compensation-modal="openModal('compensationDetails')"
        />
      </div>
    </div>

    <!-- Modals Layer -->
    <ProfileImageModal
      :show="modalStates.profileImage"
      :profile-image-src="profileImageSrc"
      :image-error="imageError"
      :has-selected-file="!!selectedImageFile"
      :is-submitting="isSubmitting"
      @update:show="modalStates.profileImage = $event"
      @file-selected="onProfileImageSelected"
      @save-image="submitProfileImageSave"
      @remove-image="submitProfileImageRemove"
    />

    <CompensationBenefitsModal
      :show="modalStates.compensationDetails"
      :user="user"
      :allowance="allowance"
      @update:show="modalStates.compensationDetails = $event"
    />

    <ChangeRequestModal
      :show="modalStates.changeRequest"
      :form="changeReqForm"
      :errors="formErrors"
      :is-submitting="isSubmitting"
      @update:show="modalStates.changeRequest = $event"
      @add-dependent="addDependentChild"
      @remove-dependent="removeDependentChild"
      @update-age="calculateChildAge"
      @submit="submitChangeRequest"
    />

    <ChangeRequestHistoryModal
      :show="modalStates.changeRequestHistory"
      :requests="background.change_req?.data || []"
      @update:show="modalStates.changeRequestHistory = $event"
    />

    <DependentsModal
      :show="modalStates.dependents"
      :dependents="dependents"
      @update:show="modalStates.dependents = $event"
    />
  </div>
</template>

<script setup lang="ts">
import { inject, computed } from 'vue';
import EmployeeDetailsMobile from '@mobile/src/module/employee/employee_details/pages/EmployeeDetailsMobile.vue';

// Composables & Components
import { useEmployeeDetails } from '../composables/useEmployeeDetails';
import ProfileHeaderCard from '../components/ProfileHeaderCard.vue';
import GeneralInfoCard from '../components/GeneralInfoCard.vue';
import AssignmentCard from '../components/AssignmentCard.vue';
import CompensationCard from '../components/CompensationCard.vue';
import BackgroundTabsCard from '../components/BackgroundTabsCard.vue';

// Modals
import ProfileImageModal from '../components/modals/ProfileImageModal.vue';
import CompensationBenefitsModal from '../components/modals/CompensationBenefitsModal.vue';
import ChangeRequestModal from '../components/modals/ChangeRequestModal.vue';
import ChangeRequestHistoryModal from '../components/modals/ChangeRequestHistoryModal.vue';
import DependentsModal from '../components/modals/DependentsModal.vue';

// Mobile detection injection
const isMobileRef = inject<{ value: boolean }>('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);

const {
  isSubmitting,
  user,
  background,
  leave,
  allowance,
  dependents,
  modalStates,
  openModal,
  // Profile Image
  selectedImageFile,
  imageError,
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
} = useEmployeeDetails();
</script>