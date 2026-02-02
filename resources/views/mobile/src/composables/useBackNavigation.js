import { watch, onUnmounted } from 'vue';
import { modalRegistry } from '@mobile/src/utils/modalRegistry';

/**
 * Composable for handling back navigation
 * Registers/unregisters with global modal registry
 * 
 * @param {Function} isActiveGetter - Function that returns whether the modal/view is currently active
 * @param {Function} onBack - Callback function when back navigation is triggered
 */
export function useBackNavigation(isActiveGetter, onBack) {
    let registrationId = null;

    // Watch for active state changes
    watch(isActiveGetter, (isActive, wasActive) => {
        if (isActive && !wasActive) {
            // Becoming active - register
            registrationId = modalRegistry.register(onBack);
        } else if (!isActive && wasActive) {
            // Becoming inactive - unregister
            if (registrationId !== null) {
                modalRegistry.unregister(registrationId);
                registrationId = null;
            }
        }
    }, { immediate: true });

    // Cleanup on unmount
    onUnmounted(() => {
        if (registrationId !== null) {
            modalRegistry.unregister(registrationId);
            registrationId = null;
        }
    });
}
