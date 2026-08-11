import { useAuthStore } from '@/app/store';
import { clearCache } from '@/app/cache';

let logoutTimer: NodeJS.Timeout | null = null;
let checkTimer: NodeJS.Timeout | null = null;
let isActive = false;
const LAST_ACTIVITY_KEY = 'lastActivityTimestamp';
const INACTIVITY_DURATION_KEY = 'inactivityDuration';

// Update the last activity timestamp
function updateLastActivity() {
  localStorage.setItem(LAST_ACTIVITY_KEY, Date.now().toString());
}

// Check if user should be logged out based on last activity
function checkInactivity() {
  const lastActivity = localStorage.getItem(LAST_ACTIVITY_KEY);
  const duration = parseInt(localStorage.getItem(INACTIVITY_DURATION_KEY) || '1800000'); // 30 min default
  
  if (!lastActivity) return;
  
  const elapsed = Date.now() - parseInt(lastActivity);
  if (elapsed >= duration) {
    performLogout();
  }
}

export function startInactivityTimer(duration = 30 * 60 * 1000) { // 30 minutes
  if (logoutTimer) clearTimeout(logoutTimer);
  if (checkTimer) clearInterval(checkTimer);
  isActive = true;
  
  // Store the duration for cross-tab checking
  localStorage.setItem(INACTIVITY_DURATION_KEY, duration.toString());
  
  // Check if there's an existing timestamp that's already expired
  const existingTimestamp = localStorage.getItem(LAST_ACTIVITY_KEY);
  if (existingTimestamp) {
    const elapsed = Date.now() - parseInt(existingTimestamp);
    if (elapsed >= duration) {
      // Session already expired, logout immediately
      performLogout();
      return;
    }
  }
  
  // Set/update last activity timestamp
  updateLastActivity();

  // Primary timer
  logoutTimer = setTimeout(() => {
    if (isActive) {
      performLogout();
    }
  }, duration);
  
  // Secondary check timer - runs every minute to catch background tab cases
  checkTimer = setInterval(() => {
    checkInactivity();
  }, 60 * 1000); // Check every 1 minute
}

export function resetInactivityTimer(duration = 30 * 60 * 1000) { // 30 minutes
  if (!isActive) return; // Don't reset if timer is stopped
  
  // Update the last activity timestamp
  updateLastActivity();
  
  if (logoutTimer) clearTimeout(logoutTimer);
  logoutTimer = setTimeout(() => {
    if (isActive) {
      performLogout();
    }
  }, duration);
}

export function stopInactivityTimer() {
  if (logoutTimer) clearTimeout(logoutTimer);
  if (checkTimer) clearInterval(checkTimer);
  isActive = false;
  localStorage.removeItem(LAST_ACTIVITY_KEY);
  localStorage.removeItem(INACTIVITY_DURATION_KEY);
}

// Check inactivity when tab becomes visible again
function handleVisibilityChange() {
  if (document.visibilityState === 'visible') {
    checkInactivity();
  }
}

// Check on page focus (when user returns to the browser/tab)
function handleWindowFocus() {
  checkInactivity();
}

// Initialize visibility and focus listeners
document.addEventListener('visibilitychange', handleVisibilityChange);
window.addEventListener('focus', handleWindowFocus);

// Note: Don't check inactivity on module load - let startInactivityTimer() handle it
// The check will happen when visibility changes or on focus

async function performLogout() {
  try {
    // Stop the timer first to prevent re-triggering
    stopInactivityTimer();
    
    // Clear all authentication data
    localStorage.removeItem("auth_hint");
    
    // Clear application cache
    clearCache();
    
    // Reset Pinia store auth state (don't call the logout action since API may fail)
    const authStore = useAuthStore();
    if (authStore) {
      authStore.$patch({ isLoggedin: false });
    }
    
    // Try to call the API logout (but don't depend on it for redirect)
    try {
      if (authStore) {
        await authStore.logout();
        return; // If store logout succeeds, it handles the redirect
      }
    } catch {
      // API logout failed (expected if session expired), continue with redirect
    }
    
    // Force redirect to login - use window.location for a clean redirect
    window.location.href = '/login';
    
  } catch (error) {
    console.error('Logout error:', error);
    // Fallback: hard redirect
    window.location.href = '/login';
  }
}
