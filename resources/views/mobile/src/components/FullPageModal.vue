<template>
    <Transition name="slide">
        <div v-if="show" class="full-page-modal">
            <slot />
        </div>
    </Transition>
</template>

<script setup>
import { watch, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show', 'back']);

// Unique identifier for this modal's history state
const MODAL_STATE_KEY = 'fullPageModal';

// Handle browser back button
const handlePopState = (event) => {
    // Check if this popstate is for our modal
    if (props.show && (!event.state || event.state.modal !== MODAL_STATE_KEY)) {
        // User pressed back, close the modal
        emit('update:show', false);
        emit('back');
    }
};

// Push history state when modal opens, remove when closes
watch(() => props.show, (isShow, wasShow) => {
    if (isShow && !wasShow) {
        // Modal opening - push a new history state
        history.pushState({ modal: MODAL_STATE_KEY }, '');
    } else if (!isShow && wasShow) {
        // Modal closing programmatically (not via back button)
        // Check if current state is our modal state and go back
        if (history.state?.modal === MODAL_STATE_KEY) {
            history.back();
        }
    }
});

onMounted(() => {
    window.addEventListener('popstate', handlePopState);
    
    // If modal is already shown on mount, push state
    if (props.show) {
        history.pushState({ modal: MODAL_STATE_KEY }, '');
    }
});

onUnmounted(() => {
    window.removeEventListener('popstate', handlePopState);
});
</script>

<style scoped>
.full-page-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100%;
    height: 100vh;
    height: 100dvh; /* Dynamic viewport height for mobile browsers */
    background: var(--falcon-emphasis-bg);
    z-index: 9999;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Slide transition */
.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s ease-in-out;
}

.slide-enter-from {
    transform: translateX(100%);
}

.slide-enter-to {
    transform: translateX(0);
}

.slide-leave-from {
    transform: translateX(0);
}

.slide-leave-to {
    transform: translateX(100%);
}
</style>
