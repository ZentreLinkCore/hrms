<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <LoadingState :is-visible="isLoading" message="Loading company profile..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
            <CompanyProfileHeader :can-edit="canEdit" :stats="summaryStats" @toggle-edit="toggleEdit" />

            <CompanyProfileHero
                :profile-image="profileImage"
                :company-name="data.companyname"
                :industry="data.indname"
                :company-type="data.unittype_desc"
                :company-size="data.size"
                :is-uploading="isUploading"
                :is-editing-profile="isEditingProfile"
                :is-saved-attachement="isSavedAttachement"
                @file-change="handleFileChange"
                @save-profile="saveProfile"
            />

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
                <!-- Sidebar -->
                <div class="xl:col-span-4">
                    <CompanyProfileSidebar
                        :data="data"
                        :edit="edit"
                        :errors="errors"
                        :can-edit="canEdit"
                        :filter-options="filterOptions"
                        :input-class="inputClass"
                    />
                </div>

                <!-- Main content -->
                <div class="xl:col-span-8 space-y-5">
                    <CompanyProfileTabNav :active-tab="currentTab" @change="changeTab" />

                    <transition
                        enter-active-class="transition duration-200 ease-out"
                        enter-from-class="opacity-0 translate-y-2"
                        enter-to-class="opacity-100 translate-y-0"
                        mode="out-in"
                    >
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

                        <AddressTab
                            v-else-if="currentTab === 'address'"
                            key="address"
                            :data="data"
                            :edit="edit"
                            :can-edit="canEdit"
                            :input-class="inputClass"
                        />

                        <MissionVisionTab v-else-if="currentTab === 'mission_vision'" key="mission_vision" :data="data" />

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

                    <!-- Save bar -->
                    <div
                        v-if="canEdit"
                        class="sticky bottom-4 flex items-center justify-end gap-3 p-4 rounded-xl bg-white/90 dark:bg-slate-800/90 backdrop-blur-xl border border-slate-200 dark:border-slate-700 shadow-lg"
                    >
                        <button
                            @click="cancelEdit"
                            class="px-4 py-2 text-sm font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/30 dark:hover:bg-rose-950/50 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/30 transition-all"
                        >
                            Cancel
                        </button>
                        <button
                            @click="handleSubmit"
                            class="px-5 py-2 text-sm font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95"
                        >
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { computed } from "vue";
import LoadingState from "@/src/components/LoadingState.vue";
import { useCompanyProfile } from "../composables/useCompanyProfile";

import CompanyProfileHeader from "../components/CompanyProfileHeader.vue";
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
