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
            <div class="app-list-item border-bottom" v-for="(obt, index) in appView.data" :key="index" @click="showAppDetails(obt)">
                <div class="app-list-actions">
                    <i :class="`${obt.status == 1 ? 'text-success' : obt.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                </div>
                <a type="button" class="app-list-detail">
                    <div class="app-content">
                        <span class="from text-1000">{{ obt.status == 1 ? 'Approved' : obt.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                        <p class="msg">{{ obt.status == 2 ? 'Dissapproved By' : obt.status == 1 ? 'Approved By' : 'Approver' }}: {{ obt.approver }}</p>
                    </div>
                    <span class="date">{{ format(obt.date, "d MMM") }}</span>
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
            <i class="fas fa-briefcase text-muted" style="font-size: 48px;"></i>
            <p class="mb-0 text-muted">No Official Business Trip applications found.</p>
            <small class="text-muted">Click "Add Request" to create a new application.</small>
        </div>
    </div>
    <div v-else-if="appDetails">
        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
            <button class="btn btn-falcon-default btn-sm" type="button" @click="$emit('back-to-list', 'obt')">
                <span class="fas fa-arrow-left"></span>
            </button>
            <button class="btn btn-falcon-default btn-sm" type="button" @click="$emit('cancel-application', 'obt')">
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
                        <h6 class="false false">Type</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.obt_type }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">Hours</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.hrs }}</p>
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
            <button class="btn btn-falcon-default btn-sm" type="button" @click="$emit('back-to-list', 'obt')">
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
                    />  
                </div>
                <div class="col-6 mb-3">
                    <v-date-picker style="width: 100% !important;"
                        v-model:value="selectedDate.endDate"
                        format="YYYY-MM-DD"
                        valueType="format"
                        placeholder="Date To"
                        inputClass="form-control inline-bottom"
                    />  
                </div>
                <div class="col-12 mb-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-obt btn-sm">Reset</button>
                    <button type="button" class="btn btn-obt btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                </div>
                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
                    <ul class="responsive-table">
                        <li class="table-header table-header-obt">
                            <div class="col col-date-aa text-center">Date</div>
                            <div class="col col-shift-aa text-center">Shift</div>
                            <div class="col col-hrs-obt text-center">Hours</div>
                            <div class="col col-action-obt text-center">Action</div>
                            <div class="col text-center">Start Time</div>
                            <div class="col text-center">End Time</div>
                        </li>
                        <li class="table-row" v-if="isSmallSpinner">
                            <div class="loader-container">
                                <SmallSpinner :isVisible="isSmallSpinner" style="color: #00bbf0;" />
                            </div>
                        </li>
                        <li class="table-row" v-else v-for="(obt, index) in generated_events" :key="index">
                            <div class="col col-date-aa text-center" data-label="Date:"><span class="col-text">{{ obt.start }}</span></div>
                            <div class="col col-shift-aa text-center" data-label="Shift:"><span class="col-text">{{ obt.title }}</span></div>
                            <div class="col col-hrs-obt text-center" data-label="Hours:"><span class="col-text">{{ obt.reghrs }}</span></div>
                            <div class="col col-action-obt text-center" data-label="Action:">
                                <c-select class="w-100"
                                    v-model="obt.period"
                                    :options="[
                                        {id:1, text:'Whole'},
                                        {id:2, text:'1st Half'},
                                        {id:3, text:'2nd Half'}
                                    ]"
                                    :placeholder="'Select Period'"
                                    @change="changePeriod(obt)"
                                />
                            </div>
                            <div class="col text-center" data-label="Start Time:"><span class="col-text">{{ obt.stime }}</span></div>
                            <div class="col text-center" data-label="End Time:"><span class="col-text">{{ obt.ftime }}</span></div>
                        </li>
                    </ul>
                </simplebar>
                <div class="col-12 mb-3">
                    <span>OBT Type</span>
                    <c-select class="w-100"
                        v-model="generated_events.type"
                        :options="['Convension','Exhibitions','Meeting','Out of Town','Out of Country','Product Expo','Seminar','Training','Others']"
                        :placeholder="'Select Type'"
                        searchable
                    ></c-select>
                </div>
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
        default: 'Official Business Trip'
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

// Method to handle page changes
const changePage = (page) => {
    if (page >= 1 && page <= (props.appView.last_page || 1)) {
        emit('page-changed', page);
    }
};

const isSubmitDisabled = computed(() => {
    return !generated_events.value.length || !generated_events.value.remarks || 
        !generated_events.value.type || generated_events.value.some(obt => !obt.period);
});

const addNewRequest = () => {
    emit('add-new-request', 'obt');
    generated_events.value = [];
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
        'type' : 'obt',
        'date' : dateRange,
    }
    
    apiRequest.generateSchedule(params).then((res) => {
        generated_events.value = res.generated_events;
        generated_events.value.forEach((obt) => {
            obt.period = 1;
            obt.origstime = obt.stime;
            obt.origftime = obt.ftime;
            obt.origreghrs = obt.reghrs;
        });
        isSmallSpinner.value = false;
    });
}

const changePeriod = (data) => {
    if(data.period == 2){
        data.reghrs = data.origreghrs / 2;
        data.ftime = data.breakin;
        data.stime = data.origstime;
    }else if(data.period == 3){
        data.reghrs = data.origreghrs / 2;
        data.stime = data.breakout;
        data.ftime = data.origftime;
    }else{
        data.reghrs = data.origreghrs;
        data.stime = data.origstime;
        data.ftime = data.origftime;
    }
}

const submitApplication = async () => {
    if (isSubmitDisabled.value) return;
    
    const params = {
        'additional' : {
            'type' : 'obt',
            'remarks' : generated_events.value.remarks,
            'obt_type' : generated_events.value.type,
        },
        'data' : generated_events.value,
    };
    
    emit('app-submitted', params);
}

</script>