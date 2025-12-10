<template>
    <teleport to="body">
        <!-- Backdrop -->
        <div v-show="visible" class="sheet-backdrop" :class="{ active: isActive }" @click="handleBackdropClick"></div>

        <!-- Sheet Modal -->
        <div v-show="visible" class="sheet-modal" :class="{
            active: isActive,
            'sheet-modal-mobile': isMobile,
            'sheet-modal-desktop': !isMobile,
            'is-dragging': isDragging
        }" :style="computedStyle">
                <!-- Drag handle -->
                <div v-if="isMobile && draggable" class="sheet-drag-handle" @touchstart="handleDragStart"
                    @mousedown="handleDragStart">
                    <div class="sheet-drag-indicator"></div>
                </div>

                <!-- Header -->
                <div class="sheet-modal-header" v-if="!hideHeader">
                    <slot name="header">
                    </slot>
                </div>

            <!-- Content -->
            <div class="sheet-modal-content" ref="contentRef">
                <slot></slot>
            </div>
        </div>
    </teleport>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from "vue";

const props = defineProps({
    show: Boolean,
    draggable: { type: Boolean, default: true },
    hideHeader: { type: Boolean, default: false },
    mobileBreakpoint: { type: Number, default: 768 },
    defaultHeight: { type: Number, default: 0.7 },
    autoHeight: { type: Boolean, default: true } // New prop for auto height
});

const emit = defineEmits(["update:show"]);

const windowWidth = ref(window.innerWidth);
const sheetHeight = ref(window.innerHeight * props.defaultHeight);
const isDragging = ref(false);
const startY = ref(0);
const startHeight = ref(0);
const visible = ref(false);
const isActive = ref(false);
const lastY = ref(0);
const lastTime = ref(0);
const velocity = ref(0);
const animationFrameId = ref(null);
const justOpened = ref(false);
const contentRef = ref(null);
const sheetRef = ref(null);

const isMobile = computed(() => windowWidth.value < props.mobileBreakpoint);

const computedStyle = computed(() => {
    if (isMobile.value) {
        return { height: `${sheetHeight.value}px` };
    }
    return {};
});

// Calculate content height
const calculateContentHeight = () => {
    if (!props.autoHeight || !isMobile.value) return;
    
    nextTick(() => {
        setTimeout(() => {
            if (contentRef.value) {
                const contentHeight = contentRef.value.scrollHeight;
                const headerHeight = props.hideHeader ? 0 : 57;
                const dragHandleHeight = props.draggable ? 32 : 0;
                const totalHeight = contentHeight + headerHeight + dragHandleHeight;
                
                const minHeight = window.innerHeight * 0.2;
                const maxHeight = window.innerHeight * 0.95;
                const calculatedHeight = Math.max(minHeight, Math.min(totalHeight, maxHeight));
                
                sheetHeight.value = calculatedHeight;
            }
        }, 50);
    });
};

// Resize handler
const handleResize = () => {
    windowWidth.value = window.innerWidth;
    if (props.autoHeight) {
        calculateContentHeight();
    }
};

// Drag start
const handleDragStart = (e) => {
    if (!isMobile.value || !props.draggable) return;

    isDragging.value = true;
    const currentY = e.type === "touchstart" ? e.touches[0].clientY : e.clientY;
    startY.value = currentY;
    lastY.value = currentY;
    lastTime.value = Date.now();
    startHeight.value = sheetHeight.value;
    velocity.value = 0;

    if (e.type === "touchstart") {
        document.addEventListener("touchmove", handleDragMove, { passive: false });
        document.addEventListener("touchend", handleDragEnd);
    } else {
        document.addEventListener("mousemove", handleDragMove);
        document.addEventListener("mouseup", handleDragEnd);
    }
};

// Drag move
const handleDragMove = (e) => {
    if (!isDragging.value) return;
    e.preventDefault();

    const currentY = e.type === "touchmove" ? e.touches[0].clientY : e.clientY;
    const currentTime = Date.now();
    const timeDelta = currentTime - lastTime.value;

    // Calculate velocity for smooth release
    if (timeDelta > 0) {
        velocity.value = (currentY - lastY.value) / timeDelta;
    }

    lastY.value = currentY;
    lastTime.value = currentTime;

    // Use requestAnimationFrame for smooth updates
    if (animationFrameId.value) {
        cancelAnimationFrame(animationFrameId.value);
    }

    animationFrameId.value = requestAnimationFrame(() => {
        const deltaY = startY.value - currentY;
        const newHeight = startHeight.value + deltaY;
        const minHeight = window.innerHeight * 0.3;
        const maxHeight = window.innerHeight * 0.95;

        sheetHeight.value = Math.max(minHeight, Math.min(newHeight, maxHeight));
    });
};

// Drag end
const handleDragEnd = () => {
    isDragging.value = false;

    document.removeEventListener("touchmove", handleDragMove);
    document.removeEventListener("touchend", handleDragEnd);
    document.removeEventListener("mousemove", handleDragMove);
    document.removeEventListener("mouseup", handleDragEnd);

    if (animationFrameId.value) {
        cancelAnimationFrame(animationFrameId.value);
        animationFrameId.value = null;
    }

    const vh = window.innerHeight;
    const snapPoints = [vh * 0.3, vh * 0.5, vh * 0.7, vh * 0.9];

    // Check if velocity is high enough to trigger close
    if (velocity.value > 0.5) {
        // Fast swipe down - close
        close();
        return;
    } else if (velocity.value < -0.5) {
        // Fast swipe up - maximize
        animateHeight(vh * 0.9);
        return;
    }

    // Snap to nearest point or close if too low
    if (sheetHeight.value < vh * 0.35) {
        close();
    } else {
        // Find nearest snap point
        const nearest = snapPoints.reduce((prev, curr) => 
            Math.abs(curr - sheetHeight.value) < Math.abs(prev - sheetHeight.value) ? curr : prev
        );
        animateHeight(nearest);
    }
};

// Animate height smoothly
const animateHeight = (targetHeight) => {
    const startHeight = sheetHeight.value;
    const distance = targetHeight - startHeight;
    const duration = 200;
    const startTime = Date.now();

    const animate = () => {
        const elapsed = Date.now() - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Ease out cubic
        const easeProgress = 1 - Math.pow(1 - progress, 3);
        
        sheetHeight.value = startHeight + (distance * easeProgress);

        if (progress < 1) {
            requestAnimationFrame(animate);
        }
    };

    requestAnimationFrame(animate);
};

// Close modal
const close = () => {
    isActive.value = false;
    
    setTimeout(() => {
        visible.value = false;
        document.body.style.overflow = "";
        emit("update:show", false);
    }, 400);
};

// Backdrop click
const handleBackdropClick = () => {
    // Prevent immediate close after opening (event propagation issue)
    if (justOpened.value) return;
    close();
};

// Watcher for show
watch(
    () => props.show,
    (val) => {
        if (val) {
            visible.value = true;
            justOpened.value = true;
            
            if (isMobile.value) {
                if (props.autoHeight) {
                    // Calculate content height after content is rendered
                    nextTick(() => {
                        calculateContentHeight();
                        // Recalculate after a delay for dynamic content
                        setTimeout(() => {
                            calculateContentHeight();
                        }, 200);
                    });
                } else {
                    sheetHeight.value = window.innerHeight * props.defaultHeight;
                }
            }

            // Double RAF for reliable transition with teleport
            nextTick(() => {
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        isActive.value = true;
                        document.body.style.overflow = "hidden";
                        
                        // Allow backdrop clicks after a short delay
                        setTimeout(() => {
                            justOpened.value = false;
                        }, 300);
                    });
                });
            });
        } else {
            close();
        }
    }
);

// Lifecycle
onMounted(() => {
    window.addEventListener("resize", handleResize);
});

onUnmounted(() => {
    window.removeEventListener("resize", handleResize);
});
</script>

<style scoped>
/* Backdrop */
.sheet-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.35);
    opacity: 0;
    transition: opacity 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    z-index: 1050;
}

.sheet-backdrop.active {
    opacity: 1;
}

/* Base sheet modal */
.sheet-modal {
    position: fixed;
    background: white;
    display: flex;
    flex-direction: column;
    z-index: 1060;
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    will-change: transform;
}

/* Mobile */
.sheet-modal-mobile {
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 12px 12px 0 0;
    transform: translateY(100%);
}

.sheet-modal-mobile.active {
    transform: translateY(0);
}

/* Desktop */
.sheet-modal-desktop {
    top: 0;
    right: 0;
    bottom: 0;
    width: 450px;
    transform: translateX(100%);
}

.sheet-modal-desktop.active {
    transform: translateX(0);
}

/* Drag handle */
.sheet-drag-handle {
    height: 32px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: grab;
    user-select: none;
    -webkit-user-select: none;
    touch-action: none;
}

.sheet-drag-handle:active {
    cursor: grabbing;
}

.sheet-drag-indicator {
    width: 40px;
    height: 5px;
    background: #ccc;
    border-radius: 10px;
    transition: background 0.2s ease;
}

.sheet-drag-handle:hover .sheet-drag-indicator {
    background: #999;
}

.is-dragging .sheet-modal {
    transition: none !important;
}

.is-dragging .sheet-drag-handle {
    cursor: grabbing;
}

/* Header */
.sheet-modal-header {
    padding: 16px;
    border-bottom: 1px solid #eee;
}

/* Content */
.sheet-modal-content {
    flex: 1;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
}

/* Visual feedback during drag */
.sheet-modal-mobile:active .sheet-drag-indicator {
    transform: scaleX(1.2);
}
</style>
