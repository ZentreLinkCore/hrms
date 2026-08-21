<template>
    <Modal :show="show" @update:show="$emit('update:show', $event)" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
            <h5 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-1.5">
                <i class="mdi mdi-plus-box text-teal-650"></i>
                Add Preference
            </h5>
            <button type="button" @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-650 transition-colors cursor-pointer">
                <i class="mdi mdi-close text-lg"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="p-5 space-y-4 bg-white dark:bg-slate-900">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Code -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Code *</label>
                    <input type="text"
                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm font-bold"
                        :value="add.code"
                        @input="updateAdd('code', $event.target.value)"
                        placeholder="Enter Code"
                    />
                </div>
                <!-- Name -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Name *</label>
                    <input type="text"
                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm"
                        :value="add.name"
                        @input="updateAdd('name', $event.target.value)"
                        placeholder="Enter Name"
                    />
                </div>
                <!-- Remarks -->
                <div class="sm:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Remarks</label>
                    <input type="text"
                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm"
                        :value="add.remarks"
                        @input="updateAdd('remarks', $event.target.value)"
                        placeholder="Enter Remarks"
                    />
                </div>
                <!-- Measure -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Measure *</label>
                    <CSelect 
                        :options="filterOptions.measure" 
                        :modelValue="add.measure"
                        @update:modelValue="updateAdd('measure', $event)"
                        placeholder="Select Measure" 
                    />
                </div>
                <!-- Value -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Value *</label>
                    <input type="text"
                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm font-semibold"
                        :value="add.value"
                        @input="updateAdd('value', $event.target.value)"
                        placeholder="Enter Value"
                    />
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800/80 flex justify-end gap-2 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" @click="$emit('update:show', false)">
                Cancel
            </button>
            <button type="button" class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" @click="$emit('save')">
                Add Preference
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
    add: {
        type: Object,
        required: true
    },
    filterOptions: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(["update:show", "save"]);

function updateAdd(key, val) {
    props.add[key] = val;
}
</script>
