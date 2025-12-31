import '@/app/axios/axiosInterceptors';
import Swal from 'sweetalert2';
import $ from 'jquery';
import * as XLSX from "xlsx";
import { startInactivityTimer, resetInactivityTimer, stopInactivityTimer } from '@/app/security/inactivity.js';

const appElement = document.getElementById('app');
if (appElement) {
    appElement.removeAttribute('aria-hidden');
}

window.Swal = Swal;
window.$ = $;
window.jQuery = $;
window.XLSX = XLSX;

// Start the inactivity timer when the app loads
startInactivityTimer();

// Throttle function to prevent excessive timer resets
let throttleTimeout;
function throttledResetTimer() {
    if (!throttleTimeout) {
        throttleTimeout = setTimeout(() => {
            resetInactivityTimer();
            throttleTimeout = null;
        }, 1000); // Throttle to max once per second
    }
}

// Listen to comprehensive user actions to reset the timer
const userActivityEvents = [
    'mousemove', 'mousedown', 'click', 
    'keypress', 'keydown', 'keyup',
    'scroll', 'touchstart', 'touchmove', 'touchend',
    'focus', 'blur', 'resize'
];

userActivityEvents.forEach(eventType => {
    window.addEventListener(eventType, throttledResetTimer, { passive: true });
});

// Listen for storage changes (handles logout from other tabs)
window.addEventListener('storage', (event) => {
    if (event.key === 'access' && !event.newValue) {
        // access was removed in another tab, redirect to login
        window.location.href = '/login';
    }
});