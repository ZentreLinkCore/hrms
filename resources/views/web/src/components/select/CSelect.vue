<style>
.select {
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
    border: var(--falcon-border-width) solid var(--falcon-gray-300);
    border-radius: var(--falcon-border-radius) var(--falcon-border-radius) 0 0;
    padding: .469rem 2.4rem .469rem .8rem;
    cursor: pointer;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    color: var(--falcon-card-bg);
    white-space: nowrap;
    background-color: var(--falcon-quaternary-bg);
}

.border-radius {
    border-radius: var(--falcon-border-radius);
}

.select-box:hover {
    border-color: var(--falcon-input-focus-border-color-global);
}

.selected-tags {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
    flex-grow: 1;
    color: #333;
    white-space: nowrap;
}

.placeholder-select {
    overflow: hidden;
    text-overflow: ellipsis;
    color: #999;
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
    background-color: var(--falcon-quaternary-bg);
    border: var(--falcon-border-width) solid var(--falcon-gray-300);
    border-bottom-right-radius: var(--falcon-border-radius);
    border-bottom-left-radius: var(--falcon-border-radius);
    border-top: none;
    transition: height 0.3s ease;
    overflow: hidden;
    z-index: 1000;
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
    background-color: var(--falcon-quaternary-bg);
    border-radius: var(--falcon-border-radius);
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

.scrollbar-option {
    max-height: 200px;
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
    overflow-y: hidden;
}

.option:hover {
    background-color: #e0f7fa;
    color: #333;
    z-index: 0;
    pointer-events: auto;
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
    0% {
        transform: translateX(0);
    }

    25% {
        transform: translateX(-5px);
    }

    50% {
        transform: translateX(5px);
    }

    75% {
        transform: translateX(-5px);
    }

    100% {
        transform: translateX(0);
    }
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
    <div class="wrapper">
        <div class="select">
            <div ref="dropdown" :class="['select-box', { 'border-radius': !isOpen }, { 'is-invalid' : validateMessage }] " @click="handleClick">
                <span v-if="multiple" class="placeholder-select">
                    <span v-if="selectedLabels.length" class="selected-tags">
                        <span v-for="(label, index) in selectedLabels" :key="index" class="tag">
                            {{ label }}
                            <i class="mdi mdi-close tag-remove" @click.stop="removeSelection(index)"></i>
                        </span>
                    </span>
                    <span v-else>{{ placeholder }}</span>
                </span>
                <span v-else :class="`placeholder-select ${!selectedLabel ? 'text-400' : 'text-700'}`">
                    {{ selectedLabel || placeholder }}
                </span>
                <i v-if="selectedLabel" class="mdi mdi-close clear-icon text-700" @click.stop="clearSelection"></i>
                <i class="icon-lg mdi mdi-chevron-down arrow text-700" :class="{ 'open': isOpen, 'text-danger': validateMessage }"></i>
            </div>
            <transition name="fade">
                <div :class="['options', { 'options-hidden border-radius': !isOpen }]">
                    <div class="select-search-input">
                        <input ref="selectInput" class="select-search-field" v-model="searchTerm" type="text"
                            placeholder="Search..." @click.stop="isOpen = true" />
                    </div>
                    <simplebar class="scrollbar-option">
                        <div v-for="option in filteredOptions" :key="option.value" class="option text-700"
                            :class="{ 'selected-option': isSelected(option.value) }" @click="selectOption(option.value, option.label)">
                            {{ option.label }}
                            <i v-if="isSelected(option.value)" class="check-icon">✔</i>
                        </div>
                        <div v-if="!filteredOptions.length" class="no-options">
                            No Result Found
                        </div>
                    </simplebar>
                </div>
            </transition>
        </div>
        <span :class="['text-danger', { 'error-message': validateMessage }]" v-if="validateMessage">
            {{ validateMessage }}
        </span>
    </div>
</template>

<script setup>
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';
import simplebar from 'simplebar-vue';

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
    validate: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'change', 'clear-error']);

const isOpen = ref(false);
const searchTerm = ref('');
const selectedLabels = ref([]);
const selectedLabel = ref('');
const selectInput = ref(null);
const dropdown = ref(null);
const validateMessage = ref(props.validate);

watch(() => props.validate, (newMessage) => {
    validateMessage.value = newMessage;
});

const normalizedOptions = computed(() => {
    return props.options.map(option => {
        if (typeof option === 'string') {
            return { value: option, label: option };
        } else if (typeof option === 'object') {
            return { value: option.value, label: option.label };
        }
        return { value: option, label: option };
    });
});

const filteredOptions = computed(() => {
    const lowerCaseSearchTerm = searchTerm.value.toLowerCase();
    return normalizedOptions.value.filter(option =>
        option.label.toLowerCase().includes(lowerCaseSearchTerm)
    );
});

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
};

const handleClick = () => {
    toggleDropdown();
    nextTick(() => {
        if (isOpen.value) selectInput.value.focus();
    });
};

const selectOption = (value, label) => {
    const finalValue = value;

    if (props.multiple) {
        const newValue = props.modelValue.includes(finalValue)
            ? props.modelValue.filter(v => v !== finalValue)
            : [...props.modelValue, finalValue];

        emit('update:modelValue', newValue);
    } else {
        emit('update:modelValue', finalValue);
        selectedLabel.value = label;
        isOpen.value = false;
    }

    emit('clear-error');
    emit('change', props.modelValue);
    validateMessage.value = '';
};

const isSelected = (value) => {
    const stringValue = String(value);
    if (props.multiple) {
        return props.modelValue.some(v => String(v) === stringValue);
    }
    return String(props.modelValue) === stringValue;
};

const removeSelection = (index) => {
    const newValue = [...props.modelValue];
    newValue.splice(index, 1);
    emit('update:modelValue', newValue);
};

const clearSelection = () => {
    emit('update:modelValue', props.multiple ? [] : '');
    selectedLabels.value = [];
    selectedLabel.value = '';
    validateMessage.value = props.validate;
    isOpen.value = true;
    nextTick(() => {
        if (isOpen.value) selectInput.value.focus();
    });
};

// const handleScroll = (event) => {
//     const container = event.currentTarget;
//     const atTop = container.scrollTop === 0;
//     const atBottom = container.scrollTop + container.clientHeight === container.scrollHeight;
    
//     if ((atTop && event.deltaY < 0) || (atBottom && event.deltaY > 0)) {
//         event.preventDefault();
//     }
// };

watch(() => props.modelValue, (newValue) => {
    if (props.multiple) {
        selectedLabels.value = newValue.length > 0
            ? normalizedOptions.value
                .filter(option => newValue.some(v => String(v) === String(option.value)))
                .map(option => option.label)
            : [];
    } else {
        selectedLabel.value = normalizedOptions.value.find(option => String(option.value) === String(newValue))?.label || '';
    }
}, { immediate: true });

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});

const handleClickOutside = (event) => {
    if (dropdown.value && !dropdown.value.contains(event.target)) {
        isOpen.value = false; // Close the dropdown if clicking outside
    }
};
</script>

