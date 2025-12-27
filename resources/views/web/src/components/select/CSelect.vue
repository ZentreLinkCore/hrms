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
    font-size: 10px;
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

.options.dropup {
    border-top-right-radius: var(--falcon-border-radius);
    border-top-left-radius: var(--falcon-border-radius);
    border-bottom-right-radius: 0;
    border-bottom-left-radius: 0;
    border-top: var(--falcon-border-width) solid var(--falcon-gray-300);
    border-bottom: none;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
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

.option-icon {
    width: 20px;
    text-align: center;
    flex-shrink: 0;
}

.option-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.selected-icon {
    margin-right: 6px;
}

.is-disabled {
    pointer-events: none;
    opacity: 0.6;
}
</style>

<template>
    <div>
        <div 
            class="dropdown" 
            :class="[{ 'is-disabled': disabled, 'is-dropup': state.isOpen && state.isDropup }, attrs.class]" 
            @click.stop="handleClick" 
            ref="dropdown"
            v-bind="{ ...attrs, class: undefined }"
        >
            <div :class="['select-input scrollbar', { 'border-radius': !state.isOpen }, { 'dropup-open': state.isOpen && state.isDropup }, { 'd-flex flex-between-center': !multiple }, validate ? 'is-invalid-value' : '']" :style="[{ 'padding-right': multiple ? '0.8rem !important' : '' }]">
                <span v-if="multiple" class="placeholder-select">
                    <span v-if="state.selectedLabels?.length > 0" class="selected-tags fs-9">
                        <span v-for="(label, index) in state.selectedLabels" :key="index" class="badge badge-subtle-info">
                            {{ label }}
                            <i class="mdi mdi-close tag-remove" @click.stop="removeSelection(index)"></i>
                        </span>
                    </span>
                    <span class="text-400" v-else>{{ placeholder }}</span>
                </span>
                <span v-else :class="['placeholder-select', !state.selectedLabel ? 'text-400' : 'text-700']">
                    <i v-if="state.selectedIcon && iconField" :class="['selected-icon', state.selectedIcon]"></i>{{ state.selectedLabel ?? placeholder }}
                </span>
                <i v-if="state.selectedLabel" class="mdi mdi-close clear-icon text-700" @click.stop="clearSelection"></i>
                <i v-if="!multiple" class="icon-lg mdi mdi-chevron-down arrow text-700" :class="{ 'open': state.isOpen }"></i>
            </div>   

            <!-- Use teleport to render options outside -->
            <teleport to="body">
                <div v-if="state.isOpen" :style="state.dropdownStyles" class="options" :class="[instanceId, { 'dropup': state.isDropup }]" ref="optionsContainer">
                    <div class="search-box-input" v-if="searchable" @click.stop>
                        <input ref="selectInput" id="search" type="text" v-model="state.searchQuery" class="search-field-input" placeholder="Search..." @click.stop="state.isOpen = true" />
                    </div>
                    <simplebar class="scrollbar-option">
                        <ul class="options-list">
                            <li class="option" v-for="option in filteredOptions" :key="option[valueField]" @click.stop="selectOption(option)"
                                :class="{ 'selected-option': isSelected(option[valueField]) }">
                                <span class="option-content">
                                    <i v-if="iconField && option[iconField]" :class="['option-icon', option[iconField]]"></i>
                                    <span>{{ option[textField] }}</span>
                                </span>
                                <i v-if="isSelected(option[valueField])" class="text-success fas fa-check check-icon"></i>
                            </li>
                        </ul>
                    </simplebar>
                </div>
            </teleport>
        </div>
        <span v-if="validate" class="error-message text-danger">{{ validate }}</span>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick, watch, useAttrs } from 'vue';
import simplebar from 'simplebar-vue';

// Disable automatic attribute inheritance since we want to control where they go
defineOptions({
    inheritAttrs: false
});

const attrs = useAttrs();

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
    iconField: {
        type: String,
        default: null,
    },
    searchable: {
        type: Boolean,
        default: false,
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    dropup: {
        type: Boolean,
        default: false,
    },
    validate: {
        type: [String, Boolean],
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'change', 'clear-error']);

// Generate unique instance ID to prevent conflicts between multiple selects
const instanceId = `cselect-${Math.random().toString(36).substr(2, 9)}`;

const state = ref({
    isOpen: false,
    isDropup: false,
    searchQuery: null,
    dropdownStyles: {},
    selectedLabels: [],
    selectedLabel: null,
    selectedIcon: null
});

const dropdown = ref(null);
const selectInput = ref(null);
const optionsContainer = ref(null);

const handleClick = () => {
    if (props.disabled) return;
    state.value.isOpen = !state.value.isOpen;
    if (state.value.isOpen) {
        nextTick(() => {
            updateDropdownPosition();
            selectInput.value?.focus();
        });
    }
};

const updateDropdownPosition = () => {
    if (!dropdown.value) return;
    const rect = dropdown.value.getBoundingClientRect();
    const estimatedDropdownHeight = 200;
    const spaceBelow = window.innerHeight - rect.bottom;
    const spaceAbove = rect.top;
    
    // Auto-detect: flip to top if not enough space below AND enough space above
    const shouldDropup = props.dropup || (spaceBelow < estimatedDropdownHeight && spaceAbove > spaceBelow);
    
    if (shouldDropup && spaceAbove > 50) {
        // Position dropdown above the input
        state.value.dropdownStyles = {
            position: 'absolute',
            top: `${rect.top + window.scrollY - Math.min(estimatedDropdownHeight, spaceAbove - 10)}px`,
            left: `${rect.left + window.scrollX}px`,
            width: `${rect.width}px`,
            zIndex: 9999,
            pointerEvents: 'auto',
            maxHeight: `${Math.min(estimatedDropdownHeight, spaceAbove - 10)}px`
        };
        state.value.isDropup = true;
    } else {
        // Position dropdown below the input (default)
        state.value.dropdownStyles = {
            position: 'absolute',
            top: `${rect.bottom + window.scrollY}px`,
            left: `${rect.left + window.scrollX}px`,
            width: `${rect.width}px`,
            zIndex: 9999,
            pointerEvents: 'auto',
            maxHeight: `${Math.min(estimatedDropdownHeight, spaceBelow - 10)}px`
        };
        state.value.isDropup = false;
    }
};

const handleOutsideEvent = (event) => {
    // Only close if this specific instance is open and the click is truly outside
    if (!state.value.isOpen) return;
    
    const isOutside = !dropdown.value?.contains(event.target) && 
                     !optionsContainer.value?.contains(event.target);
    if (isOutside) {
        state.value.isOpen = false;
    }
};

watch(() => props.modelValue, (newValue) => {
    if (props.multiple && Array.isArray(newValue)) {
        state.value.selectedLabels = newValue
            .map(val => {            
                const option = props.options.find(opt => opt[props.valueField] == (val[props.valueField] ?? val));
                return option?.[props.textField] || (val[props.valueField] ?? val);
            })
            .filter(Boolean);
    } else {
        const option = normalizedOptions.value.find(opt => 
            String(opt[props.valueField]) === String(newValue)
        );
        state.value.selectedLabel = option?.[props.textField] || null;
        state.value.selectedIcon = props.iconField ? option?.[props.iconField] || null : null;
    }  
});

const selectOption = (option) => {
    const optionValue = option[props.valueField];
    if (props.multiple) {
        const current = Array.isArray(props.modelValue) ? props.modelValue : [];
        const newValue = current.includes(optionValue) 
            ? current.filter(id => id !== optionValue)
            : [...current, optionValue];
        emit('update:modelValue', newValue);
    } else {
        emit('update:modelValue', optionValue);
        state.value.selectedLabel = option[props.textField];
        state.value.selectedIcon = props.iconField ? option[props.iconField] || null : null;
        state.value.isOpen = false;
    }
    emit('clear-error');
    emit('change', props.modelValue);
};

const isSelected = (value) => 
    props.multiple 
        ? Array.isArray(props.modelValue) && props.modelValue.includes(value)
        : String(props.modelValue) === String(value);

const removeSelection = (index) => {
    const newValue = [...props.modelValue];
    newValue.splice(index, 1);
    emit('update:modelValue', newValue);
};

const clearSelection = () => {
    emit('update:modelValue', null);
    Object.assign(state.value, {
        selectedLabel: null,
        selectedIcon: null,
        searchQuery: null,
        isOpen: true
    });
    nextTick(() => {
        updateDropdownPosition();
        selectInput.value?.focus();
    });
};

const normalizedOptions = computed(() => 
    props.options.map(option => 
        typeof option === 'object' ? option : {
            [props.valueField]: option,
            [props.textField]: option
        }
    )
);

const filteredOptions = computed(() => {
    const options = normalizedOptions.value;
    if (!props.searchable || !state.value.searchQuery) return options;
    const query = state.value.searchQuery.toLowerCase();
    return options.filter(option => 
        option[props.textField].toLowerCase().includes(query)
    );
});

// Manage dropdown state and event listeners
watch(() => state.value.isOpen, (isOpen) => {
    if (isOpen) {
        updateDropdownPosition();
        // Use capture phase to handle events before other dropdowns
        document.addEventListener('click', handleOutsideEvent, true);
        document.addEventListener('scroll', handleOutsideEvent, true);
    } else {
        document.removeEventListener('click', handleOutsideEvent, true);
        document.removeEventListener('scroll', handleOutsideEvent, true);
    }
}, { immediate: true });

onMounted(() => {
    // Initialize selected label and icon
    const option = normalizedOptions.value.find(opt => 
        String(opt[props.valueField]) === String(props.modelValue)
    );
    state.value.selectedLabel = option?.[props.textField] || null;
    state.value.selectedIcon = props.iconField ? option?.[props.iconField] || null : null;
    
    // Add global event listeners for position updates
    window.addEventListener('resize', updateDropdownPosition);
    window.addEventListener('scroll', updateDropdownPosition);
});

onBeforeUnmount(() => {
    // Cleanup all event listeners
    window.removeEventListener('resize', updateDropdownPosition);
    window.removeEventListener('scroll', updateDropdownPosition);
});
</script>