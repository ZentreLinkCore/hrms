<template>
    <!-- Profile Header Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden mb-6">
        <!-- HR Emerald Gradient Banner -->
        <div class="h-32 bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-600 relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>
            <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-xl"></div>
            <div class="absolute left-1/3 -bottom-10 w-40 h-40 rounded-full bg-emerald-400/20 blur-xl"></div>
        </div>

        <!-- Profile Info -->
        <div class="px-6 pb-6">
            <div class="flex flex-col lg:flex-row lg:items-end gap-6 -mt-16 relative">
                <!-- Avatar with Upload Overlay -->
                <div class="flex-shrink-0 group relative cursor-pointer" @click="fileInput?.click()">
                    <div
                        v-if="hasCustomProfile(data.profile)"
                        class="w-32 h-32 rounded-2xl ring-4 ring-white dark:ring-slate-800 shadow-xl overflow-hidden bg-slate-100 dark:bg-slate-700"
                    >
                        <img :src="getProfileImage(data.profile)" class="w-full h-full object-cover" alt="Profile image" />
                    </div>
                    <div
                        v-else
                        :class="['w-32 h-32 rounded-2xl bg-gradient-to-br flex items-center justify-center text-white text-3xl font-black ring-4 ring-white dark:ring-slate-800 shadow-xl', getAvatarColor(data.fname + ' ' + data.lname)]"
                    >
                        {{ getInitials(data.fullname) }}
                    </div>

                    <!-- Upload Overlay -->
                    <div class="absolute inset-0 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-200 ring-4 ring-white dark:ring-slate-800">
                        <div class="flex flex-col items-center gap-1 text-white">
                            <i class="mdi mdi-camera text-2xl"></i>
                            <span class="text-[10px] font-black uppercase tracking-wider">Change</span>
                        </div>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" ref="fileInput" @change="onFileChange" accept="image/*" class="hidden" />
                </div>

                <!-- Profile Meta -->
                <div class="flex-1 pt-4 lg:pt-0 lg:pb-2">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-3 mb-1">
                                <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                                    {{ data.fullname || 'Employee Profile' }}
                                </h1>
                            </div>
                            <p class="text-slate-500 dark:text-slate-400 font-semibold text-sm">
                                {{ data.position || 'No Position Assigned' }}
                            </p>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                <span class="flex items-center gap-1.5">
                                    <i class="mdi mdi-domain text-emerald-600 dark:text-emerald-400 text-sm"></i>
                                    {{ data.unit || '—' }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <i class="mdi mdi-map-marker text-emerald-600 dark:text-emerald-400 text-sm"></i>
                                    {{ data.site_info?.name || 'Main Office' }}
                                </span>
                                <span class="flex items-center gap-1.5 font-mono">
                                    <i class="mdi mdi-badge-account-horizontal text-emerald-600 dark:text-emerald-400 text-sm"></i>
                                    {{ data.empid || '—' }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="flex items-center gap-2.5">
                            <button
                                type="button"
                                @click="emit('edit')"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm active:scale-95 cursor-pointer"
                            >
                                <i class="mdi mdi-pencil text-sm"></i>
                                Edit Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="mt-6 border-t border-slate-100 dark:border-slate-700/80 pt-4">
                <nav class="flex gap-1.5 overflow-x-auto pb-1 -mb-px">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        type="button"
                        @click="emit('update:activeTab', tab.id)"
                        :class="[
                            'flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-xl whitespace-nowrap transition-all cursor-pointer',
                            activeTab === tab.id
                                ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 shadow-2xs'
                                : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/50'
                        ]"
                    >
                        <i :class="['mdi text-base', tab.icon]"></i>
                        {{ tab.label }}
                    </button>
                </nav>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    },
    activeTab: {
        type: String,
        default: "overview"
    }
});

const emit = defineEmits(["update:activeTab", "edit", "upload-avatar"]);

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();
const fileInput = ref(null);

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        emit("upload-avatar", file);
        e.target.value = "";
    }
};

const getAvatarColor = (name) => {
    const colors = [
        "from-emerald-500 to-teal-600",
        "from-teal-500 to-cyan-600",
        "from-cyan-500 to-blue-600",
        "from-indigo-500 to-violet-600",
        "from-amber-500 to-orange-600",
    ];
    const index = (name || "").charCodeAt(0) % colors.length;
    return colors[index];
};

// Tab configuration
const tabs = [
    { id: "overview", label: "Overview", icon: "mdi-view-dashboard-outline" },
    { id: "personal", label: "Personal", icon: "mdi-account-outline" },
    { id: "employment", label: "Employment", icon: "mdi-briefcase-outline" },
    { id: "compensation", label: "Compensation", icon: "mdi-cash-multiple" },
    { id: "leaves", label: "Leaves", icon: "mdi-calendar-month-outline" },
    { id: "documents", label: "Documents", icon: "mdi-file-document-multiple-outline" },
    { id: "background", label: "Background", icon: "mdi-school-outline" },
];
</script>
