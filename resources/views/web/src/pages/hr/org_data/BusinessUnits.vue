<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/reports-greeting.png" alt="" />
                        <div class="ms-x1">
                        <h4 class="mb-0 text-primary fw-bold">Business <span class="text-info fw-medium">Units</span></h4>
                        <h6 class="mb-1 text-primary">A division of an organization focused on specific operations, services, or markets.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <table-component
                    :title="'Business Units'"
                    :type="'table-bordered'"
                    :header="{ column: ['Classification', 'Type', 'Head', 'Location', 'Status', 'Action'] }"
                    :body="
                    {
                        column:
                        [
                            { type: 'link', link: 'hr/org_data/approver-matrix?classification=', column: 'classification' }, 
                            'type', 
                            'head', 
                            'location',
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status === 1 ? 'bg-success' : 'bg-danger';
                                    let text = row.status === 1 ? 'Active' : 'Inactive';
                                    return `<span class='badge rounded-pill ${color}'>${text}</span>`;
                                }
                            },
                            {   
                                type: 'button', 
                                buttons: [
                                    { 
                                        label: 'Edit', 
                                        icon: 'far fa-edit', 
                                        class: 'btn-primary', 
                                        action: (row) => showModal('updateallowance', row)
                                    },
                                    { 
                                        label: 'Delete', 
                                        icon: 'fas fa-trash-alt', 
                                        class: 'btn-danger', 
                                        action: (row) => deleteRowType('allowance', row.id)
                                    }
                                ]
                            }
                        ]
                    }"
                    :data="[{
                        classification: 'Engineering',
                        type: 'Department',
                        head: 'Julmar Serdan',
                        location: 'Startup Builder Cebu Inc.',
                        status: 1
                    }, {
                        classification: 'Executive Office',
                        type: 'Department',
                        head: 'Rolando Belmonte Jr.',
                        location: 'Startup Builder Cebu Inc.',
                        status: 1
                    }, {
                        classification: 'Banquet',
                        type: 'Section',
                        head: 'Aubree H. Rogahn',
                        location: 'Startup Builder Cebu Inc.',
                        status: 1
                    }]"
                    :pagination="{ 
                        current_page: 0,
                        from: 0,
                        to: 0,
                        last_page: 0,
                        per_page: 0,
                        total: 0,
                        limit: 3,
                        page_changed: (page) => changePage(page, 'allowances')
                    }"
                    @search="(filter, type) => filterDataTable(filter, type, 'allowances')">
                </table-component>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useToast } from "primevue/usetoast";
const toast = useToast();
import TableComponent from '@/src/components/custom/TableComponent.vue';
</script>