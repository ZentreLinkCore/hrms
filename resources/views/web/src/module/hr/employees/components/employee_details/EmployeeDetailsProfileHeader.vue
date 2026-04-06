<template>
    <!-- Profile Header Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden mb-6">
        <!-- Gradient Banner -->
        <div class="h-32 bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600 relative">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>

            <!-- Action buttons -->
            <div class="absolute top-4 right-4 flex items-center gap-2">
                <button @click="emit('edit')" class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                    <i class="fa fa-pencil-alt text-lg"></i>
                </button>
                <button class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                    <i class="fa fa-ellipsis-v text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Profile Info -->
        <div class="px-6 pb-6">
            <div class="flex flex-col lg:flex-row lg:items-end gap-6 -mt-16 relative">
                <!-- Avatar -->
                <div class="flex-shrink-0 group relative cursor-pointer" @click="fileInput.click()">
                    <div v-if="data.profile && data.profile !== '/assets/images/profile/default.webp'" 
                        class="w-32 h-32 rounded-2xl ring-4 ring-white dark:ring-slate-800 shadow-xl overflow-hidden">
                        <img :src="data.profile" class="w-full h-full object-cover" alt="Profile image">
                    </div>
                    <div v-else :class="['w-32 h-32 rounded-2xl bg-gradient-to-br flex items-center justify-center text-white text-4xl font-bold ring-4 ring-white dark:ring-slate-800 shadow-xl', getAvatarColor(data.fname + ' ' + data.lname)]">
                        {{ getInitials(data.fullname) }}
                    </div>

                    <!-- Upload Overlay -->
                    <div class="absolute inset-0 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-300 ring-4 ring-white dark:ring-slate-800">
                        <div class="flex flex-col items-center gap-1.5 text-white">
                            <i class="fa fa-camera text-2xl"></i>
                            <span class="text-[10px] font-black uppercase tracking-wider">Update</span>
                        </div>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" ref="fileInput" @change="onFileChange" accept="image/*" class="hidden">
                </div>

                <!-- Info -->
                <div class="flex-1 pt-4 lg:pt-0 lg:pb-2">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-3 mb-1">
                                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{
                                    data.fullname }}
                                </h1>
                                <span
                                    v-if="data.status_str"
                                    :class="['inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider whitespace-nowrap', getStatusConfig(data.status_str).light, getStatusConfig(data.status_str).border, 'shadow-sm transition-all hover:scale-105 select-none']">
                                    <span
                                        :class="['w-2 h-2 rounded-full', getStatusConfig(data.status_str).bg, 'animate-pulse shadow-[0_0_8px_rgba(16,185,129,0.3)]']"></span>
                                    <span :class="getStatusConfig(data.status_str).text">{{
                                        data.status_str
                                    }}</span>
                                </span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 font-medium">{{ data.position }}</p>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-sm text-slate-500 dark:text-slate-400">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-building w-4 h-4"></i>
                                    {{ data.unit }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-map-marker-alt w-4 h-4"></i>
                                    {{ data.site_info?.name || 'N/A' }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-id-badge w-4 h-4"></i>
                                    {{ data.empid }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="flex items-center gap-2">
                            <button class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl transition-colors">
                                <i class="fa fa-envelope w-4 h-4"></i>
                                Message
                            </button>
                            <button @click="emit('edit')" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                                <i class="fa fa-pencil-alt w-4 h-4"></i>
                                Edit Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="mt-6 border-t border-slate-200 dark:border-slate-700 pt-4">
                <nav class="flex gap-1 overflow-x-auto pb-1 -mb-px">
                    <button v-for="tab in tabs" :key="tab.id" 
                        @click="emit('update:activeTab', tab.id)" 
                        :class="[
                            'flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-xl whitespace-nowrap transition-all',
                            activeTab === tab.id
                                ? 'bg-cyan-50 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400'
                                : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50'
                        ]">
                        <i :class="['fa', tab.icon, 'w-4 h-4']"></i>
                        {{ tab.label }}
                    </button>
                </nav>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    },
    activeTab: {
        type: String,
        default: 'overview'
    }
});

const emit = defineEmits(['update:activeTab', 'edit', 'upload-avatar']);

const { getInitials } = useInitialProfile();
const fileInput = ref(null);

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        emit('upload-avatar', file);
        e.target.value = '';
    }
};

const getAvatarColor = (name) => {
    const colors = [
        'from-cyan-500 to-blue-600',
        'from-emerald-500 to-teal-600',
        'from-violet-500 to-purple-600',
        'from-rose-500 to-pink-600',
        'from-amber-500 to-orange-600',
    ]
    const index = name?.charCodeAt(0) % colors.length || 0
    return colors[index]
}

const getStatusConfig = (status) => {
    const key = (status || 'Active').toLowerCase();
    const configs = {
        'active': { bg: 'bg-emerald-500', text: 'text-emerald-700 dark:text-emerald-400', light: 'bg-emerald-50 dark:bg-emerald-900/20', border: 'border-emerald-200 dark:border-emerald-800/50' },
        'on leave': { bg: 'bg-amber-500', text: 'text-amber-700 dark:text-amber-400', light: 'bg-amber-50 dark:bg-amber-900/20', border: 'border-amber-200 dark:border-amber-800/50' },
        'remote': { bg: 'bg-sky-500', text: 'text-sky-700 dark:text-sky-400', light: 'bg-sky-50 dark:bg-sky-900/20', border: 'border-sky-200 dark:border-sky-800/50' },
        'inactive': { bg: 'bg-slate-400', text: 'text-slate-700 dark:text-slate-400', light: 'bg-slate-100 dark:bg-slate-800/50', border: 'border-slate-200 dark:border-slate-700/50' },
    }
    return configs[key] || configs['active']
}

// Tab configuration
const tabs = [
    { id: 'overview', label: 'Overview', icon: 'fa-home' },
    { id: 'personal', label: 'Personal', icon: 'fa-user' },
    { id: 'employment', label: 'Employment', icon: 'fa-briefcase' },
    { id: 'compensation', label: 'Compensation', icon: 'fa-money-bill-wave' },
    { id: 'leaves', label: 'Leaves', icon: 'fa-calendar-alt' },
    { id: 'documents', label: 'Documents', icon: 'fa-file-alt' },
    { id: 'background', label: 'Background', icon: 'fa-graduation-cap' },
]

</script>
