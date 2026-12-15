/* Visual orchestration. All sale and payment mutations stay in their Livewire components. */
(() => {
    'use strict';

    const root = document.querySelector('.ui-pos-module');
    if (!root) return;

    let editorRequest;
    let selectionRequest;
    let editorReturn;
    let overlay = false;

    const setOverlay = open => {
        if (overlay === open) return;
        overlay = open;
        root.dispatchEvent(new CustomEvent('pos-dialog-state', {detail: {open}}));
    };

    function restoreEditorFocus() {
        const opener = editorReturn;
        editorReturn = undefined;
        if (!opener) return;
        requestAnimationFrame(() => {
            const fallback = root.querySelector('.pos-ticket-open .pos-cart-heading button') || root.querySelector('#pos-search');
            const target = opener.isConnected && !opener.disabled && opener.getClientRects().length ? opener : fallback;
            target?.focus({preventScroll: true});
        });
    }

    const preparingCheckout = new WeakSet();

    async function prepareCheckout(dialog) {
        const panel = dialog.querySelector('[data-pos-checkout-ready-to-prepare]');
        if (!dialog.open || !panel || preparingCheckout.has(dialog)) return;

        const id = panel.getAttribute('wire:id');
        const checkout = id && window.Livewire?.find(id);
        if (!checkout) return;

        const initialFocus = document.activeElement;
        preparingCheckout.add(dialog);
        try {
            await checkout.$call('openCheckout');

            const received = panel.querySelector('[data-pos-cash-received]:enabled');
            if (dialog.open && dialog.contains(received) && document.activeElement === initialFocus) {
                received.focus({preventScroll: true});
                received.select();
            }
        } catch {
            // El aviso de conexión y la preparación manual permiten retomar el cobro.
        } finally {
            preparingCheckout.delete(dialog);
        }
    }


    root.addEventListener('click', event => {
        const editor = event.target.closest('[data-pos-editor-request]');
        const sale = event.target.closest('[data-pos-selection]');
        if (editor && !editor.disabled) editorRequest = editor;
        if (sale && !sale.disabled) selectionRequest = sale.dataset.posSelection;
        const trigger = event.target.closest('[data-ui-dialog-open]');
        if (!trigger || trigger.disabled || document.querySelector('dialog[open]') || document.documentElement.dataset.uiNavOpen === 'true') return;
        const target = document.getElementById(trigger.dataset.uiDialogOpen);
        if (!target?.matches('.pos-dialog')) return;
        setOverlay(true);
        if (trigger.dataset.posCashStart === 'true') {
            requestAnimationFrame(() => void prepareCheckout(target));
        }
        const receipt = target.querySelector('[data-pos-receipt-frame]');
        if (receipt) receipt.src = receipt.dataset.posReceiptFrame;
    }, true);

    root.addEventListener('close', event => {
        if (!event.target.matches('.pos-dialog')) return;
        setOverlay(Boolean(root.querySelector('.pos-dialog[open]')));
        if (event.target.id === 'pos-product-dialog') restoreEditorFocus();
        event.target.querySelector('[data-pos-receipt-frame]')?.removeAttribute('src');
    }, true);

    function sync() {
        const dialog = root.querySelector('#pos-product-dialog');
        const form = dialog?.querySelector('[data-pos-editor]');
        if (dialog?.open && !form) dialog.close();
        if (editorRequest) {
            const trigger = editorRequest;
            editorRequest = undefined;
            if (form?.dataset.posEditor === trigger.dataset.posEditorRequest &&
                !document.querySelector('dialog[open]') && document.documentElement.dataset.uiNavOpen !== 'true') {
                editorReturn = trigger;
                setOverlay(true);
                requestAnimationFrame(() => {
                    if (!dialog.isConnected || document.querySelector('dialog[open]')) {
                        setOverlay(Boolean(root.querySelector('.pos-dialog[open]')));
                        return;
                    }
                    dialog.showModal();
                    dialog.querySelector('input:not(:disabled)')?.focus({preventScroll: true});
                });
            }
        }
        if (selectionRequest) {
            const selected = root.querySelector('[data-pos-active-sale]')?.dataset.posActiveSale;
            const requested = selectionRequest;
            selectionRequest = undefined;
            if (selected === requested) {
                root.querySelector('#pos-sales-dialog[open]')?.close();
                root.dispatchEvent(new CustomEvent('pos-cart-reveal'));
            }
        }
    }

    const register = () => {
        window.Livewire.hook('morphed', ({el}) => {
            if (el === root) sync();
            if (root.contains(el) && el.matches('.pos-checkout') && el.querySelector('[data-checkout-folio]')) {
                root.querySelectorAll('[data-pos-network]').forEach(banner => { banner.hidden = true; });
            }
        });
    };
    if (window.Livewire) register();
    else document.addEventListener('livewire:init', register, {once: true});
})();
