/* Modales de catálogo: Livewire conserva apertura, validación, guardado y cancelación. */
(() => {
    'use strict';
    const initialized = new WeakSet();
    let returnButton;
    let returnAction;
    let queued = false;
    const action = button => button?.getAttribute('wire:click') || '';
    const isOpener = button => action(button) === 'create' || action(button).startsWith('edit(');
    const restoreFocus = () => {
        const target = returnButton?.isConnected ? returnButton : [...document.querySelectorAll('.ui-catalog-module button')].find(button => action(button) === returnAction);
        if (target?.getClientRects().length) target.focus({preventScroll:true});
    };
    const initialize = () => {
        document.querySelectorAll('.ui-catalog-module button').forEach(button => {
            if (isOpener(button)) button.setAttribute('aria-haspopup', 'dialog');
        });
        const dialogs = [...document.querySelectorAll('[data-catalog-dialog]')];
        if (!dialogs.length) {
            if (document.documentElement.hasAttribute('data-catalog-modal-open')) restoreFocus();
            document.documentElement.removeAttribute('data-catalog-modal-open');
        }
        dialogs.forEach(dialog => {
            if (!initialized.has(dialog)) {
                initialized.add(dialog);
                dialog.addEventListener('cancel', event => {
                    event.preventDefault();
                    const cancel = [...dialog.querySelectorAll('button')].find(button => action(button) === 'closeForm');
                    if (cancel && !cancel.disabled) cancel.click();
                });
                dialog.addEventListener('close', () => {
                    if (dialog.open) return;
                    document.documentElement.removeAttribute('data-catalog-modal-open');
                    restoreFocus();
                });
                dialog.addEventListener('keydown', event => {
                    if (event.key !== 'Tab') return;
                    const controls = [...dialog.querySelectorAll('button,input,select,textarea,a[href],[tabindex]')].filter(node => !node.disabled && node.tabIndex >= 0 && node.getClientRects().length);
                    const first = controls[0], last = controls[controls.length - 1];
                    if (event.shiftKey && document.activeElement === first) { event.preventDefault();last?.focus(); }
                    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault();first?.focus(); }
                });
            }
            if (!dialog.matches(':modal')) {
                if (dialog.open) dialog.close();
                dialog.showModal();
                dialog.querySelector('input:not([type="hidden"]),textarea,select')?.focus({preventScroll:true});
            }
            document.documentElement.setAttribute('data-catalog-modal-open', 'true');
        });
    };
    const refresh = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => { queued = false;initialize(); });
    };
    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;
        const button = event.target.closest('.ui-catalog-module button');
        if (isOpener(button)) { returnButton = button;returnAction = action(button); }
    }, true);
    const start = () => {
        refresh();
        new MutationObserver(refresh).observe(document.body, {childList:true,subtree:true,attributes:true,attributeFilter:['open']});
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once:true});
    else start();
})();
