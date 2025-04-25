<style>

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
            <div class="card-body">
                <table-component
                    :title="'Approver Matrix'"
                    :type="'table-hover table-striped overflow-hidden'"
                    :header="{
                        addClass: { th: { 5:'px-5' } },
                        column: ['Job Level', 'Approver1', 'Approver2', 'Approver3', 'Status', 'Action']
                    }"
                    :body="
                    {
                        column:
                        ['lvl', 'a1', 'a2', 'a3',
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
                                        action: (row) => showModal(row)
                                    },
                                ]
                            }
                        ]
                    }"
                    :addClass="{ 
                        header : {thead: 'bg-body-tertiary'}
                    }"
                    :data="
                    {   data:
                        [
                            {
                                lvl: 'Department Head',
                                a1: '(1A) Sarah Anne Danielle Villanueva',
                                a2: '(2A) Myra Yamsuan',
                                a3: '(3A) Rolando Belmonte Jr.',
                                status: 1
                            }, {
                                lvl: 'Assistant Department Head',
                                a1: '(1A) Marvin Garcia',
                                a2: '(2A) Sarah Anne Danielle Villanueva',
                                a3: '',
                                status: 1
                            }, {
                                lvl: 'Supervisor',
                                a1: '(1A) Domingo Valderas',
                                a2: '(2A) Marvin Garcia',
                                a3: '(3A) Sarah Anne Danielle Villanueva',
                                status: 1
                            }, {
                                lvl: 'Rank & File',
                                a1: '(1A) Domingo Valderas',
                                a2: '(2A) Marvin Garcia',
                                a3: '(3A) Sarah Anne Danielle Villanueva',
                                status: 1
                            }
                        ]
                    }"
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
                                    <div class="row">
                                        <div class="col-md-4 approver-item btn-reveal-trigger gap-2 py-2" v-for="(app, index) in approverList" :key="index">
                                            <div class="d-flex flex-column">
                                                <div class="d-flex">
                                                    <div>
                                                        <h5 class="fs-9 text-primary">Approver {{ index+1 }}</h5>
                                                        <p class="fs-10 text-900 mb-0">{{ app.approver }}</p>
                                                        <p class="fs-10 text-700 mb-0">{{ app.position }}</p>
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
                                                    <form @submit.prevent="submitSubApprover">
                                                        <div class="mb-2">
                                                            <label for="subApproverName" class="form-label">Name</label>
                                                            <c-select class="w-100"
                                                                v-model="subApprover.name"
                                                                :options="[ 'John Doe', 'Jane Smith', 'Alice Johnson' ]" 
                                                                :placeholder="'Select Sub Approver'"
                                                                searchable
                                                            />
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="subApproverStartDate" class="form-label">Start Date</label>
                                                            <v-date-picker class="w-100"
                                                                v-model:value="subApprover.startDate"
                                                                format="YYYY-MM-DD"
                                                                valueType="format"
                                                                placeholder="Start Date"
                                                                :inputClass="'form-control fs-10'"
                                                            />
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="subApproverEndDate" class="form-label">End Date</label>
                                                            <v-date-picker class="w-100"
                                                                v-model:value="subApprover.endDate"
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
                                                    <form @submit.prevent="submitSubApprover">
                                                        <div class="mb-2">
                                                            <label for="subApproverName" class="form-label">Name</label>
                                                            <c-select class="w-100"
                                                                v-model="approver.name"
                                                                :options="[ 'John Doe', 'Mark Smith', 'Alice Johnson' ]" 
                                                                :placeholder="'Select Sub Approver'"
                                                                searchable
                                                            />
                                                        </div>
                                                        <button type="submit" class="btn btn-primary btn-sm me-2" @click="saveForm('main', approver, index)">Save</button>
                                                        <button type="button" class="btn btn-secondary btn-sm" @click="cancelButton('main', index)">Cancel</button>
                                                    </form>
                                                </div>
                                                <!-- <div class="d-flex mt-3" v-if="showSubApprover">
                                                    <div>
                                                        <h5 class="fs-9 text-primary">Sub Approver 1</h5>
                                                        <p class="fs-10 text-900 mb-0">{{ subApprover.name }}</p>
                                                        <p class="fs-10 text-700 mb-0">{{ subApprover.startDate }}</p>
                                                        <p class="fs-10 text-700 mb-0">{{ subApprover.endDate }}</p>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="dropdown font-sans-serif position-static d-inline-block btn-reveal-trigger">
                                                            <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal dropdown-caret-none" type="button" id="dropdown-sub-approver-1" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                                                <span class="fas fa-ellipsis-h fs-10"></span>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-sub-approver-1">
                                                                <a class="dropdown-item" @click="editSubApprover(subApprover)">Edit Sub Approver</a>
                                                                <div class="dropdown-divider"></div>
                                                                <a class="dropdown-item text-danger" @click="deleteSubApprover">Delete Sub Approver</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2 fs-10" v-if="editSubApproverForm">
                                                    <h5 class="fs-9 text-primary">Add Sub Approver</h5>
                                                    <form @submit.prevent="submitSubApprover">
                                                        <div class="mb-2">
                                                            <label for="subApproverName" class="form-label">Name</label>
                                                            <c-select class="w-100"
                                                                v-model="subApprover.name"
                                                                :options="[ 'John Doe', 'Jane Smith', 'Alice Johnson' ]" 
                                                                :placeholder="'Select Sub Approver'"
                                                                searchable
                                                            />
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="subApproverStartDate" class="form-label">Start Date</label>
                                                            <v-date-picker
                                                                v-model:value="subApprover.startDate"
                                                                format="YYYY-MM-DD"
                                                                valueType="format"
                                                                placeholder="Start Date"
                                                                :inputClass="'form-control fs-10'"
                                                            />
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="subApproverEndDate" class="form-label">End Date</label>
                                                            <v-date-picker
                                                                v-model:value="subApprover.endDate"
                                                                format="YYYY-MM-DD"
                                                                valueType="format"
                                                                placeholder="End Date"
                                                                :inputClass="'form-control fs-10'"
                                                            />
                                                        </div>
                                                        <button type="submit" class="btn btn-primary btn-sm me-2">Save</button>
                                                        <button type="button" class="btn btn-secondary btn-sm" @click="cancelSubApprover">Cancel</button>
                                                    </form>
                                                </div> -->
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

const subApprover = ref({
    name: '',
    startDate: '',
    endDate: ''
});

const showSubApprover = ref(false);
const editSubApproverForm = ref(false);
const approverList = ref([]);
const approver = ref({});
const addSubApproverForm = ref([]);
const editApproverForm = ref([]);

const showForm = (type, index) => {
    if (type === 'add_sub_app') {
        addSubApproverForm.value[index] = true;
        editApproverForm.value[index] = false;
    } else if (type === 'edit_app') {
        editApproverForm.value[index] = true;
        addSubApproverForm.value[index] = false;
    }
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
    toast.add({ severity: 'success', summary: 'Success', detail: 'Approver edited successfully!', life: 3000 });
    console.log('Form saved:', approverList.value[index]);
};

const getApprovers = () => {
    approverList.value = [
        { approver: 'John Doe', position : 'General Manager' },
        { approver: 'Mark Smith', position: 'Assistant Manager' },
        { approver: 'Sarah Johnson', position: 'Department Head' }
    ];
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

const deleteSubApprover = () => {
    // Handle delete logic here
    console.log('Sub Approver deleted');
    toast.add({ severity: 'success', summary: 'Success', detail: 'Sub Approver deleted successfully!', life: 3000 });
    showSubApprover.value = false;
};
const showModal = (row) => {
    $('#modalAppMatrix').modal('show');
    console.log(row);
}

onMounted(() => {
    getApprovers();
});
</script>