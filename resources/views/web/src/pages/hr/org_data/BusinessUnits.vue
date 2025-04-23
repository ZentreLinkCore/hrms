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
                        addClass: { button:'text-center' },
                        column:
                        [
                            { type: 'link', link: 'hr/org_data/approver-matrix?classification=', column: 'name' }, 
                            'type', 
                            'head', 
                            'location',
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
                                        label: 'Edit', 
                                        icon: 'far fa-edit', 
                                        class: 'btn-primary', 
                                        action: (col) => showModal('updateUnits', col)
                                    },
                                    { 
                                        label: 'Delete', 
                                        icon: 'fas fa-trash-alt', 
                                        class: 'btn-danger', 
                                        action: (row) => deleteRowType(row.unitid)
                                    }
                                ]
                            }
                        ]
                    }"
                    :data="units"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterUnits(filter, type)">
                </table-component>
            </div>
        </div>
        
        <div class="modal fade" id="editBusinessUnit" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBusinessUnitLabel">Update Business Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="type">Type</label>
                                    <c-select
                                        v-model="edit.unittype"
                                        :options="options.unittype" 
                                        :placeholder="'Select Unit Type'"
                                        searchable
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="units">Classification Name</label>
                                    <input id="units" type="text" class="form-control fs-10" v-model="edit.name" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="idheadname">Head</label>
                                    <c-select
                                        v-model="edit.idhead"
                                        :options="options.empname" 
                                        :placeholder="'Select Employee'" 
                                        searchable
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="units">Classification Under</label>
                                    <c-select
                                        v-model="edit.idunder"
                                        :options="options.units" 
                                        :placeholder="'Select Classification'"
                                        searchable 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="site">Site</label>
                                    <c-select
                                        v-model="edit.site" 
                                        :options="options.site" 
                                        :placeholder="'Select Site'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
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
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="updateUnit">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Save
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import { useToast } from "primevue/usetoast";
const toast = useToast();
import TableComponent from '@/src/components/custom/TableComponent.vue';

const isLoading = ref(false);
const units = ref({data:[]});
const options = ref({
    units : [],
    unittype : [],
    empname : [],
    site: []
});

async function getBusinessUnit(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/businessunit", { params }).then((res) => {
        units.value = res.data.units;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const filterUnit = ref({});
async function changePage(page) {
    let filterValue = filterUnit.value;
    await getBusinessUnit({ page, ...filterValue });
}

const filterUnits = async (filter, type) => {
    
    filterUnit.value[type] = filter;
    const params = {};
    params[type] = filterUnit.value[type];
    
    await getBusinessUnit(params);
}

const edit = ref({});
const showModal = (type, col) => {
    getBusinessUnit();
    if(type === 'updateUnits'){
        edit.value = col;
        $("#editBusinessUnit").modal("show");
    }
}

const updateUnit = async () => {
    await axios.put(`api/hr/businessunit/${edit.value.unitid}`, edit.value).then((res) => {
        $("#editBusinessUnit").modal("hide");
        getBusinessUnit();
    })
}

const deleteRowType = async (id) => {
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Business Unit ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete(`api/hr/businessunit/${id}`).then((res) => {
                getBusinessUnit().then(() => {
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success', 
                        detail: 'Business Unit Deleted Successfully', 
                        life: 3000 
                    });
                })
            });
        }
    });
}

onMounted(async () => {
    getBusinessUnit();
});
</script>