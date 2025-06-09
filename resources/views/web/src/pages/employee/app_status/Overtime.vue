<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm ms-1" type="button" @click="goBack">
                            <span class="fa fa-arrow-left" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Back</span>
                        </button>
                    </div>
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/emp_ot-stat.webp" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Overtime <span class="text-info fw-medium">Status</span></h4>
                            <h6 class="mb-1 text-primary">Shows the progress of an employee's overtime request,
                                <br>including stages like "Pending," "Approved," or "Disapproved".</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card fs-10">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="me-2">Show</span>
                        <select v-model="entriesPerPage" @change="filterAppOvertime(entriesPerPage, 'entries')" class="form-select form-select-sm">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="500">500</option>
                        </select>
                        <span class="ms-2">Entries</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between justify-content-lg-end gap-2">
                        <TooltipBtn tooltip="Print" label="Print" iconClass="fas fa-print" :onClick="() => printContent('printTable')"/>
                        <TooltipBtn tooltip="Export" label="Export" iconClass="fas fa-file-excel" :onClick="exportAppOvertime" />
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Overtime Status'"
                    :type="'table-bordered'"
                    :header="{ column: ['Date Applied', 'Overtime Logs', 'Overtime Hours', 'Reason', 'Overtime Type', 'Status', 'Details'
                            ] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'date_formatted', 'ot_logs', 'hrs', 'remarks', 'ot_type',
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status == 0 ? 'badge-subtle-warning' : (row.status == 2 ? 'badge-subtle-danger' : 'badge-subtle-success');
                                    let text = row.status === 0 ? 'Pending' : (row.status == 2 ? 'Disapproved' : (row.status == 1 ? 'Approved' : 'Canceled'));
                                    return `<span class='badge fs-10 w-100 ${color}'>${text}</span>`;
                                }
                            },
                            {   
                                type: 'button', 
                                buttons: [
                                    { 
                                        label: 'View Details',
                                        icon: 'fas fa-eye',
                                        class: 'btn-primary', 
                                        action: (col) => showModal('detail', col)
                                    },
                                ]
                            }
                        ]
                    }"
                    :data="appot"
                    :highlight="filterOvertime.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterAppOvertime(filter, type)">
                </table-component>
            </div>
        </div>

        <div class="modal fade" id="modalDetails" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title">Overtime Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <h5>Document No.</h5>
                    <p class="fs-10">{{ view.docnumber }}</p>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Reason:</p>
                            <p class="m-0" v-html="view.remarks || 'N/A'"></p>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Created At:</p>
                            <ul class="list-unstyled m-0">
                                <li class="d-flex align-items-center">
                                    <span>{{ view.created_at ? format(new Date(view.created_at), 'MMMM d, yyyy h:mm a') : 'N/A' }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Date Applied:</p>
                            <p class="m-0">{{ view.date_formatted || 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Start:</p>
                            <p class="m-0">{{ view.otstart }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">End:</p>
                            <p class="m-0">{{ view.otend }}</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Plan Hours Applied:</p>
                            <p class="m-0">{{ view.planhrs }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Hours Rendered:</p>
                            <p class="m-0">{{ view.hrs }}</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Shift:</p>
                            <p class="m-0">{{ view.shiftname }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Overtime Type:</p>
                            <p class="m-0">{{ view.ot_type }}</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">File:</p>
                            <p class="m-0">{{ view.file || 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Status:</p>
                            <p class="m-0">
                                <span :class="{
                                    'badge-subtle-warning': view.status === 0,
                                    'badge-subtle-success': view.status === 1,
                                    'badge-subtle-danger': view.status === 2
                                }" class="badge fs-10">
                                    {{ view.status_name || 'N/A' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Approvers:</p>
                            <ul class="list-unstyled m-0">
                                <li v-for="(approver, index) in view.approvers" :key="index">
                                    <span class="fw-semibold">{{ approver.order }}.</span>
                                    {{ approver.approver_name }} - 
                                    <span :class="{
                                    'text-success': approver.status === 'Approved',
                                    'text-danger': approver.status === 'Disapproved',
                                    'text-secondary': approver.status === 'Canceled',
                                    'text-warning': approver.status === 'Pending'
                                    }">
                                    {{ approver.status }}
                                    </span>
                                    <span v-if="approver.date_approve" class="text-muted ms-2">
                                        (Date approve - {{ approver.date_approve ? format(new Date(approver.date_approve), 'MMMM d, yyyy') : 'N/A' }})
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="row mt-3" v-if="view.cancelby">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Cancel By:</p>
                            <p class="m-0">{{ view.canceledbyname}}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Date and Time Canceled:</p>
                            <p class="m-0">{{ view.canceled_date_formatted }}</p>
                        </div>
                    </div>
                    <div class="row mt-3" v-if="view.cancelby">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Cancel Reason:</p>
                            <p class="m-0">{{ view.cancel_reason || 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="printContent('printDetails')">
                        <span class="fa fa-print" data-fa-transform="shrink-3"></span>
                        <span class="ms-1">Print Details</span>
                    </button>
                    <button class="btn btn-danger me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fa fa-cancel" data-fa-transform="shrink-3"></span>
                        <span class="ms-1">Close</span>
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    {{ companyinfo.companyname }}
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    {{ companyinfo.address }}
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                   Overtime Application Status
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <td colspan="5" style="text-align: start; padding: 5px; font-size: 16px;">{{ accountname }}</td>
                    </tr>
                    <tr><td>&nbsp;</td></tr>
                    <tr>
                        <th style="text-align: center;border: 1px solid black; padding: 5px; width: 300px;">Date Applied</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px; width: 300px;">Overtime Logs</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px; width: 300px;">Overtime Hours</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px; width: 300px;">Reason</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px; width: 300px;">Overtime Type</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px; width: 300px;">Status</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px; width: 300px;">Date Approved</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="otstat in appot.data" :key="otstat.id">
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ otstat.date_formatted }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ otstat.ot_logs }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ otstat.hrs }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ otstat.remarks }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ otstat.ot_type }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ otstat.status_name }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ otstat.date_approve_formatted }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Print Details -->
        <div id="printDetails" class="print-only">
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 10px;">
                <thead>
                    <tr>
                        <th colspan="2" style="text-align: center; font-size: 16px;">OVERTIME APPLICATION DETAILS</th>
                    </tr>
                    <tr><td colspan="2" style="height: 30px;">&nbsp;</td></tr>
                    <tr>
                        <td colspan="2" style="text-align: start; padding: 5px; font-size: 16px; font-weight: bold;">{{ accountname }}</td>
                    </tr>
                    <tr><td colspan="2" style="height: 20px;"></td></tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2" style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Document Number :</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px; text-align: left;">{{ view.docnumber }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Reason :</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px; text-align: left;">{{ view.remarks }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Created At :</td>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Date Applied :</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; text-align: left;">{{ view.created_at ? format(new Date(view.created_at), 'MMMM d, yyyy h:mm a') : 'N/A' }}</td>
                        <td style="padding: 5px; text-align: left;">{{ view.date_formatted }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Start :</td>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">End :</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; text-align: left;">{{ view.otstart }}</td>
                        <td style="padding: 5px; text-align: left;">{{ view.otend }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Plan Hours Applied :</td>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Hours Rendered :</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; text-align: left;">{{ view.planhrs }}</td>
                        <td style="padding: 5px; text-align: left;">{{ view.hrs }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Shift :</td>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Overtime Type :</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; text-align: left;">{{ view.planhrs }}</td>
                        <td style="padding: 5px; text-align: left;">{{ view.hrs }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">&nbsp;</td>
                        <td style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Application Status :</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; text-align: left;">&nbsp;</td>
                        <td style="padding: 5px; text-align: left;">{{ view.status_name }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Approvers :</td>
                    </tr>
                    <tr v-for="(approver, index) in view.approvers" :key="index">
                        <td colspan="2" style="padding: 5px; text-align: left;">
                            {{ approver.order }}. {{ approver.approver_name }} - {{ approver.status }}
                                <span v-if="approver.date_approve" class="text-muted ms-2">
                                    (Date approve - {{ approver.date_approve ? format(new Date(approver.date_approve), 'MMMM d, yyyy') : 'N/A' }})
                                </span>
                        </td>
                    </tr>
                    <tr v-if="view.cancelby">
                        <td colspan="2" style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Cancel By :</td>
                    </tr>
                    <tr v-if="view.cancelby">
                        <td colspan="2" style="padding: 5px; text-align: left;">{{ view.canceledbyname }}</td>
                    </tr>
                    <tr v-if="view.cancelby">
                        <td colspan="2" style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Date and Time Canceled :</td>
                    </tr>
                    <tr v-if="view.cancelby">
                        <td colspan="2" style="padding: 5px; text-align: left;">{{ view.canceled_date_formatted }}</td>
                    </tr>
                    <tr v-if="view.cancelby">
                        <td colspan="2" style="text-align: start; font-size: 12px; padding: 5px; width: auto; font-weight: 900;">Cancel Reason :</td>
                    </tr>
                    <tr v-if="view.cancelby">
                        <td colspan="2" style="padding: 5px; text-align: left;">{{ view.cancel_reason }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import TooltipBtn from '@/src/components/custom/TooltipButtonComponent.vue';
import { format } from 'date-fns';

const router = useRouter();

const isLoading = ref(false);
const appot = ref({data:[]});
const companyinfo = ref({data:[]});
const accountname = ref({data:[]});

const goBack = () => {
    router.back();
};

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportAppOvertime = () => proxy.$exportTable("printTable", "Employee Overtime.xlsx", "ot");

async function getOTStatus(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/employee/overtime", { params }).then((res) => {
        appot.value = res.data.otstat;
        companyinfo.value = res.data.company;
        accountname.value = res.data.accountname;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterOvertime = ref({});

async function changePage(page) {
    let filterValue = filterOvertime.value;
    await getOTStatus({ page, ...filterValue });
}

const filterAppOvertime = async (filter, type) => {
    filterOvertime.value[type] = filter;
    let filterValue = filterOvertime.value;
    await getOTStatus({ ...filterValue });
}

const view = ref({});
const showModal = (type, data) => {
    if (type === 'detail') {
        $("#modalDetails").modal("show");
        view.value = data;
    }
};

onMounted(async () => {
    getOTStatus();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['modalDetails'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
});
</script>