import '@/app/axios';
import Swal from 'sweetalert2';
import $ from 'jquery';

const appElement = document.getElementById('app');
if (appElement) {
    appElement.removeAttribute('aria-hidden');
}

window.Swal = Swal;
window.$ = $;
window.jQuery = $;