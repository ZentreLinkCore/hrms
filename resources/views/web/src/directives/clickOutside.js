/**
 * Click Outside directive
 * Triggers a callback function when the user clicks outside of the bound element.
 * 
 * Usage:
 * <div v-click-outside="handleClose"></div>
 */
const clickOutside = {
  mounted(el, binding) {
    el.clickOutsideEvent = function (event) {
      // Verify click occurred outside the target element and its descendants
      if (!(el === event.target || el.contains(event.target))) {
        // Invoke the callback method provided in the directive binding
        if (typeof binding.value === 'function') {
          binding.value(event);
        }
      }
    };
    document.addEventListener('click', el.clickOutsideEvent);
  },
  unmounted(el) {
    document.removeEventListener('click', el.clickOutsideEvent);
  }
};

export default clickOutside;
