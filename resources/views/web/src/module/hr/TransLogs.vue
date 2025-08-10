<style scoped>
/* @import '/public/assets/css/hr/main_hr.css'; */
</style>

<template>
    <div class="page-content">
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <div class="icon-item icon-item-xl shadow-none bg-primary-subtle">
                            <img class="img-fluid" src="/public/assets/images/illustrations/translog.png" width="45" alt="" />
                        </div>
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Transaction <span class="text-info fw-medium">Logs</span></h4>
                            <h6 class="mb-1 text-primary">A record-keeping mechanism that captures all changes made to a <br> database, ensuring data integrity, recovery, and auditing</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card fs-10">
            <div class="card-body">
                <table-component
                    :title="'Transaction Logs'"
                    :type="'table-bordered'"
                    :header="{ column: ['Created at', 'Module', 'Description', 'Action Type', 'Details' ] }"
                    :body="{ 
                        addClass: { created_at: 'text-center', module: 'text-center', custom: 'text-center', button: 'text-center' },
                        column: [ 'created_at', 'module', 'action',
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.action_type === 0 ? 'badge-subtle-warning' : row.action_type === 1 ? 'badge-subtle-success' : 'badge-subtle-danger';
                                    return `<span class='badge fs-10 ${color}'>${row.action_type_str}</span>`;
                                }
                            },
                            {   
                                type: 'button', 
                                buttons: [
                                    { 
                                        label: 'View',
                                        class: 'btn-primary', 
                                        action: (col) => showModal('detail', col)
                                    },
                                ]
                            }
                        ] 
                    }"
                    :forms="{'search': true, 'entries': true}"
                    :data="translog"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterLogs(filter, type)">
                </table-component>
            </div>
        </div>
        
        <div class="modal fade" id="modalDetails" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Transaction Logs Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <h5>{{ view.action_type == 0 ? 'Inserted By' : view.action_type == 1 ? 'Updated By' : 'Deleted By' }} : {{ view.createdby }}</h5>
                    <p class="fs-10">{{ view.created_at ? format(new Date(view.created_at), 'MMMM d, yyyy h:mm a') : 'N/A' }}</p>
                    
                    <div class="row" v-if="view.action_type == 1">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Changes To:</p>
                            <ul v-if="view.displayvalue" class="list-unstyled m-0">
                                <li v-for="(value, key) in view.displayvalue" :key="key" class="d-flex align-items-center">
                                    <span class="me-2 text-danger">{{ value.old }}</span>
                                    <span class="me-2">→</span>
                                    <span class="text-success">{{ value.new }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="row" v-if="view.action_type == 0">                        
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Inserted Values:</p>
                            <ul v-if="view.displayvalue" class="list-unstyled m-0">
                                <li v-for="(value, key) in view.displayvalue" :key="key" class="d-flex align-items-center">
                                    <p class="mb-0 fw-bold text-capitalize"> <strong>{{ value.key }}: </strong><span class="text-success">{{ value.new }}</span></p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="row" v-if="view.action_type == 2">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Deleted Values:</p>
                            <ul v-if="view.displayvalue" class="list-unstyled m-0">
                                <li v-for="(value, key) in view.displayvalue" :key="key" class="d-flex align-items-center">
                                    <p class="mb-0 fw-bold text-capitalize"> <strong>{{ value.key }}: </strong><span class="text-danger">{{ value.old }}</span></p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Module:</p>
                            <p class="m-0">{{ view.module || 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Action Type:</p>
                            <p class="m-0">
                                <span :class="{
                                    'badge-subtle-warning': view.action_type === 0,
                                    'badge-subtle-success': view.action_type === 1,
                                    'badge-subtle-danger': view.action_type === 2
                                }" class="badge fs-10">
                                    {{ view.action_type_str || 'N/A' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Description:</p>
                            <p class="m-0" v-html="view.action || 'N/A'"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        Close
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed } from "vue";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import { format } from 'date-fns';

const isLoading = ref(false);
const translog = ref([]);
const filterLog = ref({});

async function getTranslog(params = {}) {
    isLoading.value = true;
    await axios.get("api/transLogs", { params }).then((res) => {
        translog.value = res.data.translog;
        
        translog.value.data = translog.value.data.map((item) => {
            if (Object.keys(item.oldvalue).length === 0) {
                item.displayvalue = Object.keys(item.newvalue).map((key) => {
                    return {
                        key: key,
                        new: item.newvalue[key]
                    };
                });
            } else {
                item.displayvalue = Object.keys(item.oldvalue).map((key) => {
                    if (item.oldvalue[key] !== item.newvalue[key]) {
                        return {
                            key: key,
                            old: item.oldvalue[key],
                            new: item.newvalue[key]
                        };
                    }
                }).filter(Boolean);
            }
            return {
                ...item,
                created_at: format(new Date(item.created_at), 'yyyy-MM-dd HH:mm:ss')
            };
        });
        isLoading.value = false;
    })
}

async function changePage(page) {
    let filterValue = filterLog.value;
    await getTranslog({ page, ...filterValue });
}

const filterLogs = async (filter, type) => {
    filterLog.value[type] = filter;
    let filterValue = filterLog.value;
    await getTranslog({ ...filterValue });
}

const view = ref({});
const showModal = (type, data) => {
    if (type === 'detail') {
        $("#modalDetails").modal("show");
        view.value = data;
    }
};

onMounted(() => {
    getTranslog();
});

</script>