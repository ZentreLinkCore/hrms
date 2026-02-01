<style lang="scss">
@use '../../../assets/style/scss/components/cselect';
</style>

<template>
    <div class="c-select" :class="{ 'is-open': isOpen, 'is-disabled': disabled, 'is-focused': isOpen, 'is-multiple': multiple }" ref="selectRef">
        <!-- Selected Display / Search Input -->
        <div class="c-select-control" @click="toggleDropdown">
            <div class="c-select-value-container">
                <!-- Multiple selection tags -->
                <template v-if="multiple && selectedValues.length > 0">
                    <div class="c-select-tags">
                        <span 
                            v-for="val in selectedValues" 
                            :key="val.value" 
                            class="c-select-tag"
                        >
                            <img v-if="val.image" :src="val.image" class="c-select-tag-image" :alt="val.label" />
                            <i v-else-if="val.icon" :class="val.icon" class="c-select-tag-icon"></i>
                            <span class="c-select-tag-label">{{ val.label }}</span>
                            <span class="c-select-tag-remove" @click.stop="removeValue(val.value)">
                                <i class="fas fa-times"></i>
                            </span>
                        </span>
                        <input
                            v-if="searchable"
                            ref="searchInput"
                            type="text"
                            class="c-select-search c-select-search-inline"
                            v-model="searchQuery"
                            :placeholder="selectedValues.length === 0 ? placeholder : ''"
                            @click.stop
                            @keydown.down.prevent="navigateOptions(1)"
                            @keydown.up.prevent="navigateOptions(-1)"
                            @keydown.enter.prevent="selectHighlighted"
                            @keydown.backspace="handleBackspace"
                            @keydown.esc="closeDropdown"
                            @focus="openDropdown"
                        />
                    </div>
                </template>
                <!-- Single selection or empty multiple -->
                <template v-else>
                    <input
                        v-if="searchable && isOpen"
                        ref="searchInput"
                        type="text"
                        class="c-select-search"
                        v-model="searchQuery"
                        :placeholder="selectedLabel || placeholder"
                        @click.stop
                        @keydown.down.prevent="navigateOptions(1)"
                        @keydown.up.prevent="navigateOptions(-1)"
                        @keydown.enter.prevent="selectHighlighted"
                        @keydown.esc="closeDropdown"
                    />
                    <span v-else class="c-select-value" :class="{ 'is-placeholder': !selectedLabel }">
                        <template v-if="selectedOption">
                            <img v-if="selectedOption.image" :src="selectedOption.image" class="c-select-value-image" :alt="selectedOption.label" />
                            <i v-else-if="selectedOption.icon" :class="selectedOption.icon" class="c-select-value-icon"></i>
                        </template>
                        {{ selectedLabel || placeholder }}
                    </span>
                </template>
            </div>
            <div class="c-select-indicators">
                <span v-if="clearable && hasValue" class="c-select-clear" @click.stop="clearSelection">
                    <i class="fas fa-times"></i>
                </span>
                <span class="c-select-separator"></span>
                <span class="c-select-arrow">
                    <svg height="20" width="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                        <path d="M4.516 7.548c0.436-0.446 1.043-0.481 1.576 0l3.908 3.747 3.908-3.747c0.533-0.481 1.141-0.446 1.574 0 0.436 0.445 0.408 1.197 0 1.615-0.406 0.418-4.695 4.502-4.695 4.502-0.217 0.223-0.502 0.335-0.787 0.335s-0.57-0.112-0.789-0.335c0 0-4.287-4.084-4.695-4.502s-0.436-1.17 0-1.615z"></path>
                    </svg>
                </span>
            </div>
        </div>

        <!-- Dropdown -->
        <Teleport to="body">
            <Transition name="c-select-dropdown">
                <div v-if="isOpen" class="c-select-dropdown" :style="dropdownStyle" ref="dropdownRef">
                    <!-- Options List -->
                    <ul class="c-select-options" ref="optionsRef">
                        <li
                            v-for="(option, index) in filteredOptions"
                            :key="option.value"
                            class="c-select-option"
                            :class="{ 
                                'is-selected': isSelected(option.value),
                                'is-highlighted': index === highlightedIndex 
                            }"
                            @click="selectOption(option)"
                            @mouseenter="highlightedIndex = index"
                        >
                            <span v-if="multiple" class="c-select-option-checkbox" :class="{ 'is-checked': isSelected(option.value) }">
                                <i v-if="isSelected(option.value)" class="fas fa-check"></i>
                            </span>
                            <img v-if="option.image" :src="option.image" class="c-select-option-image" :alt="option.label" />
                            <i v-else-if="option.icon" :class="option.icon" class="c-select-option-icon"></i>
                            <span class="c-select-option-label">{{ option.label }}</span>
                            <span v-if="!multiple && isSelected(option.value)" class="c-select-option-check">
                                <i class="fas fa-check"></i>
                            </span>
                        </li>
                        <li v-if="filteredOptions.length === 0" class="c-select-no-results">
                            <i class="fas fa-search"></i>
                            <span>No options found</span>
                        </li>
                    </ul>
                </div>
            </Transition>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number, Boolean, Array, null],
        default: ''
    },
    options: {
        type: Array,
        default: () => []
    },
    placeholder: {
        type: String,
        default: 'Select an option'
    },
    searchPlaceholder: {
        type: String,
        default: 'Search...'
    },
    searchable: {
        type: Boolean,
        default: true
    },
    clearable: {
        type: Boolean,
        default: false
    },
    multiple: {
        type: Boolean,
        default: false
    },
    disabled: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:modelValue', 'change', 'clear']);

// Refs
const selectRef = ref(null);
const searchInput = ref(null);
const optionsRef = ref(null);
const dropdownRef = ref(null);

// State
const isOpen = ref(false);
const searchQuery = ref('');
const highlightedIndex = ref(0);
const dropdownStyle = ref({});

// Normalize options to always have {value, label, icon, image} format
const normalizedOptions = computed(() => {
    return props.options.map(option => {
        if (typeof option === 'object' && option !== null) {
            return {
                value: option.value ?? option.id ?? option,
                label: option.label ?? option.text ?? option.name ?? String(option.value ?? option),
                icon: option.icon ?? null,
                image: option.image ?? option.pic ?? option.avatar ?? null
            };
        }
        return { value: option, label: String(option), icon: null, image: null };
    });
});

// Filter options based on search query
const filteredOptions = computed(() => {
    if (!searchQuery.value) return normalizedOptions.value;
    
    const query = searchQuery.value.toLowerCase();
    return normalizedOptions.value.filter(option => 
        option.label.toLowerCase().includes(query)
    );
});

// Check if has value (single or multiple)
const hasValue = computed(() => {
    if (props.multiple) {
        return Array.isArray(props.modelValue) && props.modelValue.length > 0;
    }
    return props.modelValue !== '' && props.modelValue !== null && props.modelValue !== undefined;
});

// Get selected values for multiple mode
const selectedValues = computed(() => {
    if (!props.multiple || !Array.isArray(props.modelValue)) return [];
    return props.modelValue.map(val => {
        const option = normalizedOptions.value.find(opt => opt.value === val);
        return option || { value: val, label: String(val), icon: null, image: null };
    });
});

// Get selected option (single mode) - for icon/image display
const selectedOption = computed(() => {
    if (props.multiple) return null;
    return normalizedOptions.value.find(opt => opt.value === props.modelValue) || null;
});

// Get selected option label (single mode)
const selectedLabel = computed(() => {
    if (props.multiple) {
        if (!Array.isArray(props.modelValue) || props.modelValue.length === 0) return '';
        return `${props.modelValue.length} selected`;
    }
    const selected = normalizedOptions.value.find(opt => opt.value === props.modelValue);
    return selected ? selected.label : '';
});

// Check if option is selected
const isSelected = (value) => {
    if (props.multiple) {
        return Array.isArray(props.modelValue) && props.modelValue.includes(value);
    }
    return props.modelValue === value;
};

// Calculate dropdown position
const updateDropdownPosition = () => {
    if (!selectRef.value) return;
    
    const rect = selectRef.value.getBoundingClientRect();
    const spaceBelow = window.innerHeight - rect.bottom;
    const spaceAbove = rect.top;
    const dropdownHeight = 250;
    
    const openAbove = spaceBelow < dropdownHeight && spaceAbove > spaceBelow;
    
    dropdownStyle.value = {
        position: 'fixed',
        left: `${rect.left}px`,
        width: `${rect.width}px`,
        zIndex: 9999,
        ...(openAbove 
            ? { bottom: `${window.innerHeight - rect.top + 4}px` }
            : { top: `${rect.bottom + 4}px` }
        )
    };
};

// Toggle dropdown
const toggleDropdown = () => {
    if (props.disabled) return;
    
    if (isOpen.value) {
        closeDropdown();
    } else {
        openDropdown();
    }
};

// Open dropdown
const openDropdown = () => {
    if (isOpen.value) return;
    
    isOpen.value = true;
    searchQuery.value = '';
    highlightedIndex.value = 0;
    
    updateDropdownPosition();
    
    // Find current selected index (for single mode)
    if (!props.multiple) {
        const selectedIndex = filteredOptions.value.findIndex(opt => opt.value === props.modelValue);
        if (selectedIndex > -1) {
            highlightedIndex.value = selectedIndex;
        }
    }
    
    nextTick(() => {
        if (props.searchable && searchInput.value) {
            searchInput.value.focus();
        }
        scrollToHighlighted();
    });
    
    window.addEventListener('scroll', updateDropdownPosition, true);
    window.addEventListener('resize', updateDropdownPosition);
};

// Close dropdown
const closeDropdown = () => {
    isOpen.value = false;
    searchQuery.value = '';
    
    window.removeEventListener('scroll', updateDropdownPosition, true);
    window.removeEventListener('resize', updateDropdownPosition);
};

// Clear selection
const clearSelection = () => {
    if (props.multiple) {
        emit('update:modelValue', []);
    } else {
        emit('update:modelValue', '');
    }
    emit('clear');
};

// Remove value from multiple selection
const removeValue = (value) => {
    if (!props.multiple || !Array.isArray(props.modelValue)) return;
    
    const newValue = props.modelValue.filter(v => v !== value);
    emit('update:modelValue', newValue);
    emit('change', newValue);
};

// Handle backspace in multiple mode
const handleBackspace = () => {
    if (props.multiple && searchQuery.value === '' && Array.isArray(props.modelValue) && props.modelValue.length > 0) {
        const newValue = [...props.modelValue];
        newValue.pop();
        emit('update:modelValue', newValue);
        emit('change', newValue);
    }
};

// Select option
const selectOption = (option) => {
    if (props.multiple) {
        let newValue;
        if (Array.isArray(props.modelValue)) {
            if (props.modelValue.includes(option.value)) {
                // Remove if already selected
                newValue = props.modelValue.filter(v => v !== option.value);
            } else {
                // Add to selection
                newValue = [...props.modelValue, option.value];
            }
        } else {
            newValue = [option.value];
        }
        emit('update:modelValue', newValue);
        emit('change', newValue);
        searchQuery.value = '';
        // Don't close dropdown in multiple mode
        nextTick(() => {
            if (searchInput.value) {
                searchInput.value.focus();
            }
        });
    } else {
        emit('update:modelValue', option.value);
        emit('change', option);
        closeDropdown();
    }
};

// Navigate options with keyboard
const navigateOptions = (direction) => {
    const newIndex = highlightedIndex.value + direction;
    if (newIndex >= 0 && newIndex < filteredOptions.value.length) {
        highlightedIndex.value = newIndex;
        scrollToHighlighted();
    }
};

// Select highlighted option
const selectHighlighted = () => {
    if (filteredOptions.value[highlightedIndex.value]) {
        selectOption(filteredOptions.value[highlightedIndex.value]);
    }
};

// Scroll to highlighted option
const scrollToHighlighted = () => {
    nextTick(() => {
        if (optionsRef.value) {
            const highlighted = optionsRef.value.querySelector('.is-highlighted');
            if (highlighted) {
                highlighted.scrollIntoView({ block: 'nearest' });
            }
        }
    });
};

// Click outside handler
const handleClickOutside = (event) => {
    if (selectRef.value && !selectRef.value.contains(event.target) && 
        dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        closeDropdown();
    }
};

// Reset highlighted index when search changes
watch(searchQuery, () => {
    highlightedIndex.value = 0;
});

// Event listeners
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    window.removeEventListener('scroll', updateDropdownPosition, true);
    window.removeEventListener('resize', updateDropdownPosition);
});
</script>