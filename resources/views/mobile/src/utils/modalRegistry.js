import { reactive } from 'vue';

/**
 * Global modal/overlay registry for back navigation handling
 * Components register themselves when open, unregister when closed
 */
const state = reactive({
    stack: [] // Stack of { id, close } objects
});

let idCounter = 0;

export const modalRegistry = {
    /**
     * Register a modal/overlay - call when opening
     * @param {Function} closeCallback - Function to call when back is pressed
     * @returns {number} - ID to use for unregistering
     */
    register(closeCallback) {
        const id = ++idCounter;
        state.stack.push({ id, close: closeCallback });
        return id;
    },

    /**
     * Unregister a modal/overlay - call when closing
     * @param {number} id - The ID returned from register()
     */
    unregister(id) {
        const index = state.stack.findIndex(item => item.id === id);
        if (index !== -1) {
            state.stack.splice(index, 1);
        }
    },

    /**
     * Handle back navigation - closes the topmost modal
     * @returns {boolean} - True if a modal was closed, false if stack was empty
     */
    handleBack() {
        if (state.stack.length > 0) {
            const topModal = state.stack.pop();
            topModal.close();
            return true;
        }
        return false;
    },

    /**
     * Check if any modals are open
     */
    hasOpenModals() {
        return state.stack.length > 0;
    }
};
