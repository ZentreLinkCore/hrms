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
                <div v-if="isMobile && draggable" class="sheet-drag-handle" 
                    ref="dragHandleRef"
                    @mousedown="handleDragHandleStart">
                    <div class="sheet-drag-indicator"></div>
                </div>

                <!-- Header -->
                <div class="sheet-modal-header" v-if="!hideHeader" 
                    ref="headerRef"
                    @mousedown="handleSheetDragStart">
                    <slot name="header">
                    </slot>
                </div>

            <!-- Content -->
            <div 
                class="sheet-modal-content bg-body" 
                ref="contentRef" 
                @scroll="handleContentScroll"
            >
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
    autoHeight: { type: Boolean, default: true }, // New prop for auto height
    resizable: { type: Boolean, default: false },
    maximized: { type: Boolean, default: false } // Expand to max height
});

const emit = defineEmits(["update:show"]);

// Expose calculateContentHeight for parent components
defineExpose({
    recalculateHeight: () => {
        if (props.autoHeight && visible.value) {
            userHasResized.value = false;
            nextTick(() => {
                calculateContentHeight(true); // Enable smooth animation
            });
        }
    }
});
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
const dragHandleRef = ref(null);
const headerRef = ref(null);
const observer = ref(null);
const userHasResized = ref(false);
const isAtScrollTop = ref(true);

const isMobile = computed(() => windowWidth.value < props.mobileBreakpoint);

const computedStyle = computed(() => {
    if (isMobile.value) {
        return { height: `${sheetHeight.value}px` };
    }
    return {};
});

// Calculate content height
const calculateContentHeight = (animate = false) => {
    if (!props.autoHeight || !isMobile.value || userHasResized.value) return;
    
    if (contentRef.value) {
        // Calculate actual content height from children for more accurate measurement
        let contentHeight = 0;
        if (contentRef.value.children.length > 0) {
            Array.from(contentRef.value.children).forEach(child => {
                contentHeight += child.offsetHeight;
            });
        } else {
            contentHeight = contentRef.value.scrollHeight;
        }
        
        const headerHeight = props.hideHeader ? 0 : 57;
        const dragHandleHeight = props.draggable ? 40 : 0;
        const totalHeight = contentHeight + headerHeight + dragHandleHeight;
        
        const minHeight = window.innerHeight * 0.2;
        const maxHeight = window.innerHeight * 0.9;
        const calculatedHeight = Math.max(minHeight, Math.min(totalHeight, maxHeight));
        
        if (animate) {
            animateHeight(calculatedHeight);
        } else {
            sheetHeight.value = calculatedHeight;
        }
    }
};

// Resize handler
const handleResize = () => {
    windowWidth.value = window.innerWidth;
    if (props.autoHeight) {
        calculateContentHeight();
    }
};

// Content scroll handler
const handleContentScroll = () => {
    if (contentRef.value) {
        const { scrollTop, scrollHeight, clientHeight } = contentRef.value;
        isAtScrollTop.value = scrollTop <= 5;
    }
};

// Touch tracking for distinguishing tap vs drag
const touchStartY = ref(0);
const touchStartTime = ref(0);
const isTouchDrag = ref(false);
const contentTouchActive = ref(false);

// Handle touch start on content - detect if it's a drag or tap
const handleContentTouchStart = (e) => {
    if (!isMobile.value || !props.draggable) return;
    
    const touch = e.touches[0];
    touchStartY.value = touch.clientY;
    touchStartTime.value = Date.now();
    isTouchDrag.value = false;
    contentTouchActive.value = true;
    
    // Update scroll position
    if (contentRef.value) {
        isAtScrollTop.value = contentRef.value.scrollTop <= 5;
    }
};

// Handle touch end on content - check final scroll position
const handleContentTouchEnd = () => {
    // If dragging, forward to drag end handler
    if (isDragging.value) {
        handleDragEnd();
    }
    contentTouchActive.value = false;
    isTouchDrag.value = false;
};

// Handle touch move - if moved enough, start dragging
const handleContentTouchMove = (e) => {
    if (!isMobile.value || !props.draggable) return;
    
    // If already dragging, forward to drag handler
    if (isDragging.value) {
        handleDragMove(e);
        return;
    }
    
    // Only allow drag-to-close when at scroll top
    if (!isAtScrollTop.value) return;
    
    const touch = e.touches[0];
    const deltaY = touch.clientY - touchStartY.value; // positive = swiping down
    const timeSinceStart = Date.now() - touchStartTime.value;
    
    // Only start drag if:
    // 1. Swiping DOWN with enough distance (15px threshold)
    // 2. Enough time has passed (50ms) to ensure it's intentional
    // 3. Not already marked as drag
    if (deltaY > 15 && timeSinceStart > 50 && !isTouchDrag.value) {
        // Check if touch started on form elements
        const target = e.target;
        const formElements = ['INPUT', 'TEXTAREA', 'SELECT'];
        if (formElements.includes(target.tagName) || target.closest('input, textarea, select')) {
            return;
        }
        
        // Only prevent default if the event is cancelable
        if (e.cancelable) {
            isTouchDrag.value = true;
            e.preventDefault();
            e.stopPropagation();
            
            // Start drag manually with correct initial values
            isDragging.value = true;
            // Use the original touch start position for smooth drag
            startY.value = touchStartY.value;
            lastY.value = touch.clientY;
            lastTime.value = Date.now();
            startHeight.value = sheetHeight.value;
            velocity.value = 0;
            
            // Add document-level listeners
            document.addEventListener("touchmove", handleDragMove, { passive: false });
            document.addEventListener("touchend", handleDragEnd);
            
            // Immediately update height based on current drag position
            const currentDeltaY = startY.value - touch.clientY;
            const newHeight = startHeight.value + currentDeltaY;
            const minHeight = window.innerHeight * 0.3;
            const maxHeight = window.innerHeight * 0.95;
            sheetHeight.value = Math.max(minHeight, Math.min(newHeight, maxHeight));
        }
    }
};

// Drag start from drag handle - always allow drag
const handleDragHandleStart = (e) => {
    if (!isMobile.value || !props.draggable) return;
    handleDragStart(e);
};

// Drag start from sheet modal (checks if content is scrolled to top)
const handleSheetDragStart = (e) => {
    if (!isMobile.value || !props.draggable) return;
    
    // Check if touch/click started on an interactive element
    const target = e.target;
    const interactiveElements = ['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON', 'A'];
    if (interactiveElements.includes(target.tagName) || target.closest('button, a, input, textarea, select')) {
        return;
    }
    
    // Only allow drag if content is scrolled to top (to avoid interfering with scrolling)
    if (contentRef.value && contentRef.value.scrollTop > 0) {
        return;
    }
    
    handleDragStart(e);
};

// Drag start from content area
const handleContentDragStart = (e) => {
    if (!isMobile.value || !props.draggable) return;
    
    // Check if touch/click started on an interactive element
    const target = e.target;
    const interactiveElements = ['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON', 'A'];
    if (interactiveElements.includes(target.tagName) || target.closest('button, a, input, textarea, select')) {
        return;
    }
    
    // Only allow drag if content is scrolled to top
    if (contentRef.value && contentRef.value.scrollTop > 0) {
        return;
    }
    
    // Prevent default to stop scrolling behavior when initiating drag
    if (e.cancelable) e.preventDefault();
    handleDragStart(e);
};

// Drag start
const handleDragStart = (e) => {
    if (!isMobile.value || !props.draggable) return;

    isDragging.value = true;
    const currentY = e.touches ? e.touches[0].clientY : e.clientY;
    startY.value = currentY;
    lastY.value = currentY;
    lastTime.value = Date.now();
    startHeight.value = sheetHeight.value;
    velocity.value = 0;

    if (e.touches) {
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
    if (e.cancelable) e.preventDefault();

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
        let newHeight = startHeight.value + deltaY;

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

    // If not resizable, snap back to original height or close
    if (!props.resizable) {
        if (velocity.value > 0.5 || sheetHeight.value < startHeight.value * 0.8) {
            close();
        } else {
            animateHeight(startHeight.value);
        }
        return;
    }

    userHasResized.value = true;

    const vh = window.innerHeight;
    let snapPoints = [vh * 0.3, vh * 0.5, vh * 0.7, vh * 0.9];
    let maxPoint = vh * 0.9;

    if (props.autoHeight && contentRef.value) {
         // Calculate actual content height from children to avoid scrollHeight=clientHeight issue when expanded
         let contentHeight = 0;
         if (contentRef.value.children.length > 0) {
             Array.from(contentRef.value.children).forEach(child => {
                 contentHeight += child.offsetHeight;
             });
         } else {
             contentHeight = contentRef.value.scrollHeight;
         }

         const contentH = contentHeight + (props.hideHeader ? 0 : 57) + (props.draggable ? 40 : 0);
         
         // Always allow snapping to top if resizable
         snapPoints = [contentH, vh * 0.9];
         maxPoint = vh * 0.9;
    }

    // Check if velocity is high enough to trigger close
    if (velocity.value > 0.5) {
        // Fast swipe down - close
        close();
        return;
    } else if (velocity.value < -0.5) {
        // Fast swipe up - maximize to allowed max
        animateHeight(maxPoint);
        return;
    }

    // Snap to nearest point or close if too low
    // Use a dynamic threshold based on the smallest snap point
    const minSnap = Math.min(...snapPoints);
    const closeThreshold = Math.min(vh * 0.35, minSnap * 0.75);

    if (sheetHeight.value < closeThreshold) {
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
            userHasResized.value = false;
            isAtScrollTop.value = true;
            
            if (isMobile.value) {
                if (props.autoHeight) {
                    // Calculate content height after content is rendered
                    nextTick(() => {
                        calculateContentHeight();
                        // Recalculate after delays for dynamic content on different devices
                        setTimeout(() => {
                            calculateContentHeight();
                        }, 200);
                        setTimeout(() => {
                            calculateContentHeight();
                        }, 500);
                    });
                } else {
                    sheetHeight.value = window.innerHeight * props.defaultHeight;
                }
            }

            // Double RAF for reliable transition with teleport
            nextTick(() => {
                // Re-attach touch listeners after elements are rendered
                attachTouchListeners();
                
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

// Watcher for maximized prop
watch(
    () => props.maximized,
    (val) => {
        if (val && isMobile.value && visible.value) {
            const maxHeight = window.innerHeight * 0.9;
            animateHeight(maxHeight);
        }
    }
);

// Attach touch event listeners with passive: false for Chrome
const attachTouchListeners = () => {
    if (dragHandleRef.value) {
        dragHandleRef.value.addEventListener('touchstart', handleDragHandleStart, { passive: false });
    }
    if (headerRef.value) {
        headerRef.value.addEventListener('touchstart', handleSheetDragStart, { passive: false });
    }
    if (contentRef.value) {
        contentRef.value.addEventListener('touchstart', handleContentTouchStart, { passive: false });
        contentRef.value.addEventListener('touchmove', handleContentTouchMove, { passive: false });
        contentRef.value.addEventListener('touchend', handleContentTouchEnd, { passive: true });
    }
};

const detachTouchListeners = () => {
    if (dragHandleRef.value) {
        dragHandleRef.value.removeEventListener('touchstart', handleDragHandleStart);
    }
    if (headerRef.value) {
        headerRef.value.removeEventListener('touchstart', handleSheetDragStart);
    }
    if (contentRef.value) {
        contentRef.value.removeEventListener('touchstart', handleContentTouchStart);
        contentRef.value.removeEventListener('touchmove', handleContentTouchMove);
        contentRef.value.removeEventListener('touchend', handleContentTouchEnd);
    }
};

// Lifecycle
onMounted(() => {
    window.addEventListener("resize", handleResize);
    nextTick(() => {
        attachTouchListeners();
    });
});

onUnmounted(() => {
    window.removeEventListener("resize", handleResize);
    detachTouchListeners();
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
    border-radius: 15px 15px 0 0;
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
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: grab;
    user-select: none;
    -webkit-user-select: none;
    -webkit-touch-callout: none;
    touch-action: pan-x;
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
    pointer-events: none;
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
    touch-action: pan-x;
}

/* Content */
.sheet-modal-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    /* overflow-y: auto; */
    /* overflow-x: hidden; */
    -webkit-overflow-scrolling: touch;
    touch-action: pan-y;
    overscroll-behavior: contain;
    min-height: 0;
}

/* Visual feedback during drag */
.sheet-modal-mobile:active .sheet-drag-indicator {
    transform: scaleX(1.2);
}
</style>