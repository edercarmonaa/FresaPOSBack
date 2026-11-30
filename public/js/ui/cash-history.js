/* Resumen histórico en diálogo nativo; la consulta y autorización siguen en Livewire. */
(() => {
    'use strict';
    const initialized = new WeakSet();
    let returnButton;
    let returnSession;
    const initialize = () => {
        if (!document.querySelector('[data-cash-summary-dialog][open]')) document.documentElement.removeAttribute('data-cash-summary-open');
        document.querySelectorAll('[data-cash-summary-dialog]').forEach(dialog => {
        if (initialized.has(dialog)) return;
        initialized.add(dialog);
        dialog.addEventListener('keydown', event => {
            if (event.key !== 'Tab') return;
            const controls = [...dialog.querySelectorAll('button,a[href],input,select,textarea,[tabindex]')].filter(node => !node.disabled && node.tabIndex >= 0 && node.getClientRects().length);
            const first = controls[0], last = controls[controls.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault();last?.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault();first?.focus(); }
        });
        dialog.addEventListener('close', () => {
            document.documentElement.removeAttribute('data-cash-summary-open');
            const target = returnButton?.isConnected ? returnButton : [...document.querySelectorAll('[data-cash-history-summary]')].find(button => button.dataset.cashHistorySummary === returnSession);
            if (target && target.getClientRects().length) target.focus();
        });
        });
    };
    const showSummary = event => requestAnimationFrame(() => {
        initialize();
        const source = event.target instanceof Element ? event.target.closest('.cash-closing') : null;
        const panel = source?.isConnected ? source : document.querySelector('.cash-closing');
        const dialog = panel?.querySelector('[data-cash-summary-dialog]');
        if (!dialog || dialog.open) return;
        const tab = [...document.querySelectorAll('.ui-cash-tabs [role="tab"]')].find(button => button.getAttribute('aria-controls') === panel.id);
        tab?.click();
        dialog.showModal();
        dialog.scrollTop = 0;
        document.documentElement.setAttribute('data-cash-summary-open', 'true');
    });
    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;
        const button = event.target.closest('[data-cash-history-summary]');
        if (button) { returnButton = button;returnSession = button.dataset.cashHistorySummary; }
        event.target.closest('[data-cash-summary-close]')?.closest('dialog')?.close();
    }, true);
    // Se emiten después de resolver el resumen o confirmar/recuperar el cierre.
    document.addEventListener('cash-closing-summary-ready', showSummary);
    document.addEventListener('cash-session-closed', showSummary);
    const start = () => {
        initialize();
        new MutationObserver(initialize).observe(document.body, { childList: true, subtree: true });
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
})();
