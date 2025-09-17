<template>
    <div class="card mb-3">
        <div class="card-header pb-0 m-0 pt-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">Documents</h5>
                </div>
                <div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm me-2" type="button">
                            <span class="far fa-edit" data-fa-transform="shrink-3"></span>
                            <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Edit</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane active" id="employment-type" role="tabpanel" aria-labelledby="employment-type-tab">
                    <div class="row mx-0 border-bottom p-3">
                        <div class="col-md-12 mb-3">
                            <h4 class="fs-9 fw-bold mb-2">Attachments</h4>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="me-2 text-muted fw-medium">Attachment Files</div>
                                <a type="button" class="badge bg-success text-decoration-none"
                                    @click="showModal('attachment')">Add Document</a>
                            </div>
                            <table-component :title="'Attachments'" :type="'table-bordered'"
                                :header="{ column: ['#', 'Document Type', 'Filename', 'Created At', 'Action'] }" :body="{
                                    addClass: { created_at: 'text-center', button: 'text-center' },
                                    column:
                                        ['index', 'doc_type',
                                            { type: 'link', link: 'storage/attachments/', icon: 'mdi mdi-file-outline', column: 'filename' },
                                            'created_at',
                                            {
                                                type: 'button',
                                                buttons: [
                                                    {
                                                        label: 'Delete',
                                                        icon: 'fas fa-trash-alt',
                                                        class: 'btn-danger',
                                                        action: (row) => deleteRowType('attachment', row.id)
                                                    }
                                                ]
                                            }
                                        ]
                                }" 
                                :addClass="{
                                    header: { thead: 'table-bg-200', th: 'border' },
                                    body: { td: 'border-start border-end border-bottom' },
                                }" 
                                :formatType="{ date: 'created_at' }" 
                                :data="data.attachments"
                                :forms="{ 'sort': true, 'search': true }"
                                @page_changed="(page) => changePage(page, 'attachment')"
                                @search="(filter, type) => filterDataTable(filter, type, 'attachment')"
                                :isLoading="isLoading.attachment">
                            </table-component>
                        </div>
                        <div class="col-md-12">
                            <h4 class="fs-9 fw-bold mb-2">Background</h4>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="me-2 text-muted fw-medium">Educational Background</div>
                                <a type="button" class="badge bg-success text-decoration-none"
                                    @click="showModal('education')">Add Education</a>
                            </div>
                            <table-component :title="'Educational Background'" :type="'table-bordered'" :header="{
                                column: ['#', 'Educational<br>Attainment', 'School', 'School Year<br>(From - To)', 'Action']
                            }" :body="{
                                    addClass: { index: 'text-center', custom: 'text-center', button: 'text-center' },
                                    column:
                                        ['index', 'lvl', 'school',
                                            {
                                                type: 'custom',
                                                custom: function (row) {
                                                    return row.from + '-' + row.to;
                                                }
                                            },
                                            {
                                                type: 'button',
                                                buttons: [
                                                    {
                                                        label: 'Edit',
                                                        icon: 'far fa-edit',
                                                        class: 'btn-primary',
                                                        action: (row) => showModal('updateEducational', row)
                                                    },
                                                    {
                                                        label: 'Delete',
                                                        icon: 'fas fa-trash-alt',
                                                        class: 'btn-danger',
                                                        action: (row) => deleteRowType('education', row.id)
                                                    }
                                                ]
                                            }
                                        ]
                                }" 
                                :addClass="{
                                    header: { thead: 'table-bg-200', th: 'border' },
                                    body: { td: 'border-start border-end border-bottom' }
                                }" 
                                :data="data.background?.education"
                                :forms="{ 'sort': true, 'search': true }"
                                @page_changed="(page) => changePage(page, 'education')"
                                @search="(filter, type) => filterDataTable(filter, type, 'education')"
                                :isLoading="isLoading.education">
                            </table-component>
                            <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                <div class="me-2 text-muted fw-medium">Employment History</div>
                                <a type="button" class="badge bg-success text-decoration-none"
                                    @click="showModal('employment')">Add Employment History</a>
                            </div>
                            <table-component :title="'Employment History'" :type="'table-bordered'" 
                                :header="{ column: ['#', 'Company', 'Position', 'Year<br>(from-to)', 'Action'] }" 
                                :body="{
                                    addClass: { index: 'text-center', custom: 'text-center', button: 'text-center' },
                                    column:
                                        ['index', 'company', 'position', 'from_to',
                                            {
                                                type: 'button',
                                                buttons: [
                                                    {
                                                        label: 'Edit',
                                                        icon: 'far fa-edit',
                                                        class: 'btn-primary',
                                                        action: (row) => showModal('updateEmpHistory', row)
                                                    },
                                                    {
                                                        label: 'Delete',
                                                        icon: 'fas fa-trash-alt',
                                                        class: 'btn-danger',
                                                        action: (row) => deleteRowType('employment', row.id)
                                                    }
                                                ]
                                            }
                                        ]
                                }" 
                                :addClass="{
                                    header: { thead: 'table-bg-200', th: 'border' },
                                    body: { td: 'border-start border-end border-bottom' }
                                }" 
                                :data="data.background?.experience"
                                :forms="{ 'sort': true, 'search': true }"
                                @page_changed="(page) => changePage(page, 'employment')"
                                @search="(filter, type) => filterDataTable(filter, type, 'employment')"
                                :isLoading="isLoading.employment">
                            </table-component>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Attachment Modal -->
        <attachment v-model:show="employeesDetailsStore.showAttachmentModal.value" :data="attachmentData" :idacct="data.employee?.id" @submit="handleSubmitTableRow" :button-text="'Upload'" />

        <!-- Educational Background Modal -->
        <educational v-model:show="employeesDetailsStore.showEducationalModal.value" :data="educationalData" :idacct="data.employee?.id" @submit="handleSubmitTableRow" />
        <educational v-model:show="employeesDetailsStore.showUpdateEducationalModal.value" :data="educationalData" :idacct="data.employee?.id" @submit="handleUpdateTableRow" :button-text="'Update'" />

        <!-- Employment History Modal -->
        <employment v-model:show="employeesDetailsStore.showEmploymentModal.value" :data="employmentData" :idacct="data.employee?.id" @submit="handleSubmitTableRow" />
        <employment v-model:show="employeesDetailsStore.showUpdateEmploymentModal.value" :data="employmentData" :idacct="data.employee?.id" @submit="handleUpdateTableRow" :button-text="'Update'" />
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useEmployeesDetails } from '@/src/module/hr/employees/script/useEmployeesDetails';
import { useToast } from "primevue/usetoast";

// Components
import TableComponent from '@/src/components/custom/TableComponent.vue';
import Attachment from '../modals/Attachment.vue';
import Educational from '../modals/Educational.vue';
import Employment from '../modals/Employment.vue';

const employeesDetailsStore = useEmployeesDetails();
const toast = useToast();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isLoading: {
        type: Object,
        required: true
    }
});

const attachmentData = ref({});
const educationalData = ref({});
const employmentData = ref({});

const showModal = (type, field = {}) => {
    const response = {};
    Object.entries(field).forEach(([key, value]) => {
        response[key] = value;
    });

    if (type == 'attachment') {
        employeesDetailsStore.showAttachmentModal.value = true;
        attachmentData.value = {};
    }
    
    if (type == 'education') {
        employeesDetailsStore.showEducationalModal.value = true;
        educationalData.value = {};
    }
    
    if (type == 'updateEducational') {
        employeesDetailsStore.showUpdateEducationalModal.value = true;
        educationalData.value = response;
    }

    if (type == 'employment') {
        employeesDetailsStore.showEmploymentModal.value = true;
        employmentData.value = {};
    }
    
    if (type == 'updateEmpHistory') {
        employeesDetailsStore.showUpdateEmploymentModal.value = true;
        employmentData.value = response;
    }
};

const handleSubmitTableRow = (type, field, idacct) => {
    employeesDetailsStore.handleSubmitTableRow(type, field, idacct).then((res) => {
       if (!res) return;

       props.isLoading[type] = true;
       if (type === 'attachment') {
           props.data.attachments = res;
       }
       
       if (type === 'education') {
           props.data.background.education = res;
       }

       if (type === 'employment') {
           props.data.background.experience = res;
       }
    }).catch((e) => {
       toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: e.original.response.data.message, 
            life: 3000 
        });
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const handleUpdateTableRow = (type, field, idacct) => {
    employeesDetailsStore.handleUpdateTableRow(type, field, idacct).then((res) => {
        if (!res) return;

        props.isLoading[type] = true;
        if (type === 'education') {
            props.data.background.education = res;
        }
        if (type === 'employment') {
           props.data.background.experience = res;
       }
    }).catch((e) => {
       toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: e.original.response.data.message, 
            life: 3000 
        });
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const deleteRowType = (type, id) => {
    employeesDetailsStore.handleDeleteTableRow(type, id, props.data.employee?.id).then((res) => {
        if (!res) return;
        
        props.isLoading[type] = true;
        if (type === 'attachment') {
            props.data.attachments = res;
        }
        if (type === 'education') {
            props.data.background.education = res;
        }
        if (type === 'employment') {
           props.data.background.experience = res;
       }
    }).catch((e) => {
       toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: e.original.response.data.message, 
            life: 3000 
        });
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const changePage = async (page, type) => {
    const idacct = props.data.employee?.id;
    await employeesDetailsStore.changePage(page, type, idacct).then((res) => {
        if (!res) return;
        props.isLoading[type] = true;
        if (type === 'attachment') {
            props.data.attachments = res;
        }
        if (type === 'education') {
            props.data.background.education = res;
        }
        if (type === 'employment') {
            props.data.background.experience = res;
        }
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const filterDataTable = async (filter, filterType, type) => {
    const idacct = props.data.employee?.id;
    const params = { idacct };
    params[filterType] = filter;
    params['type'] = type;

   await employeesDetailsStore.fetchTableData(params).then((res) => {
        if (!res) return;
        props.isLoading[type] = true;
        if (type === 'attachment') {
            props.data.attachments = res;
        }
        if (type === 'education') {
            props.data.background.education = res;
        }
        if (type === 'employment') {
            props.data.background.experience = res;
        }
   }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

</script>