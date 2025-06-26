<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <div class="icon-item icon-item-xl shadow-none bg-primary-subtle">
                            <img class="img-fluid" src="/public/assets/images/illustrations/hr_change_req_apprv.webp" width="45" alt="" />
                        </div>
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Change <span class="text-info fw-medium">Request for Approval</span></h4>
                            <h6 class="mb-1 text-primary">A vital system for documenting change requests made by employees,
                                <br>ensuring that all information modifications are tracked, maintaining data 
                                <br>integrity, and enabling efficient recovery and auditing processes.</h6>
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
                        <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" class="form-select form-select-sm">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="500">500</option>
                        </select>
                        <span class="ms-2">Entries</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end gap-2">
                        <TooltipBtn tooltip="Print" label="Print" iconClass="fas fa-print" :onClick="() => printContent('printTable')"/>
                        <TooltipBtn tooltip="Export" label="Export" iconClass="fas fa-file-excel" :onClick="exportChangeRequest" />
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Change Request'"
                    :type="'table-bordered'"
                    :header="{ column: ['Position', 'Unit', 'Status', 'Actions'] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'position', 
                            'unitname', 
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status === 1 ? 'badge-subtle-success' : 'badge-subtle-danger';
                                    let text = row.status === 1 ? 'Active' : 'Inactive';
                                    return `<span class='badge fs-10 w-100 ${color}'>${text}</span>`;
                                }
                            },
                            {   
                                type: 'button', 
                                // buttons: [
                                //     { 
                                //         label: 'Edit', 
                                //         icon: 'far fa-edit', 
                                //         class: 'btn-primary', 
                                //         action: (col) => showModal('updateUnits', col)
                                //     },
                                //     { 
                                //         label: 'Delete', 
                                //         icon: 'fas fa-trash-alt', 
                                //         class: 'btn-danger', 
                                //         action: (row) => deleteRowType(row.posid)
                                //     }
                                // ]
                            }
                        ]
                    }"
                    :data="positions"
                    :highlight="filterPos.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterPosition(filter, type)">
                </table-component>
            </div>
        </div>
        
         <!-- Update Modal -->
        <div class="modal fade" id="editPosition" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title" id="editPositionLabel">Update Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mb-2">
                                <label for="position">Position Name</label>
                                <input id="position" type="text" class="form-control fs-10" v-model="edit.position" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="bunit">Business Unit</label>
                                <c-select
                                    v-model="edit.units"
                                    :options="options.units" 
                                    :placeholder="'Select Business Unit'" 
                                    searchable
                                />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="status">Status</label>
                                <c-select 
                                    v-model="edit.status"
                                    :options="[
                                        {id: 1, text: 'Active'}, 
                                        {id: 2, text: 'Inactive'}]" 
                                    :placeholder="'Select Status'" 
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="updateUnit">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Update
                    </button>
                </div>
                </div>
            </div>
        </div>
        
        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Positions
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">Position</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in positions.data" :key="p.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.position }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.unitname }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, inject, getCurrentInstance } from "vue";
import { useToast } from "primevue/usetoast";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import TooltipBtn from '@/src/components/custom/TooltipButtonComponent.vue';
const toast = useToast();

const isLoading = ref(false);
const positions = ref({data:[]});
const options = ref({
    units : []
});

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportChangeRequest = () => proxy.$exportTable("printTable", "Change Request.xlsx", "change_request");

async function getChangeReqforApproval(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/changeReqApproval", { params }).then((res) => {
        positions.value = res.data.positions;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterPos = ref({});

async function updateEntries(entries) {
    let filterValue = filterPos.value;
    const urlData = { entries , ...filterValue };
    await getChangeReqforApproval(urlData);
}

async function changePage(page) {
    let filterValue = filterPos.value;
    await getChangeReqforApproval({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterPosition = async (filter, type) => {
    
    filterPos.value[type] = filter;
    const params = {};
    params[type] = filterPos.value[type];
    
    await getChangeReqforApproval(params);
}

const edit = ref({});
const add = ref({});
const showModal = (type, col) => {
    if(type === 'updateUnits'){
        edit.value = {
            position: col.position,
            units: col.unitid,
            status: col.status,
            posid: col.posid
        }
        $("#editPosition").modal("show");
    }
}

const handleReset = () => {
    add.value = {
        position: '',
        units: null
    };
};

const updateUnit = async () => {
    axios.put(`api/hr/position/${edit.value.posid}`, edit.value)
        .then(() => {
            let filterValue = filterPos.value;
            return getChangeReqforApproval({ ...filterValue });
        })
        .then(() => {
            $("#editPosition").modal("hide");
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Position Updated Successfully', 
                life: 3000 
            });
        })
        .catch((error) => {
            const errorMsg = error.original.response.data.message;
            showAlert('warning', 'Warning!', errorMsg);
        });
};

onMounted(async () => {
    getChangeReqforApproval();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = [];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
});

// Alert for add and update
const showAlert = (icon, title, text) => {
    Swal.fire({
        icon,
        title,
        text,
        width: '250px',
        timer: 3000,
        didOpen: () => Object.assign(Swal.getPopup().style, {
            position: 'fixed',
            top: '175px',
            borderRadius: '8px',
            fontSize: '12px',
            zIndex: '9999'
        })
    });
};

</script>