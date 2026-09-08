<style scoped>
/* Scrollbar styling for options list */
.scrollbar::-webkit-scrollbar {
    width: 5px;
}
.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.scrollbar::-webkit-scrollbar-thumb {
    background-color: #e2e8f0;
    border-radius: 10px;
    transition: background 0.3s;
}
[data-bs-theme="dark"] .scrollbar::-webkit-scrollbar-thumb {
    background-color: #334155;
}
.scrollbar:hover::-webkit-scrollbar-thumb {
    background-color: #cbd5e1;
}
[data-bs-theme="dark"] .scrollbar:hover::-webkit-scrollbar-thumb {
    background-color: #475569;
}

/* Dropdown transition classes */
.c-select-dropdown-enter-active,
.c-select-dropdown-leave-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
}
.c-select-dropdown-enter-from,
.c-select-dropdown-leave-to {
    opacity: 0;
    transform: scale(0.98) translateY(-4px);
}
</style>

<template>
    <div 
        class="relative w-full font-sans text-sm leading-normal transition-opacity duration-200" 
        :class="{ 'opacity-50 pointer-events-none cursor-not-allowed': disabled }" 
        ref="selectRef"
        v-bind="$attrs"
    >
        <!-- Selected Display / Search Input -->
        <div 
            class="flex items-center justify-between min-h-[40px] cursor-pointer transition-all duration-200 hover:border-teal-500/50"
            :class="[
                isOpen ? 'border-teal-500 ring-2 ring-teal-500/10 shadow-sm' : '',
                !effectiveControlClass.includes('rounded-') ? 'rounded-lg' : '',
                effectiveControlClass
            ]"
            @click="toggleDropdown"
        >
            <div class="flex-1 flex items-center flex-wrap px-3 py-1 min-h-[38px] gap-1.5 overflow-hidden">
                <!-- Multiple selection tags -->
                <template v-if="multiple && selectedValues.length > 0">
                    <div class="flex flex-wrap items-center gap-1.5 flex-1 min-w-0 max-h-[100px] overflow-y-auto overflow-x-hidden scrollbar pr-2.5 py-0.5">
                        <span 
                            v-for="val in selectedValues" 
                            :key="val.value" 
                            class="inline-flex items-center gap-1.5 pl-2.5 pr-1.5 py-0.5 bg-teal-50/80 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 rounded-md text-[0.8125rem] font-medium min-w-0 max-w-[180px] transition-all duration-150 border border-teal-100/50 dark:border-teal-800/30"
                        >
                            <img v-if="val.image" :src="val.image" class="w-[18px] h-[18px] rounded-full object-cover flex-shrink-0" :alt="val.label" />
                            <i v-else-if="val.icon" :class="val.icon" class="text-[12px] flex-shrink-0 opacity-80"></i>
                            <span class="overflow-hidden text-ellipsis whitespace-nowrap min-w-0 flex-1">{{ val.label }}</span>
                            <span 
                                class="flex items-center justify-center w-4 h-4 rounded-full cursor-pointer transition-all duration-150 hover:bg-teal-100 dark:hover:bg-teal-800 hover:text-teal-900 dark:hover:text-teal-100 shrink-0" 
                                @click.stop="removeValue(val.value)"
                            >
                                <i class="fas fa-times text-[8px]"></i>
                            </span>
                        </span>
                        <input
                            v-if="searchable"
                            ref="searchInput"
                            type="text"
                            class="flex-1 min-w-[60px] border-none outline-none bg-transparent text-slate-700 dark:text-slate-200 py-0.5 px-0 placeholder:text-slate-400 dark:placeholder:text-slate-500"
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
                        class="flex-1 border-none outline-none bg-transparent font-medium w-full p-0 m-0 text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 placeholder:font-normal"
                        v-model="searchQuery"
                        :placeholder="selectedLabel || placeholder"
                        @click.stop
                        @keydown.down.prevent="navigateOptions(1)"
                        @keydown.up.prevent="navigateOptions(-1)"
                        @keydown.enter.prevent="selectHighlighted"
                        @keydown.esc="closeDropdown"
                    />
                    <span 
                        v-else 
                        class="flex items-center gap-2 overflow-hidden text-ellipsis whitespace-nowrap text-slate-700 dark:text-slate-200 font-medium" 
                        :class="{ 'text-slate-400 dark:text-slate-500 font-normal': !selectedLabel }"
                    >
                        <template v-if="selectedOption">
                            <img v-if="selectedOption.image" :src="selectedOption.image" class="w-6 h-6 rounded-full object-cover flex-shrink-0" :alt="selectedOption.label" />
                            <i v-else-if="selectedOption.icon" :class="selectedOption.icon" class="text-[14px] flex-shrink-0 text-teal-600 dark:text-teal-400"></i>
                        </template>
                        {{ selectedLabel || placeholder }}
                    </span>
                </template>
            </div>
            <div class="flex items-center pr-3 gap-1.5">
                <span v-if="clearable && hasValue" class="flex items-center justify-center w-5 h-5 rounded-full text-slate-400 dark:text-slate-500 transition-all duration-150 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-red-500" @click.stop="clearSelection">
                    <i class="fas fa-times text-[10px]"></i>
                </span>
                <span class="w-px h-5 bg-slate-200 dark:bg-slate-800 mx-1"></span>
                <span class="flex items-center justify-center text-slate-400 dark:text-slate-500 transition-transform duration-[250ms]" :class="{ 'rotate-180 text-teal-500 dark:text-teal-400': isOpen }">
                    <svg height="18" width="18" viewBox="0 0 20 20" aria-hidden="true" focusable="false" class="fill-current">
                        <path d="M4.516 7.548c0.436-0.446 1.043-0.481 1.576 0l3.908 3.747 3.908-3.747c0.533-0.481 1.141-0.446 1.574 0 0.436 0.445 0.408 1.197 0 1.615-0.406 0.418-4.695 4.502-4.695 4.502-0.217 0.223-0.502 0.335-0.787 0.335s-0.57-0.112-0.789-0.335c0 0-4.287-4.084-4.695-4.502s-0.436-1.17 0-1.615z"></path>
                    </svg>
                </span>
            </div>
        </div>

        <!-- Dropdown -->
        <Teleport to="body">
            <Transition name="c-select-dropdown">
                <div v-if="isOpen" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-xl dark:shadow-[0_10px_40px_rgba(0,0,0,0.4)] overflow-hidden" :style="dropdownStyle" ref="dropdownRef">
                    <!-- Options List -->
                    <ul class="list-none m-0 p-1.5 max-h-[250px] overflow-y-auto overscroll-contain scrollbar" ref="optionsRef">
                        <li
                            v-for="(option, index) in filteredOptions"
                            :key="option.value"
                            class="flex items-center justify-between px-3 py-2.5 rounded-lg cursor-pointer transition-all duration-150 text-sm text-slate-700 dark:text-slate-200 mb-0.5 last:mb-0"
                            :class="{ 
                                'bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 font-semibold shadow-sm': isSelected(option.value),
                                'bg-slate-50 dark:bg-slate-800/50': index === highlightedIndex && !isSelected(option.value),
                                'hover:bg-teal-100/50 dark:hover:bg-teal-900/40': isSelected(option.value) && index === highlightedIndex
                            }"
                            @click="selectOption(option)"
                            @mouseenter="highlightedIndex = index"
                        >
                            <div class="flex items-center flex-1 overflow-hidden">
                                <span v-if="multiple" 
                                    class="flex items-center justify-center w-[18px] h-[18px] mr-3 border border-slate-300 dark:border-slate-700 rounded-md bg-white dark:bg-slate-800 transition-all duration-150 flex-shrink-0"
                                    :class="{ 'bg-teal-600 border-teal-600 dark:bg-teal-500 dark:border-teal-500': isSelected(option.value) }"
                                >
                                    <i v-if="isSelected(option.value)" class="fas fa-check text-[10px] text-white"></i>
                                </span>
                                <img v-if="option.image" :src="option.image" class="w-7 h-7 rounded-full object-cover flex-shrink-0 mr-3 shadow-sm" :alt="option.label" />
                                <i v-else-if="option.icon" 
                                    class="text-[17px] flex-shrink-0 mr-3 w-5 text-center text-slate-400 dark:text-slate-500"
                                    :class="[option.icon, { 'text-teal-600 dark:text-teal-400': isSelected(option.value) }]"
                                ></i>
                                <span class="flex-1 overflow-hidden text-ellipsis whitespace-nowrap">{{ option.label }}</span>
                            </div>
                            <span v-if="!multiple && isSelected(option.value)" class="flex items-center justify-center w-5 h-5 ml-2 text-teal-600 dark:text-teal-400 group">
                                <i class="fas fa-check text-[11px]"></i>
                            </span>
                        </li>
                        <li v-if="filteredOptions.length === 0" class="flex flex-col items-center justify-center py-8 px-4 text-slate-400 dark:text-slate-500 text-sm gap-2.5">
                            <i class="fas fa-search text-3xl opacity-30"></i>
                            <span class="font-medium">No results matched your search</span>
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
    },
    controlClass: {
        type: String,
        default: ''
    },
    inputClass: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['update:modelValue', 'change', 'clear']);

// Computed control class with default fallback
const effectiveControlClass = computed(() => {
    return props.controlClass || props.inputClass || 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800';
});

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
    return normalizedOptions.value.find(opt => String(opt.value) === String(props.modelValue)) || null;
});

// Get selected option label (single mode)
const selectedLabel = computed(() => {
    if (props.multiple) {
        if (!Array.isArray(props.modelValue) || props.modelValue.length === 0) return '';
        return `${props.modelValue.length} selected`;
    }
    const selected = normalizedOptions.value.find(opt => String(opt.value) === String(props.modelValue));
    return selected ? selected.label : '';
});

// Check if option is selected
const isSelected = (value) => {
    if (props.multiple) {
        return Array.isArray(props.modelValue) && props.modelValue.some(val => String(val) === String(value));
    }
    return String(props.modelValue) === String(value);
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