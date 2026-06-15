<style>
.approver-list {
    padding-bottom: 0.25rem;
    white-space: nowrap;
}

.approver-column {
    display: inline-block !important;
    width: 15rem;
    white-space: normal;
    vertical-align: top;
    margin-right: 1rem;
}

.position-under > .select-input {
    height: 15vh;
    border-top: none !important;
    border-right: none !important;
    border-left: none !important;
    border-bottom: 1px solid var(--falcon-gray-300) !important;
    background-color: transparent !important;
    border-radius: 0 !important;
}
</style>

<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <div class="icon-item icon-item-xl shadow-none bg-primary-subtle">
                            <img class="img-fluid" src="/public/assets/images/illustrations/approval.png" width="35" alt="" />
                        </div>
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Approver <span class="text-info fw-medium">Matrix</span></h4>
                            <h6 class="mb-1 text-primary">Approver matrix is a list of approvers, roles, and limits for decision approvals.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <router-link class="btn btn-falcon-default btn-sm" to="/hr/business-units" role="button">
                        <span class="fas fa-arrow-left" data-fa-transform="shrink-3"></span>
                    </router-link>
                    <button class="btn btn-falcon-default btn-sm" type="button" @click="showModal('add_approver')">
                        <span class="fas fa-plus" data-fa-transform="shrink-3"></span>
                        <span class="ms-1">Add Approver</span>
                    </button>
                </div>
            </div>
            <div class="card-body fs-10">
                <table-component
                    :title="'Approver Matrix'"
                    :type="'table-hover table-striped overflow-hidden'"
                    :header="{
                        addClass: { th: { 2:'w-25', 5:'px-5' } },
                        column: ['Job Level', 'Approvers', 'Positions Under Approval', 'Status', 'Action']
                    }"
                    :body="{ 
                        addClass: { lvlname:'text-center', custom: 'text-center', button: 'text-center' },
                        column: [
                            'lvlname',
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    if(row.approver_list && Array.isArray(row.approver_list) && row.approver_list.length > 0){
                                            return row.approver_list.map(approver => {                                                
                                                return `
                                                    <div class='d-flex text-start'>
                                                        <div class='avatar avatar-xl status-online me-2'>
                                                            <img class='rounded-circle' src='${approver.account.pic ? (approver.account.pic.startsWith('http') || approver.account.pic.startsWith('/') ? approver.account.pic : '/assets/images/profile/' + approver.account.pic) : '/assets/images/profile/default.webp'}' alt='' />
                                                        </div>
                                                        <div class='ms-1'>
                                                            <h6 class='mb-0 text-nowrap'>Approver ${approver.sort}</h6>
                                                            <p class='text-secondary mb-2'>${approver.account.approver_name}</p>
                                                        </div>
                                                    </div>
                                                `;
                                            }).join('');
                                    } else {
                                            return `<p class='mb-0'>No Approver Found</p>`;
                                    }
                                }
                            },
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    if(row.approver_list && Array.isArray(row.approver_list) && row.approver_list.length > 0){
                                            return row.positions.map(pos => {                                                
                                                return `<span class='badge py-1 me-1 mb-1 badge-subtle-info'>${pos.text}</span>`;
                                            }).join('');
                                    } else {
                                            return `<p class='mb-0'>No Approver Found</p>`;
                                    }
                                }
                            },
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status == 1 ? 'badge-subtle-success' : 'badge-subtle-danger';
                                    let text = row.status == 1 ? 'Active' : 'Inactive';
                                    return `<span class='badge fs-10 ${color}'>${text}</span>`;
                                }
                            },
                            {   
                                type: 'button', 
                                buttons: [
                                    { 
                                        label: 'Sequence', 
                                        icon: 'far fa-edit', 
                                        class: 'btn-primary', 
                                        action: (col) => showModal('update_approver',col)
                                    },
                                    { 
                                        label: 'Delete', 
                                        icon: 'fas fa-trash-alt', 
                                        class: 'btn-danger', 
                                        action: (row) => deleteRowType(row.id)
                                    },
                                ]
                            }
                        ] 
                    }"
                    :addClass="{ 
                        header : {thead: 'bg-body-tertiary'}
                    }"
                    :data="appmatrix"
                    :forms="{'search': true, 'entries': true}"
                    @search="(filter, type) => filterDataTable(filter, type, 'allowances')">
                </table-component>
            </div>
        </div>
        
        <Modal v-model:show="showModalDialog" dialogClass="modal-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Approver Setup</h5>
                <button type="button" class="btn-close btn-close-white" @click="showModalDialog = false" aria-label="Close"></button>
            </div>
                    <div class="modal-body fs-9">
                        <form>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <h5 class="fs-9 text-primary">Job Level</h5>
                                            <c-select class="w-100"
                                                v-model="approvalSetup.lvlid"
                                                :options="filter.joblvl"
                                                :placeholder="'Select Positions Under Approval'"
                                                searchable
                                            />
                                        </div>
                                        <div class="col-md-12">
                                            <h5 class="fs-9 text-primary">Status</h5>
                                            <c-select class="w-100"
                                                v-model="approvalSetup.stat"
                                                :options="[
                                                    { id: 1, text: 'Active' },
                                                    { id: 0, text: 'Inactive' }
                                                ]"
                                                :placeholder="'Select Positions Under Approval'"
                                                searchable
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8 mb-2">
                                    <h5 class="fs-9 text-primary">Positions Under Approval</h5>
                                    <c-select class="w-100 position-under"
                                        v-model="approvalSetup.position_ids"
                                        :options="filter.positions"
                                        :placeholder="'Select Positions Under Approval'"
                                        searchable
                                        multiple
                                    />
                                </div>
                                <div class="col-md-12">
                                    <div class="approver-list scrollbar">
                                        <div class="approver-column approver-item btn-reveal-trigger gap-2 py-2" v-for="(app, index) in approverList.slice().sort((a, b) => a.sort - b.sort)" :key="index">
                                            <div class="d-flex flex-column">
                                                <div class="d-flex">
                                                    <div>
                                                        <h5 class="fs-9 text-primary">Approver {{ app.sort }}</h5>
                                                        
                                                        <div class='d-flex align-items-center'>
                                                            <div class='avatar avatar-xl status-online me-2'>
                                                                <img class='rounded-circle' :src="app.account.pic ? (app.account.pic.startsWith('http') || app.account.pic.startsWith('/') ? app.account.pic : '/assets/images/profile/' + app.account.pic) : '/assets/images/profile/default.webp'" alt='' />
                                                            </div>
                                                            <div class='ms-1'>
                                                                <p class="fs-10 text-900 mb-0">{{ app.account.approver_name }}</p>
                                                                <p class="fs-10 text-700 mb-0">{{ app.account.position_name }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="dropdown font-sans-serif position-static d-inline-block btn-reveal-trigger">
                                                            <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal dropdown-caret-none" type="button" id="dropdown-approver-1" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                                                <span class="fas fa-ellipsis-h fs-10"></span>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-approver-1">
                                                                <a class="dropdown-item" type="button" v-if="app.approver_sub.length < 1" @click="showForm('add_sub_app', index)">Add Sub Approver</a>
                                                                <a class="dropdown-item" type="button" @click="showForm('edit_app', index)">Edit Approver</a>
                                                                <div class="dropdown-divider"></div>
                                                                <a class="dropdown-item text-danger" type="button" @click.prevent="deleteForm(app, index, 'delete_approver')">Delete Approver</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2 fs-10" v-if="editApproverForm[index]">
                                                    <h5 class="fs-9 text-primary">Edit Approver {{ index+1 }}</h5>
                                                    <form>
                                                        <div class="mb-2">
                                                            <label for="subApproverName" class="form-label">Name</label>
                                                            <c-select class="w-100"
                                                                v-model="approver[`name${index}`]"
                                                                :options="filter.employees" 
                                                                :placeholder="'Select Sub Approver'"
                                                                searchable
                                                            />
                                                        </div>
                                                        <button type="button" class="btn btn-primary btn-sm me-2" @click="saveForm('main', approver, index)">Save</button>
                                                        <button type="button" class="btn btn-secondary btn-sm" @click="cancelButton('main', index)">Cancel</button>
                                                    </form>
                                                </div>
                                                <div v-if="app.approver_sub && Array.isArray(app.approver_sub) && app.approver_sub.length > 0">
                                                    <div class="d-flex mt-3" v-for="(sub, subIndex) in app.approver_sub" :key="subIndex">
                                                        <div class="form-group">
                                                            <h5 class="fs-9 text-primary">Sub Approver {{ index + 1 }}</h5>
                                                            <div class='d-flex'>
                                                                <div class='avatar avatar-xl status-online me-2 mt-1'>
                                                                    <img class='rounded-circle' :src="sub?.['account']['pic'] ? (sub?.['account']['pic'].startsWith('http') || sub?.['account']['pic'].startsWith('/') ? sub?.['account']['pic'] : '/assets/images/profile/' + sub?.['account']['pic']) : '/assets/images/profile/default.webp'" alt='' />
                                                                </div>
                                                                <div class='ms-1'>
                                                                    <p class="fs-10 text-900 mb-0">{{ sub?.['account']['approver_name'] }}</p>
                                                                    <p class="fs-10 text-700 mb-0">{{ sub?.['account']['position_name'] }}</p>
                                                                    <p class="fs-10 text-700 mb-0">Start Date: <strong class="text-success">{{ sub['sdate'] }}</strong></p>
                                                                    <p class="fs-10 text-700 mb-0">End Date: <strong class="text-success">{{ sub['edate'] }}</strong></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ms-auto">
                                                            <div class="dropdown font-sans-serif position-static d-inline-block btn-reveal-trigger">
                                                                <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal dropdown-caret-none" type="button" id="dropdown-sub-approver-1" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                                                    <span class="fas fa-ellipsis-h fs-10"></span>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-sub-approver-1">
                                                                    <a class="dropdown-item" @click="editSubApprover(sub, index, 'edit_sub')">Edit Sub Approver</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item text-danger" @click="deleteForm(sub, index, 'delete_sub')">Delete Sub Approver</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2 fs-10" v-if="addSubApproverForm[index]">
                                                    <h5 class="fs-9 text-primary">{{ text[index].title }}</h5>
                                                    <form @submit.prevent="saveForm( text[index].checker, subApprover, index)">
                                                        <div class="mb-2">
                                                            <label for="subApproverName" class="form-label">Name</label>
                                                            <c-select class="w-100"
                                                                v-model="subApprover['name' + index]"
                                                                :options="filter.employees" 
                                                                :placeholder="'Select Sub Approver'"
                                                                searchable
                                                            />
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="subApproverStartDate" class="form-label">Start Date</label>
                                                            <v-date-picker class="w-100"
                                                                v-model:value="subApprover['startDate' + index]"
                                                                format="YYYY-MM-DD"
                                                                valueType="format"
                                                                placeholder="Start Date"
                                                                :inputClass="'form-control fs-10'"
                                                            />
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="subApproverEndDate" class="form-label">End Date</label>
                                                            <v-date-picker class="w-100"
                                                                v-model:value="subApprover['endDate' + index]"
                                                                format="YYYY-MM-DD"
                                                                valueType="format"
                                                                placeholder="End Date"
                                                                :inputClass="'form-control fs-10'"
                                                            />
                                                        </div>
                                                        <button type="submit" class="btn btn-primary btn-sm me-2">{{ text[index].button }}</button>
                                                        <button type="button" class="btn btn-secondary btn-sm" @click="cancelButton('main', index)">Cancel</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="btn btn-link btn-sm px-0 fw-medium" type="button" @click="showForm('add_approver')">
                                        <span class="fas fa-plus me-1 fs-11"></span>Add New Approver
                                    </a>
                                </div>
                                <div class="col-md-4" v-if="addNewApprover">
                                    <form>
                                        <div class="row mb-2">
                                            <div class="col-md-12">
                                                <label for="subApproverName" class="form-label">Approver Type</label>
                                                <c-select class="w-100"
                                                    v-model="newapprover.approver_type"
                                                    :options="filter.approver_type" 
                                                    :placeholder="'Select Approver Type'"
                                                />
                                            </div>
                                            <div class="col-md-12">
                                                <label for="subApproverName" class="form-label">Approver</label>
                                                <c-select class="w-100"
                                                    v-model="newapprover.approver"
                                                    :options="filter.employees" 
                                                    :placeholder="'Select Approver'"
                                                    searchable
                                                />
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm me-2" @click.prevent="saveForm('new_approver', newapprover)">Add</button>
                                        <button type="button" class="btn btn-secondary btn-sm" @click="cancelButton('new_approver', index)">Cancel</button>
                                    </form>
                                </div>
                            </div>
                        </form>
                    </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-primary px-4" @click.prevent="saveAppmatrix">Save</button>
                <button type="button" class="btn btn-secondary px-4" @click="showModalDialog = false">Close</button>
            </div>
        </Modal>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from "vue-router";
import { useToast } from "primevue/usetoast";
const toast = useToast();
import TableComponent from '@/src/components/custom/TableComponent.vue';
import Modal from '@/src/components/Modal.vue';


const route = useRoute();
const router = useRouter();

const appmatrix = ref([]);

const subApprover = ref([]);

const showSubApprover = ref([]);
const addNewApprover = ref(false);
const approverList = ref([]);
const approvalSetup = ref({});
const approver = ref({});
const addSubApproverForm = ref([]);
const editApproverForm = ref([]);
const filter = ref({});
const text = ref([]);
const newapprover = ref({});
const deleteIds = ref([]);
const showModalDialog = ref(false);

const getApproverMatrix = async (params = {}) => {
    params = {
        unit: route.query.classification,
    };
    
    await http.get("api/hr/appmatrix", { params }).then((res) => {
        appmatrix.value = res.data;
    })
};

const showModal = (type, row) => {
    showModalDialog.value = true;
    http.post("api/hr/showFilter").then((res) => {
        filter.value = res.data;
        
        if(type === 'update_approver') {
            approvalSetup.value = row;
            approverList.value = approvalSetup.value.approver_list.map(item => ({ ...item })) ?? [];
            
            approvalSetup.value.position_ids = approvalSetup.value.positions.map(pos => pos.id) ?? [];
            approvalSetup.value.stat = row.status;

            addSubApproverForm.value = [];
            editApproverForm.value = [];   
        } else {
            approvalSetup.value = {
                id: 0,
                unitid: appmatrix.value.idunit,
                lvlid: null,
                stat: 1,
                position_ids: [],
            };
        }
    });
};

const showForm = (type, index) => {
    if (!filter.value.originalEmployees) {
        filter.value.originalEmployees = [...filter.value.employees];
    }

    filter.value.employees = filter.value.originalEmployees.filter(employee =>
        !approverList.value.some(approver => approver.idacct === employee.id)
    ) || [];


    if (type === 'add_approver') {
        addNewApprover.value = true;
        addSubApproverForm.value = [];
        editApproverForm.value = [];
        newapprover.value = {};

        const approverTypeList = [
            { id: 1, text: 'Approver 1' },
            { id: 2, text: 'Approver 2' },
            { id: 3, text: 'Approver 3' },
            { id: 4, text: 'Approver 4' },
            { id: 5, text: 'Approver 5' }
        ];

        filter.value.approver_type = approverTypeList.filter(type =>
            !approverList.value.some(approver => approver.sort === type.id)
        );

    } else if (type === 'delete_approver') {
        approverList.value.splice(index, 1);
    } else if (type === 'delete_sub') {
        showSubApprover.value[index] = false;
        
    } else if (type === 'add_sub_app') {
        text.value[index] = {
            title: 'Add Sub Approver',
            button: 'Add',
            checker: 'addSub'
        };
        subApprover.value['id' + index] = null;
        subApprover.value['name' + index] = null;
        subApprover.value['startDate' + index] = null;
        subApprover.value['endDate' + index] = null;

        addSubApproverForm.value[index] = true;
        editApproverForm.value[index] = false;
    } else if (type === 'edit_app') { 
        approver.value['name' + index] = approverList.value[index].account.id;
        editApproverForm.value[index] = true;
        addSubApproverForm.value[index] = false;
    }
};

const cancelButton = (type, index) => {
    addSubApproverForm.value[index] = false;
    editApproverForm.value[index] = false;
    
    if (type === 'new_approver') {
        addNewApprover.value = false;
    }
};

const isSaving = ref(false);

const saveForm = async (type, data, index) => {
    if (isSaving.value) {
        return;
    }
    isSaving.value = true;

    let params = {};

    if (type === 'new_approver') {
        params = {
            id: data['approver'],
        };
    } else {
        if (!data['name' + index]) {
            toast.add({
                severity: 'warn',
                summary: 'Warning',
                detail: 'Approver ' + (index + 1) + ' cannot be empty!',
                life: 3000
            });
            isSaving.value = false;
            return;
        }

        params = {
            id: data['name' + index],
        };
    }

    try {
        const res = await http.post("api/hr/approverFormControl", params);
        const response = res.data;

        if (type === 'new_approver') {
            approverList.value.push({
                account: response,
                id: 0,
                approver_matrix_id: approvalSetup.value.id,
                approver_sub: [],
                sort: data['approver_type'],
                idacct: data['approver']
            });
            editApproverForm.value.push(false);
            addSubApproverForm.value.push(false);
            addNewApprover.value = false;
        }

        if (type === 'main') {
            approverList.value[index].account = response;
            editApproverForm.value[index] = false;
        }

        if (type === 'addSub') {
            if (!approverList.value[index]) {
                console.error(`Approver at index ${index} does not exist.`);
                isSaving.value = false;
                return;
            }

            if (!approverList.value[index].approver_sub) {
                approverList.value[index].approver_sub = [];
            }

            approverList.value[index].approver_sub.push({
                account: response,
                id: 0,
                sdate: data['startDate' + index],
                edate: data['endDate' + index]
            });
            addSubApproverForm.value[index] = false;
        }

        if (type === 'editSub') {
            approverList.value[index].approver_sub = [{
                account: response,
                id: data['id' + index],
                sdate: data['startDate' + index],
                edate: data['endDate' + index]
            }];
            addSubApproverForm.value[index] = false;
        }
    } catch (error) {
        console.error("Error saving form:", error);
    } finally {
        isSaving.value = false;
    }
};

const deleteForm = (data, index, type) => {
    if (type === 'delete_approver') {
        approverList.value[index].delete_app_id = data['id'];
        approverList.value[index].approver_sub = [];
        approverList.value.splice(index, 1);

        if (data['id'] !== 0) {
            deleteIds.value.push(data['id']);
        }
    }
    
    if (type === 'delete_sub') {
        showSubApprover.value[index] = false;
        approverList.value[index].approver_sub_id = data['id'];
        approverList.value[index].approver_sub = [];
    }
};

const editSubApprover = (data, index) => {
    
    text.value[index] = {
        title: 'Edit Sub Approver',
        button: 'Update',
        checker: 'editSub'
    };
    
    addSubApproverForm.value[index] = true;
    addNewApprover.value = false;
    editApproverForm.value[index] = false;
    
    subApprover.value['id' + index] = data.id;
    subApprover.value['name' + index] = data.account.id;
    subApprover.value['startDate' + index] = data.sdate;
    subApprover.value['endDate' + index] = data.edate;
};

const validateForm = (data) => {
    const validationMessages = [
        { condition: !data.lvlid, message: 'Job Level cannot be empty!' },
        { condition: data.stat === null || data.stat === undefined, message: 'Status cannot be empty!' },
        { condition: !data.position_ids || data.position_ids.length < 1, message: 'Positions Under Approval cannot be empty!' },
        { condition: approverList.value.length < 1, message: 'Approver List cannot be empty!' }
    ];

    for (const { condition, message } of validationMessages) {
        if (condition) {
            toast.add({
                severity: 'warn',
                summary: 'Warning',
                detail: message,
                life: 3000
            });
            return false;
        }
    }

    return true;
};

const saveAppmatrix = async () => {    
    if (!validateForm(approvalSetup.value)) {
        return;
    }
    
    if (addNewApprover.value || addSubApproverForm.value.some(form => form) || editApproverForm.value.some(form => form)) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please close or save the form before saving the approver matrix!', 
            life: 3000 
        });
        return;
    }
    
    const params = {
        approverList: approverList.value,
        approvalSetup: approvalSetup.value,
    };
    
    delete params.approvalSetup.status;

    if (Array.isArray(deleteIds.value) && deleteIds.value.length > 0) {
        params.deleteIds = deleteIds.value.filter(id => typeof id === 'number' && id > 0);
    }

    await http.post("api/hr/saveAppMatrix", params).then(() => {
        showModalDialog.value = false;
        getApproverMatrix().then(() => {
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Approver Matrix saved successfully!', 
                life: 3000 
            });
        });
    }).catch((error) => {
        toast.add({ 
            severity: 'warn',
            summary: 'Warning',
            detail: error.original.response.data.message,
            life: 3000
        });
    });
};

const deleteRowType = (id) => {
    console.log(id);
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Approver Setup ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            
            const params = {
                delete_setup: id,
            };
            
            http.post("api/hr/saveAppMatrix", params).then(() => {
                getApproverMatrix().then(() => {
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success', 
                        detail: 'Approver Setup Deleted Successfully', 
                        life: 3000 
                    });
                });
            });
        }
    });
};

onMounted(() => {
    getApproverMatrix();
});
</script>