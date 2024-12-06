<style>
    @import '/public/assets/css/employee/tkapp.css';
    .modal-dialog {
        max-width: 600px;
    }

    .modal-content {
        border: 3px solid #40e0d0;
        border-radius: 10px;
    }
    
    .modal-content .modal-header {
        background-color: #40e0d0;
        color: #fff;
        border: none;
    }
    
    .modal-content .modal-header h5 {
        font-size: 20px;
    }
    
    .modal-content .modal-body {
        background-color: #fff;
    }
    
    .modal-content .modal-footer {
        background-color: #40e0d0;
        border: none;
    }
    
    .modal-content .close {
        color: #40e0d0;
        background: #fff;
        font-size: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        width: 40px;
        height: 40px;
        border: 3px solid #40e0d0;
        box-shadow: -2px 2px 6px 0px rgba(0, 0, 0, 0.2);
        border-radius: 50%;
        position: absolute;
        top: -10px;
        right: -10px;
        z-index: 1;
        transition: all 0.3s;
        line-height: normal;
        padding: 0;
    }

    button.close {
        padding: 0;
        cursor: pointer;
        background: none;
        border: none;
    }
    
    .mx-icon-calendar, .mx-icon-clear {
        color: rgba(70, 70, 70, 70) !important;   
    }

    @keyframes clickEffect {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(0.9);
        }
        100% {
            transform: scale(1);
        }
    }

    .button-cs {
        display: inline-block;
        background: #66d1d1;
        color: #fff;
        text-transform: uppercase;
        padding: 5px 20px;
        border: none;
        border-bottom: 2px solid #00baba;
        border-radius: 5px;
        box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.4);
        -webkit-transition: all ease-in-out 300ms;
        transition: all ease-in-out 300ms;
    }
    .button-cs:active {
        background: #4ca6a6;
    }

    .button-aa {
        display: inline-block;
        background: #8a2be2;
        color: #fff;
        text-transform: uppercase;
        padding: 5px 20px;
        border: none;
        border-bottom: 2px solid #6e0cc8;
        border-radius: 5px;
        box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.4);
        -webkit-transition: all ease-in-out 300ms;
        transition: all ease-in-out 300ms;
    }
    .button-aa:active {
        background: #6e0cc8;
    }

    .button-submit {
        display: inline-block;
        background: #ff8000;
        color: #fff;
        text-transform: uppercase;
        padding: 5px 20px;
        border: none;
        border-bottom: 2px solid #c86500;
        border-radius: 5px;
        box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.4);
        -webkit-transition: all ease-in-out 300ms;
        transition: all ease-in-out 300ms;
    }
    .button-submit:active {
        background: #df7100;
    }
    
    .table {
        --bs-table-border-color: #e9ecef;
        width: 100%;
        border-collapse: collapse;
    }
    
    .table .head-cs th {
        background-color: #40e0d0;
        color: #fff;
    }
    
    .table .head-aa th {
        background-color: #8a2be2;
        color: #fff;
    }
    .table tbody td {
        background-color: #fff;
        color: rgba(0, 0, 0, .5);
        /* text-align: center; */
        vertical-align: middle;
        padding: 8px;
    }
    
    .select-inline {
        border: none;
        border-bottom: 1px solid #ccc;
        border-radius: 0;
        color: rgba(0, 0, 0, .5);
    }

    .loader-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 50px;
    }
    
    .inline-bottom {
        color: rgba(0, 0, 0, .5) !important;
    }
</style>

<template>
    <div class="page-content">
        <Toast />
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Timekeeping Application</li>
            </ol>
        </nav>
        <div class="row spacing">
            <div class="col-xl-3 mb-3 order-2 order-md-1">
                <div class="card mb-3 d-none d-md-block">
                    <div class="card-body">
                        <h6 class="card-title">Select Application</h6>
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <a v-for="(event, index) in externalEvents" :key="index" :class="[event.class,{ active: selectedApplication === event.params }]" data-bs-toggle="pill" role="tab" @click="selectApplication(event.params)">
                                <span :class="event.icon"></span>
                                {{ event.text }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <p class="fw-medium mb-2" style="font-size: 13px;">Cutoff Period 12-01-2024 - 12-31-2024</p>
                        </div>
                        <div class="calendar_plan">
                            <div class="cl_plan">
                                <div class="cl_title">Today</div>
                                <div class="cl_copy">{{ currentDate }}</div>
                                <p class="fw-medium mt-3">On duty</p>
                            </div>
                        </div>
                        <div class="calendar_events">
                            <p class="ce_title">Applications Status</p>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Change Shift <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Attendance Adjustment <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Overtime <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Official Business Trip <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-xl-9 mb-3 order-1 order-md-2">
                <div class="card">
                    <Loading :isVisible="isLoading" />
                    <div class="card-body d-flex flex-column">
                        <div class="d-md-none d-flex justify-content-end">
                            <div class="dropdown">
                                <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton2" style="min-width: 290px;z-index: 900;">
                                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                        <a v-for="(event, index) in externalEvents" 
                                        :key="index" 
                                        :class="[event.class, { active: selectedApplication === event.params }]" 
                                        data-bs-toggle="pill" 
                                        role="tab" 
                                        @click="selectApplication(event.params)">
                                            <span :class="event.icon"></span>
                                            {{ event.text }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Full Calendar -->
                        <FullCalendar :options="calendarOptions"  ref="calendarRef"/>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="changeShiftModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-header">
                        <h5 class="modal-title">Apply Change Shift</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date From"
                                    inputClass="form-control inline-bottom"
                                />  
                            </div>
                            <div class="col-6">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date To"
                                    inputClass="form-control inline-bottom"
                                />  
                            </div>
                            <div class="col-12 mt-3 d-flex justify-content-between">
                                <button type="button" class="button-cs" @click="resetGeneratedData">Reset</button>
                                <button type="button" class="button-cs" @click="generateSchedule(selectedDate)">Generate</button>
                            </div>
                            <div class="col-12" v-if="showGeneratedData">
                                <div class="table-responsive w-100 mt-3">
                                    <table class="table">
                                        <thead class="head-cs">
                                            <tr>
                                                <th>Date</th>
                                                <th>Shift</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider">
                                            <tr v-if="isSmallSpinner">
                                                <td colspan="3">
                                                    <div class="loader-container">
                                                        <SmallSpinner :isVisible="isSmallSpinner" />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-else v-for="(cs, index) in generated_events" :key="index">
                                                <td>{{ cs.start }}</td>
                                                <td>{{ cs.title }}</td>
                                                <td>
                                                    <select class="form-control select-inline" v-model="cs.newshift" style="background-color: #fff;">
                                                        <option value="" disabled>Select Shift</option>
                                                        <option v-for="(data, index) in option.shift" :key="index" :value="data.value">{{ data.label }}</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <span class="text-black-50">Remarks</span>
                                <textarea class="form-control" v-model="generated_events.remarks" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="button-submit" @click="submitApplication()">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="attendanceAdjustmentModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border: 3px solid #8a2be2;">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #8a2be2; border: 3px solid #8a2be2;">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-header" style="background-color: #8a2be2;">
                        <h5 class="modal-title">Apply Attendance Adjustment</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date From"
                                    inputClass="form-control inline-bottom"
                                />  
                            </div>
                            <div class="col-6">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date To"
                                    inputClass="form-control inline-bottom"
                                />  
                            </div>
                            <div class="col-12 mt-3 d-flex justify-content-between">
                                <button type="button" class="button-aa" @click="resetGeneratedData">Reset</button>
                                <button type="button" class="button-aa" @click="generateSchedule(selectedDate)">Generate</button>
                            </div>
                            <div class="col-12" v-if="showGeneratedData">
                                <div class="table-responsive mt-3"> 
                                    <table class="table">
                                        <thead class="head-aa">
                                            <tr>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Shift</th>
                                                <th class="text-center">In</th>
                                                <th class="text-center">Out</th>
                                                <th class="text-center">Hours</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider">
                                            <tr v-if="isSmallSpinner">
                                                <td colspan="5">
                                                    <div class="loader-container">
                                                        <SmallSpinner :isVisible="isSmallSpinner" />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-else v-for="(aa, index) in generated_events" :key="index">
                                                <td>{{ aa.start }}</td>
                                                <td>{{ aa.title }}</td>
                                                <td>
                                                    <v-date-picker style="width: 100% !important;"
                                                        v-model:value="aa.timein"
                                                        format="hh:mm a"
                                                        value-type="format"
                                                        type="time"
                                                        placeholder="time in"
                                                        inputClass="form-control inline-bottom"
                                                    />
                                                </td>
                                                <td>
                                                    <v-date-picker style="width: 100% !important;"
                                                    v-model:value="aa.timeout"
                                                        format="hh:mm a"
                                                        value-type="format"
                                                        type="time"
                                                        placeholder="time out"
                                                        inputClass="form-control inline-bottom"
                                                    />
                                                </td>
                                                <td class="text-center">{{ calculateHours(aa.break, aa.timein, aa.timeout) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <span class="text-black-50">Remarks</span>
                                <textarea class="form-control" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-group">
                                    <span class="text-black-50">File</span>
                                    <input class="form-control" type="file" id="formFile" style="background-color: #fff;border: 1px solid #e9ecef; color: #000;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: #8a2be2;">
                        <button type="button" class="button-submit">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import listPlugin from "@fullcalendar/list";
import interactionPlugin, { Draggable } from "@fullcalendar/interaction";
import { useRouter, useRoute } from 'vue-router'
import SmallSpinner from "@/src/components/Preloader/SmallSpinner.vue";
import { useToast } from "primevue/usetoast";

const toast = useToast();

const router = useRouter()
const route = useRoute()

const isLoading = ref(false);

const externalEvents = ref([
    { id:'1', text: "Show All Application", class: 'app_event cursor-pointer nav-link all-tab', icon: 'icon-sm mdi mdi-application-cog'},
    { id:'2', text: "Change Shift (CS)", class: 'app_event cursor-pointer nav-link cs-tab', params: 'cs', icon: 'icon-lg mdi mdi-account-sync'},
    { id:'3', text: "Attendance Adjustment (AA)", class: 'app_event cursor-pointer nav-link aa-tab', params: 'aa', icon: 'icon-lg mdi mdi-account-check'},
    { id:'4', text: "Overtime (OT)", class: 'app_event cursor-pointer nav-link ot-tab', params: 'ot', icon: 'icon-sm mdi mdi-clock-plus'},
    { id:'5', text: "Office Business Trip (OBT)", class: 'app_event cursor-pointer nav-link obt-tab', params: 'obt', icon: 'icon-sm mdi mdi-airplane-clock'},
]);

const currentDate = ref(formatCurrentDate());

function formatCurrentDate() {
    const date = new Date();

    const day = date.getDate();
    const month = date.toLocaleString('default', { month: 'long' });
    const year = date.getFullYear();

    const ordinalSuffix = (day) => {
        if (day > 3 && day < 21) return 'th';
        switch (day % 10) {
            case 1: return 'st';
            case 2: return 'nd';
            case 3: return 'rd';
            default: return 'th';
        }
    };

    return `${day}${ordinalSuffix(day)} ${month} ${year}`;
}

const selectedApplication = computed(() => route.query.application)
const calendarEvents = ref([]);
const applicationEvents = ref([]);
const option = ref([]);
const getShiftSchedule = async () => {
    isLoading.value = true;
    const params = {
        application: selectedApplication.value,
    }; 
    await axios.get("api/employee/shift_schedule", { params }).then((res) => {
        calendarEvents.value = res.data.schedule;
        applicationEvents.value = res.data.application;
        option.value = res.data.options;
        
        calendarOptions.value.eventSources = [
            { events: calendarEvents.value },
            { events: applicationEvents.value }
        ];
        isLoading.value = false;
    });
}

const selectedDate = ref({
    startDate: null,
    endDate: null
});
const calendarRef = ref(null);
const calendarOptions = ref({
    plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
    initialView: "dayGridMonth",
    editable: true,
    droppable: true,
    selectable: true,
    headerToolbar: {
        left: "title",
        right: "prev,today,next",
    },
    dayMaxEvents: 2,
    events: [],
    eventSources: [],
    eventOrder: (a, b) => {
        const isCalendarEventA = a.extendedProps && a.extendedProps.isApplication !== true;
        const isCalendarEventB = b.extendedProps && b.extendedProps.isApplication !== true;

        if (isCalendarEventA && !isCalendarEventB) {
            return -1;
        }

        if (!isCalendarEventA && isCalendarEventB) {
            return 1;
        }
        
        return a.start - b.start;
    },
    eventResize(info) {
        const startDate = info.event.start;
        const endDate = info.event.end;
        
        if (endDate && startDate.toDateString() !== endDate.toDateString()) {
            info.revert();
        }
    },
    eventContent(arg) {
        if (arg.event.extendedProps && arg.event.extendedProps.icon) {
            const icon = arg.event.extendedProps.icon;
            return { html: `<div class="fc-event-title fc-sticky">${icon} ${arg.event.title}</div>`};
        }
        return { html: `<div class="fc-event-title fc-sticky">${arg.event.title}</div>` };
    },
    dateClick(info) {
        showGeneratedData.value = false;
        generated_events.value = [];
        selectedDate.value = { startDate: info.dateStr, endDate: info.dateStr };
        
        if(selectedApplication.value == 'cs') $('#changeShiftModal').modal('show');
        if(selectedApplication.value == 'aa') $('#attendanceAdjustmentModal').modal('show');
    },
    select(info){
        // if(selectedApplication.value == 'aa'){
        //     const startDate = info.startStr;
        //     const endDate = new Date(info.end);

        //     selectedDate.value = { 
        //         startDate: startDate, 
        //         endDate: endDate.toISOString().split("T")[0]
        //     };

        //     $('#attendanceAdjustmentModal').modal('show');
        // }
    },
    eventMouseEnter(info) {
        const tooltip = document.createElement("div");
        tooltip.id = "event-tooltip";
        tooltip.style.position = "absolute";
        tooltip.style.background = "rgba(0, 0, 0, 0.8)";
        tooltip.style.color = "#fff";
        tooltip.style.padding = "10px";
        tooltip.style.borderRadius = "8px";
        tooltip.style.fontSize = "14px";
        tooltip.style.boxShadow = "0 4px 8px rgba(0, 0, 0, 0.2)";
        tooltip.style.pointerEvents = "none";
        tooltip.style.zIndex = 1000;
        tooltip.innerHTML = `
            <div style="text-align: left;">
                <strong>${info.event.title}</strong>
                <div style="margin-top: 5px;">
                    ${info.event.extendedProps.h_flag == 1 ? `<span style="opacity: 0.8;"></span> ${info.event.extendedProps.description}<br>` : ''}
                </div>
            </div>
        `;
        document.body.appendChild(tooltip);

        const eventEl = info.el.getBoundingClientRect();
        tooltip.style.top = `${eventEl.top + window.scrollY + 20}px`;
        tooltip.style.left = `${eventEl.left + window.scrollX + 10}px`;

        info.el.addEventListener("mouseleave", () => {
            const tooltip = document.getElementById("event-tooltip");
            if (tooltip) tooltip.remove();
        });
    },
    eventReceive(eventInfo) {
        calendarEvents.value.push({
            title: eventInfo.event.title,
            start: eventInfo.event.start,
        });
    },
    eventDrop(info) {
        info.revert();
    },
});

const selectApplication = async (type) => {
    await router.push({
        path: '/employee/pages/tk-record/tk-applications',
        query: { application: type }
    });
    getShiftSchedule();
}

const showGeneratedData = ref(false);
const generated_events = ref([]);
const isSmallSpinner = ref(false);
const generateSchedule = (date) => {
    showGeneratedData.value = true;
    isSmallSpinner.value = true;

    const params = {
        'type' : selectedApplication.value,
        'date' : date,
    }

    axios.post("api/employee/generate_schedule", params).then((res) => {
        generated_events.value = res.data.generated_events;
        isSmallSpinner.value = false;
    });
}

const resetGeneratedData = () => {
    showGeneratedData.value = false;
}

const submitApplication = async () => {
    $('#changeShiftModal').modal('hide');
    isLoading.value = true;

    const params = {
        'type' : selectedApplication.value,
        'data' : generated_events.value,
        'remarks' : generated_events.value.remarks,
    }
    axios.post("api/employee/submit_application", params).then((res) => {
        getShiftSchedule().then(() => {
            isLoading.value = false;
            toast.add({ 
                severity: 'success', 
                summary: 'Success Message', 
                detail: res.data.message, 
                life: 3000 
            });
        })
    });
}

const calculateHours = (breakDuration, timein, timeout) => {
    if (!timein || !timeout) return "0.00";

    const parseTime = (time) => {
        const [hour, minute, period] = time.match(/(\d+):(\d+)\s*(AM|PM)/i).slice(1);
        let hours = parseInt(hour, 10);
        if (period.toUpperCase() === "PM" && hours !== 12) hours += 12;
        if (period.toUpperCase() === "AM" && hours === 12) hours = 0;
        return { hours, minutes: parseInt(minute, 10) };
    };

    const timeIn = parseTime(timein);
    const timeOut = parseTime(timeout);

    // Convert to minutes
    const timeInMinutes = timeIn.hours * 60 + timeIn.minutes;
    const timeOutMinutes = timeOut.hours * 60 + timeOut.minutes;

    // Calculate duration in minutes
    let totalMinutes = timeOutMinutes - timeInMinutes;
    if (totalMinutes < 0) totalMinutes += 24 * 60;

    // Convert back to hours and subtract break duration
    const totalHours = totalMinutes / 60 - breakDuration;

    return totalHours > 0 ? totalHours.toFixed(2) : "0.00";
}

onMounted(() => {
    getShiftSchedule();
});
</script>