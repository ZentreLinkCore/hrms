<template>
    <Teleport to="body">
        <Transition :name="transitionName">
            <div v-if="show" class="mobile-sheet-overlay" @click.self="handleOverlayClick">
                <div class="mobile-sheet-modal" :class="[sizeClass, { 'no-handle': !showHandle }]">
                    <!-- Drag Handle -->
                    <div v-if="showHandle" class="sheet-handle">
                        <div class="handle-bar"></div>
                    </div>
                    
                    <!-- Header -->
                    <div v-if="$slots.header || title" class="sheet-header" :class="headerClass">
                        <slot name="header">
                            <h3 class="sheet-title">{{ title }}</h3>
                        </slot>
                        <button v-if="showClose" class="sheet-close" @click="close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Content -->
                    <div class="sheet-content" :class="{ 'has-footer': $slots.footer }">
                        <slot></slot>
                    </div>
                    
                    <!-- Footer -->
                    <div v-if="$slots.footer" class="sheet-footer">
                        <slot name="footer"></slot>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { computed, watch, onUnmounted } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    title: {
        type: String,
        default: ''
    },
    size: {
        type: String,
        default: 'auto', // 'auto', 'small', 'medium', 'large', 'full'
        validator: (value) => ['auto', 'small', 'medium', 'large', 'full'].includes(value)
    },
    showHandle: {
        type: Boolean,
        default: true
    },
    showClose: {
        type: Boolean,
        default: true
    },
    headerClass: {
        type: String,
        default: ''
    },
    closeOnOverlay: {
        type: Boolean,
        default: true
    },
    transition: {
        type: String,
        default: 'slide-up' // 'slide-up', 'fade', 'scale'
    }
});

const emit = defineEmits(['update:show', 'close']);

const transitionName = computed(() => {
    const transitions = {
        'slide-up': 'mobile-sheet-slide',
        'fade': 'mobile-sheet-fade',
        'scale': 'mobile-sheet-scale'
    };
    return transitions[props.transition] || 'mobile-sheet-slide';
});

const sizeClass = computed(() => {
    return props.size !== 'auto' ? `sheet-${props.size}` : '';
});

const handleOverlayClick = () => {
    if (props.closeOnOverlay) {
        close();
    }
};

const close = () => {
    emit('update:show', false);
    emit('close');
};

// Scroll prevention
watch(() => props.show, (isOpen) => {
    document.body.style.overflow = isOpen ? 'hidden' : '';
}, { immediate: true });

onUnmounted(() => {
    document.body.style.overflow = '';
});
</script>
