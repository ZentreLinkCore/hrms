<template>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <article
            v-for="emp in employees"
            :key="emp.id"
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-2xs overflow-hidden flex flex-col hover:shadow-md transition-shadow"
        >
            <!-- Card Header: Employee Info -->
            <div class="p-4 border-b border-slate-100 dark:border-slate-700/70 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="flex items-center gap-3">
                    <div class="relative shrink-0">
                        <div
                            v-if="hasCustomProfile(emp.profile)"
                            class="w-11 h-11 rounded-xl ring-2 ring-white dark:ring-slate-700 shadow-2xs overflow-hidden"
                        >
                            <img
                                :src="getProfileImage(emp.profile)"
                                alt="Employee Avatar"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <div
                            v-else
                            class="w-11 h-11 rounded-xl bg-linear-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-sm shrink-0 shadow-2xs"
                        >
                            {{ getInitials(emp.fullname) || 'EM' }}
                        </div>
                        <span
                            class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full border-2 border-white dark:border-slate-800"
                            :class="emp.status === 1 ? 'bg-emerald-500' : 'bg-slate-400'"
                        ></span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-mono font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider truncate" v-html="highlight(emp.empid)"></p>
                        <h3 class="text-xs font-bold text-slate-900 dark:text-white truncate" v-html="highlight(emp.fullname)"></h3>
                        <p class="text-[10px] text-slate-400 truncate mt-0.5">{{ emp.department || 'General' }}</p>
                    </div>

                    <StatusBadge
                        :status="emp.status === 1 ? 'active' : 'inactive'"
                        :custom-label="emp.status === 1 ? 'Active' : 'Inactive'"
                    />
                </div>
            </div>

            <!-- Card Body: Sick Leave Items -->
            <div class="divide-y divide-slate-100 dark:divide-slate-700/60 flex-1">
                <div
                    v-for="sl in emp.sickleaves"
                    :key="sl.id"
                    class="p-4 flex items-center justify-between gap-3 hover:bg-slate-50/80 dark:hover:bg-slate-700/20 transition-colors cursor-pointer group"
                    @click="$emit('select', sl)"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-bold text-slate-900 dark:text-white truncate" v-html="highlight(sl.date_formatted)"></p>
                            <span class="text-[10px] font-bold text-slate-400 font-mono">({{ sl.days }}d)</span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-2 leading-relaxed" v-html="highlight(sl.remarks || 'No reason specified')"></p>
                        <div class="flex items-center gap-2 text-[10px] text-slate-400 font-mono mt-1.5">
                            <span>{{ sl.docnumber }}</span>
                            <span>&bull;</span>
                            <span>{{ sl.leavetype }}</span>
                            <span v-if="sl.file" class="inline-flex items-center gap-0.5 text-teal-600 dark:text-teal-400 font-sans font-bold">
                                <i class="mdi mdi-paperclip"></i>
                                <span>Cert</span>
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-2 shrink-0">
                        <StatusBadge
                            :status="mapStatusType(sl.status)"
                            :custom-label="sl.status_name"
                        />
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 group-hover:text-teal-600 group-hover:bg-teal-50 dark:group-hover:bg-teal-950/30 transition-all">
                            <i class="mdi mdi-chevron-right text-base"></i>
                        </div>
                    </div>
                </div>

                <div v-if="!emp.sickleaves?.length" class="px-4 py-8 text-center text-xs text-slate-400">
                    No sick leave records
                </div>
            </div>
        </article>

        <!-- Empty State in Grid View -->
        <div
            v-if="!employees || employees.length === 0"
            class="col-span-full p-8 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80"
        >
            <EmptyState
                icon="mdi-hospital-box-outline"
                title="No Sick Leave Records Found"
                message="No employees match your search keyword or selected status filter."
            />
        </div>
    </div>
</template>

<script setup>
import { useInitialProfile } from "@/src/composables/useInitialProfile";
import EmptyState from "@/src/components/EmptyState.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";

defineProps({
    employees: { type: Array, default: () => [] },
    highlight: { type: Function, required: true },
});

defineEmits(["select"]);

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const mapStatusType = (status) => {
    const s = Number(status);
    if (s === 0) return "pending";
    if (s === 1) return "approved";
    if (s === 2) return "rejected";
    if (s === 3) return "cancelled";
    return "pending";
};
</script>
