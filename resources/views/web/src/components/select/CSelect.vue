<style scoped>
.dropdown {
    position: relative;
}

.select-input {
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
    overflow-y: auto;
    overflow-x: hidden;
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
    font-size: 0.775rem !important;
}

.tag {
    background-color: #e0f7fa;
    border-radius: 3px;
    padding: 2px 5px;
    display: flex;
    align-items: center;
}

.border-radius {
    border-radius: var(--falcon-border-radius);
}

.arrow {
    position: absolute;
    right: 10px;
    transition: transform 0.3s ease;
}

.arrow.open {
    transform: rotate(180deg);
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

.options {
    background-color: var(--falcon-quaternary-bg);
    border: var(--falcon-border-width) solid var(--falcon-gray-300);
    border-bottom-right-radius: var(--falcon-border-radius);
    border-bottom-left-radius: var(--falcon-border-radius);
    border-top: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.search-box-input {
    display: block;
    padding: 8px;
}

.search-field-input {
    padding: 4px;
    width: 100%;
    outline: none;
    box-sizing: border-box;
    border: 1px solid #aaa;
    background-color: var(--falcon-quaternary-bg);
    border-radius: var(--falcon-border-radius);
    font-size: 0.775rem !important;
}

.search-field-input:focus {
    outline: 0;
    border: 1px solid #3c8dbc;
}

.options-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.options-list li {
    padding: 5px 12px;
    cursor: pointer;
}

.options-list li:hover,
.options-list li.selected {
    background-color: #e0f7fa;
    font-weight: bold;
}

.scrollbar-option {
    max-height: 200px;
}

.option {
    padding: 0;
    cursor: pointer;
    transition: background-color 0.2s ease;
    position: relative;
    /* white-space: nowrap; */
    font-size: .775rem !important;
}

.option:hover {
    background-color: #e0f7fa;
    color: #333;
    z-index: 0;
    pointer-events: auto;
}

.selected-option {
    background-color: #e0f7fa;
    font-weight: bold;
    color: #333;
}

.check-icon {
    position: absolute;
    right: 10px;
    margin-top: 5px;
}

.is-disabled {
    pointer-events: none;
    opacity: 0.6;
}
</style>

<template>
    <div class="dropdown" :class="{ 'is-disabled': disabled }" @click="handleClick" ref="dropdown">
        <div :class="['select-input scrollbar', { 'border-radius': !isOpen }, { 'd-flex flex-between-center': !multiple }, validate ? 'is-invalid-value' : '']" :style="[{ 'padding-right': multiple ? '0.8rem !important' : '' }]">
            <span v-if="multiple" class="placeholder-select">
                <span v-if="selectedLabels?.length > 0" class="selected-tags fs-9">
                    <span v-for="(label, index) in selectedLabels" :key="index" class="badge badge-subtle-info">
                        {{ label }}
                        <i class="mdi mdi-close tag-remove" @click.stop="removeSelection(index)"></i>
                    </span>
                </span>
                <span class="text-400" v-else>{{ placeholder }}</span>
            </span>
            <span v-else :class="`placeholder-select ${!selectedLabel ? 'text-400' : 'text-700'}`">
                {{ selectedLabel ?? placeholder }}
            </span>
            <i v-if="selectedLabel" class="mdi mdi-close clear-icon text-700" @click.stop="clearSelection"></i>
            <i v-if="!multiple" class="icon-lg mdi mdi-chevron-down arrow text-700" :class="{ 'open': isOpen }"></i>
        </div>   

        <!-- Use teleport to render options outside -->
        <teleport to="body">
            <div v-if="isOpen" :style="dropdownStyles" class="options" ref="optionsContainer">
                <div class="search-box-input" v-if="searchable" @click.stop>
                    <input ref="selectInput" id="search" type="text" v-model="searchQuery" class="search-field-input" placeholder="Search..." @click.stop="isOpen = true" />
                </div>
                <simplebar class="scrollbar-option">
                    <ul class="options-list">
                        <li class="option" v-for="option in filteredOptions" :key="option[valueField]" @click.stop="selectOption(option)"
                            :class="{ 'selected-option': isSelected(option.id) }">
                            {{ option[textField] }}
                            <i v-if="isSelected(option.id)" class="text-success fas fa-check check-icon"></i>
                        </li>
                    </ul>
                </simplebar>
            </div>
        </teleport>
    </div>
    <span v-if="validate" class="error-message text-danger">{{ validate }}</span>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick, watch } from 'vue';
import simplebar from 'simplebar-vue';

const props = defineProps({
    options: {
        type: Array,
        default: () => [],
    },
    modelValue: {
        type: [String, Number, Array, null],
        default: null,
    },
    placeholder: {
        type: String,
        default: 'Select an option',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    textField: {
        type: String,
        default: 'text',
    },
    valueField: {
        type: String,
        default: 'id',
    },
    searchable: {
        type: Boolean,
        default: false,
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    validate: {
        type: [String, Boolean],
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'change', 'clear-error']);

const isOpen = ref(false);
const searchQuery = ref(null);
const dropdown = ref(null);
const selectedLabels = ref([]);
const selectedLabel = ref(null);
const selectInput = ref(null);
const optionsContainer = ref(null);
const dropdownStyles = ref({});

const toggleDropdown = () => {
    if (!props.disabled) isOpen.value = !isOpen.value;
};

const handleClick = () => {
    toggleDropdown();
    nextTick(() => {
        if (isOpen.value) {
            updateDropdownPosition();
            selectInput.value?.focus();
        }
    });
};

const updateDropdownPosition = () => {
    if (dropdown.value) {
        const rect = dropdown.value.getBoundingClientRect();
        dropdownStyles.value = {
            position: 'absolute',
            top: `${rect.bottom + window.scrollY}px`,
            left: `${rect.left + window.scrollX}px`,
            width: `${rect.width}px`,
            zIndex: 9999,
            pointerEvents: 'auto'
        };
    }
};

const handleOutsideScroll = (event) => {
    // Check if the scroll target is outside the dropdown or options container
    const isOutside =
        !dropdown.value?.contains(event.target) &&
        !optionsContainer.value?.contains(event.target);

    if (isOutside) {
        isOpen.value = false;
    }
};

const handleClickOutside = (event) => {
    if (
        dropdown.value &&
        !dropdown.value.contains(event.target) &&
        !optionsContainer.value?.contains(event.target)
    ) {
        isOpen.value = false;
    }
};

watch(() => props.modelValue, (newValue) => {
    if (props.multiple && Array.isArray(newValue)) {
        selectedLabels.value = newValue.map(val => {            
            const option = props.options.find(opt => opt.id == (val.id ?? val));
            return option ? option[props.textField] : (val.id ?? val);
        }).filter(label => label !== null);
    } else {
        const option = normalizedOptions.value.find(option => String(option.id) === String(newValue));
        selectedLabel.value = option ? option[props.textField] : null;
    }  
});

const selectOption = (option) => {
    if (props.multiple) {
        const newValue = Array.isArray(props.modelValue) ? [...props.modelValue] : [];
        const exists = newValue.includes(option.id);
        if (exists) {
            emit('update:modelValue', newValue.filter(id => id !== option.id));
        } else {
            emit('update:modelValue', [...newValue, option.id]);
        }
    } else {
        emit('update:modelValue', option.id);
        selectedLabel.value = option.text;
        isOpen.value = false;
    }
    
    emit('clear-error');
    emit('change', props.modelValue);
};

const isSelected = (value) => {
    if (props.multiple) {
        return Array.isArray(props.modelValue) && props.modelValue.includes(value);
    }
    return String(props.modelValue) === String(value);
};

const removeSelection = (index) => {
    const newValue = [...props.modelValue];
    newValue.splice(index, 1);
    emit('update:modelValue', newValue);
};

const clearSelection = () => {
    emit('update:modelValue', null);
    selectedLabel.value = null;
    searchQuery.value = null;
    isOpen.value = true;
    nextTick(() => {
        if (isOpen.value) {
            updateDropdownPosition();
            selectInput.value?.focus();
        }
    });
};

const normalizedOptions = computed(() => {
    return props.options.map(option => {
        if (typeof option === 'object') {
            return option; // Already in correct format
        }
        return {
            [props.valueField]: option,
            [props.textField]: option
        };
    });
});

const selectedOptionText = computed(() => {
    const selected = normalizedOptions.value.find(
        (option) => option[props.valueField] === props.modelValue
    );
    return selected ? selected[props.textField] : '';
});

const filteredOptions = computed(() => {
    if (!props.searchable || !searchQuery.value) return normalizedOptions.value;
    return normalizedOptions.value.filter((option) =>
        option[props.textField]
            .toLowerCase()
            .includes(searchQuery.value.toLowerCase())
    );
});

onMounted(() => {
    const option = normalizedOptions.value.find(option => String(option.id) === String(props.modelValue));
    selectedLabel.value = option ? option[props.textField] : null;
    
    document.addEventListener('click', handleClickOutside);
    window.addEventListener('resize', updateDropdownPosition);
    window.addEventListener('scroll', updateDropdownPosition);
    document.addEventListener('scroll', handleOutsideScroll, true);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    window.removeEventListener('resize', updateDropdownPosition);
    window.removeEventListener('scroll', updateDropdownPosition);
    document.removeEventListener('scroll', handleOutsideScroll, true);
});
</script>