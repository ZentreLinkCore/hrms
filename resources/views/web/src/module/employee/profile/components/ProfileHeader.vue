<template>
    <!-- Profile Header Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden mb-6">
        <!-- Gradient Banner -->
        <div class="h-32 bg-gradient-to-r from-indigo-500 via-purple-600 to-pink-500 relative">
            <div class="banner-pattern absolute inset-0 opacity-30"></div>
        </div>

        <!-- Profile Info -->
        <div class="px-6 pb-6">
            <div class="flex flex-col lg:flex-row lg:items-end gap-6 -mt-16 relative">
                <!-- Avatar -->
                <div class="flex-shrink-0 group relative cursor-pointer" @click="fileInput.click()">
                    <div v-if="hasCustomProfile(data.profile)"
                        class="w-32 h-32 rounded-2xl ring-4 ring-white dark:ring-slate-800 shadow-xl overflow-hidden">
                        <img :src="getProfileImage(data.profile)" class="w-full h-full object-cover" alt="Profile image">
                    </div>
                    <div v-else
                        :class="['w-32 h-32 rounded-2xl bg-gradient-to-br flex items-center justify-center text-white text-4xl font-bold ring-4 ring-white dark:ring-slate-800 shadow-xl', getAvatarColor(data.fname + ' ' + data.lname)]">
                        {{ getInitials(data.fullname) }}
                    </div>

                    <!-- Upload Overlay -->
                    <div
                        class="absolute inset-0 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-300 ring-4 ring-white dark:ring-slate-800">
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
                                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                                    {{ data.fullname }}
                                </h1>
                                <span
                                    class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300">
                                    My Profile
                                </span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 font-medium">{{ data.position }}</p>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-sm text-slate-500 dark:text-slate-400">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-building w-4 h-4"></i>
                                    {{ data.unit || 'N/A' }}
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
                            <button @click="emit('edit')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-xl transition-all shadow-sm shadow-indigo-200 dark:shadow-indigo-900/30">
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
                                ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400'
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

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();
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
        'from-indigo-500 to-purple-600',
        'from-cyan-500 to-blue-600',
        'from-emerald-500 to-teal-600',
        'from-rose-500 to-pink-600',
        'from-amber-500 to-orange-600',
    ];
    const index = name?.charCodeAt(0) % colors.length || 0;
    return colors[index];
};

const tabs = [
    { id: 'overview', label: 'Overview', icon: 'fa-home' },
    { id: 'personal', label: 'Personal', icon: 'fa-user' },
    { id: 'employment', label: 'Employment', icon: 'fa-briefcase' },
    { id: 'leaves', label: 'Leaves', icon: 'fa-calendar-alt' },
    { id: 'documents', label: 'Documents', icon: 'fa-file-alt' },
];
</script>

<style scoped>
.banner-pattern {
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2V36h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E");
}
</style>
