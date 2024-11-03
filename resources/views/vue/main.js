import '@/app/package';
import { createApp } from 'vue';
import App from '@/App.vue';
import router from '@/app/route';
import store from '@/app/store';
import { initializeTemplate } from '@/src/components/js/template';
import FlatPickr from 'vue-flatpickr-component';
import { PerfectScrollbarPlugin } from 'vue3-perfect-scrollbar';
import CustomSelect from '@/src/components/select/Select.vue';
import Pagination from '@/src/components/Pagination.vue';
import Spinner from "@/src/components/Spinner.vue";
import VueTheMask from 'vue-the-mask';
import validate from '@/src/directives/validate.js';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import DatePicker from 'primevue/datepicker';
import Select2 from 'vue3-select2-component';

const app = createApp(App);

app.provide('initializeTemplate', initializeTemplate);
app.component('FlatPickr', FlatPickr);
app.component('CustomSelect', CustomSelect);
app.component('Pagination', Pagination);
app.component('Spinner', Spinner);
app.component('Select2', Select2);

app.directive('validate', validate);

app.use(PerfectScrollbarPlugin, {
    componentName: 'Scrollbar'
});

app.use(PrimeVue, {
    theme: {
        preset: Aura
    }
});

app.component('DatePicker', DatePicker);

app.use(VueTheMask);
app.use(router);
app.use(store);
app.mount('#app');