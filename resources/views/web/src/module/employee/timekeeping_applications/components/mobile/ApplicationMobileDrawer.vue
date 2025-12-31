<style>
    .sheet-modal {
        background: var(--falcon-emphasis-bg) !important;
    }
    
    /* Ensure content fills the modal only in fullscreen mode */
    .sheet-modal.is-fullscreen .sheet-modal-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .sheet-modal.is-fullscreen .sheet-modal-content > * {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
</style>

<template>
    <SheetModal 
        ref="sheetModalRef"
        :show="show"
        :draggable="true"
        :resizable="isResizable"
        :hide-header="true"
        :hide-drag-indicator="modalState.hideDragIndicator"
        :auto-height="modalState.autoHeight"
        :maximized="modalState.fullscreen"
        :fullscreen="modalState.fullscreen"
        @update:show="handleUpdateShow">

        <!-- Application Menu List -->
        <application-list 
            v-if="showApplicationList"
            @resizable="isResizable = $event"
            @tab-changed="handleTabChange" />
            
        <!-- Dynamic Application Components -->
        <component 
            :is="activeComponent"
            v-if="currentTab && activeComponent"
            v-bind="componentProps"
            v-on="componentEvents" />
    </SheetModal>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick, markRaw } from 'vue';
import { useApiRequest } from '../../script/useApiRequest';
import { useToast } from "vue-toastification";

// Components
import SheetModal from '@/src/components/SheetModal.vue';
import ChangeShiftMobile from './ChangeShiftMobile.vue';
import AttendanceAdjustmentMobile from './AttendanceAdjustmentMobile.vue';
import OvertimeMobile from './OvertimeMobile.vue';
import OfficialBusinessTripMobile from './OfficialBusinessTripMobile.vue';
import LeavesMobile from './LeavesMobile.vue';
import ApplicationList from './ApplicationList.vue';

defineOptions({ inheritAttrs: false });

const apiRequest = useApiRequest();
const toast = useToast();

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
  eventClick: { type: Boolean, default: false }
});

// Emits
const emit = defineEmits([
  'update:show',
  'refresh-schedule', 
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

// Refs
const sheetModalRef = ref(null);
const currentTab = ref(null);
const tabTitle = ref('Change Shift');
const isResizable = ref(false);
const localLoading = ref(false);

// Modal state - consolidated into reactive object
const modalState = reactive({
  autoHeight: true,
  fullscreen: false,
  hideDragIndicator: false,
  newRequestForm: false,
  appDetails: false
});

// Computed
const combinedLoading = computed(() => props.isLoading || localLoading.value);
const showApplicationList = computed(() => !currentTab.value && !props.eventClick);
const activeComponent = computed(() => componentMap[currentTab.value] || null);

// Common props for all application components
const componentProps = computed(() => {
  const baseProps = {
    'is-loading': combinedLoading.value,
    'is-loading-more': props.isLoadingMore,
    'app-view': props.appView,
    'selected-date': props.selectedDate,
    'new-request-form': modalState.newRequestForm,
    'app-details': modalState.appDetails,
    'event-details': props.eventDetails,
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
    'back-button-handler': handleBackButton,
    'app-submitted': appSubmitted,
    'cancel-application': (e) => emit('cancel-application', e),
    'add-new-request': handleNewRequest,
    'application-selected': handleApplicationSelected,
    'page-changed': (e) => emit('page-changed', e),
    'load-more': (e) => emit('load-more', e),
    'recalculate-height': () => sheetModalRef.value?.recalculateHeight()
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
const setFullscreenMode = () => {
  modalState.autoHeight = false;
  modalState.fullscreen = true;
  modalState.hideDragIndicator = true;
};

const setMenuMode = () => {
  modalState.autoHeight = true;
  modalState.fullscreen = false;
  modalState.hideDragIndicator = false;
};

const resetModalState = () => {
  modalState.newRequestForm = false;
  modalState.appDetails = false;
  currentTab.value = null;
  localLoading.value = false;
};

// Watchers
watch(() => props.eventClick, (isEventClick) => {
  if (isEventClick) {
    localLoading.value = true;
    setFullscreenMode();
  }
}, { flush: 'sync' });

watch(() => props.show, (showVal, oldShowVal) => {
  if (showVal && !oldShowVal && !props.eventClick) {
    setMenuMode();
  }
});

watch(() => props.eventDetails, (newVal) => {
  if (newVal && Object.keys(newVal).length > 0 && props.eventClick) {
    currentTab.value = props.tab;
    handleApplicationSelected(newVal, true);
    setTimeout(() => { localLoading.value = false; }, 200);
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
  setFullscreenMode();
  modalState.newRequestForm = false;
  modalState.appDetails = false;
  emit('change-tab', tab, title);
};

const handleBackButton = (tab, returnTab) => {
  if (returnTab === 'app-menu') {
    setMenuMode();
    resetModalState();
    emit('reset-event-click');
    nextTick(() => sheetModalRef.value?.recalculateHeight());
  } else if (returnTab === 'app-list') {
    modalState.newRequestForm = false;
    modalState.appDetails = false;
    setFullscreenMode();
  }
};

const handleApplicationSelected = (app, skipEmit = false) => {
  modalState.newRequestForm = true;
  modalState.appDetails = true;
  setFullscreenMode();
  if (!skipEmit) {
    emit('application-selected', app);
  }
};

const handleNewRequest = (tab) => {
  modalState.newRequestForm = true;
  modalState.appDetails = false;
  setFullscreenMode();
  emit('add-new-request', tab);
  nextTick(() => sheetModalRef.value?.recalculateHeight());
};

const appSubmitted = (data) => {
  apiRequest.submitApplication(data)
    .then((res) => {
      toast.success(res.message, { timeout: 3000 });
      emit('update:show', false);
      emit('refresh-schedule');
    })
    .catch((error) => {
      toast.warning(error.original?.response?.data?.message || 'An error occurred', { timeout: 3000 });
    });
};
</script>