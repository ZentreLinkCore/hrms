<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Spinner Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading preferences..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }">
                <!-- Header Card & Statistics -->
                <PreferenceHeader :stats="stats" @back="goBack" />

                <!-- Toolbar controls -->
                <PreferenceToolbar :entries-per-page="entriesPerPage" :is-list-view="isListView"
                    @update:entries="updateEntries" @toggle-view="toggleView" @add-preference="isAddModalVisible = true"
                    @open-filters="isSearchModalVisible = true" @print="printTable" @export="exportTable" />

                <!-- Table View -->
                <PreferenceTableView v-if="isListView" :preferences="data.data || []" :edit="edit"
                    :filter-options="filterOptions" @edit="editPreference" @cancel="cancelEdit" @save="savePreference"
                    @delete="deletePreference" />

                <!-- Grid View -->
                <PreferenceGridView v-else :preferences="data.data || []" :edit="edit" :filter-options="filterOptions"
                    @edit="editPreference" @cancel="cancelEdit" @save="savePreference" @delete="deletePreference" />

                <!-- Pagination Controls -->
                <div v-if="data.data && data.data.length > 0"
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
                    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                        Showing <span class="text-slate-900 dark:text-white">{{ data.from || 0 }}-{{ data.to || 0
                            }}</span> of <span class="text-slate-900 dark:text-white">{{ data.total || 0 }}</span>
                        entries
                    </div>
                    <div class="flex justify-center sm:justify-end">
                        <center-pagination :data="{
                            from: data.from ?? 0,
                            to: data.to ?? 0,
                            total: data.total ?? 0
                        }" :currentPage="data.current_page ?? 0" :totalPages="data.last_page ?? 0" :limit="3"
                            :isLoading="isLoading" @page-changed="changePage" />
                    </div>
                </div>
            </div>
        </main>

        <!-- Advanced Search Filter Modal -->
        <PreferenceSearchModal v-model:show="isSearchModalVisible" :filter="filter" :filter-options="filterOptions"
            @search="handleSearch" @reset="handleReset" />

        <!-- Add Preference Modal -->
        <PreferenceAddModal v-model:show="isAddModalVisible" :add="add" :filter-options="filterOptions"
            @save="handleAddPreference" />

        <!-- Print-only static table layout -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span
                        style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px; margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Admin Access - Preferences
                </p>
            </div><br>
            <table
                style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px; width: 100%;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center; border: 1px solid black; width: 8cqi">Code</th>
                        <th style="padding: 3px; text-align: center; border: 1px solid black; width: 90px;">Description
                        </th>
                        <th style="padding: 3px; text-align: center; border: 1px solid black; width: 150px;">Remarks
                        </th>
                        <th style="padding: 3px; text-align: center; border: 1px solid black; width: 300px;">Measure
                        </th>
                        <th style="padding: 3px; text-align: center; border: 1px solid black; width: 150px;">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in data.data" :key="p.alias">
                        <td style="padding: 3px; text-align: center; border: 1px solid black;">{{ p.alias }}</td>
                        <td style="padding: 3px; text-align: center; border: 1px solid black;">{{ p.prefname }}</td>
                        <td style="padding: 3px; text-align: center; border: 1px solid black;">{{ p.remarks }}</td>
                        <td style="padding: 3px; text-align: center; border: 1px solid black;">{{ p.measure }}</td>
                        <td style="padding: 3px; text-align: center; border: 1px solid black;">{{ p.value }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { computed } from "vue";
import { useRouter } from "vue-router";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import PreferenceHeader from "../components/PreferenceHeader.vue";
import PreferenceToolbar from "../components/PreferenceToolbar.vue";
import PreferenceTableView from "../components/PreferenceTableView.vue";
import PreferenceGridView from "../components/PreferenceGridView.vue";
import PreferenceSearchModal from "../components/PreferenceSearchModal.vue";
import PreferenceAddModal from "../components/PreferenceAddModal.vue";
import { usePreferences } from "../composables/usePreferences";

const router = useRouter();

const {
    data,
    isLoading,
    entriesPerPage,
    isSearchModalVisible,
    isAddModalVisible,
    isListView,
    totalItems,
    add,
    edit,
    filter,
    filterOptions,
    handleSearch,
    handleReset,
    changePage,
    updateEntries,
    editPreference,
    cancelEdit,
    savePreference,
    handleAddPreference,
    deletePreference,
    toggleView,
    printTable,
    exportTable
} = usePreferences();

// Calculate system stats dynamically
const stats = computed(() => {
    const list = data.value?.data || [];
    const total = totalItems.value || 0;
    const active = list.filter(p => p.status === "Active" || p.flags === 1).length;
    const measures = filterOptions.value?.measure?.length || 0;
    return {
        total,
        active,
        measures
    };
});

function goBack() {
    router.back();
}
</script>

<style>
.print-only {
    display: none;
}
</style>
