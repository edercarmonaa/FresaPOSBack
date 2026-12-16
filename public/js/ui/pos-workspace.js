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
            await checkout.$call('openCheckout', true);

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

    const integerFormat = new Intl.NumberFormat('es-MX');

    function cents(value) {
        const parts = /^(\d{1,15})(?:\.(\d{1,2}))?$/.exec(value ?? '');
        if (!parts) return null;
        return BigInt(parts[1]) * 100n + BigInt((parts[2] ?? '').padEnd(2, '0'));
    }

    function cashAmount(value) {
        return '$' + integerFormat.format(value / 100n) + '.' + String(value % 100n).padStart(2, '0');
    }

    function updateCashPreview(form) {
        const preview = form.querySelector('[data-pos-cash-preview]');
        if (!preview) return;

        const received = form.querySelector('[data-pos-cash-received]');
        const applied = form.querySelectorAll('[data-pos-payment-applied]');
        const total = cents(form.dataset.posCheckoutTotal);
        const quick = received?.matches(':enabled') && applied.length === 1 &&
            total > 0n && cents(applied[0].value) === total;

        form.toggleAttribute('data-pos-cash-quick', Boolean(quick));
        preview.hidden = !quick;
        if (!received) return;

        const paid = quick ? cents(received.value) : null;
        const short = paid !== null && paid < total;
        const missing = short ? cashAmount(total - paid) : '';
        received.setCustomValidity(short ? 'Faltan ' + missing + ' de efectivo.' : '');
        if (short) received.setAttribute('aria-invalid', 'true');
        else received.removeAttribute('aria-invalid');
        if (!quick) return;

        const balanceLabel = preview.querySelector('[data-pos-cash-balance-label]');
        const balance = preview.querySelector('[data-pos-cash-balance]');
        const paidLabel = preview.querySelector('[data-pos-cash-paid]');
        const label = short ? 'Faltante' : 'Cambio estimado';
        const amount = paid === null ? '—' : short ? missing : cashAmount(paid - total);
        if (balanceLabel.textContent !== label) balanceLabel.textContent = label;
        if (balance.textContent !== amount) balance.textContent = amount;
        const formattedPaid = paid === null ? '—' : cashAmount(paid);
        if (paidLabel.textContent !== formattedPaid) paidLabel.textContent = formattedPaid;
    }

    function checkoutInputChanged(event) {
        const form = event.target.closest('form[data-pos-checkout-total]');
        if (!form) return;
        form.setAttribute('data-pos-payment-edited', '');
        updateCashPreview(form);
    }

    root.addEventListener('input', checkoutInputChanged);
    root.addEventListener('change', checkoutInputChanged);

    document.addEventListener('keydown', event => {
        if (event.defaultPrevented || event.isComposing || !(event.target instanceof Element)) return;
        if (event.key === 'Enter' && root.contains(event.target) && event.target.matches('[data-pos-cash-received]')) {
            event.preventDefault();
            if (event.target.reportValidity()) {
                event.target.form?.querySelector('button[type=submit]:enabled')?.focus();
            }
            return;
        }
        if (event.code !== 'KeyB' || !event.altKey || event.ctrlKey || event.metaKey || event.shiftKey || event.repeat ||
            event.target.closest('input, textarea, select, [contenteditable], [role=textbox]') ||
            document.querySelector('dialog[open]') || document.documentElement.dataset.uiNavOpen === 'true' ||
            root.querySelector('.pos-ticket[aria-modal=true]')) return;

        const search = root.querySelector('#pos-search');
        if (!search) return;
        event.preventDefault();
        search.focus();
        search.select();
    });

    root.addEventListener('click', event => {
        const exact = event.target.closest('[data-pos-exact-cash]');
        if (exact) {
            const form = exact.form;
            const received = form?.querySelector('[data-pos-cash-received]:enabled');
            if (form?.hasAttribute('data-pos-cash-quick') && received) {
                received.value = form.dataset.posCheckoutTotal;
                received.dispatchEvent(new Event('input', {bubbles: true}));
                form.querySelector('button[type=submit]:enabled')?.focus();
            }
            return;
        }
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
        if (location.search.includes('sale=')) {
            const url = new URL(location.href);
            url.searchParams.delete('sale');
            history.replaceState(history.state, '', url);
        }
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
            if (!root.contains(el) || !el.matches('.pos-checkout')) return;

            const form = el.querySelector('form[data-pos-checkout-total]');
            if (form) {
                form.removeAttribute('data-pos-payment-edited');
                updateCashPreview(form);
            }
            if (el.querySelector('[data-checkout-folio]')) {
                root.querySelectorAll('[data-pos-network]').forEach(banner => { banner.hidden = true; });
            }
        });
    };
    if (window.Livewire) register();
    else document.addEventListener('livewire:init', register, {once: true});
})();
