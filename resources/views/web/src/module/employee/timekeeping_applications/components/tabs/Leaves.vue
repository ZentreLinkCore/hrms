<template>
    <div v-if="!newRequestForm && !appDetails" class="app-list-container">
        <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap app-content-header">
            <div class="d-flex align-items-center flex-wrap">
                <div class="search-box" style="width: 100% !important;">
                    <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                        class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
                        aria-label="Search" />
                        <span class="fas fa-search search-box-icon"></span>
                    </form>
                    <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
                        data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <button class="btn btn-falcon-primary btn-sm" type="button" @click.prevent="addNewRequest">
                    <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Add Request
                </button>
            </div>
        </div>
        <div class="app-list" v-if="appView.data && appView.data.length > 0">
            <div class="app-list-item border-bottom" v-for="(leave, index) in appView.data" :key="index" @click="showAppDetails(leave)">
                <div class="app-list-actions">
                    <i :class="`${leave.status == 1 ? 'text-success' : leave.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                </div>
                <a type="button" class="app-list-detail">
                    <div class="app-content">
                        <span class="from text-1000">{{ leave.status == 1 ? 'Approved' : leave.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                        <p class="msg">{{ leave.status == 2 ? 'Dissapproved By' : leave.status == 1 ? 'Approved By' : 'Approver' }}: {{ leave.approver }}</p>
                    </div>
                    <span class="date">{{ format(leave.date, "d MMM") }}</span>
                </a>
            </div>
            
            <div class="text-center app-list-footer">
                <small>{{ appView.from }}-{{ appView.to }} of {{ appView.total }}</small>
                <div class="d-flex justify-content-center mt-1">
                    <button class="btn btn-sm btn-falcon-default me-1" 
                            type="button" 
                            title="Previous" 
                            @click.prevent="changePage(appView.current_page - 1)" 
                            :disabled="appView.current_page === 1 || isLoading">
                        <span class="fas fa-chevron-left"></span>
                    </button>
                    <button class="btn btn-sm btn-falcon-default ms-1" 
                            type="button" 
                            title="Next" 
                            @click.prevent="changePage(appView.current_page + 1)" 
                            :disabled="appView.last_page === appView.current_page || isLoading">
                        <span class="fas fa-chevron-right"></span>
                    </button>
                </div>
            </div>
        </div>
        <div v-else class="text-center py-6 border-bottom">
            <i class="mdi mdi-calendar-remove-outline text-muted" style="font-size: 48px;"></i>
            <p class="mb-0 text-muted">No Leaves applications found.</p>
            <small class="text-muted">Click "Add Request" to create a new application.</small>
        </div>
    </div>
    <div v-else-if="availableLeaves">
        <div class="row p-2 border-bottom fs-16px">
            <div class="col-md-4">
                <button class="btn btn-falcon-default btn-sm" type="button" @click="$emit('back-to-list', 'leave')">
                    <span class="fas fa-arrow-left"></span>
                </button>
            </div>                                                            
            <div class="col-md-4 d-flex align-items-center justify-content-center">
                <span class="fw-bolder">Select Leave</span>
            </div>
            <div class="col-md-4 text-end">
                <small>{{ leavesCredit.from+'-'+leavesCredit.to+' of '+leavesCredit.total }}</small>
                <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(leavesCredit.current_page - 1)" :disabled="leavesCredit.current_page === 1">
                    <span class="fas fa-chevron-left"></span>
                </button>
                <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(leavesCredit.current_page + 1)" :disabled="leavesCredit.last_page === leavesCredit.current_page">
                    <span class="fas fa-chevron-right"></span>
                </button>
            </div>
        </div>
        <simplebar class="app-list" style="max-height: calc(40vh); overflow: auto;">
            <div class="app-list-item border-bottom" v-for="(leave, index) in leavesCredit.data" :key="index" @click="$emit('leave-selected', leave)"> <!-- @click="showLeaveApp(leave)" -->
                <a type="button" class="app-list-detail">
                    <div class="app-content">
                        <span class="from text-1000">{{ leave.leavetype }}</span>
                        <p class="msg">Pending: {{ leave.pending }} Used: {{ leave.used }}</p>
                    </div>
                    <span class="badge rounded-pill badge-subtle-info fw-bolder ms-auto">{{ leave.balance }}</span>
                </a>
            </div>
        </simplebar>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { format } from 'date-fns';
import { useTimekeepingApplication } from '../../script/useTimekeepingApplication';
import simplebar from 'simplebar-vue';
import { useApiRequest } from '../../script/useApiRequest';

const timekeepingApplicationStore = useTimekeepingApplication();
    
// Components
import SmallSpinner from "@/src/components/Preloader/SmallSpinner.vue";

const props = defineProps({
    appView: {
        type: Object,
        default: () => ({})
    },
    selectedDate: {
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
    availableLeaves: {
        type: Boolean,
        default: false
    },
    eventDetails: {
        type: Object,
        default: () => ({})
    },
    leavesCredit: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['application-selected', 'page-changed', 'app-submitted', 'reset-details', 'add-new-request', 'back-to-list', 'cancel-application', 'leave-selected']);

const apiRequest = useApiRequest();

const isLoading = ref(false);
const showGeneratedData = ref(false);
const isSmallSpinner = ref(false);
const generated_events = ref([]);

// Method to handle page changes
const changePage = (page) => {
    if (page >= 1 && page <= (props.appView.last_page || 1)) {
        emit('page-changed', page);
    }
};

const isSubmitDisabled = computed(() => {
    return !generated_events.value.length || !generated_events.value.remarks; 
});

const addNewRequest = () => {
    emit('add-new-request', 'leave');
    showGeneratedData.value = false;
};

// Method to show application details
const showAppDetails = (application) => {
    emit('application-selected', application);
};

const generateSchedule = async (dateRange) => {
    showGeneratedData.value = true;
    isSmallSpinner.value = true;

    const params = {
        'type' : 'leave',
        'date' : dateRange,
    }
    
    apiRequest.generateSchedule(params).then((res) => {
        generated_events.value = res.generated_events;
        isSmallSpinner.value = false;
    });
}

const submitApplication = async () => {
    if (isSubmitDisabled.value) return;
    
    generated_events.value.forEach((leave) => {
        leave.hrs = timekeepingApplicationStore.calculateHours(leave.break, leave.timein, leave.timeout);
    });
    
    const params = {
        'additional' : {
            'type' : 'leave',
            'remarks' : generated_events.value.remarks,
        },
        'data' : generated_events.value,
    };
    
    emit('app-submitted', params);
}

</script>