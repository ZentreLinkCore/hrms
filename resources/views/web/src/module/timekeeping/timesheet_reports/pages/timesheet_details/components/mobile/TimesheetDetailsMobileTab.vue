<template>
    <div class="sub-header-mobile w-100 d-flex justify-content-center">
        <div class="card-header bg-body-tertiary py-2 px-3 mx-0 w-100">
            <div class="d-flex align-items-center justify-content-center w-100">
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="description-tab" data-bs-toggle="tab" href="#tab-description"
                            @click="setActiveTab(1)" role="tab" aria-controls="tab-description" aria-selected="true">
                            Timesheet
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="specifications-tab" data-bs-toggle="tab" href="#tab-specifications"
                            @click="setActiveTab(2)" role="tab" aria-controls="tab-specifications"
                            aria-selected="false">
                            Applications
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
const emit = defineEmits(['tabChanged']);
const activeTab = ref(1);
function setActiveTab(tab) {
    activeTab.value = tab;
    emit('tabChanged', tab);
}
</script>