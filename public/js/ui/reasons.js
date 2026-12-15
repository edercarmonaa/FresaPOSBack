(() => {
    'use strict';

    const root = document.querySelector('[data-reasons-module]');
    if (!root) return;

    let opener;
    let action;
    let current;
    let lastError = '';

    root.addEventListener('click', event => {
        const button = event.target.closest('[data-reasons-open]');
        if (!button || button.disabled) return;
        opener = button;
        action = button.getAttribute('wire:click');
    }, true);

    root.addEventListener('cancel', event => {
        if (event.target !== current) return;
        event.preventDefault();
        const cancel = current.querySelector('[data-reasons-cancel]');
        if (!cancel.disabled) cancel.click();
    }, true);

    function restoreFocus() {
        const triggers = Array.from(root.querySelectorAll('[data-reasons-open]'));
        const fallback = triggers.find(button => button.getAttribute('wire:click') === action) ?? triggers[0];
        const target = opener?.isConnected ? opener : fallback;
        if (target && !target.disabled) target.focus({preventScroll: true});
    }

    function sync() {
        const dialog = root.querySelector('[data-reasons-dialog]');
        if (!dialog) {
            if (current) {
                current = undefined;
                lastError = '';
                restoreFocus();
            }
            return;
        }

        if (dialog !== current) {
            current = dialog;
            lastError = '';
            dialog.showModal();
            const first = dialog.querySelector('input:not(:disabled), select:not(:disabled), textarea:not(:disabled)');
            first?.focus({preventScroll: true});
        }

        const errors = dialog.querySelector('#reason-dialog-errors');
        const message = errors?.textContent.trim() ?? '';
        if (message && message !== lastError) errors.focus({preventScroll: false});
        lastError = message;
    }

    let frame;
    const observer = new MutationObserver(() => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(sync);
    });
    observer.observe(root, {subtree: true, childList: true, characterData: true, attributes: true, attributeFilter: ['disabled']});
    sync();
})();
