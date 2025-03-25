<style lang="scss">
@use '/public/assets/scss/custom/table.scss';
</style>

<template>
<div class="search-body">
    <div class="search-result mb-2">
        <div class="result-header">
            <div class="row result-actions">
                <div class="col-md-8">
                    <div class="result-sorting">
                        <span>Sort By:</span>
                        <select class="form-control border-0 w-auto" id="exampleOption" v-model="filter.sort" @change="handleSearch(filter.sort, 'sort')">
                            <option value="">Relevance</option>
                            <option value="ASC">Names (A-Z)</option>
                            <option value="DESC">Names (Z-A)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <form @submit.prevent="handleSearch(filter.search, 'search')">
                        <div class="input-group mb-2">
                            <input class="form-control" type="text" v-model="filter.search" placeholder="Search...">
                            <button class="btn btn-icon border bg-transparent" type="submit" id="button-search-addon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="result-body">
            <div class="table-responsive">
                <table class="table table-bordered widget-26">
                    <thead>
                        <tr>
                            <th class="text-center align-middle" v-for="(head, index) in header" :key="index" v-html="head"></th>
                        </tr>
                    </thead>
                    <tbody v-if="isLoading">
                        <tr>
                            <td :colspan="header.length" class="text-center align-middle">
                                <Loading class="position-relative" :isVisible="isLoading"/>
                            </td>
                        </tr>
                    </tbody>
                    <tbody v-else>
                        <tr v-if="data.length == 0">
                            <td :colspan="header.length" class="text-center align-middle">
                                <p class="text-center text-muted">No records found for {{ title }}.</p>
                            </td>
                        </tr>
                        <tr v-else v-for="(row, index) in data" :key="index">
                            <td :class="addClass[col.type] ?? addClass[col]" class="align-middle" v-for="(col, key) in body" :key="key">
                                <template v-if="col === 'index'">
                                    {{ index + 1 }}
                                </template>
                                <template v-else-if="formatType.amount === col">
                                    {{ formatAmount(row[col]) }}
                                </template>
                                <template v-else-if="formatType.date === col">
                                    {{ format(new Date(row[col]), 'yyyy-MM-dd') }}
                                </template>
                                <template v-else-if="col.type === 'link'">
                                    <div class="widget-26-job-title">
                                        <a :href="`/${col.link}/${row[col.column]}`">
                                            <span class="mdi mdi-file-outline"></span>
                                            {{ row[col.column] }}
                                        </a>
                                    </div>
                                </template>
                                <template v-else-if="col.type === 'button'">
                                    <button type="button" :class="`btn ${btn.class} text-center btn-xs mx-1`" v-for="(btn, key1) in col.buttons" :key="key1" @click.prevent="handleAction(btn.action,row)">
                                        <i v-if="typeof btn.icon !== 'undefined' && btn.icon" :class="`btn-icon-prepend ${btn.icon} icon-inherit`"></i>
                                        {{ btn.label }}
                                    </button>
                                </template>
                                <template v-else-if="col.type === 'custom'">                                    
                                    <div v-html="col.custom(row)"></div>
                                </template>
                                <template v-else>
                                    {{ row[col] }}
                                </template>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row g-0 align-items-center">
        <div class="col-sm-6">
            <div class="mb-2 mb-sm-0 text-center text-sm-start">
                Showing: <b>{{ pagination.from }}-{{ pagination.to }}</b> of <b>{{ pagination.total }}</b> result
            </div>
        </div>

        <div class="col-sm-6">
            <div class="d-flex justify-content-center justify-content-sm-end">
                <center-pagination
                    :data="{ from: pagination.from, to: pagination.to, total: pagination.total }"
                    :currentPage="pagination.current_page || 1" 
                    :totalPages="pagination.last_page || 1" 
                    :limit="pagination.limit"
                    @page-changed="pagination.page_changed">
                </center-pagination>
            </div>
        </div>
    </div>
</div>
</template>

<script setup>
import { ref } from "vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import { format } from 'date-fns';

const props = defineProps({
    title: String,
    header: Array,
    body: Array,
    addClass: { type: Object, default: () => ({}) },
    data: Array,
    formatType: { type: Object, default: () => ({}) },
    pagination: { type: Object, default: () => ({}) },
    isLoading: { type: Boolean, default: false }
});

const emit = defineEmits(['search', 'showAction']);

const filter = ref({
    sort: "",
})

function formatAmount(amount) {
  return new Intl.NumberFormat('en-US', {
    style: 'decimal',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(Number(amount));
}

const handleSearch = (search, type) => {
    emit('search', search, type);
};

const handleAction = (action, row) => {
    if (typeof action === "function") {
        action(row);
    }
};
</script>