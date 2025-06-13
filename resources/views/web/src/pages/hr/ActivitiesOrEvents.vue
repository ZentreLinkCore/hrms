<style lang="scss">
@use '/public/assets/scss/hr/activity_or_event.scss';
</style>

<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/hr_events.webp" alt="" />
                        <div class="ms-x1">
                        <h4 class="mb-0 text-primary fw-bold">Activities <span class="text-info fw-medium">or Events</span></h4>
                        <h6 class="mb-1 text-primary">Organized gatherings or initiatives for team building,
                            <br>professional development, and community engagement,
                            <br>such as training sessions and social events.</h6>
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
                        <TooltipBtn tooltip="Create New Position" label="Add" iconClass="fas fa-plus" @click="showModal('addActorEvents')"/>
                        <TooltipBtn tooltip="Filter" label="Add" iconClass="fas fa-search" @click="showModal('filterActorEvents')"/>
                    </div>
                </div>
            </div>
            <div class="card-body bg-body-tertiary">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4" v-for="ae in data.data" :key="ae.id">
                        <div class="d-flex rounded p-3 h-100 shadow-sm">
                            <div class="text-center me-3 calendar">
                                <div class="bg-danger text-white text-uppercase fw-bold calendar-month" style="font-size: 0.75rem;">
                                {{ formatMonth(ae.start_date) }}
                                </div>
                                <div class="border mt-1 px-2 py-1 fw-bold calendar-days" style="font-size: 1.2rem;">
                                {{ formatDay(ae.start_date) }}
                                </div>
                            </div>

                            <div class="flex-grow-2">
                                <h6 class="fw-bold text-primary mb-1 event-title" @click="showModal('details', ae)">{{ truncateFilename(ae.title) }}</h6>
                                <p class="text-muted mb-1 small event-organized" v-if="ae.organizer">Organized by {{ ae.organizer }}</p>
                                <p class="mb-1 small event-organized event-info" v-if="ae.start_date || ae.end_date">
                                    <strong>Duration:</strong> {{ ae.start_date ? format(new Date(ae.start_date), 'MMMM d, yyyy') : 'N/A' }} to {{ ae.end_date ? format(new Date(ae.end_date), 'MMMM d, yyyy') : 'N/A' }}
                                </p>
                                <p class="mb-1 small event-organized event-info" v-if="ae.location"><strong>Location:</strong> {{ (ae.location) }}</p>

                                <a
                                    v-if="ae.file"
                                    class="badge bg-success text-white mt-1 event-info"
                                    :href="getFilePath(ae.file)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :download="ae.file"
                                    title="Download File"
                                    >
                                    {{ truncateFilename(ae.file) }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <Pagination :data="{ from: data.from, to: data.to, total: data.total }"
                :currentPage="data.current_page || 1" :totalPages="data.last_page || 1" :limit="3"
                :isLoading="isLoading" @page-changed="changePage" />
            </div>
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="addActorEvents" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10 draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Activity/Events</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="addActorEvents" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-2">
                                    <label>Title</label>
                                    <input id="title" type="text" class="form-control fs-10" placeholder="Enter Title" v-model="add.title" />
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-2">
                                    <label>Description</label>
                                    <textarea id="description" type="text" class="form-control fs-10" placeholder="Enter Description" v-model="add.description" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-2">
                                    <label>Start Date</label>
                                    <v-date-picker
                                        v-model:value="add.start_date"
                                        valueType="format"
                                        format="YYYY-MM-DD"
                                        inputClass="inline-bottom"
                                        :placeholder="'Select Start Date'"
                                    ></v-date-picker>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-2">
                                    <label>End Date</label>
                                    <v-date-picker
                                        v-model:value="add.end_date"
                                        valueType="format"
                                        format="YYYY-MM-DD"
                                        inputClass="inline-bottom"
                                        :placeholder="'Select End Date'"
                                    ></v-date-picker>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-2">
                                    <label>Time Start</label>
                                    <v-date-picker
                                        v-model:value="add.time_start"
                                        format="hh:mm a"
                                        value-type="format"
                                        type="time"
                                        inputClass="inline-bottom"
                                        :placeholder="'Select Start Time'"
                                    ></v-date-picker>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-2">
                                    <label>Organizer</label>
                                    <input id="organizer" type="text" class="form-control fs-10" placeholder="Enter Organizer" v-model="add.organizer" />
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-2">
                                    <label>Location</label>
                                    <input id="location" type="text" class="form-control fs-10" placeholder="Enter Location" v-model="add.location" />
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-2">
                                    <label>File</label>
                                    <input
                                        id="file"
                                        type="file"
                                        class="form-control fs-10 dropify"
                                        placeholder="Enter File"
                                        @change="handleFileChange"
                                        ref="fileInput"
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
                    <button class="btn btn-success me-1 mb-1" type="button" @click="addActorEvents">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Save
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Modal Details -->
        <div class="modal fade" id="modalDetails" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title">Event Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <h5 style="text-align: center;">Title</h5>
                    <div v-if="!isEditMode">
                        <p class="fs-10" style="text-align: center;">{{ view.title }}</p>
                    </div>
                    <div v-else>
                        <input class="form-control" v-model="editView.title" />
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Description:</p>
                            <div v-if="!isEditMode">
                                <p class="m-0" v-html="view.description || 'N/A'"></p>
                            </div>
                            <div v-else>
                                <textarea class="form-control" v-model="editView.description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Time Start:</p>
                            <div v-if="!isEditMode">
                                <p class="m-0" v-html="view.formatted_time_start || 'N/A'"></p>
                            </div>
                            <div v-else>
                                <input type="text" class="form-control" v-model="editView.time_start" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Duration:</p>
                            <div v-if="!isEditMode">
                                <p class="m-0">{{ view.start_date ? format(new Date(view.start_date), 'MMMM d, yyyy') : 'N/A' }} to {{ view.end_date ? format(new Date(view.end_date), 'MMMM d, yyyy') : 'N/A' }}</p>
                            </div>
                            <div v-else>
                                <v-date-picker
                                    v-model:value="editView.start_date"
                                    valueType="format"
                                    format="YYYY-MM-DD"
                                    inputClass="inline-bottom"
                                ></v-date-picker>
                                <v-date-picker
                                    v-model:value="editView.end_date"
                                    valueType="format"
                                    format="YYYY-MM-DD"
                                    inputClass="inline-bottom"
                                ></v-date-picker>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Organizer:</p>
                            <div v-if="!isEditMode">
                                <p class="m-0">{{ view.organizer }}</p>
                            </div>
                            <div v-else>
                                <input class="form-control" v-model="editView.organizer" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold m-0">Prepared By:</p>
                            <div>
                                <p class="m-0">{{ view.prepared_by }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">Location:</p>
                            <div v-if="!isEditMode">
                                <p class="m-0">{{ view.location }}</p>
                            </div>
                            <div v-else>
                                <input class="form-control" v-model="editView.location" />
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="fw-bold m-0">File:</p>
                            <div v-if="!isEditMode">
                                <a
                                    class="badge text-white mt-1 event-info"
                                    :href="getFilePath(view.file)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :download="view.file"
                                    title="Download File"
                                    >
                                    {{ view.file }}
                                </a>
                            </div>
                            <div v-else>
                                <input
                                        id="file"
                                        type="file"
                                        class="form-control fs-10 dropify"
                                        @change="handleEditFileChange"
                                        ref="fileInput"
                                    />
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                            <span class="fa fa-cancel" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Close</span>
                        </button>
                        <div class="d-flex">
                            <template v-if="!isEditMode">
                                <button class="btn btn-primary me-2 mb-1" type="button" @click="handleUpdateClick">
                                    <span class="fa fa-edit" data-fa-transform="shrink-3"></span>
                                    <span class="ms-1">Update</span>
                                </button>
                                <button class="btn btn-danger mb-1" type="button" data-bs-dismiss="modal" @click="deleteRowType(view.id)">
                                    <span class="fa fa-trash-alt" data-fa-transform="shrink-3"></span>
                                    <span class="ms-1">Delete</span>
                                </button>
                            </template>
                            <template v-else>
                                <button class="btn btn-success me-2 mb-1" type="button" @click="handleSaveEdit">
                                    <span class="fa fa-save" data-fa-transform="shrink-3"></span>
                                    <span class="ms-1">Save</span>
                                </button>
                                <button class="btn btn-secondary mb-1" type="button" @click="handleCancelEdit">
                                    <span class="fa fa-times" data-fa-transform="shrink-3"></span>
                                    <span class="ms-1">Cancel</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Modal -->
        <div class="modal fade" id="filterActorEvents" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10 draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Activity/Events</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mb-2">
                                <input id="keyword" type="text" class="form-control fs-10" placeholder="Enter Keyword" v-model="filter.search" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <v-date-picker
                                    v-model:value="filter.start_date"
                                    valueType="format"
                                    format="YYYY-MM-DD"
                                    inputClass="inline-bottom"
                                    :placeholder="'Select Start Date'"
                                ></v-date-picker>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <v-date-picker
                                    v-model:value="filter.end_date"
                                    valueType="format"
                                    format="YYYY-MM-DD"
                                    inputClass="inline-bottom"
                                    :placeholder="'Select End Date'"
                                ></v-date-picker>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" @click="handleReset">
                        <span class="fas fa-refresh me-1" data-fa-transform="shrink-3"></span>Reset
                    </button>
                    <button class="btn btn-primary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="filterActorEvents">
                        <span class="fas fa-search me-1" data-fa-transform="shrink-3"></span>Search
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, getCurrentInstance, computed, watch, nextTick } from "vue";
import { useToast } from "primevue/usetoast";
import TooltipBtn from '@/src/components/custom/TooltipButtonComponent.vue';
const toast = useToast();
import { format } from 'date-fns';
import 'dropify/dist/css/dropify.min.css';
import Dropify from 'dropify/dist/js/dropify.min.js';

const isLoading = ref(false);
const data = ref({data:[]});

const props = defineProps({
  data: Object,
  isLoading: Boolean,
});

async function getActivityorEvents(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/activityorEvent", { params }).then((res) => {
        data.value = res.data.activities_events;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterActEvents = ref({});

async function updateEntries(entries) {
  await getActivityorEvents({
    ...filter.value,
    entries,
    page: 1,
  });
}

async function changePage(page) {
  await getActivityorEvents({
    ...filter.value,
    entries: entriesPerPage.value,
    page,
  });
}

const filter = ref({
  search: '',
  start_date: '',
  end_date: ''
});

const filterActorEvents = async () => {
  await getActivityorEvents({
    ...filter.value,
    entries: entriesPerPage.value,
    page: 1,
  });
};

const view = ref({});

const isEditMode = ref(false);
const editView = ref({});

const fileInput = ref(null);

const showModal = (type, col) => {
    if(type === 'addActorEvents'){
        $("#addActorEvents").modal("show");
        nextTick(() => {
            if (fileInput.value) {
                $(fileInput.value).dropify();
            }
        });
    }

    if (type === 'details') {
        $("#modalDetails").modal("show");
        view.value = col;
        editView.value = { ...col };
        isEditMode.value = false;
    }

    if(type === 'filterActorEvents'){
        $("#filterActorEvents").modal("show");
    }
}

watch(isEditMode, async (val) => {
    if (val) {
        await nextTick();
        if (fileInput.value) {
            if ($(fileInput.value).data('dropify')) {
                $(fileInput.value).dropify('destroy');
            }
            $(fileInput.value).dropify();
        }
    }
});

const editFile = ref(null);

const handleEditFileChange = (event) => {
    const file = event.target.files[0];
    editFile.value = file;
    editView.value.file = file;
};

const handleUpdateClick = () => {
    isEditMode.value = true;
};

const handleCancelEdit = () => {
    isEditMode.value = false;
    editView.value = { ...view.value };
};

const handleReset = () => {
    add.value = {
        title: '',
        description: '',
        start_date: '',
        end_date: '',
        time_start: '',
        organizer: '',
        location: ''
    };

    filter.value = { search: '', start_date: '', end_date: '' };
    getActivityorEvents({ entries: entriesPerPage.value, page: 1 })
};

const add = ref({});

const handleFileChange = (event) => {
    const file = event.target.files[0];
    add.value.file = file;
};

const addActorEvents = async () => {
    const formData = new FormData();
    
    for (const key in add.value) {
        formData.append(key, add.value[key]);
    }

    if (file.value) {
        formData.append('file', file.value);
    }

    await axios.post('api/hr/activityorEvent', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
    })
    .then((res) => {
        if (res.data.success) {
            $("#addActorEvents").modal("hide");
            toast.add({
                severity: 'success', 
                summary: 'Success', 
                detail: 'Activity/Events Created Successfully', 
                life: 3000
            });
            handleReset();

            getActivityorEvents();
        }
    })
    .catch((error) => {
        const errorMsg = error.original.response.data.message;
        showAlert('warning', 'Warning!', errorMsg);
    });
}

const handleSaveEdit = async () => {
    const formData = new FormData();
    for (const key in editView.value) {
        if (key === 'file' && !editFile.value) continue;
        formData.append(key, editView.value[key]);
    }
    if (editFile.value) {
        formData.append('file', editFile.value);
    }
    await axios.post(`api/hr/activityorEvent/${editView.value.id}?_method=PUT`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
    })
        .then(res => {
            view.value = { ...editView.value };
            isEditMode.value = false;
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: 'Event Updated Successfully',
                life: 3000,
            });
            getActivityorEvents();
        })
        .catch(error => {
            const errorMsg = error.response?.data?.message ?? 'Update failed';
            showAlert('warning', 'Warning!', errorMsg);
        });
};

const deleteRowType = async (id) => {
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Activity/Event?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete(`api/hr/activityorEvent/${id}`).then((res) => {
                getActivityorEvents().then(() => {
                    showAlert('success', 'Deleted!', 'Activity/Event Deleted Successfully');
                })
            });
        }
    });
}

const getFilePath = (filename) => {
  return `/assets/documents/activity_events/${filename}`
};

onMounted(async () => {
    getActivityorEvents();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['addActorEvents', 'modalDetails', 'filterActorEvents'];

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

function formatMonth(dateStr) {
  const date = new Date(dateStr)
  return date.toLocaleString('default', { month: 'short' })
}

function formatDay(dateStr) {
  const date = new Date(dateStr)
  return date.getDate()
}

function truncateFilename(filename, maxLength = 25) {
  const dotIndex = filename.lastIndexOf('.');
  if (dotIndex === -1) return filename;

  const name = filename.substring(0, dotIndex);
  const ext = filename.substring(dotIndex);

  return name.length > maxLength
    ? name.substring(0, maxLength) + '...' + ext
    : filename;
}

</script>