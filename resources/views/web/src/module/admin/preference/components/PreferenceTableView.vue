<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full border-collapse text-left text-xs min-w-[900px]">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-550 uppercase tracking-wider font-black">
                        <th class="px-6 py-3.5 whitespace-nowrap w-36">Code</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Description</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Remarks</th>
                        <th class="px-6 py-3.5 whitespace-nowrap w-44">Measure</th>
                        <th class="px-6 py-3.5 whitespace-nowrap w-36">Value</th>
                        <th class="px-6 py-3.5 text-center whitespace-nowrap w-32">Status</th>
                        <th class="px-6 py-3.5 text-center whitespace-nowrap w-28">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-if="preferences.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="mdi mdi-tune-vertical text-3xl text-slate-300 dark:text-slate-600"></i>
                                <span>No preferences found matching the criteria.</span>
                            </div>
                        </td>
                    </tr>
                    <tr v-else v-for="p in preferences" :key="p.id"
                        class="hover:bg-slate-50/60 dark:hover:bg-slate-700/20 transition-colors">
                        
                        <!-- Code Column -->
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-slate-900 dark:text-white">
                            <div v-if="edit.id !== p.id">{{ p.alias }}</div>
                            <div v-else>
                                <input type="text" 
                                    class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm font-semibold" 
                                    v-model="edit.code" 
                                />
                            </div>
                        </td>
                        
                        <!-- Description Column -->
                        <td class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">
                            <div v-if="edit.id !== p.id">{{ p.prefname }}</div>
                            <div v-else>
                                <input type="text" 
                                    class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" 
                                    v-model="edit.name" 
                                />
                            </div>
                        </td>
                        
                        <!-- Remarks Column -->
                        <td class="px-6 py-4 text-slate-500 dark:text-slate-400">
                            <div v-if="edit.id !== p.id">{{ p.remarks || '-' }}</div>
                            <div v-else>
                                <input type="text" 
                                    class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" 
                                    v-model="edit.remarks" 
                                />
                            </div>
                        </td>
                        
                        <!-- Measure Column -->
                        <td class="px-6 py-4 whitespace-nowrap text-slate-600 dark:text-slate-400">
                            <div v-if="edit.id !== p.id">{{ p.measure || '-' }}</div>
                            <div v-else class="w-full min-w-[140px]">
                                <CSelect 
                                    id="measure" 
                                    :options="filterOptions.measure" 
                                    v-model="edit.measure" 
                                    :placeholder="'Select Measure'"
                                />
                            </div>
                        </td>
                        
                        <!-- Value Column -->
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-800 dark:text-slate-300">
                            <div v-if="edit.id !== p.id">{{ p.value }}</div>
                            <div v-else>
                                <input type="text" 
                                    class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm font-semibold" 
                                    v-model="edit.value" 
                                />
                            </div>
                        </td>
                        
                        <!-- Status Column -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div v-if="edit.id !== p.id">
                                <span :class="[
                                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border',
                                    p.status === 'Active' 
                                        ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30'
                                        : 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border-rose-100/50 dark:border-rose-900/30'
                                ]">
                                    {{ p.status }}
                                </span>
                            </div>
                            <div v-else class="w-full min-w-[110px]">
                                <CSelect 
                                    id="status" 
                                    v-model="edit.status"
                                    :options="[
                                        {value: 0, label: 'Disable'}, 
                                        {value: 1, label: 'Active'}
                                    ]" 
                                    :placeholder="'Select Status'"
                                />
                            </div>
                        </td>
                        
                        <!-- Actions Column -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                <template v-if="edit.id === p.id">
                                    <!-- Save inline edit -->
                                    <button @click="$emit('save')"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30 hover:bg-emerald-100 dark:hover:bg-emerald-950/40 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Save">
                                        <i class="mdi mdi-check text-xs"></i>
                                    </button>
                                    <!-- Cancel inline edit -->
                                    <button @click="$emit('cancel')"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border border-rose-100/50 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Cancel">
                                        <i class="mdi mdi-close text-xs"></i>
                                    </button>
                                </template>
                                <template v-else>
                                    <!-- Trigger inline edit -->
                                    <button @click="$emit('edit', p)"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-650 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Edit">
                                        <i class="mdi mdi-pencil text-xs"></i>
                                    </button>
                                    <!-- Delete preference -->
                                    <button @click="$emit('delete', p)"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border border-rose-100/50 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Delete">
                                        <i class="mdi mdi-delete text-xs"></i>
                                    </button>
                                </template>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
defineProps({
    preferences: {
        type: Array,
        required: true
    },
    edit: {
        type: Object,
        required: true
    },
    filterOptions: {
        type: Object,
        required: true
    }
});

defineEmits(["edit", "cancel", "save", "delete"]);
</script>
