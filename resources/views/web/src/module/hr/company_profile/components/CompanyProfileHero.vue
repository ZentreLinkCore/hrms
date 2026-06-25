<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <!-- Gradient banner -->
        <div class="h-28 md:h-32 bg-gradient-to-r from-teal-500 via-teal-600 to-emerald-600 relative">
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"
            ></div>
        </div>

        <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end gap-5 -mt-14 relative">
                <!-- Logo -->
                <div class="group relative shrink-0">
                    <div
                        class="w-28 h-28 rounded-2xl ring-4 ring-white dark:ring-slate-800 shadow-xl overflow-hidden bg-white dark:bg-slate-900"
                    >
                        <img :src="profileImage" alt="Company logo" class="w-full h-full object-cover" />

                        <label
                            for="company-logo-upload"
                            class="absolute inset-0 flex flex-col items-center justify-center gap-1 bg-slate-900/50 backdrop-blur-sm text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer"
                        >
                            <i class="mdi mdi-camera text-2xl"></i>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Change</span>
                        </label>
                    </div>

                    <input
                        id="company-logo-upload"
                        type="file"
                        class="hidden"
                        accept="image/*"
                        :disabled="isUploading"
                        @change="$emit('file-change', $event)"
                    />
                </div>

                <!-- Company info -->
                <div class="flex-1 pt-2 sm:pb-1 min-w-0">
                    <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white truncate">
                        {{ companyName || "Company Name" }}
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-0.5">
                        {{ industry || "Industry not set" }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3 mt-3">
                        <span
                            v-if="companyType"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700/60 text-xs font-semibold text-slate-600 dark:text-slate-300"
                        >
                            <i class="mdi mdi-domain text-sm text-teal-600 dark:text-teal-400"></i>
                            {{ companyType }}
                        </span>
                        <span
                            v-if="companySize"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700/60 text-xs font-semibold text-slate-600 dark:text-slate-300"
                        >
                            <i class="mdi mdi-account-group text-sm text-emerald-600 dark:text-emerald-400"></i>
                            {{ companySize }} employees
                        </span>
                    </div>
                </div>
            </div>

            <!-- Upload actions -->
            <div v-if="isEditingProfile || isUploading" class="mt-4 flex items-center gap-3">
                <div v-if="isUploading" class="flex items-center gap-2 text-sm text-slate-500">
                    <div class="animate-spin h-4 w-4 border-2 border-t-transparent border-teal-500 rounded-full"></div>
                    Uploading logo...
                </div>
                <button
                    v-if="isEditingProfile && !isSavedAttachement"
                    @click="$emit('save-profile')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all shadow-sm"
                    :disabled="isUploading"
                >
                    <i class="mdi mdi-check"></i>
                    Save Logo
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    profileImage: { type: String, required: true },
    companyName: { type: String, default: "" },
    industry: { type: String, default: "" },
    companyType: { type: String, default: "" },
    companySize: { type: String, default: "" },
    isUploading: { type: Boolean, default: false },
    isEditingProfile: { type: Boolean, default: false },
    isSavedAttachement: { type: Boolean, default: false },
});

defineEmits(["file-change", "save-profile"]);
</script>
