import '@/app/axios';
import 'bootstrap';
import Swal from 'sweetalert2';
import $ from 'jquery';
import * as XLSX from "xlsx";

const appElement = document.getElementById('app');
if (appElement) {
    appElement.removeAttribute('aria-hidden');
}

window.Swal = Swal;
window.$ = $;
window.jQuery = $;
window.XLSX = XLSX;