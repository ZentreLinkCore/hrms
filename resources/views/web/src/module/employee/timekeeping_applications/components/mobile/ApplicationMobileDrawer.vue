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
        @update:show="handleUpdateShow"
        :draggable="true"
        :resizable="isResizable"
        :hide-header="true"
        :hide-drag-indicator="hideDragIndicator"
        :auto-height="autoHeight"
        :maximized="fullscreen"
        :fullscreen="fullscreen">

        <!-- Show menu list only when no tab is selected -->
        <application-list 
            v-if="!currentTab"
            v-model="currentTab"
            @resizable="updateResizable"
            @tab-changed="handleTabChange" />
            
        <!-- Show Change Shift content when cs tab is active -->
        <change-shift-mobile v-if="currentTab === 'cs'" 
            :is-loading="isLoading"
            :is-loading-more="isLoadingMore"
            :app-view="appView" 
            :selected-date="selectedDate" 
            :option="option" 
            :new-request-form="newRequestForm" 
            :app-details="appDetails" 
            :event-details="eventDetails"
            :tab-title="tabTitle"
            :period="period"
            @back-button-handler="handleBackButton"
            @app-submitted="appSubmitted" 
            @cancel-application="$emit('cancel-application', $event)" 
            @add-new-request="handleNewRequest"
            @application-selected="handleApplicationSelected"
            @page-changed="$emit('page-changed', $event)"
            @load-more="$emit('load-more', $event)"
            @recalculate-height="sheetModalRef?.recalculateHeight()" />

        <!-- Show Attendance Adjustment content when aa tab is active -->
        <attendance-adjustment-mobile v-if="currentTab === 'aa'" 
            :is-loading="isLoading"
            :is-loading-more="isLoadingMore"
            :app-view="appView" 
            :selected-date="selectedDate" 
            :option="option" 
            :new-request-form="newRequestForm" 
            :app-details="appDetails" 
            :event-details="eventDetails"
            :tab-title="tabTitle"
            :period="period"
            @back-button-handler="handleBackButton"
            @app-submitted="appSubmitted" 
            @cancel-application="$emit('cancel-application', $event)" 
            @add-new-request="handleNewRequest"
            @application-selected="handleApplicationSelected"
            @page-changed="$emit('page-changed', $event)"
            @load-more="$emit('load-more', $event)"
            @recalculate-height="sheetModalRef?.recalculateHeight()" />

        <!-- Show Overtime content when ot tab is active -->
        <overtime-mobile v-if="currentTab === 'ot'" 
            :is-loading="isLoading"
            :is-loading-more="isLoadingMore"
            :app-view="appView" 
            :selected-date="selectedDate" 
            :option="option" 
            :new-request-form="newRequestForm" 
            :app-details="appDetails" 
            :event-details="eventDetails"
            :tab-title="tabTitle"
            :period="period"
            @back-button-handler="handleBackButton"
            @app-submitted="appSubmitted" 
            @cancel-application="$emit('cancel-application', $event)" 
            @add-new-request="handleNewRequest"
            @application-selected="handleApplicationSelected"
            @page-changed="$emit('page-changed', $event)"
            @load-more="$emit('load-more', $event)"
            @recalculate-height="sheetModalRef?.recalculateHeight()" />

        <!-- Show Official Business Trip content when obt tab is active -->
        <official-business-trip-mobile v-if="currentTab === 'obt'" 
            :is-loading="isLoading"
            :is-loading-more="isLoadingMore"
            :app-view="appView" 
            :selected-date="selectedDate" 
            :option="option" 
            :new-request-form="newRequestForm" 
            :app-details="appDetails" 
            :event-details="eventDetails"
            :tab-title="tabTitle"
            :period="period"
            @back-button-handler="handleBackButton"
            @app-submitted="appSubmitted" 
            @cancel-application="$emit('cancel-application', $event)" 
            @add-new-request="handleNewRequest"
            @application-selected="handleApplicationSelected"
            @page-changed="$emit('page-changed', $event)"
            @load-more="$emit('load-more', $event)"
            @recalculate-height="sheetModalRef?.recalculateHeight()" />

        <!-- Show Leaves content when leave tab is active -->
        <leaves-mobile v-if="currentTab === 'leave'" 
            :is-loading="isLoading"
            :is-loading-more="isLoadingMore"
            :app-view="appView" 
            :selected-date="selectedDate" 
            :new-request-form="newRequestForm" 
            :app-details="appDetails" 
            :available-leaves="availableLeaves"
            :event-details="eventDetails"
            :leaves-credit="leavesCredit"
            :leave-info="leaveInfo"
            :tab-title="tabTitle"
            :period="period"
            :disable-date="disableDate"
            :selected-file="selectedFile"
            @back-to-list="handleBackButton"
            @app-submitted="appSubmitted" 
            @cancel-application="$emit('cancel-application', $event)" 
            @add-new-request="handleNewRequest"
            @application-selected="handleApplicationSelected"
            @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload"
            @page-changed="$emit('page-changed', $event)"
            @load-more="$emit('load-more', $event)"
            @recalculate-height="sheetModalRef?.recalculateHeight()" />
    </SheetModal>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue';
import { useApiRequest } from '../../script/useApiRequest';
import { useToast } from "vue-toastification";

// components
import SheetModal from '@/src/components/SheetModal.vue';
import ChangeShiftMobile from './ChangeShiftMobile.vue';
import AttendanceAdjustmentMobile from './AttendanceAdjustmentMobile.vue';
import OvertimeMobile from './OvertimeMobile.vue';
import OfficialBusinessTripMobile from './OfficialBusinessTripMobile.vue';
import LeavesMobile from './LeavesMobile.vue';
import ApplicationList from './ApplicationList.vue';

// Prevent Vue from trying to pass extraneous attributes to SheetModal
defineOptions({
  inheritAttrs: false
});

const apiRequest = useApiRequest();
const toast = useToast();

const props = defineProps({
  show: Boolean,
  isLoading: {
    type: Boolean,
    default: false
  },
  isLoadingMore: {
    type: Boolean,
    default: false
  },
  appView: {
    type: Object,
    default: () => ({})
  },
  period: {
    type: String,
    default: ''
  },
  selectedDate: {
    type: Object,
    default: () => ({})
  },
  option: {
    type: Object,
    default: () => ({})
  },
  eventDetails: {
    type: Object,
    default: () => ({})
  },
  cutoffPeriod: {
    type: Object,
    default: () => ({})
  },
  selectedFile: {
    type: [Object, Array, null],
    default: null
  },
  tab: {
    type: String,
    default: ''
  },
  currentText: {
    type: String,
    default: ''
  },
  availableLeaves: {
    type: [Array, Object, Boolean],
    default: () => []
  },
  leavesCredit: {
    type: [Array, Object],
    default: () => []
  },
  leaveInfo: {
    type: Object,
    default: () => ({})
  },
  disableDate: {
    type: Function,
    default: null
  }
});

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
  'file-upload'
]);

const currentTab = ref(null);
const tabTitle = ref('Change Shift');
const sheetModalRef = ref(null);
const isResizable = ref(false);
const autoHeight = ref(true);
const newRequestForm = ref(false);
const appDetails = ref(false);
const hideDragIndicator = ref(false);
const fullscreen = ref(false);

watch(() => props.show, (newVal) => {
  if (newVal) {
    autoHeight.value = true;
    hideDragIndicator.value = false;
    fullscreen.value = false;
  }
});

const updateResizable = (value) => {
  isResizable.value = value;
};

const handleUpdateShow = (val) => {
  emit('update:show', val);
  // Reset to menu when closing
  if (!val) {
    currentTab.value = null;
  }
};

const handleTabChange = (tab, title) => {
  tabTitle.value = title;
  autoHeight.value = false;
  fullscreen.value = true;
  hideDragIndicator.value = true;
  newRequestForm.value = false;
  appDetails.value = false;

  emit('change-tab', tab, title);
};

const handleBackButton = (tab, returnTab) => {
  if(returnTab === 'app-menu') {
    autoHeight.value = true;
    hideDragIndicator.value = false;
    fullscreen.value = false;
    currentTab.value = null;

    nextTick(() => {
      sheetModalRef.value?.recalculateHeight();
    });
  }

  if(returnTab === 'app-list') {
    newRequestForm.value = false;
    appDetails.value = false;
    autoHeight.value = false;
    hideDragIndicator.value = true;
    fullscreen.value = true;
    // handleTabChange(tab, tabTitle.value);
  }
};

const handleApplicationSelected = (app) => {
  newRequestForm.value = true;
  appDetails.value = true;
  autoHeight.value = false;
  hideDragIndicator.value = true;
  fullscreen.value = true;
  emit('application-selected', app);
};

const handleNewRequest = (tab) => {
  newRequestForm.value = true;
  appDetails.value = false;
  autoHeight.value = false;
  hideDragIndicator.value = true;
  fullscreen.value = true;
  emit('add-new-request', tab);
  
  nextTick(() => {
    sheetModalRef.value?.recalculateHeight();
  });
};

const appSubmitted = (data) => {
  apiRequest.submitApplication(data).then((res) => {
    toast.success(res.message, { timeout: 3000 });
    emit('update:show', false);
    emit('refresh-schedule');
  }).catch((error) => {
    toast.warning(error.original.response.data.message, { timeout: 3000 });
  });
};

const handleLeaveSelected = (leave) => {
  emit('leave-selected', leave);
};

const handleFileUpload = (event) => {
  emit('file-upload', event);
};
</script>