<template>
    <!-- Application View Full Page -->
    <FullPageModal :show="show">
        <component 
            :is="activeComponent"
            v-if="currentTab && activeComponent"
            v-bind="componentProps"
            v-on="componentEvents" />
    </FullPageModal>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick, markRaw } from 'vue';
import { useApiRequest } from '@/src/module/employee/timekeeping_applications/script/useApiRequest.js';
import { useToast } from "vue-toastification";
import Swal from 'sweetalert2';
import { useAppRefresh } from '@mobile/src/composables/useAppRefresh.js';

// Components
import FullPageModal from '@mobile/src/components/FullPageModal.vue';
import ChangeShiftMobile from './ChangeShiftMobile.vue';
import AttendanceAdjustmentMobile from './AttendanceAdjustmentMobile.vue';
import OvertimeMobile from './OvertimeMobile.vue';
import OfficialBusinessTripMobile from './OfficialBusinessTripMobile.vue';
import LeavesMobile from './LeavesMobile.vue';

defineOptions({ inheritAttrs: false });

const apiRequest = useApiRequest();
const toast = useToast();
const { triggerRefresh } = useAppRefresh();

// Props
const props = defineProps({
  show: Boolean,
  isLoading: { type: Boolean, default: false },
  isLoadingMore: { type: Boolean, default: false },
  appView: { type: Object, default: () => ({}) },
  period: { type: String, default: '' },
  selectedDate: { type: Object, default: () => ({}) },
  option: { type: Object, default: () => ({}) },
  eventDetails: { type: Object, default: () => ({}) },
  cutoffPeriod: { type: Object, default: () => ({}) },
  selectedFile: { type: [Object, Array, null], default: null },
  tab: { type: String, default: '' },
  currentText: { type: String, default: '' },
  availableLeaves: { type: [Array, Object, Boolean], default: () => [] },
  leavesCredit: { type: [Array, Object], default: () => [] },
  leaveInfo: { type: Object, default: () => ({}) },
  disableDate: { type: Function, default: null },
  eventClick: { type: Boolean, default: false },
  // Explicit mode: 'create' = new application form, 'view' = view existing application
  mode: { type: String, default: 'create', validator: (v) => ['create', 'view'].includes(v) }
});

// Emits
const emit = defineEmits([
  'update:show',
  'refresh-schedule', 
  'reload-list',
  'cancel-application', 
  'add-new-request', 
  'change-tab', 
  'application-selected', 
  'page-changed',
  'load-more',
  'leave-selected',
  'file-upload',
  'reset-event-click'
]);

// Component mapping
const componentMap = {
  cs: markRaw(ChangeShiftMobile),
  aa: markRaw(AttendanceAdjustmentMobile),
  ot: markRaw(OvertimeMobile),
  obt: markRaw(OfficialBusinessTripMobile),
  leave: markRaw(LeavesMobile)
};

// Tab title mapping
const tabTitleMap = {
  cs: 'Change Shift',
  aa: 'Missed Logs',
  ot: 'Overtime',
  obt: 'Official Business Trip',
  leave: 'Leave'
};

// Refs
const currentTab = ref(null);
const tabTitle = ref('Change Shift');
const localLoading = ref(false);
const eventDetailsRef = ref({});

// Modal state - consolidated into reactive object
const modalState = reactive({
  newRequestForm: false,
  appDetails: false
});

// Computed
const combinedLoading = computed(() => props.isLoading || localLoading.value);
const activeComponent = computed(() => componentMap[currentTab.value] || null);

// Common props for all application components
const componentProps = computed(() => {
  const baseProps = {
    'show': props.show,
    'is-loading': combinedLoading.value,
    'is-loading-more': props.isLoadingMore,
    'app-view': props.appView,
    'selected-date': props.selectedDate,
    'new-request-form': modalState.newRequestForm,
    'app-details': modalState.appDetails,
    'event-details': eventDetailsRef.value,
    'tab-title': tabTitle.value,
    'period': props.period
  };

  // Add component-specific props
  if (currentTab.value === 'leave') {
    return {
      ...baseProps,
      'available-leaves': props.availableLeaves,
      'leaves-credit': props.leavesCredit,
      'leave-info': props.leaveInfo,
      'disable-date': props.disableDate,
      'selected-file': props.selectedFile
    };
  }
  
  return { ...baseProps, option: props.option };
});

// Common events for all application components
const componentEvents = computed(() => {
  const baseEvents = {
    'update:show': handleUpdateShow,
    'back-button-handler': handleBackButton,
    'app-submitted': appSubmitted,
    'cancel-application': handleCancelApplication,
    'add-new-request': handleNewRequest,
    'application-selected': handleApplicationSelected,
    'page-changed': (e) => emit('page-changed', e),
    'load-more': (e) => emit('load-more', e)
  };

  // Add leave-specific events
  if (currentTab.value === 'leave') {
    return {
      ...baseEvents,
      'back-to-list': handleBackButton,
      'leave-selected': (e) => emit('leave-selected', e),
      'file-upload': (e) => emit('file-upload', e)
    };
  }

  return baseEvents;
});

// Helper functions for modal state
const resetModalState = () => {
  modalState.newRequestForm = false;
  modalState.appDetails = false;
  currentTab.value = null;
  tabTitle.value = 'Change Shift';
  localLoading.value = false;
};

// Watchers
// Watch mode prop for explicit state control
watch(() => props.mode, (mode) => {
  if (mode === 'view') {
    localLoading.value = true;
  } else if (mode === 'create') {
    modalState.newRequestForm = true;
    modalState.appDetails = false;
  }
}, { flush: 'sync' });

// Legacy watcher for eventClick (backwards compatibility)
watch(() => props.eventClick, (isEventClick) => {
  if (isEventClick) {
    localLoading.value = true;
  }
}, { flush: 'sync' });

watch(() => props.show, (showVal, oldShowVal) => {
  // Always fullscreen now, no menu mode
  if (showVal && !oldShowVal) {
    // Set tab from props when modal opens
    if (props.tab) {
      currentTab.value = props.tab;
      tabTitle.value = tabTitleMap[props.tab] || 'Change Shift';
    }
    
    // Set form state based on mode when modal opens
    // This handles the case when mode is already 'create' (watcher won't fire)
    if (props.mode === 'create') {
      modalState.newRequestForm = true;
      modalState.appDetails = false;
    } else if (props.mode === 'view') {
      localLoading.value = true;
    }
  }
});

watch(() => props.eventDetails, (newVal) => {
  // Handle both new mode prop and legacy eventClick
  const isViewMode = props.mode === 'view' || props.eventClick;
  if (newVal && Object.keys(newVal).length > 0 && isViewMode) {
    currentTab.value = props.tab;
    tabTitle.value = tabTitleMap[props.tab] || 'Change Shift';
    handleApplicationSelected(newVal, true);
    setTimeout(() => { localLoading.value = false; }, 200);
  }
});

// Watch tab prop for create mode
watch(() => props.tab, (newTab) => {
  if (props.mode === 'create' && newTab) {
    currentTab.value = newTab;
    tabTitle.value = tabTitleMap[newTab] || 'Change Shift';
  }
});

// Event Handlers
const handleUpdateShow = (val) => {
  emit('update:show', val);
  if (!val) {
    resetModalState();
    emit('reset-event-click');
  }
};

const handleTabChange = (tab, title) => {
  currentTab.value = tab;
  tabTitle.value = title;
  modalState.newRequestForm = false;
  modalState.appDetails = false;
  emit('change-tab', tab, title);
};

const handleBackButton = (tab, returnTab) => {
  if (returnTab === 'app-menu') {
    // Close the modal entirely since there's no menu to go back to
    emit('update:show', false);
    resetModalState();
    emit('reset-event-click');
  } else if (returnTab === 'app-list') {
    modalState.newRequestForm = false;
    modalState.appDetails = false;
  }
};

const handleApplicationSelected = (app, skipEmit = false) => {
  modalState.newRequestForm = true;
  modalState.appDetails = true;
  if (!skipEmit) {
    emit('application-selected', app);
  }
};

const handleNewRequest = (tab) => {
  modalState.newRequestForm = true;
  modalState.appDetails = false;
  emit('add-new-request', tab);
};

const handleCancelApplication = async (type) => {
  // Check if pending
  if (eventDetailsRef.value?.status !== 0) {
    toast.warning('Only pending applications can be cancelled.', { timeout: 3000 });
    return;
  }

  const result = await Swal.fire({
    title: 'Are you sure?',
    text: 'You want to cancel this application?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, cancel it!',
    cancelButtonText: 'No'
  });

  if (result.isConfirmed) {
    apiRequest.cancelApplication(eventDetailsRef.value.id, type)
      .then((res) => {
        toast.success(res.message, { timeout: 3000 });
        // Navigate to list view instead of staying on details
        modalState.newRequestForm = false;
        modalState.appDetails = false;
        emit('refresh-schedule');
        // Reload the application list for current tab
        emit('update:show', false);
        // Trigger global refresh for all listening components
        triggerRefresh('application-cancelled');
      })
      .catch((error) => {
        toast.warning(error.original?.response?.data?.message || 'An error occurred', { timeout: 3000 });
      });
  }
};

const appSubmitted = (data) => {
  apiRequest.submitApplication(data).then((res) => {
      toast.success(res.message, { timeout: 3000 });
      eventDetailsRef.value = res.details;

      console.log('Submitted application details:', res.details);
      
      emit('refresh-schedule');
      emit('reload-list', currentTab.value);
      
      // Trigger global refresh for all listening components
      triggerRefresh('application-submitted');
      
      // Construct application details from submitted data to show in details view
      // Check if API returned the application, otherwise construct from submitted data
      let appData = res.application || res.data;
      
      if (!appData && data.data && data.data.length > 0) {
        // For applications with multiple dates (like OBT, CS), use first entry as base
        const firstEntry = data.data[0];
        
        appData = {
          // Start with additional data (type, remarks, obt_type, etc)
          ...data.additional,
          // Map schedule fields to application fields
          date: firstEntry.start || firstEntry.date || firstEntry.end,
          hrs: firstEntry.hrs || firstEntry.hours || '0',
          // Keep other useful fields
          idpayperiod: firstEntry.idpayperiod,
          idshift: firstEntry.idshift,
          // Add metadata
          docnumber: res.docnumber || 'Pending',
          status: 0, // Pending
          approver: res.approver || 'Pending Assignment',
          approver_photo: null
        };
      } else if (!appData && data.additional) {
        // For simple applications, construct from additional data
        appData = {
          ...data.additional,
          docnumber: res.docnumber || 'Pending',
          status: 0,
          approver: res.approver || 'Pending Assignment',
          approver_photo: null
        };
      }
      
      if (appData) {
        // Emit to parent to update eventDetails and switch to view mode
        emit('application-selected', appData);
      } else {
        // If we can't construct app data, just close modal
        emit('update:show', false);
        resetModalState();
      }
    })
    .catch((error) => {
      toast.warning(error.original?.response?.data?.message || 'An error occurred', { timeout: 3000 });
    });
};
</script>