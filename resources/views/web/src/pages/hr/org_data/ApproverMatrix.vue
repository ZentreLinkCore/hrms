<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/reports-greeting.png" alt="" />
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
                                    return `<span class='badge fs-10 w-100 ${color}'>${text}</span>`;
                                }
                            },
                            {   
                                type: 'button', 
                                buttons: [
                                    { 
                                        label: 'Sequence', 
                                        icon: 'far fa-edit', 
                                        class: 'btn-primary', 
                                        action: (row) => showModal('updateallowance', row)
                                    },
                                ]
                            }
                        ]
                    }"
                    :addClass="{ 
                        header : {thead: 'bg-body-tertiary'}
                    }"
                    :data="[{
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