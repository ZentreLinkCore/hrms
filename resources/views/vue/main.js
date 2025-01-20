import '@/app/package';
import { createApp } from 'vue';
import App from '@/App.vue';
import router from '@/app/route';
import store from '@/app/store';
import { initializeTemplate } from '@/src/components/js/template';
import FlatPickr from 'vue-flatpickr-component';
import { PerfectScrollbarPlugin, PerfectScrollbar } from 'vue3-perfect-scrollbar';
import CSelect from '@/src/components/select/CSelect.vue';
import Pagination from '@/src/components/Pagination.vue';
import Spinner from "@/src/components/Preloader/Spinner.vue";
import Loading from "@/src/components/Preloader/Loading.vue";
import validate from '@/src/directives/validate.js';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import DatePicker from 'vue-datepicker-next';
import makeDraggable from '@/src/utils/draggable.js';
import { printContent } from '@/src/utils/print-content.js';

function isMobileDevice() {
    return /Mobi|Android/i.test(navigator.userAgent);
}

let AppMobile;
let mobileRouter;
try {
    AppMobile = (await import('@/src/mobile/AppMobile.vue')).default;
    mobileRouter = (await import('@/src/mobile/router/routes.js')).default;
} catch (e) {
    AppMobile = null;
    mobileRouter = null;
}

const app = createApp(isMobileDevice() && AppMobile ? AppMobile : App);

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

app.use(isMobileDevice() ? mobileRouter : router);
app.use(store);
app.mount('#app');