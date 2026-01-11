<template>
    <Teleport to="body">
        <Transition :name="transitionName">
            <div v-if="show" class="mobile-sheet-overlay" @click.self="handleOverlayClick">
                <div 
                    ref="sheetRef"
                    class="mobile-sheet-modal" 
                    :class="[sizeClass, { 'no-handle': !showHandle, 'is-dragging': isDragging }]"
                    :style="sheetStyle"
                >
                    <!-- Drag Handle -->
                    <div 
                        v-if="showHandle" 
                        class="sheet-handle"
                        @touchstart="onDragStart"
                        @touchmove="onDragMove"
                        @touchend="onDragEnd"
                        @mousedown="onDragStart"
                    >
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
import { ref, computed, watch, onUnmounted } from 'vue';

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

// Refs
const sheetRef = ref(null);

// Drag state
const isDragging = ref(false);
const dragStartY = ref(0);
const dragCurrentY = ref(0);
const dragOffset = ref(0);

// Computed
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

const sheetStyle = computed(() => {
    if (isDragging.value && dragOffset.value > 0) {
        return {
            transform: `translateY(${dragOffset.value}px)`,
            transition: 'none'
        };
    }
    return {};
});

// Methods
const handleOverlayClick = () => {
    if (props.closeOnOverlay) {
        close();
    }
};

const close = () => {
    emit('update:show', false);
    emit('close');
};

const getClientY = (e) => {
    return e.touches ? e.touches[0].clientY : e.clientY;
};

const onDragStart = (e) => {
    isDragging.value = true;
    dragStartY.value = getClientY(e);
    dragCurrentY.value = dragStartY.value;
    dragOffset.value = 0;
    
    // Add mouse move/up listeners for desktop
    if (!e.touches) {
        document.addEventListener('mousemove', onDragMove);
        document.addEventListener('mouseup', onDragEnd);
    }
};

const onDragMove = (e) => {
    if (!isDragging.value) return;
    
    dragCurrentY.value = getClientY(e);
    const delta = dragCurrentY.value - dragStartY.value;
    
    // Only allow dragging down (positive delta)
    dragOffset.value = Math.max(0, delta);
};

const onDragEnd = () => {
    if (!isDragging.value) return;
    
    // Remove mouse listeners
    document.removeEventListener('mousemove', onDragMove);
    document.removeEventListener('mouseup', onDragEnd);
    
    // If dragged more than 100px or 30% of sheet height, close it
    const threshold = sheetRef.value ? sheetRef.value.offsetHeight * 0.3 : 100;
    
    if (dragOffset.value > threshold) {
        close();
    }
    
    // Reset drag state
    isDragging.value = false;
    dragOffset.value = 0;
    dragStartY.value = 0;
    dragCurrentY.value = 0;
};

// Scroll prevention
watch(() => props.show, (isOpen) => {
    document.body.style.overflow = isOpen ? 'hidden' : '';
    
    // Reset drag state when closing
    if (!isOpen) {
        isDragging.value = false;
        dragOffset.value = 0;
    }
}, { immediate: true });

onUnmounted(() => {
    document.body.style.overflow = '';
    document.removeEventListener('mousemove', onDragMove);
    document.removeEventListener('mouseup', onDragEnd);
});
</script>
