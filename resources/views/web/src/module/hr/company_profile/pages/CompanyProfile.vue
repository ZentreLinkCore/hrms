<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- Toast Notification Container -->
        <Toast />

        <!-- Global Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading company profile..." />

        <!-- Top Breadcrumbs Navigation -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 font-medium">
            <router-link to="/hr/dashboard" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors flex items-center gap-1">
                <i class="mdi mdi-home text-sm"></i>
                <span>HR Access</span>
            </router-link>
            <span class="text-slate-300 dark:text-slate-600">/</span>
            <span>Organizational Data</span>
            <span class="text-slate-300 dark:text-slate-600">/</span>
            <span class="text-slate-800 dark:text-slate-200 font-bold">Company Profile</span>
        </nav>

        <main class="flex-1 space-y-6" :class="{ 'pointer-events-none opacity-50': isLoading }">
            <!-- Hero Identity Banner & Logo Upload -->
            <CompanyProfileHero
                :profile-image="profileImage"
                :company-name="data.companyname"
                :trade-name="data.trade_name"
                :industry="data.indname"
                :company-type="data.unittype_desc"
                :company-size="data.size"
                :city="data.addr_city"
                :province="data.addr_prov"
                :tin="data.idbir"
                :is-uploading="isUploading"
                :is-editing-profile="isEditingProfile"
                :is-saved-attachement="isSavedAttachement"
                :can-edit="canEdit"
                @toggle-edit="toggleEdit"
                @file-change="handleFileChange"
                @save-profile="saveProfile"
            />

            <!-- 12-Column Responsive Body Layout -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
                <!-- Sidebar: Core Identity (4 Cols) - Sticky on Scroll -->
                <div class="xl:col-span-4 xl:sticky xl:top-6 z-20">
                    <CompanyProfileSidebar
                        :data="data"
                        :edit="edit"
                        :errors="errors"
                        :can-edit="canEdit"
                        :filter-options="filterOptions"
                        :input-class="inputClass"
                    />
                </div>

                <!-- Main Content: Tabs (8 Cols) -->
                <div class="xl:col-span-8 space-y-5">
                    <!-- Tab Navigation -->
                    <CompanyProfileTabNav
                        :active-tab="currentTab"
                        :handbook-count="attachmentList.length"
                        @change="changeTab"
                    />

                    <!-- Tab Views -->
                    <transition
                        enter-active-class="transition duration-200 ease-out"
                        enter-from-class="opacity-0 translate-y-2"
                        enter-to-class="opacity-100 translate-y-0"
                        mode="out-in"
                    >
                        <!-- Contact & Government Records -->
                        <ContactGovTab
                            v-if="currentTab === 'contact_gov'"
                            key="contact_gov"
                            :data="data"
                            :edit="edit"
                            :errors="errors"
                            :can-edit="canEdit"
                            :input-class="inputClass"
                            :format-tin="formatTIN"
                            :format-sss="formatSSS"
                            :format-philhealth="formatPhilhealth"
                            :format-pagibig="formatPagIbig"
                            @format-phone="formatPhoneNumber"
                            @format-tin="formatInputTIN"
                            @format-sss="formatInputSSS"
                            @format-philhealth="formatInputPhilhealth"
                            @format-pagibig="formatInputPagIbig"
                        />

                        <!-- Physical Location Address -->
                        <AddressTab
                            v-else-if="currentTab === 'address'"
                            key="address"
                            :data="data"
                            :edit="edit"
                            :can-edit="canEdit"
                            :input-class="inputClass"
                        />

                        <!-- Mission & Vision -->
                        <MissionVisionTab
                            v-else-if="currentTab === 'mission_vision'"
                            key="mission_vision"
                            :data="data"
                            :edit="edit"
                            :can-edit="canEdit"
                        />

                        <!-- Employee Handbook Documents -->
                        <HandbookTab
                            v-else-if="currentTab === 'emp_handbook'"
                            key="emp_handbook"
                            v-model:active-sub-tab="handbookSubTab"
                            v-model:doctype="add.doctype"
                            :attachments="attachmentList"
                            :active-row="activeRow"
                            :attachment-error="attachmentError"
                            :get-attachment-path="getAttachmentPath"
                            :is-editing-attachment="isEditingAttachment"
                            @highlight="highlightRow"
                            @delete="deleteAttachment"
                            @edit="editAttachment"
                            @cancel-edit="cancelEditAttachment"
                            @file-upload="handleFileUpload"
                            @upload="uploadAttachment"
                            @submit="handleAttachment"
                            @cancel-create="cancelCreateStatement"
                        />
                    </transition>

                    <!-- Sticky Save Bar (Rendered in Edit Mode) -->
                    <div
                        v-if="canEdit"
                        class="sticky bottom-4 flex items-center justify-end gap-3 p-4 rounded-2xl bg-white/95 dark:bg-slate-800/95 backdrop-blur-xl border border-slate-200/80 dark:border-slate-700 shadow-xl z-30"
                    >
                        <button
                            type="button"
                            class="h-9 px-4 text-xs font-bold rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-600 transition-all cursor-pointer"
                            @click="cancelEdit"
                        >
                            Cancel
                        </button>
                        <button
                            type="button"
                            class="h-9 inline-flex items-center gap-1.5 px-5 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white shadow-2xs transition-all active:scale-98 cursor-pointer"
                            @click="handleSubmit"
                        >
                            <i class="mdi mdi-content-save-outline text-sm"></i>
                            <span>Save Profile Changes</span>
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import Toast from "primevue/toast";
import LoadingState from "@/src/components/LoadingState.vue";
import { useCompanyProfile } from "../composables/useCompanyProfile";

import CompanyProfileHero from "../components/CompanyProfileHero.vue";
import CompanyProfileSidebar from "../components/CompanyProfileSidebar.vue";
import CompanyProfileTabNav from "../components/CompanyProfileTabNav.vue";
import ContactGovTab from "../components/tabs/ContactGovTab.vue";
import AddressTab from "../components/tabs/AddressTab.vue";
import MissionVisionTab from "../components/tabs/MissionVisionTab.vue";
import HandbookTab from "../components/tabs/HandbookTab.vue";

const {
    data,
    edit,
    add,
    errors,
    attachment,
    filterOptions,
    isLoading,
    isUploading,
    canEdit,
    isEditingProfile,
    isSavedAttachement,
    currentTab,
    activeRow,
    handbookSubTab,
    attachmentError,
    profileImage,
    inputClass,
    summaryStats,
    getAttachmentPath,
    isEditingAttachment,
    editAttachment,
    cancelEditAttachment,
    handleFileUpload,
    uploadAttachment,
    highlightRow,
    formatTIN,
    formatInputTIN,
    formatSSS,
    formatInputSSS,
    formatPhilhealth,
    formatInputPhilhealth,
    formatPagIbig,
    formatInputPagIbig,
    formatPhoneNumber,
    handleFileChange,
    saveProfile,
    changeTab,
    toggleEdit,
    cancelEdit,
    handleSubmit,
    handleAttachment,
    cancelCreateStatement,
    deleteAttachment,
} = useCompanyProfile();

const attachmentList = computed(() => {
    const items = attachment.value;
    if (Array.isArray(items)) return items;
    if (items && typeof items === "object") return Object.values(items);
    return [];
});
</script>
