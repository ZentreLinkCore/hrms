<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-200/60 dark:border-slate-700/80 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-account-card-details-outline text-amber-500 text-lg"></i>
        General Information
      </h3>
    </div>

    <div class="p-6 space-y-6">
      <!-- Personal Details Section -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 flex items-center gap-1.5">
          <i class="mdi mdi-account-outline"></i>
          Personal Details
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div v-for="f in personalFields" :key="f.label" class="bg-slate-50/60 dark:bg-slate-800/40 p-3 rounded-xl border border-slate-100 dark:border-slate-700/50">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500 flex items-center gap-1">
              <i :class="f.icon + ' text-amber-500'"></i>
              {{ f.label }}
            </span>
            <div
              class="text-sm font-semibold text-slate-800 dark:text-slate-200 mt-1"
              :class="{ 'cursor-pointer text-amber-600 dark:text-amber-400 hover:underline': f.isClickable }"
              @click="f.isClickable && $emit('open-dependents-modal')"
            >
              {{ getFieldValue(user, f.key) }}
            </div>
          </div>
        </div>
      </div>

      <hr class="border-slate-200/60 dark:border-slate-700/60" />

      <!-- Contact Information Section -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 flex items-center gap-1.5">
          <i class="mdi mdi-card-account-phone-outline"></i>
          Contact Information
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="f in contactFields" :key="f.label" :class="f.colSpan || ''" class="bg-slate-50/60 dark:bg-slate-800/40 p-3 rounded-xl border border-slate-100 dark:border-slate-700/50">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500 flex items-center gap-1">
              <i :class="f.icon + ' text-amber-500'"></i>
              {{ f.label }}
            </span>
            <div class="text-sm font-semibold text-slate-800 dark:text-slate-200 mt-1">
              {{ getFieldValue(user, f.key) }}
            </div>
          </div>
        </div>
      </div>

      <hr class="border-slate-200/60 dark:border-slate-700/60" />

      <!-- Statutory & ID Numbers Section -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 flex items-center gap-1.5">
          <i class="mdi mdi-shield-account-outline"></i>
          Statutory & Identification Numbers
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="f in idFields" :key="f.label" class="bg-slate-50/60 dark:bg-slate-800/40 p-3 rounded-xl border border-slate-100 dark:border-slate-700/50 flex items-center justify-between">
            <div>
              <span class="text-xs font-medium text-slate-400 dark:text-slate-500 flex items-center gap-1">
                <i :class="f.icon + ' text-amber-500'"></i>
                {{ f.label }}
              </span>
              <div class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200 mt-1 whitespace-nowrap">
                {{ getFieldValue(user, f.key) }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { UserProfile } from '../types/employee_details.types';

const props = defineProps<{
  user: UserProfile;
}>();

defineEmits<{
  (e: 'open-dependents-modal'): void;
}>();

function getFieldValue(obj: Record<string, any>, key: string): string {
  if (!obj || !key) return 'N/A';
  const val = obj[key];
  if (val === null || val === undefined || val === '') return 'N/A';
  return String(val);
}

const personalFields = [
  { key: 'empid', icon: 'mdi mdi-card-account-details-outline', label: 'Employee ID' },
  { key: 'lname', icon: 'mdi mdi-account-outline', label: 'Last Name' },
  { key: 'fname', icon: 'mdi mdi-account-outline', label: 'First Name' },
  { key: 'mname', icon: 'mdi mdi-account-outline', label: 'Middle Name' },
  { key: 'salutation', icon: 'mdi mdi-account-circle-outline', label: 'Salutation' },
  { key: 'nickname', icon: 'mdi mdi-account-circle-outline', label: 'Nickname' },
  { key: 'gender', icon: 'mdi mdi-gender-male-female', label: 'Gender' },
  { key: 'bdate', icon: 'mdi mdi-calendar-blank-outline', label: 'Birthdate' },
  { key: 'age', icon: 'mdi mdi-numeric', label: 'Age' },
  { key: 'civil_status', icon: 'mdi mdi-account-heart-outline', label: 'Marital Status' },
  { key: 'dependents', icon: 'mdi mdi-human-male-female-child', label: 'Dependents', isClickable: true },
  { key: 'spouse', icon: 'mdi mdi-heart-outline', label: 'Spouse' },
  { key: 'nationalityname', icon: 'mdi mdi-flag-outline', label: 'Nationality' },
  { key: 'religion', icon: 'mdi mdi-hands-pray', label: 'Religion' },
  { key: 'bloodtype', icon: 'mdi mdi-water-outline', label: 'Blood Type' },
  { key: 'height', icon: 'mdi mdi-human-height', label: 'Height' },
  { key: 'weight', icon: 'mdi mdi-weight-kilogram', label: 'Weight' },
];

const contactFields = [
  { key: 'address', icon: 'mdi mdi-map-marker-outline', label: 'Current Address', colSpan: 'sm:col-span-2 lg:col-span-3' },
  { key: 'email', icon: 'mdi mdi-email-outline', label: 'Email Address' },
  { key: 'contact_number', icon: 'mdi mdi-phone-outline', label: 'Contact Number' },
  { key: 'emergency_name', icon: 'mdi mdi-account-alert-outline', label: 'Emergency Contact Person' },
  { key: 'emergency_number', icon: 'mdi mdi-phone-alert-outline', label: 'Emergency Contact Number' },
];

const idFields = [
  { key: 'tin_no', icon: 'mdi mdi-identifier', label: 'TIN #' },
  { key: 'sss_no', icon: 'mdi mdi-card-bulleted-outline', label: 'SSS #' },
  { key: 'philhealth_no', icon: 'mdi mdi-hospital-card', label: 'PhilHealth #' },
  { key: 'hdmf_no', icon: 'mdi mdi-home-city-outline', label: 'Pag-IBIG #' },
  { key: 'passport', icon: 'mdi mdi-passport', label: 'Passport #' },
  { key: 'prc_licence', icon: 'mdi mdi-license', label: 'PRC License' },
  { key: 'driver_licence', icon: 'mdi mdi-card-account-details-outline', label: "Driver's License" },
];
</script>
