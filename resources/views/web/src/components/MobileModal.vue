<template>
    <teleport to="body">
        <!-- Backdrop -->
        <Transition name="modal-fade">
            <div 
                v-if="visible" 
                class="mobile-modal-backdrop active" 
                @click="onBackdropClick" 
            />
        </Transition>

        <!-- Modal -->
        <Transition name="modal-scale">
            <div 
                v-if="visible" 
                class="mobile-modal active" 
                :class="[sizeClass]"
                :style="customStyle"
            >
                <!-- Header (optional) -->
                <div v-if="!hideHeader" class="mobile-modal-header" :class="headerClass">
                    <slot name="header">
                        <h3>{{ title }}</h3>
                    </slot>
                    <button v-if="showClose" class="mobile-modal-close" @click="close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Content -->
                <div class="mobile-modal-content" :class="contentClass">
                    <slot />
                </div>

                <!-- Footer (optional) -->
                <div v-if="$slots.footer" class="mobile-modal-footer">
                    <slot name="footer" />
                </div>
            </div>
        </Transition>
    </teleport>
</template>

<script setup>
import { ref, computed, watch, onUnmounted } from 'vue';

// ===== Configuration =====
const CONFIG = {
    ANIMATION_DURATION: 300
};

// ===== Props & Emits =====
const props = defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: '' },
    size: { type: String, default: 'default' }, // 'small', 'default', 'large', 'full'
    hideHeader: { type: Boolean, default: false },
    showClose: { type: Boolean, default: true },
    closeOnBackdrop: { type: Boolean, default: true },
    headerClass: { type: String, default: '' },
    contentClass: { type: String, default: '' },
    maxWidth: { type: String, default: null },
    maxHeight: { type: String, default: null }
});

const emit = defineEmits(['update:show', 'open', 'close']);

// ===== State =====
const visible = ref(false);
const justOpened = ref(false);

// ===== Computed =====
const sizeClass = computed(() => `mobile-modal--${props.size}`);

const customStyle = computed(() => {
    const style = {};
    if (props.maxWidth) style.maxWidth = props.maxWidth;
    if (props.maxHeight) style.maxHeight = props.maxHeight;
    return style;
});

// ===== Modal Control =====
const open = () => {
    visible.value = true;
    justOpened.value = true;
    document.body.style.overflow = 'hidden';
    emit('open');
    setTimeout(() => { justOpened.value = false; }, CONFIG.ANIMATION_DURATION);
};

const close = () => {
    visible.value = false;
    document.body.style.overflow = '';
    emit('update:show', false);
    emit('close');
};

const onBackdropClick = () => {
    if (!justOpened.value && props.closeOnBackdrop) {
        close();
    }
};

// ===== Lifecycle =====
onUnmounted(() => {
    document.body.style.overflow = '';
});

// ===== Watchers =====
watch(() => props.show, (newVal) => {
    newVal ? open() : close();
});

// ===== Public API =====
defineExpose({
    open,
    close,
    isVisible: () => visible.value
});
</script>

<style lang="scss">
// Vue Transition animations (mobile-modal.scss imported by parent component)
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.3s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0 !important;
}

.modal-scale-enter-active,
.modal-scale-leave-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-scale-enter-from,
.modal-scale-leave-to {
    opacity: 0 !important;
    transform: translate(-50%, -50%) scale(0.9) !important;
}
</style>

