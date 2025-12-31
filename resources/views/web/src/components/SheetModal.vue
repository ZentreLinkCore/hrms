<style lang="scss">
@use '/resources/views/web/assets/scss/components/mobile/sheet-modal.scss';
</style>

<template>
    <teleport to="body">
        <div v-show="visible" class="sheet-backdrop" :class="{ active: isActive }" @click="onBackdropClick" />

        <div v-show="visible" class="sheet-modal" :class="sheetClasses" :style="sheetStyle">
            <!-- Drag Handle -->
            <div v-if="isMobile && draggable && !hideDragIndicator" class="sheet-drag-handle" @touchstart="onDragStart" @mousedown="onDragStart">
                <div class="sheet-drag-indicator" />
            </div>

            <!-- Header -->
            <div v-if="!hideHeader" class="sheet-modal-header" @touchstart="onHeaderDragStart" @mousedown="onHeaderDragStart">
                <slot name="header" />
            </div>

            <!-- Content -->
            <div ref="contentRef" class="sheet-modal-content bg-body" @scroll="onContentScroll">
                <slot />
            </div>
        </div>
    </teleport>
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted, onUnmounted, nextTick } from "vue";

// ===== Configuration =====
const CONFIG = {
    HEADER_HEIGHT: 57,
    DRAG_HANDLE_HEIGHT: 32,
    ANIMATION_DURATION: 200,
    CLOSE_DELAY: 400,
    SCROLL_THRESHOLD: 5,
    DRAG_THRESHOLD: 15,
    DRAG_TIME_THRESHOLD: 50,
    VELOCITY_THRESHOLD: 0.5,
    HEIGHT: { MIN: 0.2, MAX: 0.9, CLOSE: 0.35 }
};

// ===== Props & Emits =====
const props = defineProps({
    show: Boolean,
    draggable: { type: Boolean, default: true },
    hideDragIndicator: { type: Boolean, default: false },
    hideHeader: { type: Boolean, default: false },
    mobileBreakpoint: { type: Number, default: 768 },
    defaultHeight: { type: Number, default: 0.7 },
    autoHeight: { type: Boolean, default: true },
    resizable: { type: Boolean, default: false },
    maximized: { type: Boolean, default: false },
    fullscreen: { type: Boolean, default: false }
});

const emit = defineEmits(["update:show"]);

// ===== State =====
const contentRef = ref(null);
const visible = ref(false);
const isActive = ref(false);
const isDragging = ref(false);
const justOpened = ref(false);
const sheetHeight = ref(window.innerHeight * props.defaultHeight);
const windowWidth = ref(window.innerWidth);

const drag = reactive({
    startY: 0,
    startHeight: 0,
    lastY: 0,
    lastTime: 0,
    velocity: 0,
    scrollableChild: null,
    isAtTop: true,
    userResized: false
});

// ===== Computed =====
const isMobile = computed(() => windowWidth.value < props.mobileBreakpoint);
const windowHeight = computed(() => window.innerHeight);

const sheetClasses = computed(() => ({
    active: isActive.value,
    'sheet-modal-mobile': isMobile.value,
    'sheet-modal-desktop': !isMobile.value,
    'is-dragging': isDragging.value,
    'is-fullscreen': props.fullscreen
}));

const sheetStyle = computed(() => isMobile.value ? { height: `${sheetHeight.value}px` } : {});

// ===== Helpers =====
const clamp = (val, min, max) => Math.max(min, Math.min(val, max));

const clampHeight = (h) => {
    const maxHeight = props.fullscreen ? 1 : CONFIG.HEIGHT.MAX;
    return clamp(h, windowHeight.value * CONFIG.HEIGHT.MIN, windowHeight.value * maxHeight);
};

const getContentHeight = () => {
    if (!contentRef.value) return 0;
    const children = contentRef.value.children;
    return children.length 
        ? Array.from(children).reduce((sum, el) => sum + el.offsetHeight, 0)
        : contentRef.value.scrollHeight;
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

const isInteractive = (el) => el.closest('button, a, input, textarea, select');
const isFormElement = (el) => el.closest('input, textarea, select');
const setTouchAction = (val) => contentRef.value && (contentRef.value.style.touchAction = val);
const getY = (e) => e.touches?.[0]?.clientY ?? e.clientY;

// ===== Height =====
const calculateHeight = (animate = false) => {
    if (!props.autoHeight || !isMobile.value || drag.userResized) return;
    
    const headerH = props.hideHeader ? 0 : CONFIG.HEADER_HEIGHT;
    const handleH = props.draggable ? CONFIG.DRAG_HANDLE_HEIGHT : 0;
    const total = clampHeight(getContentHeight() + headerH + handleH);
    
    animate ? animateTo(total) : (sheetHeight.value = total);
};

// ===== Animation =====
const animateTo = (target) => {
    const start = sheetHeight.value;
    const dist = target - start;
    const t0 = performance.now();
    
    const step = (now) => {
        const p = Math.min((now - t0) / CONFIG.ANIMATION_DURATION, 1);
        sheetHeight.value = start + dist * (1 - Math.pow(1 - p, 3));
        if (p < 1) requestAnimationFrame(step);
    };
    
    requestAnimationFrame(step);
};

// ===== Modal Control =====
const open = () => {
    visible.value = true;
    justOpened.value = true;
    drag.userResized = false;
    drag.isAtTop = true;
    
    if (isMobile.value) {
        if (props.fullscreen) {
            // If fullscreen, set to full window height
            sheetHeight.value = windowHeight.value;
        } else if (props.autoHeight) {
            nextTick(() => { calculateHeight(); setTimeout(calculateHeight, 200); });
        } else {
            sheetHeight.value = windowHeight.value * props.defaultHeight;
        }
    }

    nextTick(() => requestAnimationFrame(() => {
        isActive.value = true;
        document.body.style.overflow = "hidden";
        setTimeout(() => { justOpened.value = false; }, 300);
    }));
};

const close = () => {
    isActive.value = false;
    setTimeout(() => {
        visible.value = false;
        document.body.style.overflow = "";
        emit("update:show", false);
    }, CONFIG.CLOSE_DELAY);
};

const onBackdropClick = () => {
    if (!justOpened.value) close();
};

// ===== Drag =====
const startDrag = (e) => {
    const y = getY(e);
    isDragging.value = true;
    
    drag.startY = y;
    drag.startHeight = sheetHeight.value;
    drag.lastY = y;
    drag.lastTime = performance.now();
    drag.velocity = 0;

    const [move, end] = e.touches ? ['touchmove', 'touchend'] : ['mousemove', 'mouseup'];
    document.addEventListener(move, onDragMove, { passive: false });
    document.addEventListener(end, onDragEnd);
};

const onDragStart = (e) => {
    if (isMobile.value && props.draggable) startDrag(e);
};

const onHeaderDragStart = (e) => {
    if (isMobile.value && props.draggable && !isInteractive(e.target)) startDrag(e);
};

const onDragMove = (e) => {
    if (!isDragging.value) return;
    if (e.cancelable) e.preventDefault();

    const y = getY(e);
    const now = performance.now();
    const dt = now - drag.lastTime;

    if (dt > 0) drag.velocity = (y - drag.lastY) / dt;
    drag.lastY = y;
    drag.lastTime = now;

    sheetHeight.value = clampHeight(drag.startHeight + (drag.startY - y));
};

const onDragEnd = () => {
    isDragging.value = false;
    
    ['touchmove', 'touchend', 'mousemove', 'mouseup'].forEach(e => 
        document.removeEventListener(e, e.includes('move') ? onDragMove : onDragEnd)
    );

    const shouldClose = drag.velocity > CONFIG.VELOCITY_THRESHOLD 
        || sheetHeight.value < drag.startHeight * 0.8;

    if (!props.resizable) {
        shouldClose ? close() : animateTo(drag.startHeight);
        return;
    }

    drag.userResized = true;
    
    if (drag.velocity > CONFIG.VELOCITY_THRESHOLD) {
        close();
    } else if (drag.velocity < -CONFIG.VELOCITY_THRESHOLD) {
        animateTo(windowHeight.value * CONFIG.HEIGHT.MAX);
    } else if (sheetHeight.value < windowHeight.value * CONFIG.HEIGHT.CLOSE) {
        close();
    }
};

// ===== Content Touch =====
const onContentScroll = () => {
    if (contentRef.value) {
        drag.isAtTop = contentRef.value.scrollTop <= CONFIG.SCROLL_THRESHOLD;
    }
};

const onContentTouchStart = (e) => {
    if (!isMobile.value || !props.draggable) return;

    const touch = e.touches[0];
    drag.scrollableChild = findScrollableParent(e.target);
    drag.isAtTop = contentRef.value?.scrollTop <= CONFIG.SCROLL_THRESHOLD;
    drag.startY = touch.clientY;
    drag.lastTime = performance.now();

    if (drag.isAtTop && !drag.scrollableChild) setTouchAction('none');
};

const onContentTouchMove = (e) => {
    if (!isMobile.value || !props.draggable) return;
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
const onResize = () => {
    windowWidth.value = window.innerWidth;
    if (props.autoHeight) calculateHeight();
};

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

onMounted(() => {
    window.addEventListener("resize", onResize);
    addTouchListeners();
});

onUnmounted(() => {
    window.removeEventListener("resize", onResize);
    removeTouchListeners();
});

// ===== Watchers =====
watch(() => props.show, (newVal) => {
    newVal ? open() : close();
});

watch(() => props.maximized, (val) => {
    if (val && isMobile.value && visible.value) {
        const targetHeight = props.fullscreen ? 1 : CONFIG.HEIGHT.MAX;
        animateTo(windowHeight.value * targetHeight);
    }
});

// Watch fullscreen prop - when it becomes true, animate to full height
watch(() => props.fullscreen, (val) => {
    if (val && isMobile.value && visible.value) {
        animateTo(windowHeight.value);
    }
}, { flush: 'sync' });

// ===== Public API =====
defineExpose({
    recalculateHeight: () => {
        if (props.autoHeight && visible.value) {
            drag.userResized = false;
            nextTick(() => calculateHeight(true));
        }
    }
});
</script>
