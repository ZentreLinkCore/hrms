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
                    <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>
                    <span class="d-none d-xl-inline-block ms-1">Add Request</span>
                </button>
            </div>
        </div>
        <LoadingState :is-visible="isLoading" :message="`Loading ${tabTitle} applications...`" />
        <div class="app-list" v-if="!isLoading && appView.data && appView.data.length > 0">
            <div class="app-list-item border-bottom" v-for="(ot, index) in appView.data" :key="index" @click="showAppDetails(ot)">
                <div class="app-list-actions">
                    <i :class="`${ot.status == 1 ? 'text-success' : ot.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                </div>
                <a type="button" class="app-list-detail">
                    <div class="app-content">
                        <span class="from text-1000">{{ ot.status == 1 ? 'Approved' : ot.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                        <p class="msg">{{ ot.status == 2 ? 'Dissapproved By' : ot.status == 1 ? 'Approved By' : 'Approver' }}: {{ ot.approver }}</p>
                    </div>
                    <span class="date">{{ format(ot.date, "d MMM") }}</span>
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
        <div v-if="!isLoading && (!appView.data || appView.data.length === 0)" class="text-center py-6 border-bottom">
            <i class="fas fa-user-clock text-muted" style="font-size: 48px;"></i>
            <p class="mb-0 text-muted">No Overtime applications found.</p>
            <small class="text-muted">Click "Add Request" to create a new application.</small>
        </div>
    </div>
    <div v-else-if="appDetails">
        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
            <button class="btn btn-falcon-default btn-sm" type="button" @click="$emit('back-to-list', 'ot')">
                <span class="fas fa-arrow-left"></span>
            </button>
            <button class="btn btn-falcon-default btn-sm" type="button" @click="$emit('cancel-application', 'ot')">
                <span class="fas fa-trash" data-fa-transform="shrink-3"></span>
                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Cancel</span>
            </button>
        </div>
        <div class="p-3">
            <LoadingState :is-visible="isLoading" :message="`Loading ${tabTitle} applications...`" />
            <div v-if="!isLoading" class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">Docnumber</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.docnumber }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">Date</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.date }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">Start Time</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.stime }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">End Time</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.etime }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">Plan Hours</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.planhrs }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">Remarks</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.remarks }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">Status</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Dissapproved' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">{{ eventDetails.status == 2 ? 'Dissapproved By' : eventDetails.status == 1 ? 'Approved By' : 'Approver' }}</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.approver }}</p>
                    </div>
                </div>
                <div class="col-md-4" v-if="eventDetails.status != 0">
                    <div class="mb-3">
                        <h6 class="false false">Date {{ eventDetails.status == 1 ? 'Approved' : 'Dissapprove' }}</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.cancel_at }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div v-else>
        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
            <button class="btn btn-falcon-default btn-sm" type="button" @click="$emit('back-to-list', 'ot')">
                <span class="fas fa-arrow-left"></span>
            </button>
            <button :class="`btn ${ isSubmitDisabled ? 'btn-secondary' : 'btn-warning' } btn-sm`" type="button" :disabled="isSubmitDisabled" @click="submitApplication()">
                <span class="fas fa-external-link-alt"></span>
                <span class="ms-1">Submit</span>
            </button>
        </div>
        <div class="pt-3">
            <LoadingState :is-visible="isLoading" :message="`Loading ${tabTitle} applications...`" />
            <div v-if="!isLoading" class="row">
                <div class="col-6 mb-3">
                    <v-date-picker style="width: 100% !important;"
                        v-model:value="selectedDate.startDate"
                        format="YYYY-MM-DD"
                        valueType="format"
                        placeholder="Date From"
                        inputClass="form-control inline-bottom"
                        :disabled-date="disableDate"
                    />  
                </div>
                <div class="col-6 mb-3">
                    <v-date-picker style="width: 100% !important;"
                        v-model:value="selectedDate.endDate"
                        format="YYYY-MM-DD"
                        valueType="format"
                        placeholder="Date To"
                        inputClass="form-control inline-bottom"
                        :disabled-date="disableDate"
                    />  
                </div>
                <div class="col-12 mb-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-ot btn-sm">Reset</button>
                    <button type="button" class="btn btn-ot btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                </div>
                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
                    <ul class="responsive-table">
                        <li class="table-header table-header-ot">
                            <div class="col text-center">Shift</div>
                            <div class="col text-center">Start Time</div>
                            <div class="col text-center">End Time</div>
                            <div class="col text-center">Planhours</div>
                        </li>
                        <li class="table-row" v-if="isSmallSpinner">
                            <div class="loader-container">
                                <SmallSpinner :isVisible="isSmallSpinner" style="color: #8d6e63;" />
                            </div>
                        </li>
                        <li class="table-row" v-else>
                            <div class="col text-center" data-label="Shift:">{{ generated_events.title }}</div>
                            <div class="col text-center" data-label="Start Time:">
                                <input type="time" v-model="generated_events.stime" class="form-control font-size-aa" disabled/>
                            </div>
                            <div class="col text-center" data-label="End Time:">
                                <input type="time" v-model="generated_events.etime" class="form-control font-size-aa" disabled/>
                            </div>
                            <div class="col text-center" data-label="Planhours:"><span class="col-text">{{ planhrs }}</span></div>
                        </li>
                    </ul>
                </simplebar>
                <div class="col-12 mb-3">
                    <span>Remarks</span>
                    <textarea class="form-control" v-model="generated_events.remarks" rows="3"></textarea>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { format } from 'date-fns';
import simplebar from 'simplebar-vue';
import { useApiRequest } from '../../../script/useApiRequest';
import { useToast } from "vue-toastification";

const toast = useToast();
    
// Components
import SmallSpinner from "@/src/components/Preloader/SmallSpinner.vue";
import LoadingState from "@/src/components/LoadingState.vue";

const props = defineProps({
    isLoading: {
        type: Boolean,
        default: false
    },
    tabTitle: {
        type: String,
        default: 'Overtime'
    },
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
    eventDetails: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits([
    'application-selected', 
    'page-changed', 
    'app-submitted', 
    'reset-details', 
    'add-new-request', 
    'back-to-list', 
    'cancel-application'
]);

const apiRequest = useApiRequest();

const showGeneratedData = ref(false);
const isSmallSpinner = ref(false);
const generated_events = ref([]);

const disableDate = (date) => {
    
    if (!props.selectedDate.startDate) return true;

    const startDate = new Date(props.selectedDate.startDate);
    startDate.setHours(0, 0, 0, 0);

    const currentDate = new Date(date);
    currentDate.setHours(0, 0, 0, 0);
    
    const diffInTime = currentDate.getTime() - startDate.getTime();
    const diffInDays = diffInTime / (1000 * 3600 * 24);

    return diffInDays < 0 || diffInDays > 1;
};

// Method to handle page changes
const changePage = (page) => {
    if (page >= 1 && page <= (props.appView.last_page || 1)) {
        emit('page-changed', page);
    }
};

const isSubmitDisabled = computed(() => {
    return !generated_events.value || !generated_events.value.remarks; 
});

const addNewRequest = () => {
    emit('add-new-request', 'ot');
    showGeneratedData.value = false;
};

// Method to show application details
const showAppDetails = (application) => {
    emit('application-selected', application);
};

const generateSchedule = async (dateRange) => {
    // Validate that both dates are selected
    if (!dateRange.startDate || !dateRange.endDate) {
        toast.warning('Please select both start and end dates', { timeout: 3000 });
        return;
    }
    
    // Validate that end date is not less than start date
    const startDate = new Date(dateRange.startDate);
    const endDate = new Date(dateRange.endDate);
    
    if (endDate < startDate) {
        toast.warning('End date cannot be less than start date', { timeout: 3000 });
        return;
    }
    
    showGeneratedData.value = true;
    isSmallSpinner.value = true;

    const params = {
        'type' : 'ot',
        'date' : dateRange,
    }
    
    apiRequest.generateSchedule(params).then((res) => {
        generated_events.value = res.generated_events;
        isSmallSpinner.value = false;
    }).catch((error) => {
        emit('back-to-list', 'ot');
        toast.error(error.message || 'An error occurred while generating schedule', { timeout: 3000 });
    });
}
    
const planhrs = computed(() => {
    if (!generated_events.value.stime || !generated_events.value.etime) {
    return 0;
    }
    
    const [startHours, startMinutes] = generated_events.value.stime.split(":").map(Number);
    const [endHours, endMinutes] = generated_events.value.etime.split(":").map(Number);

    const startDate = new Date(0, 0, 0, startHours, startMinutes, 0);
    const endDate = new Date(0, 0, 0, endHours, endMinutes, 0);
    
    const diff = endDate - startDate;

    if (diff < 0) {
        return 0;
    }
    
    const diffHours = Math.floor(diff / (1000 * 60 * 60));
    const diffMinutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

    return `${diffHours}h ${diffMinutes ? diffMinutes + 'm' : ''}`;
});

const submitApplication = async () => {
    if (isSubmitDisabled.value) return;
    
    if (planhrs.value < 1) {
        toast.warning('Plan hours must be at least 1 hour', { timeout: 3000 });
        return;
    }
    
    generated_events.value.planhrs = planhrs.value;
    
    const params = {
        'additional' : {
            'type' : 'ot',
            'remarks' : generated_events.value.remarks,
        },
        'data' : generated_events.value,
    };
    
    emit('app-submitted', params);
}

</script>