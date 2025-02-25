import '@/app/package';
import { createApp, ref, watch, watchEffect } from 'vue';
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
import ToastService from "primevue/toastservice";
import Aura from '@primevue/themes/aura';
import DatePicker from 'vue-datepicker-next';
import makeDraggable from '@/web/utils/draggable.js';
import { printContent } from '@/web/utils/print-content.js';
import { IonicVue } from '@ionic/vue';

const isMobile = () => {
    return /Mobi|Android|iPad/i.test(navigator.userAgent);
};

const loadApp = async () => {
    let App, router;
    let meta = document.querySelector("meta[name='viewport']");

    if (!meta) {
        meta = document.createElement("meta");
        meta.name = "viewport";
        document.head.appendChild(meta);
    }
    
    if (isMobile()) {
        meta.setAttribute("content", "width=device-width, initial-scale=1.0");
        App = (await import('@/mobile/AppMobile.vue')).default;
        router = (await import('@/mobile/router/routes.js')).default;
    } else {
        meta.setAttribute("content", "width=1280");
        App = (await import('@/App.vue')).default;
        router = (await import('@/app/route')).default;
    }
    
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
    
    app.use(router);
    app.use(IonicVue);
    app.use(store);
    app.use(ToastService);
    app.mount('#app');
}

loadApp();
