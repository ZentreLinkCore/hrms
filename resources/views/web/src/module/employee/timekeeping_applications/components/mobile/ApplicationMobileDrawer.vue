<style>
    .sheet-modal {
        background: var(--falcon-emphasis-bg) !important;
    }
</style>

<template>
    <SheetModal 
        ref="sheetModalRef"
        :show="show"
        @update:show="handleUpdateShow"
        :draggable="true"
        :resizable="isResizable"
        :hide-header="autoHeight"
        :hide-drag-indicator="newRequestForm"
        :auto-height="!newRequestForm"
        :maximized="newRequestForm"
    >
        <div class="application-modal-content">
            <div class="mobile-drawer-wrapper">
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
                    :show-header-topbar="false"
                    @back-button-handler="handleBackButton"
                    @app-submitted="appSubmitted" 
                    @cancel-application="$emit('cancel-application', $event)" 
                    @add-new-request="handleNewRequest"
                    @application-selected="handleApplicationSelected"
                    @page-changed="$emit('page-changed', $event)"
                    @load-more="$emit('load-more', $event)"
                    @recalculate-height="sheetModalRef?.recalculateHeight()" />
            </div>
        </div>
    </SheetModal>
</template>

<script setup>
import { ref, inject, computed, watch, nextTick } from 'vue';
import { useApiRequest } from '../../script/useApiRequest';
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from '../../script/useTimekeepingApplication';

// components
import SheetModal from '@/src/components/SheetModal.vue';
import ChangeShiftMobile from './ChangeShiftMobile.vue';
import ApplicationList from './ApplicationList.vue';

const apiRequest = useApiRequest();
const timekeepingApplicationStore = useTimekeepingApplication();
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
  cutoffPeriod: {
    type: Object,
    default: () => ({})
  },
  tab: {
    type: String,
    default: 'cs'
  },
  selectedDate: {
    type: Object,
    default: () => ({})
  },
  selectedFile: {
    type: Object,
    default: () => (null)
  },
  option: {
    type: Object,
    default: () => ({})
  },
  eventDetails: {
    type: Object,
    default: () => ({})
  },
  currentText: {
    type: String,
    default: 'Change Shift'
  },
  availableLeaves: {
    type: Boolean,
    default: false
  },
  leavesCredit: {
    type: Object,
    default: () => ({})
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

const user = inject('user');

const currentTab = ref(null);
const tabTitle = ref('Change Shift');
const sheetModalRef = ref(null);
const isResizable = ref(false);
const autoHeight = ref(true);
const newRequestForm = ref(false);
const appDetails = ref(false);

watch(() => props.isLoading, (newVal) => {
  if (!newVal) {
    nextTick(() => {
      sheetModalRef.value?.recalculateHeight();
    });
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

const handleClose = () => {
  emit('update:show', false);
  currentTab.value = null;
};

const handleTabChange = (tab, title) => {
  tabTitle.value = title;
  emit('change-tab', tab, title);
};

const handleBackButton = (tab, returnTab) => {
  if(returnTab === 'app-menu') {
    currentTab.value = null;
  }

  if(returnTab === 'app-list') {
    newRequestForm.value = false;
    appDetails.value = false;
    handleTabChange(tab, tabTitle.value);
  }

  nextTick(() => {
    sheetModalRef.value?.recalculateHeight();
  });
  // console.log('handleBackButton called with tab:', tab, 'returnTab:', returnTab);
};

const handleApplicationSelected = (app) => {
  newRequestForm.value = true;
  appDetails.value = true;
  emit('application-selected', app);
};

const handleNewRequest = (tab) => {
  newRequestForm.value = true;
  appDetails.value = false;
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
</script>

<style scoped>
.application-modal-content {
  width: 100%;
  display: flex;
  flex-direction: column;
}

.mobile-drawer-wrapper {
  width: 100%;
  background: white;
}
</style>