<style scoped>
.custom-select {
    position: relative;
    width: 100%;
    font-family: 'Arial', sans-serif;
    color: #333;
}

.select-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: .875rem;
    font-weight: 400;
    line-height: 1.5;
    border: none !important;
    border-bottom: 1px solid #ccc !important;
    padding: .469rem 2.4rem .469rem .8rem;
    cursor: pointer;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    color: var(--bs-body-color);
    word-wrap: normal;
}

.select-box:hover {
    border-color: #888;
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

.options {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background-color: var(--bs-body-bg);
    border: 1px solid #d2d6de;
    border-radius: 00;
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

.select-search-input {
    display: block;
    padding: 4px;
}

.select-search-field {
    padding: 4px;
    width: 100%;
    outline: none;
    box-sizing: border-box;
    border: 1px solid #aaa;
    background-color: var(--bs-body-bg);
}

.select-search-field:focus {
    outline: 0;
    border: 1px solid #3c8dbc;
}

.clear-icon {
  position: absolute;
  right: 35px;
  cursor: pointer;
  color: #888;
  font-size: 10px
}

.clear-icon:hover {
  color: #333;
}

.scrollbar {
    max-height: 200px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #007BFF transparent;
}

.scrollbar::-webkit-scrollbar {
    width: 8px;
}

.scrollbar::-webkit-scrollbar-thumb {
    background-color: #007BFF;
    border-radius: 4px;
}

.scrollbar::-webkit-scrollbar-track {
    background: transparent;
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
    /* white-space: nowrap; */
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
    position: absolute;
    right: 10px;
    transition: transform 0.3s ease;
}

.arrow.open {
    transform: rotate(180deg);
}

.ps {
    position: relative;
    max-height: 200px;
}

.is-invalid {
    border-bottom-color: rgba(var(--bs-danger-rgb)) !important;
    animation: shake 0.3s ease;
}

@keyframes shake {
    0% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    50% { transform: translateX(5px); }
    75% { transform: translateX(-5px); }
    100% { transform: translateX(0); }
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

<template>
    <div class="custom-select">
        <div ref="dropdown" class="select-box" :class="{ 'is-invalid': isError }" @click="handleClick">
            <span v-if="multiple">
                <span v-if="selectedLabels.length > 0" class="selected-tags">
                    <span v-for="(label, index) in selectedLabels" :key="index" class="tag">
                        {{ label }}
                        <i class="mdi mdi-close tag-remove" @click.stop="removeSelection(index)"></i>
                    </span>
                </span>
                <span v-else class="placeholder">{{ placeholder }}</span>
            </span>
            <span v-else>
                {{ selectedLabel || placeholder }}
            </span>
            <i v-if="selectedLabel" class="mdi mdi-close clear-icon" @click.stop="clearSelection"></i>
            <i class="icon-lg mdi mdi-chevron-down arrow" :class="{ 'open': isOpen, 'text-danger': isError }"></i>
        </div>
        <transition name="fade">
            <div :class="['options', { 'options-hidden': !isOpen }]">
                <div class="select-search-input">
                    <input ref="selectInput" class="select-search-field" v-model="searchTerm" type="text" placeholder="Search..."   />
                </div>
                <div class="scrollbar">
                    <div v-for="([value, label]) in filteredOptions" :key="value" class="option"
                        :class="{ 'selected-option': isSelected(value) }" @click="selectOption(value, label)">
                        {{ label }}
                        <i v-if="isSelected(value)" class="check-icon">✔</i>
                    </div>
                    <div v-if="filteredOptions.length === 0" class="no-options">
                        No Result Found
                    </div>
                </div>
            </div>
        </transition>
        <small v-if="isError" class="text-danger">{{ errorMessage }}</small>
    </div>
</template>

<script setup>
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    options: {
        type: [Array, Object],
        required: true,
    },
    modelValue: {
        type: [Array, String, Number],
        default: () => [],
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    placeholder: {
        type: String,
        default: ''
    },
    error: { 
        default: ''
    }
    
});

const emit = defineEmits(['update:modelValue', 'change', 'clear-error']);

const isOpen = ref(false);
const searchTerm = ref('');
const selectedLabels = ref([]);
const selectedLabel = ref('');
const selectInput = ref(null);
const dropdown = ref(null);

const isError = computed(() => !!props.error);
const errorMessage = computed(() => props.error);

// Toggle dropdown visibility
const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
};

const handleClick = () => {
    toggleDropdown();
    nextTick(() => {
        if (isOpen.value) {
            selectInput.value.focus();
        }
    });
};

// Handle option selection
const selectOption = (value, label) => {
    const finalValue = (typeof value === 'string' && !isNaN(value)) ? parseInt(value, 10) : value;

    if (props.multiple) {
        const index = props.modelValue.findIndex(v => Number(v) === Number(finalValue));
        if (index === -1) {
            emit('update:modelValue', [...props.modelValue, finalValue]);
        } else {
            emit('update:modelValue', props.modelValue.filter(v => Number(v) !== Number(finalValue)));
        }
    } else {
        emit('update:modelValue', finalValue);
        selectedLabel.value = label;
        isOpen.value = false;
    }

    emit('clear-error');
    emit('change', props.modelValue);
};

// Check if option is selected
const isSelected = (value) => {
    if (props.multiple) {
        return props.modelValue.some(v => {
            return v === value || Number(v) === Number(value);
        });
    }
    return props.modelValue === value || Number(props.modelValue) === Number(value);
};

// Remove selection in multiple mode
const removeSelection = (index) => {
    const newValue = [...props.modelValue];
    newValue.splice(index, 1);
    emit('update:modelValue', newValue);
};

// Clear Selection
const clearSelection = () => {
    if (props.multiple) {
        emit('update:modelValue', []);
        selectedLabels.value = [];
    } else {
        emit('update:modelValue', '');
        selectedLabel.value = '';
    }
};

// Convert options object to an array for filtering and display
const optionsObject = computed(() => {
    return typeof props.options === 'object' && !Array.isArray(props.options)
        ? props.options
        : {};
});

// Filter options based on search term
const filteredOptions = computed(() => {
    const lowerCaseSearchTerm = searchTerm.value.toLowerCase();
    return Object.entries(optionsObject.value).filter(([value, label]) =>
        label.toLowerCase().includes(lowerCaseSearchTerm)
    );
});

// Watch for changes to modelValue to update the selected labels
watch(() => props.modelValue, (newValue) => {

    if (props.multiple) {
        if (newValue && newValue.length > 0) {
            selectedLabels.value = Object.entries(optionsObject.value)
                .filter(([value]) => newValue.some(v => Number(v) === Number(value)))
                .map(([, label]) => label);
        } else {
            selectedLabels.value = [];
        }
    } else {
        const selectedOption = optionsObject.value[props.modelValue];
        selectedLabel.value = selectedOption || '';
    }
}, { immediate: true });

// Close dropdown when clicking outside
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