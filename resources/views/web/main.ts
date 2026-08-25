import "@/app/global";

import { createApp } from "vue";
import App from "@/App.vue";
import router from "@/app/routes";
import { createPinia } from "pinia";
import CSelect from "@/src/components/select/CSelect.vue";
import Pagination from "@/src/components/Pagination.vue";
import Spinner from "@/src/components/Preloader/Spinner.vue";
import Loading from "@/src/components/Preloader/Loading.vue";
import PrimeVue from "primevue/config";
import Aura from "@primeuix/themes/aura";
import DatePicker from "vue-datepicker-next";
import makeDraggable from "@/src/utils/draggable";
import { printContent } from "@/src/utils/print-content";
import { exportTable } from "@/src/components/js/exportExcel.js";
import ToastService from "primevue/toastservice";
import offcanvasBack from "@/src/directives/offcanvasBack";
import clickOutside from "@/src/directives/clickOutside";
import StatusBadge from "@/src/components/StatusBadge.vue";
import EmptyState from "@/src/components/EmptyState.vue";
import TableSkeleton from "@/src/components/TableSkeleton.vue";
import Toast from "vue-toastification";
import { MotionPlugin } from "@vueuse/motion";

const app = createApp(App);

(app.config.globalProperties as any).$makeDraggable = makeDraggable;
(app.config.globalProperties as any).$exportTable = exportTable;

app.provide("printContent", printContent);
app.component("CSelect", CSelect);
app.component("Pagination", Pagination);
app.component("Spinner", Spinner);
app.component("Loading", Loading);
app.component("VDatePicker", DatePicker);
app.component("StatusBadge", StatusBadge);
app.component("EmptyState", EmptyState);
app.component("TableSkeleton", TableSkeleton);

app.use(PrimeVue, {
    theme: {
        preset: Aura,
    },
});

app.directive("offcanvas-back", offcanvasBack);
app.directive("click-outside", clickOutside);
app.use(ToastService);
app.use(Toast, {
    position: "top-center",
    timeout: 3000,
    closeOnClick: true,
    pauseOnFocusLoss: true,
    pauseOnHover: true,
    draggable: true,
    draggablePercent: 0.6,
    showCloseButtonOnHover: false,
    hideProgressBar: false,
    closeButton: "button",
    icon: true,
    rtl: false,
});
app.use(router);
app.use(createPinia());
app.use(MotionPlugin);
app.mount("#app");