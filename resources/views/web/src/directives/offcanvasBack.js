import * as bootstrap from "bootstrap";

export default {
  mounted(el) {
    const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(el);

    const onShow = () => history.pushState({ offcanvas: el.id }, "");
    const onPop = (e) => {
      if (e.state?.offcanvas === el.id) offcanvas.hide();
    };

    el.addEventListener("shown.bs.offcanvas", onShow);
    window.addEventListener("popstate", onPop);

    el._offcanvasHandlers = { onShow, onPop }; // save for cleanup
  },
  unmounted(el) {
    const { onShow, onPop } = el._offcanvasHandlers || {};
    if (onShow) el.removeEventListener("shown.bs.offcanvas", onShow);
    if (onPop) window.removeEventListener("popstate", onPop);
  }
};
