<style scoped>
.dropdown {
    position: relative;
    width: 200px;
}

.select-input {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    cursor: pointer;
}

.options {
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-top: 4px;
    max-height: 200px;
    overflow-y: auto;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.search-box {
    padding: 8px;
    border-bottom: 1px solid #eee;
}

.search-input {
    width: 100%;
    padding: 6px 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.options-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.options-list li {
    padding: 8px 12px;
    cursor: pointer;
}

.options-list li:hover,
.options-list li.selected {
    background-color: #f1f1f1;
}

.is-disabled {
    pointer-events: none;
    opacity: 0.6;
}
</style>

<template>
    <div class="dropdown" :class="{ 'is-disabled': disabled }" @click="handleClick" ref="dropdown">
        <input type="text" :value="selectedOptionText" :placeholder="placeholder" readonly class="select-input"
            ref="selectInput" />

        <!-- Use teleport to render options outside -->
        <teleport to="body">
            <div v-if="isOpen" :style="dropdownStyles" class="options" ref="optionsContainer">
                <div class="search-box" v-if="searchable" @click.stop>
                <input id="search"
                    type="text"
                    v-model="searchQuery"
                    class="search-input"
                    placeholder="Search..."
                />
                </div>

                <ul class="options-list">
                    <li v-for="option in filteredOptions" :key="option[valueField]" @click.stop="selectOption(option)"
                        :class="{ selected: option[valueField] === modelValue }">
                        {{ option[textField] }}
                    </li>
                </ul>
            </div>
        </teleport>
    </div>
</template>

<script setup>
import {
    ref,
    computed,
    onMounted,
    onBeforeUnmount,
    nextTick,
    watch,
} from 'vue';

const props = defineProps({
    options: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: [String, Number, null],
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
        default: 'value',
    },
    searchable: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const searchQuery = ref('');
const dropdown = ref(null);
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

const handleClickOutside = (event) => {
    if (
        dropdown.value &&
        !dropdown.value.contains(event.target) &&
        !optionsContainer.value?.contains(event.target)
    ) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    window.addEventListener('resize', updateDropdownPosition);
    window.addEventListener('scroll', updateDropdownPosition);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    window.removeEventListener('resize', updateDropdownPosition);
    window.removeEventListener('scroll', updateDropdownPosition);
});

const selectedOptionText = computed(() => {
    const selected = props.options.find(
        (option) => option[props.valueField] === props.modelValue
    );
    return selected ? selected[props.textField] : '';
});

const selectOption = (option) => {
    emit('update:modelValue', option[props.valueField]);
    isOpen.value = false;
};

const filteredOptions = computed(() => {
    if (!props.searchable || !searchQuery.value) return props.options;
    return props.options.filter((option) =>
        option[props.textField]
            .toLowerCase()
            .includes(searchQuery.value.toLowerCase())
    );
});
</script>