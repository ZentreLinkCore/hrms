<template>
    <div v-if="!isNewRequest">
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
                <button class="btn btn-falcon-primary btn-sm" type="button" @click.prevent="timekeepingApplicationStore.addNewRequest('leave')">
                    <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Add Request
                </button>
            </div>
        </div>
        <!-- <div class="app-list">
            <div class="app-list-item border-bottom" v-for="(cs, index) in appview.data" :key="index" @click="showAppDetails(cs, 'cs')">
                <div class="app-list-actions">
                    <i :class="`${cs.status == 1 ? 'text-success' : cs.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                </div>
                <a type="button" class="app-list-detail">
                    <div class="app-content">
                        <span class="from text-1000">{{ cs.status == 1 ? 'Approved' : cs.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                        <p class="msg">{{ cs.status == 2 ? 'Dissapproved By' : cs.status == 1 ? 'Approved By' : 'Approver' }}: {{ cs.approver }}</p>
                    </div>
                    <span class="date">{{ format(cs.date, "d MMM") }}</span>
                </a>
            </div>
        </div>
        <div v-if="appview.data?.length === 0" class="text-center py-7 border-bottom">
            <p class="mb-0">No application found.</p>
        </div>
        <div class="text-center app-list-footer">
            <small>{{ appview.from+'-'+appview.to+' of '+appview.total }}</small>
            <div class="d-flex justify-content-center mt-1">
                <button class="btn btn-sm btn-falcon-default me-1" type="button" title="Previous" @click.prevent="changePage(appview.current_page - 1)" :disabled="appview.current_page === 1">
                    <span class="fas fa-chevron-left"></span>
                </button>
                <button class="btn btn-sm btn-falcon-default ms-1" type="button" title="Next" @click.prevent="changePage(appview.current_page + 1)" :disabled="appview.last_page === appview.current_page">
                    <span class="fas fa-chevron-right"></span>
                </button>
            </div>
        </div> -->
    </div>
    <!-- <div v-else-if="appDetails.cs">
        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
            <button class="btn btn-falcon-default btn-sm" type="button" @click="isNewRequest.cs = false">
                <span class="fas fa-arrow-left"></span>
            </button>
            <button class="btn btn-falcon-default btn-sm" type="button" @click="cancelApplication('cs')">
                <span class="fas fa-trash" data-fa-transform="shrink-3"></span>
                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Cancel</span>
            </button>
        </div>
        <div class="p-3">
            <div class="row">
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
                        <h6 class="false false">Old Shift</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.old_shift }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <h6 class="false false">New Shift</h6>
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.new_shift }}</p>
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
                        <p class="mb-0 text-700 fs-10">{{ eventDetails.status == 1 ? eventDetails.date_approve : eventDetails.cancel_at }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div v-else>
        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
            <button class="btn btn-falcon-default btn-sm" type="button" @click="isNewRequest.cs = false">
                <span class="fas fa-arrow-left"></span>
            </button>
            <button :class="`btn ${ isSubmitDisabled ? 'btn-secondary' : 'btn-warning' } btn-sm`" type="button" :disabled="isSubmitDisabled" @click="submitApplication()">
                <span class="fas fa-external-link-alt"></span>
                <span class="ms-1">Submit</span>
            </button>
        </div>
        <div class="pt-3">
            <div class="row">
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
                    <button type="button" class="btn btn-cs btn-sm">Reset</button>
                    <button type="button" class="btn btn-cs btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                </div>
                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
                    <ul class="responsive-table">
                        <li class="table-header table-header-cs">
                            <div class="col col-date-cs text-center">Date</div>
                            <div class="col col-shift-cs text-center">Shift</div>
                            <div class="col col-action-cs text-center">Action</div>
                        </li>
                        <li class="table-row" v-if="isSmallSpinner">
                            <div class="loader-container">
                                <SmallSpinner :isVisible="isSmallSpinner" style="color: #40e0d0;" />
                            </div>
                        </li>
                        <li class="table-row" v-else v-for="(cs, index) in generated_events" :key="index">
                            <div class="col col-date-cs text-center" data-label="Date:"><span class="col-text">{{ cs.start }}</span></div>
                            <div class="col col-shift-cs text-center" data-label="Shift:"><span class="col-text">{{ cs.title }}</span></div>
                            <div class="col col-action-cs text-center" data-label="Action:">
                                <c-select class="w-100"
                                    v-model="cs.newshift"
                                    :options="option.shift"
                                    :placeholder="'Select Shift'"
                                    searchable
                                ></c-select>
                            </div>
                        </li>
                    </ul>
                </simplebar>
                <div class="col-12">
                    <span>Remarks</span>
                    <textarea class="form-control" v-model="generated_events.remarks" rows="3"></textarea>
                </div>
            </div>
        </div>
    </div> -->
</template>

<script setup>
import { ref } from 'vue';
import { useTimekeepingApplication } from '../../script/useTimekeepingApplication';

const timekeepingApplicationStore = useTimekeepingApplication();

const props = defineProps({
    isNewRequest: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['addNewRequest']);

</script>