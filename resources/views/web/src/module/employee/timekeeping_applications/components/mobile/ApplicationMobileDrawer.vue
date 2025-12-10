<style>
    .sheet-modal {
        background: var(--falcon-emphasis-bg) !important;
    }
</style>

<template>
    <SheetModal 
        :show="show"
        @update:show="handleUpdateShow"
        :draggable="true"
        :hide-header="true"
        :auto-height="true"
    >
        <div class="application-modal-content">
            <div class="mobile-drawer-wrapper">
                <application-list 
                    v-model="currentTab"
                    @tab-changed="handleTabChange" />
                                <!-- <div class="fs-9 tab-content app-tab-content p-3 pt-0">
                                    <change-shift v-if="tab === 'cs'" 
                                        :is-loading="isLoading"
                                        :app-view="appView" 
                                        :selected-date="selectedDate" 
                                        :option="option" 
                                        :new-request-form="newRequestForm" 
                                        :app-details="appDetails" 
                                        :event-details="eventDetails"
                                        :tab-title="tabTitle"
                                        @app-submitted="appSubmitted" 
                                        @cancel-application="$emit('cancel-application', $event)" 
                                        @back-to-list="$emit('back-to-list', $event)" 
                                        @add-new-request="$emit('add-new-request', $event)"
                                        @application-selected="$emit('application-selected', $event)"
                                        @page-changed="$emit('page-changed', $event)" />
                                    <attendance-adjustment v-if="tab === 'aa'" 
                                        :is-loading="isLoading"
                                        :app-view="appView" 
                                        :selected-date="selectedDate" 
                                        :new-request-form="newRequestForm" 
                                        :app-details="appDetails" 
                                        :event-details="eventDetails" 
                                        :tab-title="tabTitle"
                                        @app-submitted="appSubmitted" 
                                        @cancel-application="$emit('cancel-application', $event)" 
                                        @back-to-list="$emit('back-to-list', $event)" 
                                        @add-new-request="$emit('add-new-request', $event)"
                                        @application-selected="$emit('application-selected', $event)" />
                                    <overtime v-if="tab === 'ot'" 
                                        :is-loading="isLoading"
                                        :app-view="appView" 
                                        :selected-date="selectedDate" 
                                        :new-request-form="newRequestForm" 
                                        :app-details="appDetails" 
                                        :event-details="eventDetails" 
                                        :tab-title="tabTitle"
                                        @app-submitted="appSubmitted" 
                                        @cancel-application="$emit('cancel-application', $event)" 
                                        @back-to-list="$emit('back-to-list', $event)" 
                                        @add-new-request="$emit('add-new-request', $event)"
                                        @application-selected="$emit('application-selected', $event)" />
                                    <official-business-trip v-if="tab === 'obt'" 
                                        :is-loading="isLoading"
                                        :app-view="appView" 
                                        :selected-date="selectedDate" 
                                        :new-request-form="newRequestForm" 
                                        :app-details="appDetails" 
                                        :event-details="eventDetails" 
                                        :tab-title="tabTitle"
                                        @app-submitted="appSubmitted" 
                                        @cancel-application="$emit('cancel-application', $event)" 
                                        @back-to-list="$emit('back-to-list', $event)" 
                                        @add-new-request="$emit('add-new-request', $event)"
                                        @application-selected="$emit('application-selected', $event)" />
                                    <leaves v-if="tab === 'leave'" 
                                        :is-loading="isLoading"
                                        :cutoff-period="cutoffPeriod"
                                        :app-view="appView" 
                                        :selected-date="selectedDate"
                                        :selected-file="selectedFile"
                                        :new-request-form="newRequestForm" 
                                        :app-details="appDetails" 
                                        :event-details="eventDetails"
                                        :tab-title="tabTitle"
                                        :available-leaves="availableLeaves"
                                        :leaves-credit="leavesCredit"
                                        :leave-info="leaveInfo"
                                        :disable-date="disableDate"
                                        @app-submitted="appSubmitted" 
                                        @cancel-application="$emit('cancel-application', $event)" 
                                        @back-to-list="$emit('back-to-list', $event)" 
                                        @add-new-request="$emit('add-new-request', $event)"
                                        @application-selected="$emit('application-selected', $event)"
                                        @leave-selected="$emit('leave-selected', $event)"
                        @file-upload="$emit('file-upload', $event)" />
                </div> -->
            </div>
        </div>
    </SheetModal>
</template>

<script setup>
import { ref, inject } from 'vue';
import { useApiRequest } from '../../script/useApiRequest';
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from '../../script/useTimekeepingApplication';

// components
import SheetModal from '@/src/components/SheetModal.vue';
import ChangeShift from '../tabs/ChangeShift.vue';
import AttendanceAdjustment from '../tabs/AttendanceAdjustment.vue';
import Overtime from '../tabs/Overtime.vue';
import OfficialBusinessTrip from '../tabs/OfficialBusinessTrip.vue';
import Leaves from '../tabs/Leaves.vue';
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
  newRequestForm: {
    type: Boolean,
    default: false
  },
  appDetails: {
    type: Boolean,
    default: false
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
  'back-to-list', 
  'add-new-request', 
  'change-tab', 
  'application-selected', 
  'page-changed', 
  'leave-selected', 
  'file-upload'
]);

const user = inject('user');

const currentTab = ref(props.tab);
const tabTitle = ref('Change Shift');

const handleUpdateShow = (val) => {
  emit('update:show', val);
};

const handleClose = () => {
  emit('update:show', false);
};

const handleTabChange = (tab, title) => {
  currentTab.value = tab;
  tabTitle.value = title;
  emit('change-tab', tab, title);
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