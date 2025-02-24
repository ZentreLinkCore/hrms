import '@/app/package';
import { createApp, ref, watch } from 'vue';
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
import { IonicVue } from '@ionic/vue';

const isMobile = ref(/Mobi|Android/i.test(navigator.userAgent));

function checkDeviceType() {
    isMobile.value = /Mobi|Android/i.test(navigator.userAgent);
}

window.addEventListener('resize', checkDeviceType);

let app;

async function setupApp() {
    app = createApp(App);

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

    if (isMobile.value) {
        const AppMobile = (await import('@/src/mobile/AppMobile.vue')).default;
        const mobileRouter = (await import('@/src/mobile/router/routes.js')).default;
        app.component('App', AppMobile);
        app.use(mobileRouter);
    } else {
        app.component('App', App);
        app.use(router);
    }
    app.use(IonicVue);
    app.use(store);
    app.mount('#app');
}

setupApp();

watch(isMobile, async (newValue) => {
    app.unmount();
    if (newValue) {
        const AppMobile = (await import('@/src/mobile/AppMobile.vue')).default;
        const mobileRouter = (await import('@/src/mobile/router/routes.js')).default;
        app = createApp(AppMobile);
        app.use(mobileRouter);
    } else {
        app = createApp(App);
        app.use(router);
    }
    app.use(IonicVue);
    app.use(store);
    app.mount('#app');
});
