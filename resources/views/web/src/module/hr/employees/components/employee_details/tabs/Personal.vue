<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <div
                    class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                    <i class="fa fa-user text-violet-600 dark:text-violet-400"></i>
                </div>
                Personal Details
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4">
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Salutation</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.salutation }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Full Name</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.fname + ' ' + data.lname }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Nickname</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.nickname }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Gender</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.gender }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Date of Birth</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    formatDate(data.bdate) }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Age</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    computedAge }} years old </p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Civil Status</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.civil_status }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Nationality</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.nationality_name }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Religion</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.religion }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Blood Type</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.bloodtype }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Dependents</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.dependents ?? 'N/A' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Spouse</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.spouse ?? 'N/A' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Height</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.height }} cm</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Weight</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.weight }} kg</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p
                    class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Place of Birth</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.birth_place }}</p>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                    <i class="fa fa-envelope text-emerald-600 dark:text-emerald-400"></i>
                </div>
                Contact Information
            </h2>

            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <i class="fa fa-envelope text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Email</p>
                        <a :href="`mailto:${data.email}`" class="text-sm font-semibold text-cyan-600 dark:text-cyan-400 hover:underline">{{ data.email }}</a>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                    <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <i class="fa fa-phone text-green-600 dark:text-green-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Mobile</p>
                        <a :href="`tel:${data.contact_number}`" class="text-sm font-semibold text-slate-900 dark:text-white hover:text-cyan-600 dark:hover:text-cyan-400">{{ data.contact_number }}</a>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                    <div class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center flex-shrink-0">
                        <i class="fa fa-map-marker-alt text-violet-600 dark:text-violet-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Address</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.address }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                    <i class="fa fa-exclamation-triangle text-red-500"></i>
                </div>
                Emergency Contact
            </h2>

            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <i class="fa fa-user text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Name</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.emergency_name ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                    <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
                        <i class="fa fa-phone text-green-600 dark:text-green-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Mobile Number</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.emergency_number ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                    <div class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                        <i class="fa fa-user text-violet-600 dark:text-violet-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase">Relationship</p>
                        <a class="text-sm font-semibold text-slate-900 dark:text-white hover:text-cyan-600 dark:hover:text-cyan-400">{{ data.relationship ?? 'N/A' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    }
});

const computedAge = computed(() => {
    if (!props.data.bdate) return 'N/A';
    const today = new Date();
    const birthDate = new Date(props.data.bdate);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
});

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};
</script>