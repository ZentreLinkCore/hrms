<template>
    <!-- Profile Header Card -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200/80 dark:border-slate-700 shadow-sm overflow-hidden mb-6 transition-colors">
        <!-- Top Employee Portal Banner (Warm Amber / Orange Gradient) -->
        <div class="relative bg-gradient-to-r from-amber-600 via-amber-500 to-orange-500 px-6 pt-5 pb-16 md:pb-20 overflow-hidden">
            <!-- Ambient Lighting & Subtle Grid Pattern -->
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff22_1px,transparent_1px)] bg-size-[18px_18px] opacity-40 pointer-events-none"></div>
            <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-orange-300/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -left-16 -bottom-16 w-80 h-80 rounded-full bg-amber-300/20 blur-3xl pointer-events-none"></div>

            <!-- Top Organic Liquid Curves -->
            <svg class="absolute -right-10 -top-10 w-96 h-96 text-white/10 pointer-events-none" viewBox="0 0 500 500" fill="none">
                <path d="M500,0 L150,0 C220,120 380,180 500,320 Z" fill="rgba(255,255,255,0.08)" />
                <path d="M100,0 C220,180 340,100 500,280" stroke="rgba(255,255,255,0.22)" stroke-width="2" fill="none" />
                <circle cx="360" cy="140" r="5" fill="rgba(255,255,255,0.3)" />
            </svg>

            <!-- Top Controls Row -->
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                <!-- Portal / Context Indicator -->
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold shadow-2xs">
                    <i class="mdi mdi-account-circle-outline text-amber-200 text-sm"></i>
                    <span>Employee Self-Service &bull; Personal Master Profile</span>
                </div>

                <!-- Right Action & Account Badge Group -->
                <div class="flex items-center gap-2.5">
                    <!-- Prominent Primary Account Badge -->
                    <span class="h-9 inline-flex items-center gap-1.5 px-3.5 rounded-xl bg-white/15 hover:bg-white/20 border border-white/30 text-white text-xs font-bold backdrop-blur-md shadow-xs">
                        <i class="mdi mdi-shield-account text-amber-200 text-base"></i>
                        <span>Primary Account</span>
                    </span>

                    <!-- Edit Profile Action Button -->
                    <button
                        type="button"
                        class="h-9 inline-flex items-center justify-center gap-2 px-4.5 text-xs font-bold rounded-xl bg-white text-amber-900 shadow-md ring-2 ring-white/60 hover:bg-amber-50 transition-all cursor-pointer whitespace-nowrap active:scale-98"
                        @click="emit('edit')"
                    >
                        <i class="mdi mdi-pencil-outline text-amber-700 text-sm"></i>
                        <span>Edit Profile</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Identity & Detail Block -->
        <div class="px-6 pb-6 pt-1">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 -mt-12 md:-mt-14 relative z-10">
                <!-- Left: Avatar & Personal Info -->
                <div class="flex flex-col sm:flex-row sm:items-start md:items-end gap-5 min-w-0">
                    <!-- Profile Avatar Box with Upload Trigger -->
                    <div class="group relative shrink-0" @click="fileInput?.click()">
                        <div
                            class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl ring-4 ring-white dark:ring-slate-800 shadow-xl overflow-hidden bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 flex items-center justify-center relative cursor-pointer"
                        >
                            <!-- Uploaded Image -->
                            <img
                                v-if="hasCustomProfile(data.profile)"
                                :src="getProfileImage(data.profile)"
                                alt="Profile image"
                                class="w-full h-full object-cover"
                            />
                            
                            <!-- Dynamic Initials Avatar Fallback -->
                            <div
                                v-else
                                :class="[
                                    'w-full h-full flex flex-col items-center justify-center text-white font-black text-2xl sm:text-3xl shadow-inner relative overflow-hidden bg-gradient-to-br',
                                    getAvatarColor(data.fname + ' ' + data.lname)
                                ]"
                            >
                                <div class="absolute inset-0 bg-[radial-gradient(#ffffff20_1px,transparent_1px)] bg-size-[10px_10px] opacity-30"></div>
                                <span class="relative z-10">{{ getInitials(data.fullname) }}</span>
                            </div>

                            <!-- Hover Overlay for Avatar Upload -->
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-1 bg-slate-950/75 backdrop-blur-xs text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer z-20">
                                <i class="mdi mdi-camera-plus-outline text-2xl text-amber-300"></i>
                                <span class="text-[10px] font-black uppercase tracking-wider text-slate-100">Update</span>
                            </div>
                        </div>

                        <!-- Hidden File Input -->
                        <input
                            type="file"
                            ref="fileInput"
                            @change="onFileChange"
                            accept="image/*"
                            class="hidden"
                        />
                    </div>

                    <!-- Employee Name, Position, ID & Status -->
                    <div class="pt-2 min-w-0">
                        <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                            {{ data.fullname || 'My Profile' }}
                        </h1>

                        <!-- Position Title -->
                        <p class="text-xs sm:text-sm font-bold text-slate-600 dark:text-slate-300 mt-1">
                            {{ data.position || 'No Position Assigned' }}
                        </p>

                        <!-- Quick Meta Line (Status, ID, Site Location, Unit) -->
                        <div class="flex flex-wrap items-center gap-x-3.5 gap-y-1.5 mt-2.5 text-xs text-slate-500 dark:text-slate-400 font-medium">
                            <!-- Employment Status Badge -->
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider shrink-0 shadow-2xs"
                                :class="data.status === 1 || data.status_name === 'Active'
                                    ? 'bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/80 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-300'
                                    : 'bg-rose-50 dark:bg-rose-950/60 border border-rose-200/80 dark:border-rose-800/60 text-rose-700 dark:text-rose-300'"
                            >
                                <span class="w-1.5 h-1.5 rounded-full" :class="data.status === 1 || data.status_name === 'Active' ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'"></span>
                                {{ data.status_name || (data.status === 1 ? 'Active' : 'Inactive') }}
                            </span>

                            <span class="inline-flex items-center gap-1 font-mono text-[11px]">
                                <i class="mdi mdi-badge-account-horizontal text-amber-600 dark:text-amber-400 text-sm"></i>
                                <span>ID: <strong class="text-slate-700 dark:text-slate-300">{{ data.empid || '—' }}</strong></span>
                            </span>
                            <span v-if="data.site_info?.name" class="inline-flex items-center gap-1">
                                <i class="mdi mdi-map-marker text-amber-600 dark:text-amber-400 text-sm"></i>
                                <span>{{ data.site_info.name }}</span>
                            </span>
                            <span v-if="data.unit" class="inline-flex items-center gap-1">
                                <i class="mdi mdi-domain text-amber-600 dark:text-amber-400 text-sm"></i>
                                <span>{{ data.unit }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right: Prominent Metadata Highlight Cards -->
                <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 shrink-0 pt-2 lg:pt-0">
                    <!-- Organizational Unit Card -->
                    <div
                        v-if="data.unit"
                        class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-slate-700 shadow-2xs min-w-32"
                    >
                        <div class="w-8 h-8 rounded-xl bg-amber-50 dark:bg-amber-950/60 border border-amber-200/60 dark:border-amber-800/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-domain text-amber-600 dark:text-amber-400 text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Unit / Dept</span>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ data.unit }}</span>
                        </div>
                    </div>

                    <!-- Job Level / Classification Card -->
                    <div
                        v-if="data.joblevel || data.emptype"
                        class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-slate-700 shadow-2xs min-w-32"
                    >
                        <div class="w-8 h-8 rounded-xl bg-orange-50 dark:bg-orange-950/60 border border-orange-200/60 dark:border-orange-800/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-briefcase-outline text-orange-600 dark:text-orange-400 text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Classification</span>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
                                {{ data.emptype || (data.joblevel ? `Level ${data.joblevel}` : '—') }}
                            </span>
                        </div>
                    </div>

                    <!-- Site Location Card -->
                    <div
                        v-if="data.site_info?.name"
                        class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-slate-700 shadow-2xs min-w-32"
                    >
                        <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/60 border border-teal-200/60 dark:border-teal-800/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-map-marker text-teal-600 dark:text-teal-400 text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Work Site</span>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ data.site_info.name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation Ribbon -->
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
                                ? 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800/60 shadow-2xs'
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
        'from-amber-500 to-orange-600',
        'from-orange-500 to-amber-600',
        'from-amber-600 to-yellow-600',
        'from-yellow-500 to-orange-600',
    ];
    const index = name?.charCodeAt(0) % colors.length || 0;
    return colors[index];
};

const tabs = [
    { id: 'overview', label: 'Overview', icon: 'mdi-view-dashboard-outline' },
    { id: 'personal', label: 'Personal', icon: 'mdi-account-outline' },
    { id: 'employment', label: 'Employment', icon: 'mdi-briefcase-outline' },
    { id: 'leaves', label: 'Leaves', icon: 'mdi-calendar-month-outline' },
    { id: 'documents', label: 'Documents', icon: 'mdi-file-document-multiple-outline' },
];
</script>
