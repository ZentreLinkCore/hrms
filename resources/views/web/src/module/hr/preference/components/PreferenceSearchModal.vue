<template>
    <Modal :show="show" @update:show="$emit('update:show', $event)" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
            <h5 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-1.5">
                <i class="mdi mdi-magnify text-teal-600"></i>
                Search Preferences
            </h5>
            <button type="button" @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-650 transition-colors cursor-pointer">
                <i class="mdi mdi-close text-lg"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="p-5 space-y-4 bg-white dark:bg-slate-900">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Description Keyword</label>
                    <input type="text"
                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm"
                        :value="filter.description"
                        @input="updateFilter('description', $event.target.value)"
                        placeholder="Enter Description"
                    />
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Code</label>
                    <input type="text"
                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm font-semibold"
                        :value="filter.code"
                        @input="updateFilter('code', $event.target.value)"
                        placeholder="Enter Code"
                    />
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Measure</label>
                    <CSelect 
                        :options="filterOptions.measure" 
                        :modelValue="filter.measure"
                        @update:modelValue="updateFilter('measure', $event)"
                        placeholder="Select Measure" 
                    />
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status</label>
                    <CSelect 
                        id="search-status" 
                        :modelValue="filter.status"
                        @update:modelValue="updateFilter('status', $event)"
                        :options="[
                            {value: 0, label: 'Disable'}, 
                            {value: 1, label: 'Active'}
                        ]" 
                        :placeholder="'Select Status'"
                    />
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800/80 flex justify-between gap-4 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" class="px-4 py-2 text-xs font-bold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" @click="$emit('reset')">
                Reset Filters
            </button>
            <button type="button" class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" @click="$emit('search')">
                Search
            </button>
        </div>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    filter: {
        type: Object,
        required: true
    },
    filterOptions: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(["update:show", "search", "reset"]);

function updateFilter(key, val) {
    props.filter[key] = val;
}
</script>
