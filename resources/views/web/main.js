import '@/app/package';
import 'bootstrap';
import { createApp } from 'vue';
import App from '@/App.vue';
import router from '@/app/routes';
import store from '@/app/store';
// import FlatPickr from 'vue-flatpickr-component';
// import { PerfectScrollbarPlugin, PerfectScrollbar } from 'vue3-perfect-scrollbar';
import CSelect from '@/src/components/select/CSelect.vue';
import Pagination from '@/src/components/Pagination.vue';
import Spinner from "@/src/components/Preloader/Spinner.vue";
import Loading from "@/src/components/Preloader/Loading.vue";
import TableComponent from '@/src/components/custom/TableComponent.vue';
// import validate from '@/src/directives/validate.js';
import PrimeVue from 'primevue/config';
import Aura from '@primeuix/themes/aura';
import DatePicker from 'vue-datepicker-next';
import makeDraggable from '@/src/utils/draggable.js';
import { printContent } from '@/src/utils/print-content.js';
import { exportTable } from '@/src/components/js/exportExcel.js';
import ToastService from 'primevue/toastservice';

const app = createApp(App);

app.config.globalProperties.$makeDraggable = makeDraggable;
app.config.globalProperties.$exportTable = exportTable;

app.provide('printContent', printContent);
// app.component('FlatPickr', FlatPickr);
// app.component('VScrollbar', PerfectScrollbar);
app.component('CSelect', CSelect);
app.component('Pagination', Pagination);
app.component('Spinner', Spinner);
app.component('Loading', Loading);
app.component('TableComponent', TableComponent);
app.component('VDatePicker', DatePicker);

// app.directive('validate', validate);

// app.use(PerfectScrollbarPlugin, {
//     componentName: 'Scrollbar'
// });

app.use(PrimeVue, {
    theme: {
        preset: Aura
    }
});

app.use(ToastService);
app.use(router);
app.use(store);
app.mount('#app');