import { Directive } from 'vue';
import * as bootstrap from "bootstrap";

const offcanvasBack: Directive = {
  mounted(el: any) {
    const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(el);

    const onShow = () => {
      // Push a new state only when offcanvas opens
      history.pushState({ offcanvas: el.id }, "");
    };

    const onHide = () => {
      // When offcanvas hides, go back one step if state exists
      if (history.state?.offcanvas === el.id) {
        history.back();
      }
    };

    const onPop = () => {
      // Always hide the offcanvas if it's open
      if (el.classList.contains("show")) {
        offcanvas.hide();
      }
    };

    // Event listeners
    el.addEventListener("shown.bs.offcanvas", onShow);
    el.addEventListener("hidden.bs.offcanvas", onHide);
    window.addEventListener("popstate", onPop);

    // Save for cleanup
    el._offcanvasHandlers = { onShow, onHide, onPop };
  },
  unmounted(el: any) {
    const { onShow, onHide, onPop } = el._offcanvasHandlers || {};
    if (onShow) el.removeEventListener("shown.bs.offcanvas", onShow);
    if (onHide) el.removeEventListener("hidden.bs.offcanvas", onHide);
    if (onPop) window.removeEventListener("popstate", onPop);
  }
};

export default offcanvasBack;
