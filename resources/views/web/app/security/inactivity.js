import router from '@/app/routes';

let logoutTimer;

export function startInactivityTimer(duration = 30 * 60 * 1000) { // 30 minutes
  clearTimeout(logoutTimer);

  logoutTimer = setTimeout(() => {
    // When timer expires:
    localStorage.removeItem("access"); // remove encrypted token
    window.location.href = router.resolve({ name: 'login' }).href; // redirect
  }, duration);
}

export function resetInactivityTimer(duration = 30 * 60 * 1000) {
  clearTimeout(logoutTimer);
  startInactivityTimer(duration);
}

export function stopInactivityTimer() {
  clearTimeout(logoutTimer);
}
