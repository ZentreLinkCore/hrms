<template>
    <div class="custom-select">
        <div ref="dropdown" class="select-box" @click="toggleDropdown">
            <div class="selected-tags">
                <span v-for="(label, index) in selectedLabels" :key="index" class="tag">
                    {{ label }}
                    <i class="mdi mdi-close tag-remove" @click.stop="removeSelection(index)"></i>
                </span>
                <input ref="selectInput" class="select-search-field" v-model="searchTerm" type="text" placeholder="Search..." @click.stop/>
            </div>
            <i class="icon-lg mdi mdi-chevron-down arrow" :class="{ 'open': isOpen }"></i>
        </div>
        <transition name="fade">
            <div :class="['options', { 'options-hidden': !isOpen }]">
                <scrollbar>
                    <div v-for="option in filteredOptions" :key="option.value" class="option"
                        :class="{ 'selected-option': isSelected(option.value) }" @click="selectOption(option)">
                        {{ option.label }}
                        <i v-if="isSelected(option.value)" class="check-icon">✔</i>
                    </div>
                    <div v-if="filteredOptions.length === 0" class="no-options">
                        No Result Found
                    </div>
                </scrollbar>
            </div>
        </transition>
    </div>
</template>

<script setup>
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    options: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: Array,
        default: () => [],
    },
    multiple: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const searchTerm = ref('');
const selectedLabels = ref([]);
const selectInput = ref(null);
const dropdown = ref(null);

// Toggle dropdown visibility
const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
    nextTick(() => {
        if (isOpen.value) {
            selectInput.value.focus();
        }
    });
};

// Handle option selection
const selectOption = (option) => {
    const index = props.modelValue.indexOf(option.value);
    if (index === -1) {
        emit('update:modelValue', [...props.modelValue, option.value]);
    } else {
        emit('update:modelValue', props.modelValue.filter(value => value !== option.value));
    }
};

// Check if option is selected
const isSelected = (value) => {
    return props.modelValue.includes(value);
};

// Remove selection
const removeSelection = (index) => {
    const newValue = [...props.modelValue];
    newValue.splice(index, 1);
    emit('update:modelValue', newValue);
};

// Filter options based on search term
const filteredOptions = computed(() => {
    return props.options.filter(option =>
        option.label.toLowerCase().includes(searchTerm.value.toLowerCase())
    );
});

// Watch for changes to modelValue to update the selected labels
watch(() => props.modelValue, (newValue) => {
    selectedLabels.value = props.options
        .filter(option => newValue.includes(option.value))
        .map(option => option.label);
}, { immediate: true });

const handleClickOutside = (event) => {
    if (dropdown.value && !dropdown.value.contains(event.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.custom-select {
    position: relative;
    width: 100%;
    font-family: 'Arial', sans-serif;
    color: #333;
}

.select-box {
    display: flex;
    align-items: center;
    font-size: .875rem;
    font-weight: 400;
    line-height: 1.5;
    border: 1px solid #ccc;
    padding: .469rem .8rem;
    cursor: pointer;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    color: var(--bs-body-color);
    word-wrap: normal;
}

.selected-tags {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
    flex-grow: 1;
}

.tag {
    background-color: #e0f7fa;
    border-radius: 3px;
    padding: 2px 5px;
    display: flex;
    align-items: center;
}

.tag-remove {
    margin-left: 5px;
    cursor: pointer;
}

.select-search-field {
    border: none;
    outline: none;
    flex-grow: 1;
    padding: 2px;
}

.options {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background-color: var(--bs-body-bg);
    border: 1px solid #d2d6de;
    border-radius: 0;
    border-top: none;
    transition: height 0.3s ease;
    overflow: hidden;
    z-index: 1000;
    color: var(--bs-body-color);
    animation: fadeIn 0.3s ease-out;
}

.options-hidden {
    height: 0;
    visibility: hidden;
}

.option {
    padding: 0;
    cursor: pointer;
    transition: background-color 0.2s ease;
    position: relative;
    padding-block-start: 5px;
    padding-block-end: 5px;
    min-block-size: 1.2em;
    padding-inline: 10px;
    white-space: nowrap;
    z-index: 1;
}

.option:hover {
    background-color: #e0f7fa;
    color: #333;
    z-index: 0;
}

/* Highlight selected option */
.selected-option {
    background-color: #e0f7fa;
    font-weight: bold;
    color: #333;
}

/* Add checkmark for selected option */
.check-icon {
    position: absolute;
    right: 10px;
    color: #00796b;
}

.no-options {
    padding: 10px;
    color: #999;
}

.arrow {
    transition: transform 0.3s ease;
}

.arrow.open {
    transform: rotate(180deg);
}

.ps {
    position: relative;
    max-height: 200px;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>