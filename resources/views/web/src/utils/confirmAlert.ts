import { h, render } from 'vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';

export interface ConfirmAlertOptions {
  type?: 'danger' | 'update' | 'success' | 'warning' | 'info';
  title?: string;
  message?: string;
  confirmText?: string;
  cancelText?: string;
  [key: string]: any;
}

/**
 * Programmatic confirmation dialog
 * @param {ConfirmAlertOptions} options - Dialog options
 * @returns {Promise<boolean>} - Resolves to true on confirm, false on cancel
 */
export const confirmAlert = (options: ConfirmAlertOptions = {}): Promise<boolean> => {
  const container = document.createElement('div');
  container.id = 'confirm-alert-container';
  document.body.appendChild(container);

  return new Promise((resolve) => {
    const props = {
      ...options,
      show: true,
      'onUpdate:show': (val: boolean) => {
        if (!val) {
          handleClose(false);
        }
      },
      onConfirm: () => {
        handleClose(true);
      }
    };

    let vnode = h(ConfirmAlert, props);
    
    // Support HTML content via the 'message' slot if the message prop is HTML
    if (options.message && (options.message.includes('<') || options.message.includes('&'))) {
        vnode = h(ConfirmAlert, props, {
            message: () => h('span', { innerHTML: options.message })
        });
    }

    render(vnode, container);

    function handleClose(result: boolean) {
      // Start closing transition
      if (vnode.component) {
        (vnode.component.props as any).show = false;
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
