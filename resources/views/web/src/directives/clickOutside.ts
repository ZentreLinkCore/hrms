import { Directive } from 'vue';

/**
 * Click Outside directive
 * Triggers a callback function when the user clicks outside of the bound element.
 * 
 * Usage:
 * <div v-click-outside="handleClose"></div>
 */
const clickOutside: Directive = {
  mounted(el: any, binding: any) {
    el.clickOutsideEvent = function (event: Event) {
      // Verify click occurred outside the target element and its descendants
      if (!(el === event.target || el.contains(event.target as Node))) {
        // Invoke the callback method provided in the directive binding
        if (typeof binding.value === 'function') {
          binding.value(event);
        }
      }
    };
    document.addEventListener('click', el.clickOutsideEvent);
  },
  unmounted(el: any) {
    document.removeEventListener('click', el.clickOutsideEvent);
  }
};

export default clickOutside;
