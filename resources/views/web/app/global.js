import '@/app/axios/axiosInterceptors';
import Swal from 'sweetalert2';
import $ from 'jquery';
import * as XLSX from "xlsx";
import { startInactivityTimer, resetInactivityTimer } from '@/app/security/inactivity.js';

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

// Listen to user actions to reset the timer
window.addEventListener('mousemove', () => resetInactivityTimer());
window.addEventListener('keypress', () => resetInactivityTimer());
window.addEventListener('click', () => resetInactivityTimer());
window.addEventListener('scroll', () => resetInactivityTimer());