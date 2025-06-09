<template>
    <div class="page-content">
        <Toast />

        <!-- Header Card -->
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <img class="img-fluid" src="/public/assets/images/illustrations/reports-greeting.png" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">
                                Timesheet <span class="text-info fw-medium">Details</span>
                            </h4>
                            <h6 class="mb-1 text-primary">
                                View and manage detailed records of employee working hours, attendance, and time
                                entries.
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timesheet Card -->
        <div class="card fs-10">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="me-3">Employees <span class="d-none d-sm-inline-block">(100)</span></span>
                        <span class="me-2">Status <span
                                class="badge rounded-pill badge-subtle-success">Active</span></span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <period-component
                            :data="{ period: pendingApprovals.period, selectedCutoffPeriod: selectedCutoffPeriod }"
                            @periodChanged="getApprovalRequest" />
                    </div>
                </div>
            </div>

            <!-- Table Body -->
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Member</th>
                            <th>Mon</th>
                            <th>Tue</th>
                            <th>Wed</th>
                            <th>Thu</th>
                            <th>Fri</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Main Row -->
                        <tr @click="toggleExpand('steve')" class="employee-row" style="cursor: pointer;">
                            <td>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2">
                                            <i
                                                :class="expandedRows.includes('steve') ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"
                                                style="font-size: 1rem;"
                                            ></i>
                                        </span>
                                        <div class="profile d-flex align-items-center">
                                            <img src="/public/assets/images/default.webp" class="rounded-circle me-2" style="width: 30px; height: 30px;" />
                                            <div>
                                                <strong>Steve Thomas</strong><br />
                                                <small>Senior Developer</small>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="badge bg-warning text-dark ms-3">Partial</span>
                                </div>
                            </td>
                            <td>7h 05m</td>
                            <td>8h 21m</td>
                            <td>7h 43m</td>
                            <td>3h 20m</td>
                            <td>7h 38m</td>
                            <td><strong>34h 47m</strong></td>
                        </tr>

                        <!-- Expanded Rows -->
                        <tr v-show="expandedRows.includes('steve')">
                            <td>App Setup - Alpha Project</td>
                            <td>7h 25m</td>
                            <td>9h 21m</td>
                            <td>24h 43m</td>
                            <td>3h 20m</td>
                            <td>7h 38m</td>
                            <td><strong>34h 47m</strong></td>
                        </tr>
                        <tr v-show="expandedRows.includes('steve')">
                            <td>App Setup - Alpha Project 1</td>
                            <td>7h 05m</td>
                            <td>8h 21m</td>
                            <td>7h 43m</td>
                            <td>3h 20m</td>
                            <td>7h 38m</td>
                            <td><strong>34h 47m</strong></td>
                        </tr>
                        <tr v-show="expandedRows.includes('steve')">
                            <td>App Setup - Alpha Project 2</td>
                            <td>7h 05m</td>
                            <td>8h 21m</td>
                            <td>7h 43m</td>
                            <td>3h 20m</td>
                            <td>7h 38m</td>
                            <td><strong>34h 47m</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { useToast } from "primevue/usetoast";
import PeriodComponent from '@/src/components/custom/PeriodComponent.vue';

const toast = useToast();
const entriesPerPage = ref('10');
const pendingApprovals = ref([]);
const selectedCutoffPeriod = ref([]);
const expandedRows = ref([]);

function toggleExpand(rowId) {
    const index = expandedRows.value.indexOf(rowId);
    if (index > -1) {
        expandedRows.value.splice(index, 1);
    } else {
        expandedRows.value.push(rowId);
    }
}
</script>