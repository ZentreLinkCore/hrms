<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/preference.webp" alt="" />
                        <div class="ms-x1">
                        <h4 class="mb-0 text-primary fw-bold">Preference</h4>
                        <h6 class="mb-1 text-primary">Refers to customizable settings and options available to administrators <br> for managing user accounts, system configurations, and application <br> features within a software platform.</h6>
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
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end gap-2">
                        <TooltipBtn tooltip="Create New Preference" label="Add" iconClass="fas fa-plus" @click="showModal('addPreference')"/>
                        <TooltipBtn tooltip="Print" label="Print" iconClass="fas fa-print" :onClick="() => printContent('printTable')"/>
                        <TooltipBtn tooltip="Export" label="Export" iconClass="fas fa-file-excel" :onClick="exportPreference" />
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Preference'"
                    :type="'table-bordered'"
                    :header="{ column: ['Code', 'Description', 'Remarks', 'Measure', 'Value', 'Status', 'Actions']}"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'alias', 
                            'prefname',
                            'remarks',
                            'measure',
                            'value',
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status == 1 ? 'badge-subtle-success' : 'badge-subtle-danger';
                                    let text = row.status == 1 ? 'Active' : 'Inactive';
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
                                        action: (col) => showModal('updatePreference', col)
                                    },
                                    { 
                                        label: 'Delete', 
                                        icon: 'fas fa-trash-alt', 
                                        class: 'btn-danger', 
                                        action: (row) => deleteRowType(row.prefid)
                                    }
                                ]
                            }
                        ]
                    }"
                    :data="preference"
                    :highlight="filterPref.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterPreference(filter, type)">
                </table-component>
            </div>
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="addPreference" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10 draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Preference</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Code</label>
                                <input id="code" type="text" class="form-control fs-10" placeholder="Enter Code" v-model="add.code" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Description</label>
                                <input id="description" type="text" class="form-control fs-10" placeholder="Enter Description" v-model="add.description" />
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="mb-2">
                                <label>Remarks</label>
                                <input id="remarks" type="text" class="form-control fs-10" placeholder="Enter Remarks" v-model="add.remarks" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Measure</label>
                                <c-select
                                    v-model="add.measure"
                                    :options="options.measure" 
                                    :placeholder="'Select Measure'"
                                    searchable 
                                />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Value</label>
                                <input id="value" type="text" class="form-control fs-10" placeholder="Enter Value" v-model="add.value" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="addPreference">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Save
                    </button>
                </div>
                </div>
            </div>
        </div>
        
         <!-- Update Modal -->
        <div class="modal fade" id="editPreference" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title" id="editPreferenceLabel">Update Preference</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="code">Code</label>
                                <input id="code" type="text" class="form-control fs-10" placeholder="Enter Code" v-model="edit.code" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="description">Description</label>
                                <input id="description" type="text" class="form-control fs-10" placeholder="Enter Description" v-model="edit.description" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="remarks">Remarks</label>
                                <input id="remarks" type="text" class="form-control fs-10" placeholder="Enter Remarks" v-model="edit.remarks" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="measure">Measure</label>
                                <c-select
                                    v-model="edit.measure"
                                    :options="options.measure" 
                                    :placeholder="'Select Measure'" 
                                    searchable
                                />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="value">Value</label>
                                <input id="value" type="text" class="form-control fs-10" placeholder="Enter Value" v-model="edit.value" />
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
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="updatePreference">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Update
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Preferences
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Remarks</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Measure</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="pr in preference.data" :key="pr.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pr.alias }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pr.prefname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pr.remarks }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pr.measure }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ pr.value }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, inject, getCurrentInstance } from "vue";
import { useToast } from "primevue/usetoast";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import TooltipBtn from '@/src/components/custom/TooltipButtonComponent.vue';
const toast = useToast();

const isLoading = ref(false);
const preference = ref({data:[]});
const options = ref({
    measure : []
});

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportPreference = () => proxy.$exportTable("printTable", "Preferences.xlsx", "preference");

async function getPreference(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/admin/preference", { params }).then((res) => {
        preference.value = res.data.preference;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterPref = ref({});

async function updateEntries(entries) {
    let filterValue = filterPref.value;
    const urlData = { entries , ...filterValue };
    await getPreference(urlData);
}

async function changePage(page) {
    let filterValue = filterPref.value;
    await getPreference({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterPreference = async (filter, type) => {
    
    filterPref.value[type] = filter;
    const params = {};
    params[type] = filterPref.value[type];
    
    await getPreference(params);
}

const edit = ref({});
const add = ref({});
const showModal = (type, col) => {
    if(type === 'updatePreference'){
        edit.value = {
            code: col.alias,
            description: col.prefname,
            remarks: col.remarks,
            measure: col.idmeasure,
            value: col.value,
            status: col.status,
            prefid: col.prefid
        }
        $("#editPreference").modal("show");
    }
    
    if(type === 'addPreference'){
        $("#addPreference").modal("show");
    }
}

const handleReset = () => {
    add.value = {
        code: '',
        description: '',
        remarks: '',
        measure: null,
        value: ''
    };
};

const addPreference = async () => {
    await axios.post('api/admin/preference', add.value)
        .then((res) => {
            if (res.data.success) {
                $("#addPreference").modal("hide");
                toast.add({
                    severity: 'success', 
                    summary: 'Success', 
                    detail: 'Preference Created Successfully', 
                    life: 3000
                });
                getPreference();
                handleReset();
            }
        })
        .catch((error) => {
            const errorMsg = error.original.response.data.message;
            showAlert('warning', 'Warning!', errorMsg);
        });
}

const updatePreference = async () => {
    axios.put(`api/admin/preference/${edit.value.prefid}`, edit.value)
        .then(() => {
            let filterValue = filterPref.value;
            return getPreference({ ...filterValue });
        })
        .then(() => {
            $("#editPreference").modal("hide");
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Preference Updated Successfully', 
                life: 3000 
            });
        })
        .catch((error) => {
            const errorMsg = error.original.response.data.message;
            showAlert('warning', 'Warning!', errorMsg);
        });
};

const deleteRowType = async (id) => {
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Preference?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete(`api/admin/preference/${id}`).then((res) => {
                getPreference().then(() => {
                    showAlert('success', 'Deleted!', 'Preference Deleted Successfully');
                })
            });
        }
    });
}

onMounted(async () => {
    getPreference();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['addPreference', 'editPreference', 'previewModal'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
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