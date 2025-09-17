<style lang="scss">
@use '/public/assets/scss/custom/table.scss';
</style>

<template>
<div class="search-body">
    <div class="search-result mb-2">        
        <div class="result-header mb-2">            
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 result-actions">
                <div class="d-flex align-items-center w-100 w-md-auto" v-if="forms.entries">
                    <span class="me-2">Show</span>
                    <select class="form-select form-select-sm w-100 w-md-auto" 
                            v-model="filter.entries" 
                            @change="handleSearch(filter.entries, 'entries')">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                    </select>
                    <span class="ms-2">Entries</span>
                </div>

                <div class="result-sorting w-100 w-md-auto" v-if="forms.sort">
                    <span class="me-2">Sort By:</span>
                    <select class="form-select form-select-sm w-100 w-md-auto" 
                            v-model="filter.sort" 
                            @change="handleSearch(filter.sort, 'sort')">
                        <option value="">Relevance</option>
                        <option value="ASC">Names (A-Z)</option>
                        <option value="DESC">Names (Z-A)</option>
                    </select>
                </div>

                <form v-if="forms.search" 
                    @submit.prevent="handleSearch(filter.search, 'search')" 
                    class="d-flex justify-content-start justify-content-md-end w-100 w-md-auto">
                    <div class="input-group input-search-width w-100 w-md-auto">
                        <input class="form-control form-control-sm shadow-none search" 
                            v-model="filter.search" 
                            type="search" 
                            placeholder="Search..." 
                            aria-label="search" />
                        <button type="submit" 
                                class="btn btn-sm btn-outline-secondary border-300 hover-border-secondary">
                            <span class="fa fa-search fs-10"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="result-body">
            <div class="table-responsive scrollbar">
                <table :class="['table widget-26', type]">
                    <thead :class="[addClass.header?.thead]">
                        <tr :class="[addClass.header?.tr]">
                            <th :class="['text-center align-middle text-800', addClass.header?.th, header.addClass?.th?.[index]]" v-for="(head, index) in header.column" :key="index" v-html="head"></th>
                        </tr>
                    </thead>
                    <tbody v-if="isLoading">
                        <tr>
                            <td :colspan="header.column.length" class="text-center text-800 align-middle">
                                <Loading class="position-relative" :isVisible="isLoading"/>
                            </td>
                        </tr>
                    </tbody>
                    <tbody :class="[addClass.body?.tbody]" v-else>
                        <tr :class="[addClass.body?.tr]" v-if="typeof data.data === 'undefined' || data.data?.length == 0">
                            <td :colspan="header.column.length" :class="['text-center text-800 align-middle', addClass.body?.td]">
                                <p class="text-center text-muted m-0">No records found for {{ title }}.</p>
                            </td>
                        </tr>
                        <tr :class="[addClass.body?.tr]" v-else v-for="(row, index) in data.data" :key="index">
                            <td :class="[body.addClass?.[col.type] ?? body.addClass?.[col], addClass.body?.td]" class="text-800 align-middle" v-for="(col, key) in body.column" :key="key">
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
                                        <a :href="`/${col.link}${row[col.column]}`">
                                            <span v-if="col.icon" class="mdi mdi-file-outline"></span>
                                            {{ row[col.column] }}
                                        </a>
                                    </div>
                                </template>
                                <template v-else-if="col.type === 'button'">
                                    <button :class="`btn ${btn.class} btn-sm m-1`" type="button" v-for="(btn, key1) in col.buttons" :key="key1" @click.prevent="handleAction(btn.action,row)">
                                        <span v-if="typeof btn.icon !== 'undefined' && btn.icon" :class="[btn.icon]" data-fa-transform="shrink-3"></span>
                                        <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">{{ btn.label }}</span>
                                    </button>
                                </template>
                                <template v-else-if="col.type === 'custom'">                                    
                                    <div v-html="highlightText(col.custom(row))"></div>
                                </template>
                                <template v-else>
                                    <span v-html="typeof col === 'string' ? highlightText(row[col]) : ''"></span>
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
                Showing: <b>{{ data.from ?? 0 }}-{{ data.to ?? 0 }}</b> of <b>{{ data.total ?? 0 }}</b> result
            </div>
        </div>

        <div class="col-sm-6">
            <div class="d-flex justify-content-center justify-content-sm-end">
                <center-pagination
                    :data="{ 
                        from: data.from ?? 0, 
                        to: data.to ?? 0, 
                        total: data.total ?? 0
                    }"
                    :currentPage="data.current_page ?? 0" 
                    :totalPages="data.last_page ?? 0" 
                    :limit="3"
                    @page-changed="handlePageChange">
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
    type: { type: String, default: null },
    header: Object,
    body: Object,
    forms: { type: Object, default: () => ({}) },
    addClass: { type: Object, default: () => ({}) },
    data: { type: [Object, Array], default: () => ([]) },
    formatType: { type: Object, default: () => ({}) },
    pagination: { type: Object, default: () => ({}) },
    isLoading: { type: Boolean, default: false },
    highlight: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['search', 'showAction', 'page_changed']);

const filter = ref({
    entries: 10,
    sort: "",
    search: "",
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

const handlePageChange = (page) => {
    emit('page_changed', page);
};

const handleAction = (action, row) => {
    if (typeof action === "function") {
        action(row);
    }
};

function highlightText(text) {
    if (!props.highlight) return text;
    const regex = new RegExp(`(${props.highlight})`, 'gi');
    return text?.toString().replace(regex, '<mark>$1</mark>') || '';
}
</script>