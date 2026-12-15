/* Modal de captura; Livewire confirma la apertura, la limpieza y el cierre. */
(() => {
    'use strict';
    const initialized = new WeakSet();
    let returnButton;
    let openRequested = false;
    const restoreFocus = () => {
        const target = returnButton?.isConnected ? returnButton : document.querySelector('[data-cash-count-open],.cash-closing button[wire\\:click="queryClosing"]');
        if (target?.getClientRects().length) target.focus();
    };
    const initialize = () => {
        if (!document.querySelector('[data-cash-count-dialog][open]')) {
            if (document.documentElement.hasAttribute('data-cash-count-open')) restoreFocus();
            document.documentElement.removeAttribute('data-cash-count-open');
        }
        document.querySelectorAll('[data-cash-count-dialog]').forEach(dialog => {
            if (initialized.has(dialog)) return;
            initialized.add(dialog);
            dialog.addEventListener('cancel', event => {
                event.preventDefault();
                const button = dialog.querySelector('[data-cash-count-cancel]');
                if (button && !button.disabled) button.click();
            });
            dialog.addEventListener('close', () => {
                document.documentElement.removeAttribute('data-cash-count-open');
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
            const button = event.target.closest('[data-cash-count-open]');
            if (button) returnButton = button;
        }
    }, true);
    const openWhenBlindReady = () => {
        if (!openRequested) return;
        const root = document.querySelector('.ui-cash-module[data-cash-blind-ready]');
        if (!root || root.querySelector('.cash-movements')) return;
        const dialog = root.querySelector('[data-cash-count-dialog]');
        if (!dialog || document.querySelector('dialog[open]')) return;
        openRequested = false;
        dialog.showModal();
        document.documentElement.setAttribute('data-cash-count-open', 'true');
        dialog.querySelector('input,textarea')?.focus();
    };
    document.addEventListener('cash-count-started', () => {
        openRequested = true;
        requestAnimationFrame(() => {
            initialize();
            openWhenBlindReady();
        });
    });
    document.addEventListener('cash-count-cancelled', () => {
        openRequested = false;
        document.querySelector('[data-cash-count-dialog][open]')?.close();
        initialize();
    });
    document.addEventListener('cash-session-closed', () => {
        openRequested = false;
        document.querySelector('[data-cash-count-dialog][open]')?.close();
        initialize();
    });
    const start = () => {
        initialize();
        new MutationObserver(() => {
            initialize();
            openWhenBlindReady();
        }).observe(document.body, {childList: true, subtree: true, attributes: true, attributeFilter: ['data-cash-blind-ready', 'open']});
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once:true});
    else start();
})();
