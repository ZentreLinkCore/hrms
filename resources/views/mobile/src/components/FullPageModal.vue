<template>
    <Transition name="slide">
        <div v-if="show" class="full-page-modal">
            <slot />
        </div>
    </Transition>
</template>

<script setup>
import { useBackNavigation } from '@mobile/src/composables/useBackNavigation';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show', 'back']);

// Use back navigation composable
useBackNavigation(
    () => props.show,
    () => {
        emit('update:show', false);
        emit('back');
    }
);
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
