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
                        @mousedown="onDragStart"
                    >
                        <div class="handle-bar"></div>
                    </div>
                    
                    <!-- Header -->
                    <div 
                        v-if="$slots.header || title" 
                        class="sheet-header" 
                        :class="headerClass"
                        @touchstart="onHeaderDragStart"
                        @mousedown="onHeaderDragStart"
                    >
                        <slot name="header">
                            <h3 class="sheet-title">{{ title }}</h3>
                        </slot>
                        <button v-if="showClose" class="sheet-close" @click="close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Content -->
                    <div 
                        ref="contentRef" 
                        class="sheet-content" 
                        :class="{ 'has-footer': $slots.footer }"
                        @scroll="onContentScroll"
                    >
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
import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue';
import { modalRegistry } from '@mobile/src/utils/modalRegistry';

// ===== Configuration =====
const CONFIG = {
    SCROLL_THRESHOLD: 5,
    DRAG_THRESHOLD: 15,
    DRAG_TIME_THRESHOLD: 50,
    VELOCITY_THRESHOLD: 0.5,
    CLOSE_THRESHOLD: 0.3
};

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
const contentRef = ref(null);
let registrationId = null;

// Drag state
const isDragging = ref(false);
const dragOffset = ref(0);

const drag = reactive({
    startY: 0,
    lastY: 0,
    lastTime: 0,
    velocity: 0,
    scrollableChild: null,
    isAtTop: true
});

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

// ===== Helpers =====
const getY = (e) => e.touches?.[0]?.clientY ?? e.clientY;

const isInteractive = (el) => el?.closest('button, a, input, textarea, select');
const isFormElement = (el) => el?.closest('input, textarea, select');

const setTouchAction = (val) => {
    if (contentRef.value) contentRef.value.style.touchAction = val;
};

const findScrollableParent = (el) => {
    while (el && el !== contentRef.value) {
        const { overflowY } = getComputedStyle(el);
        if ((overflowY === 'auto' || overflowY === 'scroll') && el.scrollHeight > el.clientHeight) {
            return el;
        }
        el = el.parentElement;
    }
    return null;
};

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

// ===== Drag Functions =====
const startDrag = (e) => {
    const y = getY(e);
    isDragging.value = true;
    dragOffset.value = 0;
    
    drag.startY = y;
    drag.lastY = y;
    drag.lastTime = performance.now();
    drag.velocity = 0;
    
    // Add move/end listeners for both touch and mouse
    const [move, end] = e.touches ? ['touchmove', 'touchend'] : ['mousemove', 'mouseup'];
    document.addEventListener(move, onDragMove, { passive: false });
    document.addEventListener(end, onDragEnd);
};

const onDragStart = (e) => {
    startDrag(e);
};

const onHeaderDragStart = (e) => {
    if (!isInteractive(e.target)) {
        startDrag(e);
    }
};

const onDragMove = (e) => {
    if (!isDragging.value) return;
    if (e.cancelable) e.preventDefault();
    
    const y = getY(e);
    const now = performance.now();
    const dt = now - drag.lastTime;
    
    // Track velocity
    if (dt > 0) drag.velocity = (y - drag.lastY) / dt;
    drag.lastY = y;
    drag.lastTime = now;
    
    const delta = y - drag.startY;
    // Only allow dragging down (positive delta)
    dragOffset.value = Math.max(0, delta);
};

const onDragEnd = () => {
    if (!isDragging.value) return;
    
    // Remove all event listeners
    ['touchmove', 'touchend', 'mousemove', 'mouseup'].forEach(e => 
        document.removeEventListener(e, e.includes('move') ? onDragMove : onDragEnd)
    );
    
    // Check if should close based on velocity or drag distance
    const threshold = sheetRef.value ? sheetRef.value.offsetHeight * CONFIG.CLOSE_THRESHOLD : 100;
    const shouldClose = drag.velocity > CONFIG.VELOCITY_THRESHOLD || dragOffset.value > threshold;
    
    if (shouldClose) {
        close();
    }
    
    // Reset drag state
    isDragging.value = false;
    dragOffset.value = 0;
    drag.startY = 0;
    drag.lastY = 0;
    drag.velocity = 0;
};

// ===== Content Touch Handling =====
const onContentScroll = () => {
    if (contentRef.value) {
        drag.isAtTop = contentRef.value.scrollTop <= CONFIG.SCROLL_THRESHOLD;
    }
};

const onContentTouchStart = (e) => {
    const touch = e.touches[0];
    drag.scrollableChild = findScrollableParent(e.target);
    drag.isAtTop = contentRef.value?.scrollTop <= CONFIG.SCROLL_THRESHOLD;
    drag.startY = touch.clientY;
    drag.lastTime = performance.now();

    if (drag.isAtTop && !drag.scrollableChild) setTouchAction('none');
};

const onContentTouchMove = (e) => {
    if (isDragging.value) return onDragMove(e);

    const touch = e.touches[0];
    const deltaY = touch.clientY - drag.startY;

    // Scrollable child at top + dragging down → start sheet drag
    if (drag.scrollableChild) {
        if (drag.scrollableChild.scrollTop <= CONFIG.SCROLL_THRESHOLD && deltaY > CONFIG.DRAG_THRESHOLD) {
            drag.scrollableChild = null;
            drag.startY = touch.clientY;
            setTouchAction('none');
        } else {
            return;
        }
    }

    if (!drag.isAtTop || deltaY < 0) {
        setTouchAction('');
        return;
    }

    const elapsed = performance.now() - drag.lastTime;
    if (deltaY > CONFIG.DRAG_THRESHOLD && elapsed > CONFIG.DRAG_TIME_THRESHOLD && !isFormElement(e.target)) {
        if (e.cancelable) { e.preventDefault(); e.stopPropagation(); }
        startDrag(e);
    }
};

const onContentTouchEnd = () => {
    if (isDragging.value) onDragEnd();
    drag.scrollableChild = null;
    setTouchAction('');
};

// ===== Lifecycle =====
const addTouchListeners = () => {
    if (!contentRef.value) return;
    contentRef.value.addEventListener("touchstart", onContentTouchStart, { passive: true });
    contentRef.value.addEventListener("touchmove", onContentTouchMove, { passive: false });
    contentRef.value.addEventListener("touchend", onContentTouchEnd, { passive: true });
};

const removeTouchListeners = () => {
    if (!contentRef.value) return;
    contentRef.value.removeEventListener("touchstart", onContentTouchStart);
    contentRef.value.removeEventListener("touchmove", onContentTouchMove);
    contentRef.value.removeEventListener("touchend", onContentTouchEnd);
};

// Scroll prevention & modal registry
watch(() => props.show, (isOpen, wasOpen) => {
    document.body.style.overflow = isOpen ? 'hidden' : '';
    
    // Register/unregister with modal registry for back button handling
    if (isOpen && !wasOpen) {
        registrationId = modalRegistry.register(close);
        history.pushState({ modal: true }, '');
    } else if (!isOpen && wasOpen) {
        if (registrationId !== null) {
            modalRegistry.unregister(registrationId);
            registrationId = null;
        }
    }
    
    // Reset drag state when closing
    if (!isOpen) {
        isDragging.value = false;
        dragOffset.value = 0;
        drag.isAtTop = true;
    } else {
        // Add touch listeners when opening
        setTimeout(addTouchListeners, 0);
    }
}, { immediate: true });

onMounted(() => {
    if (props.show) {
        addTouchListeners();
        registrationId = modalRegistry.register(close);
        history.pushState({ modal: true }, '');
    }
});

onUnmounted(() => {
    document.body.style.overflow = '';
    removeTouchListeners();
    ['touchmove', 'touchend', 'mousemove', 'mouseup'].forEach(e => 
        document.removeEventListener(e, e.includes('move') ? onDragMove : onDragEnd)
    );
    
    // Cleanup registry
    if (registrationId !== null) {
        modalRegistry.unregister(registrationId);
    }
});
</script>
