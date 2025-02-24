import '@/app/package';
import { createApp } from 'vue';
import App from '@/App.vue';
import router from '@/app/route';
import store from '@/app/store';
import { initializeTemplate } from '@/web/components/js/template';
import FlatPickr from 'vue-flatpickr-component';
import { PerfectScrollbarPlugin, PerfectScrollbar } from 'vue3-perfect-scrollbar';
import CSelect from '@/web/components/select/CSelect.vue';
import Pagination from '@/web/components/Pagination.vue';
import Spinner from "@/web/components/Preloader/Spinner.vue";
import Loading from "@/web/components/Preloader/Loading.vue";
import validate from '@/web/directives/validate.js';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import DatePicker from 'vue-datepicker-next';
import makeDraggable from '@/web/utils/draggable.js';
import { printContent } from '@/web/utils/print-content.js';
import ToastService from 'primevue/toastservice';

const app = createApp(App);

app.provide('initializeTemplate', initializeTemplate);
app.config.globalProperties.$makeDraggable = makeDraggable;

app.provide('printContent', printContent);
app.component('FlatPickr', FlatPickr);
app.component('VScrollbar', PerfectScrollbar);
app.component('CSelect', CSelect);
app.component('Pagination', Pagination);
app.component('Spinner', Spinner);
app.component('Loading', Loading);
app.component('VDatePicker', DatePicker);

app.directive('validate', validate);

app.use(PerfectScrollbarPlugin, {
    componentName: 'Scrollbar'
});

app.use(PrimeVue, {
    theme: {
        preset: Aura
    }
});

app.use(ToastService);
app.use(router);
app.use(store);
app.mount('#app');