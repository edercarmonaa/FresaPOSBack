/* Apertura visual. El POST Livewire y su clave se conservan en CashDesk. */
(() => {
    'use strict';

    const root = document.querySelector('.ui-cash-module');
    if (!root) return;
    let opened;
    let initialFund;

    root.addEventListener('click', event => {
        const opener = event.target.closest('[data-ui-dialog-open="cash-opening-dialog"]');
        if (!opener) return;
        const dialog = root.querySelector('[data-cash-opening-dialog]');
        if (!dialog || dialog.open || document.querySelector('dialog[open]')) return;
        opened = dialog;
        initialFund = dialog.querySelector('#cash-fund').value;
    });

    root.addEventListener('cancel', event => {
        if (event.target !== opened) return;
        if (opened.querySelector('[data-ui-dialog-close]')?.disabled) event.preventDefault();
    }, true);

    root.addEventListener('close', event => {
        if (event.target !== opened || opened.open) return;
        const field = opened.querySelector('#cash-fund');
        if (field.value !== initialFund) {
            field.value = initialFund;
            field.dispatchEvent(new Event('input', {bubbles: true}));
        }
        opened = undefined;
    }, true);

    new MutationObserver(() => {
        if (!opened || opened.isConnected) return;
        opened = undefined;
        root.querySelector('[data-cash-refresh]')?.focus({preventScroll: true});
    }).observe(root, {childList: true, subtree: true});
})();
