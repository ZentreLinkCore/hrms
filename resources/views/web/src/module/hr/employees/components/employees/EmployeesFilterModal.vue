<template>
    <Modal v-model:show="showValue" dialogClass="max-w-lg">
        <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl transition-all duration-300">
            <!-- Header -->
            <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                        <i class="mdi mdi-tune-vertical text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight">
                            Filter Employees
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Refine directory by employee, position, or department</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="showValue = false"
                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-all p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800"
                >
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="px-6 py-6 space-y-5 overflow-y-auto max-h-[70vh]">
                <!-- Employee Select -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                        Specific Employee
                    </label>
                    <CSelect
                        :options="data.filter.value.employees || []"
                        v-model="search.employee"
                        placeholder="Search & select employee..."
                        clearable
                        class="w-full"
                    />
                </div>

                <!-- Position & Unit -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Position / Role
                        </label>
                        <CSelect
                            :options="data.filter.value.positions || []"
                            v-model="search.position"
                            placeholder="All Positions"
                            clearable
                            class="w-full"
                        />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Unit / Department
                        </label>
                        <CSelect
                            :options="data.filter.value.units || []"
                            v-model="search.unit"
                            placeholder="All Units"
                            clearable
                            class="w-full"
                        />
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 flex items-center justify-end gap-3">
                <button
                    type="button"
                    @click.prevent="handleReset"
                    class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl transition-all duration-200"
                >
                    <i class="mdi mdi-refresh text-base mr-1.5 text-slate-400"></i>
                    Reset Filters
                </button>
                <button
                    type="button"
                    @click.prevent="handleSearch"
                    class="inline-flex items-center justify-center px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-all duration-200 active:scale-95 cursor-pointer"
                >
                    <i class="mdi mdi-magnify text-base mr-1.5"></i>
                    Apply Filters
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed, watch } from "vue";
import { useRouter, useRoute } from "vue-router";
import Modal from "@/src/components/Modal.vue";

const router = useRouter();
const route = useRoute();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    show: {
        type: Boolean,
        required: true
    }
});

const emit = defineEmits(["update:show"]);

const showValue = computed({
    get: () => props.show,
    set: (val) => emit("update:show", val)
});

const search = ref({
    employee: "",
    position: "",
    unit: ""
});

// Sync input search values with URL params on modal open
watch(showValue, (newVal) => {
    if (newVal) {
        search.value = {
            employee: route.query.empid || "",
            position: route.query.position || "",
            unit: route.query.unit || ""
        };
    }
});

async function handleSearch() {
    const urlData = {
        empid: search.value.employee || undefined,
        position: search.value.position || undefined,
        unit: search.value.unit || undefined,
    };

    showValue.value = false;
    await props.data.fetchEmployees(urlData);

    router.replace({
        query: {
            ...route.query,
            ...urlData,
            page: 1
        }
    });
}

async function handleReset() {
    search.value = {
        employee: "",
        position: "",
        unit: ""
    };
    showValue.value = false;
    await props.data.fetchEmployees();

    router.replace({
        query: {
            search: route.query.search || undefined,
            page: 1
        }
    });
}
</script>