import { h, render } from 'vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';

/**
 * Programmatic confirmation dialog
 * @param {Object} options - Dialog options
 * @param {string} options.type - 'danger', 'update', 'success', 'warning', 'info'
 * @param {string} options.title - Dialog title
 * @param {string} options.message - Dialog message (supports HTML strings)
 * @param {string} options.confirmText - Label for confirm button
 * @param {string} options.cancelText - Label for cancel button
 * @returns {Promise<boolean>} - Resolves to true on confirm, false on cancel
 */
export const confirmAlert = (options = {}) => {
  const container = document.createElement('div');
  container.id = 'confirm-alert-container';
  document.body.appendChild(container);

  return new Promise((resolve) => {
    const props = {
      ...options,
      show: true,
      'onUpdate:show': (val) => {
        if (!val) {
          handleClose(false);
        }
      },
      onConfirm: () => {
        handleClose(true);
      }
    };

    // If message is a string that looks like HTML, we'll wrap it in a function 
    // to pass as a slot if needed, but for the utility it's easier to just pass 
    // it as a prop and have the component handle it or use slots.
    // ConfirmAlert.vue handles VNode slots or a message prop.
    
    let vnode = h(ConfirmAlert, props);
    
    // Support HTML content via the 'message' slot if the message prop is HTML
    if (options.message && (options.message.includes('<') || options.message.includes('&'))) {
        vnode = h(ConfirmAlert, props, {
            message: () => h('span', { innerHTML: options.message })
        });
    }

    render(vnode, container);

    function handleClose(result) {
      // Start closing transition
      if (vnode.component) {
        vnode.component.props.show = false;
      }
      
      // Wait for transition duration (approx 300ms) before cleanup
      setTimeout(() => {
        render(null, container);
        document.body.removeChild(container);
        resolve(result);
      }, 400);
    }
  });
};
