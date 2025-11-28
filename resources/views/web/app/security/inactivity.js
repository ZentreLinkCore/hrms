import router from '@/app/routes';
import store from '@/app/store';
import { clearCache } from '@/app/cache';

let logoutTimer;
let isActive = false;

export function startInactivityTimer(duration = 30 * 60 * 1000) { // 30 minutes
  clearTimeout(logoutTimer);
  isActive = true;

  logoutTimer = setTimeout(() => {
    if (isActive) {
      performLogout();
    }
  }, duration);
}

export function resetInactivityTimer(duration = 30 * 60 * 1000) {
  if (!isActive) return; // Don't reset if timer is stopped
  
  clearTimeout(logoutTimer);
  startInactivityTimer(duration);
}

export function stopInactivityTimer() {
  clearTimeout(logoutTimer);
  isActive = false;
}

function performLogout() {
  try {
    // Clear all authentication data
    localStorage.removeItem("access");
    
    // Clear application cache
    clearCache();
    
    // Clear Vuex store if available
    if (store && store.dispatch) {
      store.dispatch('logout').catch(() => {
        // Handle logout error silently
      });
    }
    
    // Stop the timer
    stopInactivityTimer();
    
    // Navigate using Vue Router to ensure proper cleanup
    router.push({ name: 'login' }).catch(() => {
      // Fallback to hard redirect if router fails
      window.location.href = router.resolve({ name: 'login' }).href;
    });
    
  } catch (error) {
    console.error('Logout error:', error);
    // Fallback: hard redirect
    window.location.href = '/login';
  }
}
