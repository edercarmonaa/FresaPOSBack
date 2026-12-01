/* Modal de captura; Livewire confirma la apertura, la limpieza y el cierre. */
(() => {
    'use strict';
    const initialized = new WeakSet();
    let returnButton;
    const restoreFocus = () => {
        const target = returnButton?.isConnected ? returnButton : document.querySelector('[data-cash-movement-open],.cash-movements button[wire\\:click="resolveMovement"]');
        if (target?.getClientRects().length) target.focus();
    };
    const initialize = () => {
        if (!document.querySelector('[data-cash-movement-dialog][open]')) {
            if (document.documentElement.hasAttribute('data-cash-movement-open')) restoreFocus();
            document.documentElement.removeAttribute('data-cash-movement-open');
        }
        document.querySelectorAll('[data-cash-movement-dialog]').forEach(dialog => {
            if (initialized.has(dialog)) return;
            initialized.add(dialog);
            dialog.addEventListener('cancel', event => {
                event.preventDefault();
                const button = dialog.querySelector('[data-cash-movement-cancel]');
                if (button && !button.disabled) button.click();
            });
            dialog.addEventListener('close', () => {
                document.documentElement.removeAttribute('data-cash-movement-open');
                restoreFocus();
            });
            dialog.addEventListener('keydown', event => {
                if (event.key !== 'Tab') return;
                const controls = [...dialog.querySelectorAll('button,input,select,textarea,[tabindex]')].filter(node => !node.disabled && node.tabIndex >= 0 && node.getClientRects().length);
                const first = controls[0], last = controls[controls.length - 1];
                if (event.shiftKey && document.activeElement === first) { event.preventDefault();last?.focus(); }
                else if (!event.shiftKey && document.activeElement === last) { event.preventDefault();first?.focus(); }
            });
        });
    };
    document.addEventListener('click', event => {
        if (event.target instanceof Element) {
            const button = event.target.closest('[data-cash-movement-open]');
            if (button) returnButton = button;
        }
    }, true);
    document.addEventListener('cash-movement-modal-open', () => requestAnimationFrame(() => {
        initialize();
        const dialog = document.querySelector('[data-cash-movement-dialog]');
        if (!dialog || dialog.open) return;
        dialog.showModal();
        document.documentElement.setAttribute('data-cash-movement-open', 'true');
        dialog.querySelector('select,input')?.focus();
    }));
    document.addEventListener('cash-movement-modal-close', () => {
        document.querySelector('[data-cash-movement-dialog][open]')?.close();
        initialize();
    });
    const start = () => {
        initialize();
        new MutationObserver(initialize).observe(document.body, {childList:true,subtree:true});
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once:true});
    else start();
})();
