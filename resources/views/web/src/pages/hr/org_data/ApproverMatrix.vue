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
            <div class="card-body fs-10">
                <table-component
                    :title="'Approver Matrix'"
                    :type="'table-hover table-striped overflow-hidden'"
                    :header="{
                        addClass: { th: { 5:'px-5' } },
                        column: ['Job Level', 'Approvers', 'Positions Under Approval', 'Status', 'Action']
                    }"
                    :body="{ 
                        addClass: { custom: 'text-center', button: 'text-center' },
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
                                                            <img class='rounded-circle' src='${approver.account.pic && approver.account.pic !== undefined ? '/assets/images/profile/'+approver.account?.pic : '/assets/images/profile/default.webp' }' alt='' />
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
                                                return `<span class='badge py-1 me-1 mb-1 badge-subtle-info'>${pos.name}</span>`;
                                            }).join('');
                                    } else {
                                            return `<p class='mb-0'>No Approver Found</p>`;
                                    }
                                }
                            },
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status === 1 ? 'badge-subtle-success' : 'badge-subtle-danger';
                                    let text = row.status === 1 ? 'Active' : 'Inactive';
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
                                        action: (col) => showModal(col)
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
        
        <div class="modal fade" id="modalAppMatrix" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Approver Setup</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="approver-list scrollbar">
                                        <div class="approver-column approver-item btn-reveal-trigger gap-2 py-2" v-for="(app, index) in approverList" :key="index">
                                            <div class="d-flex flex-column">
                                                <div class="d-flex">
                                                    <div>
                                                        <h5 class="fs-9 text-primary">Approver {{ index+1 }}</h5>
                                                        
                                                        <div class='d-flex align-items-center'>
                                                            <div class='avatar avatar-xl status-online me-2'>
                                                                <img class='rounded-circle' :src="`${ app.account.pic && app.account.pic !== undefined ? '/assets/images/profile/'+app.account.pic : '/assets/images/profile/default.webp' }`" alt='' />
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
                                                                <a class="dropdown-item" type="button" @click="showForm('add_sub_app', index)">Add Sub Approver</a>
                                                                <a class="dropdown-item" type="button" @click="showForm('edit_app', index)">Edit Approver</a>
                                                                <div class="dropdown-divider"></div>
                                                                <a class="dropdown-item text-danger" type="button">Delete Approver</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2 fs-10" v-if="addSubApproverForm[index]">
                                                    <h5 class="fs-9 text-primary">Add Sub Approver</h5>
                                                    <form @submit.prevent="saveForm('addSub', subApprover, index)">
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
                                                        <button type="submit" class="btn btn-primary btn-sm me-2">Add</button>
                                                        <button type="button" class="btn btn-secondary btn-sm" @click="cancelButton('main', index)">Cancel</button>
                                                    </form>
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
                                                        <button type="submit" class="btn btn-primary btn-sm me-2" @click="saveForm('main', approver, index)">Save</button>
                                                        <button type="button" class="btn btn-secondary btn-sm" @click="cancelButton('main', index)">Cancel</button>
                                                    </form>
                                                </div>
                                                <div class="d-flex mt-3" v-if="showSubApprover[index]">
                                                    <div>
                                                        <h5 class="fs-9 text-primary">Sub Approver {{ index + 1 }}</h5>
                                                        <p class="fs-10 text-900 mb-0">{{ subApprover['name'+index] }}</p>
                                                        <p class="fs-10 text-700 mb-0">Software Developer</p>
                                                        <p class="fs-10 text-700 mb-0">Start Date: <strong class="text-success">{{ subApprover['startDate'+index] }}</strong></p>
                                                        <p class="fs-10 text-700 mb-0">End Date: <strong class="text-success">{{ subApprover['endDate'+index] }}</strong></p>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="dropdown font-sans-serif position-static d-inline-block btn-reveal-trigger">
                                                            <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal dropdown-caret-none" type="button" id="dropdown-sub-approver-1" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                                                <span class="fas fa-ellipsis-h fs-10"></span>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-sub-approver-1">
                                                                <a class="dropdown-item" @click="editSubApprover(subApprover)">Edit Sub Approver</a>
                                                                <div class="dropdown-divider"></div>
                                                                <a class="dropdown-item text-danger" @click="deleteForm('delete_sub', index)">Delete Sub Approver</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="btn btn-link btn-sm px-0 fw-medium" href="#!"> <span class="fas fa-plus me-1 fs-11"></span>Add New Approver</a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-primary px-4">Save</button>
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useToast } from "primevue/usetoast";
const toast = useToast();
import TableComponent from '@/src/components/custom/TableComponent.vue';

const appmatrix = ref([]);

const subApprover = ref({});

const showSubApprover = ref([]);
const editSubApproverForm = ref(false);
const approverList = ref([]);
const approver = ref({});
const addSubApproverForm = ref([]);
const editApproverForm = ref([]);
const filter = ref({});

const showForm = async (type, index) => {
    if (type === 'add_sub_app') {
        addSubApproverForm.value[index] = true;
        editApproverForm.value[index] = false;
    } else if (type === 'edit_app') {
        approver.value['name' + index] = approverList.value[index].account.id;
        
        console.log('Approver edited:', approver.value);
                
        editApproverForm.value[index] = true;
        addSubApproverForm.value[index] = false;
    }
    
    await axios.post("api/hr/showFilter").then((res) => {
       filter.value = res.data;
    })
};

const cancelButton = (type, index) => {
    if (type === 'main') {
        addSubApproverForm.value[index] = false;
        editApproverForm.value[index] = false;
    }
};
const saveForm = (type, data, index) => {
    if (type === 'main') {
        approverList.value[index] = {
            ...approverList.value[index],
            approver: data.name,
            position: getSelectedFormPosition(index)
        };
        editApproverForm.value[index] = false;
    }
    
    if (type === 'addSub') {
        console.log('Sub Approver added:', data);
        addSubApproverForm.value[index] = false;
        showSubApprover.value[index] = true;
    }
};

const deleteForm = (type, index) => {
    if (type === 'delete_sub') {
        showSubApprover.value[index] = false;
    }
};

const getApproverMatrix = async (params = {}) => {
    await axios.get("api/hr/appmatrix", { params }).then((res) => {
        appmatrix.value = res.data;
    })
};

const getSelectedFormPosition = (index) => {
    if (approverList.value[index]) {
        return approverList.value[index].position;
    }
    return null;
};

const editSubApprover = (data) => {
    editSubApproverForm.value = true;
    subApprover.value = {
        name: data.name,
        startDate: data.startDate,
        endDate: data.endDate
    };
    
    console.log('Sub Approver edited:', subApprover.value);
    toast.add({ severity: 'success', summary: 'Success', detail: 'Sub Approver edited successfully!', life: 3000 });
};

const showModal = (row) => {
    $('#modalAppMatrix').modal('show');
    approverList.value = row.approver_list;
}

onMounted(() => {
    getApproverMatrix();
});
</script>