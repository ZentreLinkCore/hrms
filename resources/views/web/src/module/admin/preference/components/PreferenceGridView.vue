<template>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <!-- Empty state -->
        <div v-if="preferences.length === 0" class="col-span-full py-16 text-center text-sm text-slate-500 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
            <i class="mdi mdi-tune-vertical text-3xl text-slate-300 dark:text-slate-600 mb-2 block"></i>
            No preferences found matching the criteria.
        </div>

        <article
            v-else
            v-for="p in preferences"
            :key="p.id"
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col transition-all hover:shadow-md"
        >
            <!-- Card Header -->
            <div class="p-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/10">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <!-- Code (Alias) -->
                        <div v-if="edit.id !== p.id" class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-teal-50 dark:bg-teal-950/20 text-teal-650 dark:text-teal-400 border border-teal-100/50 dark:border-teal-900/30">
                            {{ p.alias }}
                        </div>
                        <div v-else class="mb-2">
                            <label class="block text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Code</label>
                            <input type="text"
                                class="w-full px-2.5 py-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-950 dark:text-white focus:bg-white focus:border-teal-500 transition-all shadow-sm"
                                v-model="edit.code"
                            />
                        </div>

                        <!-- Title/Description -->
                        <h3 v-if="edit.id !== p.id" class="text-sm font-bold text-slate-800 dark:text-slate-250 mt-1.5 truncate" :title="p.prefname">
                            {{ p.prefname }}
                        </h3>
                        <div v-else class="mb-2">
                            <label class="block text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Description</label>
                            <input type="text"
                                class="w-full px-2.5 py-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-800 dark:text-slate-200 focus:bg-white focus:border-teal-500 transition-all shadow-sm"
                                v-model="edit.name"
                            />
                        </div>
                    </div>

                    <!-- Status Indicator -->
                    <div v-if="edit.id !== p.id" class="shrink-0">
                        <span :class="[
                            'px-2 py-0.5 rounded-full text-[9px] font-bold uppercase border',
                            p.status === 'Active'
                                ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30'
                                : 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border-rose-100/50 dark:border-rose-900/30'
                        ]">
                            {{ p.status }}
                        </span>
                    </div>
                    <div v-else class="shrink-0 w-28">
                        <label class="block text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status</label>
                        <CSelect 
                            id="status-grid" 
                            v-model="edit.status"
                            :options="[
                                {value: 0, label: 'Disable'}, 
                                {value: 1, label: 'Active'}
                            ]" 
                            :placeholder="'Select Status'"
                        />
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-4 flex-1 space-y-3 flex flex-col justify-between">
                <div>
                    <!-- Remarks -->
                    <label class="block text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">Remarks</label>
                    <p v-if="edit.id !== p.id" class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                        {{ p.remarks || 'No remarks specified' }}
                    </p>
                    <div v-else class="mb-3">
                        <input type="text"
                            class="w-full px-2.5 py-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-300 focus:bg-white focus:border-teal-500 transition-all shadow-sm"
                            v-model="edit.remarks"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/20 dark:bg-slate-900/5 p-2 rounded-lg">
                    <!-- Measure -->
                    <div>
                        <span class="block text-[9px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider mb-0.5">Measure</span>
                        <div v-if="edit.id !== p.id" class="text-xs font-semibold text-slate-700 dark:text-slate-350 truncate">
                            {{ p.measure || '—' }}
                        </div>
                        <div v-else>
                            <CSelect 
                                id="measure-grid" 
                                :options="filterOptions.measure" 
                                v-model="edit.measure" 
                                :placeholder="'Select'"
                            />
                        </div>
                    </div>

                    <!-- Value -->
                    <div>
                        <span class="block text-[9px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider mb-0.5">Value</span>
                        <div v-if="edit.id !== p.id" class="text-xs font-bold text-slate-800 dark:text-white truncate">
                            {{ p.value }}
                        </div>
                        <div v-else>
                            <input type="text"
                                class="w-full px-2.5 py-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-900 dark:text-white focus:bg-white focus:border-teal-500 transition-all shadow-sm"
                                v-model="edit.value"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20 flex items-center justify-end gap-2">
                <template v-if="edit.id === p.id">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer shadow-sm"
                        @click="$emit('cancel')"
                    >
                        <i class="mdi mdi-close text-xs"></i>
                        <span>Cancel</span>
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-550 hover:bg-emerald-600 text-white border border-emerald-600 transition-all cursor-pointer shadow-sm bg-emerald-600"
                        @click="$emit('save')"
                    >
                        <i class="mdi mdi-check text-xs"></i>
                        <span>Save</span>
                    </button>
                </template>
                <template v-else>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-650 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all cursor-pointer shadow-sm"
                        @click="$emit('edit', p)"
                    >
                        <i class="mdi mdi-pencil text-xs"></i>
                        <span>Edit</span>
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer shadow-sm"
                        @click="$emit('delete', p)"
                    >
                        <i class="mdi mdi-delete text-xs"></i>
                        <span>Delete</span>
                    </button>
                </template>
            </div>
        </article>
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
