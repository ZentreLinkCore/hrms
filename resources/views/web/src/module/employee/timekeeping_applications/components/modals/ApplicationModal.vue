<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialog-class="modal-dialog-centered modal-lg" content-class="border-0">
    <button type="button" class="btn btn-falcon-default btn-sm button-close-icon" @click="$emit('update:show', false)" aria-label="Close">
      <span class="fas fa-times fs-7"></span>
    </button>
    <div class="modal-body p-0">
      <div class="card card-chat overflow-hidden">
        <div class="card-body d-flex p-0 h-100">
            <div class="app-sidebar" :class="`${ tabCollapse === 'show' ? 'show' : '' }`" ref="tabCollapseRef">
                <div class="app-sidebar-list">
                    <div class="nav nav-tabs border-0 flex-column" role="tablist" aria-orientation="vertical">
                        <div class="d-flex p-3 border-bottom">
                            <div class="avatar avatar-xl status-online">
                                <img class="rounded-circle" :src="`${ user.profile && user.profile !== undefined ? user.profile : '/assets/images/profile/default.webp' }`" alt="" />
                            </div>
                            <div class="flex-1 chat-contact-body ms-2 d-md-none d-lg-block">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 chat-contact-title">{{ user.fullname }}</h6>
                                </div>
                                <div class="min-w-0">
                                    <div class="chat-contact-content pe-3">{{ user.position }}</div>
                                    <div class="position-absolute bottom-0 end-0 hover-hide"></div>
                                </div>
                            </div>
                        </div>
                        <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': tab === 'cs' }" @click="changeTab('cs', 'Change Shift')">
                            <div class="d-flex ms-2">
                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                    <i class="fas fa-exchange-alt me-2"></i>
                                    <span class="d-md-none d-lg-block">Change Shift</span>
                                </a>
                            </div>
                        </div>
                        <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': tab === 'aa' }" @click="changeTab('aa', 'Missed Logs')">
                            <div class="d-flex ms-2">
                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                    <i class="fas fa-clock me-2"></i>
                                    <span class="d-md-none d-lg-block">Missed Logs</span>
                                </a>
                            </div>
                        </div>
                        <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': tab === 'ot' }" @click="changeTab('ot', 'Overtime')">
                            <div class="d-flex ms-2">
                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                    <i class="fas fa-user-clock me-2"></i>
                                    <span class="d-md-none d-lg-block">Overtime</span>
                                </a>
                            </div>
                        </div>
                        <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': tab === 'obt' }" @click="changeTab('obt', 'Official Business Trip')">
                            <div class="d-flex ms-2">
                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                    <i class="fas fa-briefcase me-2"></i>
                                    <span class="d-md-none d-lg-block">OBT</span>
                                </a>
                            </div>
                        </div>
                        <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': tab === 'leave' }" @click="changeTab('leave', 'Leaves Application')">
                            <div class="d-flex ms-2">
                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                    <i class="fas fa-calendar-minus me-2"></i>
                                    <span class="d-md-none d-lg-block">Leave</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content card-app-content">
                <div class="tab-pane card-app-pane active" id="chat-0" role="tabpanel" aria-labelledby="chat-link-0" style="height: 100%;">
                    <div class="card-app-content-header">
                        <div class="row flex-between-center">
                            <div class="col-6 col-sm-8 d-flex align-items-center"><a class="pe-3 text-700 d-md-none contacts-list-show" type="button" @click="openTabCollapse">
                                <div class="fas fa-chevron-left"></div>
                                </a>
                                <div class="min-w-0 d-flex align-items-center justify-content-between w-100">
                                    <div v-if="selectedDate.startDate && selectedDate.endDate">
                                        <h5 class="mb-0 text-truncate fs-9">Selected Date</h5>
                                        <div class="fs-11 text-400">{{ timekeepingApplicationStore.setFormattedDate(selectedDate.startDate) }} to {{ timekeepingApplicationStore.setFormattedDate(selectedDate.endDate) }}</div>
                                    </div>
                                    <div class="text-center">
                                        <h5 class="mb-0 text-truncate fs-9">{{ currentText }}</h5>
                                        <div class="fs-11 text-400">{{ period }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="app-content-body">
                        <div class="fs-9 tab-content app-tab-content p-3 pt-0">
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
                        </div>
                    </div>
                </div>
            </div>
            <slot></slot>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, inject, watch } from 'vue';
import { useApiRequest } from '../../script/useApiRequest';
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from '../../script/useTimekeepingApplication';

// Components
import Modal from '@/src/components/Modal.vue';
import ChangeShift from '../tabs/web/ChangeShift.vue';
import AttendanceAdjustment from '../tabs/web/AttendanceAdjustment.vue';
import Overtime from '../tabs/web/Overtime.vue';
import OfficialBusinessTrip from '../tabs/web/OfficialBusinessTrip.vue';
import Leaves from '../tabs/web/Leaves.vue';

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

const tabCollapse = ref('hide');
const tabCollapseRef = ref(null);
const tabTitle = ref('Change Shift');

const changeTab = (tab, title) => {
  tabTitle.value = title;
  emit('change-tab', tab, title);
};

const openTabCollapse = () => {
  tabCollapse.value = 'show';
  setTimeout(() => {
    document.addEventListener('click', handleClickOutside);
  }, 0);
};

const handleClickOutside = (event) => {
  const nav = tabCollapseRef.value;
  if (nav && !nav.contains(event.target)) {
    tabCollapse.value = 'hide';
    document.removeEventListener('click', handleClickOutside);
  }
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
    