/**
 * useAppRefresh - A simple composable for app-wide data refresh events
 * 
 * This creates a shared event system that allows components to:
 * 1. Trigger a refresh event when data changes (e.g., after submitting an application)
 * 2. Listen for refresh events and reload their data
 * 
 * Usage:
 * - In the component that submits: call triggerRefresh() after successful submission
 * - In components that display data: call onRefresh(callback) at setup top level
 */

// Shared listeners array (not reactive, just a plain array for simplicity)
const listeners = [];
let lastRefreshTime = Date.now();

export function useAppRefresh() {
    /**
     * Trigger a refresh event that all listeners will receive
     * @param {string} source - Optional identifier of what triggered the refresh
     */
    const triggerRefresh = (source = 'unknown') => {
        lastRefreshTime = Date.now();
        
        // Call all listeners
        listeners.forEach(callback => {
            try {
                callback(source);
            } catch (error) {
                console.error('[AppRefresh] Error in listener callback:', error);
            }
        });
    };

    /**
     * Register a callback to be called when refresh is triggered
     * @param {Function} callback - Function to call on refresh
     * @returns {Function} - Unsubscribe function (call this in onUnmounted)
     */
    const onRefresh = (callback) => {
        listeners.push(callback);
        
        // Return unsubscribe function - component should call this in onUnmounted
        return () => {
            const index = listeners.indexOf(callback);
            if (index > -1) {
                listeners.splice(index, 1);
            }
        };
    };

    /**
     * Get the timestamp of the last refresh
     */
    const getLastRefreshTime = () => lastRefreshTime;

    return {
        triggerRefresh,
        onRefresh,
        getLastRefreshTime
    };
}

export default useAppRefresh;
