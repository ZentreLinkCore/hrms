<template>
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200/80 dark:border-slate-700 shadow-sm overflow-hidden transition-colors">
        <!-- Top Corporate Banner (Clean, Bright Emerald-Teal Palette) -->
        <div class="relative bg-gradient-to-r from-emerald-600 via-emerald-700 to-teal-700 px-6 pt-5 pb-16 md:pb-20 overflow-hidden">
            <!-- Ambient Lighting & Subtle Grid Pattern -->
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff22_1px,transparent_1px)] bg-size-[18px_18px] opacity-40 pointer-events-none"></div>
            <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-teal-400/20 blur-3xl pointer-events-none"></div>
            <div class="absolute right-1/3 -bottom-12 w-52 h-52 rounded-full bg-emerald-300/20 blur-2xl pointer-events-none"></div>

            <!-- Top Organic Liquid Curves -->
            <svg class="absolute -right-10 -top-10 w-96 h-96 text-white/10 pointer-events-none" viewBox="0 0 500 500" fill="none">
                <path d="M500,0 L150,0 C220,120 380,180 500,320 Z" fill="rgba(255,255,255,0.06)" />
                <path d="M100,0 C220,180 340,100 500,280" stroke="rgba(255,255,255,0.2)" stroke-width="2" fill="none" />
                <circle cx="360" cy="140" r="5" fill="rgba(255,255,255,0.3)" />
            </svg>

            <!-- Top Controls Row -->
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                <!-- Portal / Entity Context Indicator -->
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold shadow-2xs">
                    <i class="mdi mdi-domain text-emerald-200 text-sm"></i>
                    <span>Corporate Organization &amp; Compliance</span>
                </div>

                <!-- Edit Profile Toggle Action -->
                <button
                    type="button"
                    :class="[
                        'h-9 inline-flex items-center justify-center gap-2 px-4.5 text-xs font-bold rounded-xl transition-all shadow-sm cursor-pointer whitespace-nowrap active:scale-98',
                        canEdit
                            ? 'bg-white text-emerald-800 shadow-md ring-2 ring-white/60 hover:bg-emerald-50'
                            : 'bg-white/20 hover:bg-white/30 text-white border border-white/30 backdrop-blur-md shadow-xs'
                    ]"
                    @click="$emit('toggle-edit')"
                >
                    <i :class="canEdit ? 'mdi mdi-eye-outline text-emerald-700' : 'mdi mdi-pencil-outline text-white'" class="text-sm"></i>
                    <span>{{ canEdit ? "Exit to Viewing Mode" : "Edit Company Profile" }}</span>
                </button>
            </div>
        </div>

        <!-- Main Identity & Entity Summary Block -->
        <div class="px-6 pb-6 pt-1">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 -mt-12 md:-mt-14 relative z-10">
                <!-- Left: Corporate Logo & Entity Name -->
                <div class="flex flex-col sm:flex-row sm:items-start md:items-end gap-5 min-w-0">
                    <!-- Corporate Logo Box -->
                    <div class="group relative shrink-0">
                        <div
                            class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl ring-4 ring-white dark:ring-slate-800 shadow-xl overflow-hidden bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 flex items-center justify-center relative"
                        >
                            <!-- Uploaded Image (if non-default and loaded successfully) -->
                            <img
                                v-if="hasCustomLogo && !hasImageError"
                                :src="profileImage"
                                alt="Company logo"
                                class="w-full h-full object-contain p-1.5"
                                @error="hasImageError = true"
                            />
                            
                            <!-- Corporate Emblem Fallback (Bright, Clean, Elegant) -->
                            <div
                                v-else
                                class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-emerald-50 via-teal-50 to-emerald-100/80 dark:from-slate-800 dark:via-emerald-950/40 dark:to-slate-900 text-emerald-700 dark:text-emerald-300 p-2 text-center relative overflow-hidden"
                            >
                                <div class="absolute inset-0 bg-[radial-gradient(#10b98118_1px,transparent_1px)] bg-size-[10px_10px]"></div>
                                <div class="w-10 h-10 rounded-xl bg-emerald-600/10 dark:bg-emerald-500/20 border border-emerald-500/20 flex items-center justify-center mb-1 relative z-10">
                                    <i class="mdi mdi-office-building text-2xl text-emerald-600 dark:text-emerald-400"></i>
                                </div>
                                <span v-if="companyInitials" class="text-[10px] font-black uppercase tracking-wider text-emerald-800 dark:text-emerald-200 bg-emerald-200/60 dark:bg-emerald-900/60 px-2 py-0.5 rounded-md relative z-10">
                                    {{ companyInitials }}
                                </span>
                            </div>

                            <!-- Hover Overlay for Logo Change -->
                            <label
                                for="company-logo-upload"
                                class="absolute inset-0 flex flex-col items-center justify-center gap-1 bg-slate-950/75 backdrop-blur-xs text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer z-20"
                            >
                                <i class="mdi mdi-camera-plus-outline text-2xl text-emerald-300"></i>
                                <span class="text-[10px] font-black uppercase tracking-wider text-slate-100">Upload Logo</span>
                            </label>
                        </div>

                        <input
                            id="company-logo-upload"
                            type="file"
                            class="hidden"
                            accept="image/*"
                            :disabled="isUploading"
                            @change="onFileSelected"
                        />
                    </div>

                    <!-- Company Name, Trade Name & Status -->
                    <div class="pt-2 min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                                {{ companyName || "Corporate Profile" }}
                            </h1>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/80 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-300 shrink-0 shadow-2xs">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Primary Legal Entity
                            </span>
                        </div>

                        <!-- Trade Name / Doing Business As -->
                        <p v-if="tradeName" class="text-xs font-semibold text-slate-600 dark:text-slate-300 mt-1 flex items-center gap-1.5">
                            <span class="text-slate-400 dark:text-slate-500 font-medium">Trade Name (DBA):</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ tradeName }}</span>
                        </p>

                        <!-- Quick Meta Line (Location & TIN) -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-xs text-slate-500 dark:text-slate-400 font-medium">
                            <span v-if="city || province" class="inline-flex items-center gap-1">
                                <i class="mdi mdi-map-marker text-emerald-600 dark:text-emerald-400"></i>
                                <span>{{ [city, province].filter(Boolean).join(", ") }}</span>
                            </span>
                            <span v-if="tin && tin !== 'N/A'" class="inline-flex items-center gap-1 font-mono text-[11px]">
                                <i class="mdi mdi-shield-check text-teal-600 dark:text-teal-400"></i>
                                <span>TIN: <strong class="text-slate-700 dark:text-slate-300">{{ tin }}</strong></span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right: Prominent Metadata Highlight Cards -->
                <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 shrink-0 pt-2 lg:pt-0">
                    <!-- Industry Card -->
                    <div
                        v-if="industry"
                        class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-slate-700 shadow-2xs min-w-32"
                    >
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-factory text-emerald-600 dark:text-emerald-400 text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Industry</span>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ industry }}</span>
                        </div>
                    </div>

                    <!-- Entity Type Card -->
                    <div
                        v-if="companyType"
                        class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-slate-700 shadow-2xs min-w-32"
                    >
                        <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/60 border border-teal-200/60 dark:border-teal-800/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-domain text-teal-600 dark:text-teal-400 text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Entity Type</span>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ companyType }}</span>
                        </div>
                    </div>

                    <!-- Workforce Size Card -->
                    <div
                        v-if="companySize"
                        class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-slate-700 shadow-2xs min-w-32"
                    >
                        <div class="w-8 h-8 rounded-xl bg-purple-50 dark:bg-purple-950/60 border border-purple-200/60 dark:border-purple-800/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-account-group text-purple-600 dark:text-purple-400 text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Workforce</span>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ companySize }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Save Status Bar -->
            <div v-if="isEditingProfile || isUploading" class="mt-4 flex items-center justify-between gap-3 p-3 rounded-2xl bg-emerald-50/80 dark:bg-emerald-950/40 border border-emerald-200/80 dark:border-emerald-800/50">
                <div class="flex items-center gap-2 text-xs font-bold text-emerald-800 dark:text-emerald-300">
                    <i class="mdi mdi-image-check-outline text-base"></i>
                    <span v-if="isUploading">Uploading and saving corporate logo...</span>
                    <span v-else>New corporate logo selected. Click save to apply changes.</span>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        v-if="isEditingProfile && !isSavedAttachement"
                        type="button"
                        class="h-8.5 inline-flex items-center gap-1.5 px-4 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white transition-all shadow-2xs cursor-pointer active:scale-98"
                        :disabled="isUploading"
                        @click="$emit('save-profile')"
                    >
                        <i v-if="isUploading" class="mdi mdi-loading mdi-spin text-sm"></i>
                        <i v-else class="mdi mdi-check text-sm"></i>
                        <span>Save Corporate Logo</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from "vue";

const props = defineProps<{
    profileImage: string;
    companyName?: string;
    tradeName?: string;
    industry?: string;
    companyType?: string;
    companySize?: string;
    city?: string;
    province?: string;
    tin?: string;
    isUploading?: boolean;
    isEditingProfile?: boolean;
    isSavedAttachement?: boolean;
    canEdit?: boolean;
}>();

const emit = defineEmits<{
    (e: "file-change", event: Event): void;
    (e: "save-profile"): void;
    (e: "toggle-edit"): void;
}>();

const hasImageError = ref(false);

const hasCustomLogo = computed(() => {
    if (!props.profileImage) return false;
    if (props.profileImage.endsWith("default.webp") || props.profileImage.endsWith("default.png")) {
        return false;
    }
    return true;
});

watch(
    () => props.profileImage,
    () => {
        hasImageError.value = false;
    }
);

function onFileSelected(e: Event) {
    hasImageError.value = false;
    emit("file-change", e);
}

const companyInitials = computed(() => {
    if (!props.companyName) return "CO";
    const words = props.companyName.trim().split(/\s+/);
    if (words.length === 1) {
        return words[0].slice(0, 2).toUpperCase();
    }
    return ((words[0]?.[0] ?? "") + (words[1]?.[0] ?? "")).toUpperCase();
});
</script>
