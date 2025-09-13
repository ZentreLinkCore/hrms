<template>
    <div class="card mb-3">
        <div class="card-header border-bottom">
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
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane active" id="employment-type" role="tabpanel" aria-labelledby="employment-type-tab">
                    <div class="row mx-0 border-bottom p-3">
                        <div class="col-md-12 mb-3">
                            <h4 class="fs-9 fw-bold mb-2">Attachments</h4>
                            <form @submit.prevent="handleSubmitTableRow('attachment', addForm.attachment)">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Document Type</label>
                                            <c-select v-model="addForm.doctype" searchable :options="[
                                                'Marriage Contract',
                                                'Barangay Clearance',
                                                'Birth Certificate',
                                                'Community Tax Certificate',
                                                'Diploma',
                                                'Drug Test Result',
                                                'Employment Contract',
                                                'Laboratory Result',
                                                'NBI Clearance',
                                                'BIR 2316'
                                            ]" :placeholder="'Select Document Type'">
                                            </c-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-group">
                                            <label class="form-label">Filename</label>
                                            <input class="form-control" type="file" id="formFile" ref="fileInput"
                                                accept="application/pdf" @change="handleFileUpload">
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <button class="btn btn-success btn-sm" type="button">
                                            <span class="fas fa-upload" data-fa-transform="shrink-3"></span>
                                            <span class="ms-1">Upload</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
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
                                }" :addClass="{
                                                header: { thead: 'table-bg-200', th: 'border' },
                                                body: { td: 'border-start border-end border-bottom' },
                                            }" :formatType="{ date: 'created_at' }" :data="attachments"
                                :forms="{ 'sort': true, 'search': true }"
                                @page_changed="(page) => changePage(page, 'attachments')"
                                @search="(filter, type) => filterDataTable(filter, type, 'attachments')"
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
                                    }" :addClass="{
                                                            header: { thead: 'table-bg-200', th: 'border' },
                                                            body: { td: 'border-start border-end border-bottom' }
                                                        }" :data="background.education"
                                :forms="{ 'sort': true, 'search': true }"
                                @page_changed="(page) => changePage(page, 'educational_background')"
                                @search="(filter, type) => filterDataTable(filter, type, 'educational_background')"
                                :isLoading="isLoading.education">
                            </table-component>
                            <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                <div class="me-2 text-muted fw-medium">Employment History</div>
                                <a type="button" class="badge bg-success text-decoration-none"
                                    @click="showModal('experience')">Add Employment History</a>
                            </div>
                            <table-component :title="'Employment History'" :type="'table-bordered'" :header="{
                                column: ['#', 'Company', 'Position', 'Year<br>(from-to)', 'Action']
                            }" :body="{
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
                                                            action: (row) => deleteRowType('experience', row.id)
                                                        }
                                                    ]
                                                }
                                            ]
                                    }" :addClass="{
                                                            header: { thead: 'table-bg-200', th: 'border' },
                                                            body: { td: 'border-start border-end border-bottom' }
                                                        }" :data="background.experience"
                                :forms="{ 'sort': true, 'search': true }"
                                @page_changed="(page) => changePage(page, 'employment_history')"
                                @search="(filter, type) => filterDataTable(filter, type, 'employment_history')"
                                :isLoading="isLoading.experience">
                            </table-component>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

// Components
import TableComponent from '@/src/components/custom/TableComponent.vue';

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

const addForm = ref({});
const attachments = ref([]);
const background = ref([]);

</script>