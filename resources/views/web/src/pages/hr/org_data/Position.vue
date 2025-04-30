<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/reports-greeting.png" alt="" />
                        <div class="ms-x1">
                        <h4 class="mb-0 text-primary fw-bold">Position</h4>
                        <h6 class="mb-1 text-primary">A specific job role held by an employee, encompassing their responsibilities, duties, and level of authority within the organization.</h6>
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
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm" type="button" @click="showModal('addPosition')">
                            <span class="fas fa-plus" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Add Position</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Position'"
                    :type="'table-bordered'"
                    :header="{ column: ['Position', 'Unit', 'Status', 'Actions'] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            { type: 'link', link: 'hr/org_data/position?=position', column: 'positions' }, 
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
                    :data="positions"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterPosition(filter, type)">
                </table-component>
            </div>
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="addPosition" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10 draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Position</label>
                                <input id="position" type="text" class="form-control fs-10" placeholder="Enter Position Name" v-model="add.position" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Business Units</label>
                                <c-select
                                    v-model="add.units"
                                    :options="options.units" 
                                    :placeholder="'Select Business Unit'"
                                    searchable 
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="addPosition">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Save
                    </button>
                </div>
                </div>
            </div>
        </div>
        
         <!-- Update Modal -->
        <div class="modal fade" id="editBusinessUnit" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBusinessUnitLabel">Update Business Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-2">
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
                            <div class="mb-2">
                                <label for="units">Classification Name</label>
                                <input id="units" type="text" class="form-control fs-10" v-model="edit.name" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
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
                            <div class="mb-2">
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
                            <div class="mb-2">
                                <label for="site">Site</label>
                                <c-select
                                    v-model="edit.site" 
                                    :options="options.site" 
                                    :placeholder="'Select Site'" 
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
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="updateUnit">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Update
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, inject, getCurrentInstance } from "vue";
import { useToast } from "primevue/usetoast";
const toast = useToast();
import TableComponent from '@/src/components/custom/TableComponent.vue';

const isLoading = ref(false);
const positions = ref({data:[]});
const options = ref({
    units : []
});

async function getPosition(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/position", { params }).then((res) => {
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
    await getPosition(urlData);
}

async function changePage(page) {
    let filterValue = filterPos.value;
    await getPosition({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterPosition = async (filter, type) => {
    
    filterPos.value[type] = filter;
    const params = {};
    params[type] = filterPos.value[type];
    
    await getPosition(params);
}

const edit = ref({});
const add = ref({});
const showModal = (type, col) => {
    if(type === 'updateUnits'){
        edit.value = {
            unittype: col.unittype,
            name: col.name,
            idhead: col.idhead,
            idunder: col.idunder,
            site: col.site,
            status: col.status,
            unitid: col.unitid
        }
        $("#editBusinessUnit").modal("show");
    }
    
    if(type === 'addPosition'){
        $("#addPosition").modal("show");
    }
}

const handleReset = () => {
    add.value = {
        position: '',
        units: null
    };
};

const addPosition = async () => {
    await axios.post('api/hr/position', add.value)
        .then((res) => {
            console.log(error);
            if (res.data.success) {
                $("#addPosition").modal("hide");
                toast.add({
                    severity: 'success', 
                    summary: 'Success', 
                    detail: 'Position Created Successfully', 
                    life: 3000
                });
                getPosition();
            }
        })
        .catch((error) => {
            showAlert('error', 'Error!', 'Please check if the position already exist.');
        });
}

const updateUnit = async () => {
    await axios.put(`api/hr/businessunit/${edit.value.unitid}`, edit.value).then((res) => {
        let filterValue = filterPos.value;
        getPosition({...filterValue}).then(() => {
            $("#editBusinessUnit").modal("hide");
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Business Unit Updated Successfully', 
                life: 3000 
            });
        })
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
                getPosition().then(() => {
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
    getPosition();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const searchModal = document.getElementById('searchFilter');
    const addModal = document.getElementById('addPosition');

    if (searchModal) {
        makeDraggable(searchModal);
    }
    if (addModal) {
        makeDraggable(addModal);
    }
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