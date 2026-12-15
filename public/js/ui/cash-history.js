/* Resumen histórico en diálogo nativo; la consulta y autorización siguen en Livewire. */
(() => {
    'use strict';
    const initialized = new WeakSet();
    let returnButton;
    let returnSession;
    let repairQueued = false;
    const restoreFocus = () => {
        const visible = button => button?.isConnected && !button.disabled && button.getClientRects().length;
        const targets = [...document.querySelectorAll('[data-cash-history-summary]')];
        const target = visible(returnButton) ? returnButton : targets.find(button => button.dataset.cashHistorySummary === returnSession && visible(button));
        const fallback = document.querySelector('.ui-cash-tabs [aria-selected="true"]');
        (target ?? fallback)?.focus({preventScroll: true});
    };
    const openSummary = dialog => {
        // Un nodo reemplazado puede conservar open sin pertenecer a la capa modal del navegador.
        if (!dialog.matches(':modal')) {
            if (dialog.open) dialog.close();
            dialog.showModal();
            dialog.scrollTop = 0;
            const receipt = dialog.querySelector('[data-closing-receipt]');
            if (receipt) receipt.scrollTop = 0;
        }
        document.documentElement.setAttribute('data-cash-summary-open', 'true');
    };
    const queueRepair = () => {
        if (repairQueued) return;
        repairQueued = true;
        requestAnimationFrame(() => {
            repairQueued = false;
            document.querySelectorAll('[data-cash-summary-dialog][open]').forEach(openSummary);
        });
    };
    const initialize = () => {
        if (!document.querySelector('[data-cash-summary-dialog][open]')) document.documentElement.removeAttribute('data-cash-summary-open');
        if (document.querySelector('[data-cash-summary-dialog][open]')) queueRepair();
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
            if (dialog.open) return;
            document.documentElement.removeAttribute('data-cash-summary-open');
            restoreFocus();
        });
        });
    };
    const showSummary = event => requestAnimationFrame(() => {
        initialize();
        const source = event.target instanceof Element ? event.target.closest('.cash-closing') : null;
        const panel = source?.isConnected ? source : document.querySelector('.cash-closing');
        const dialog = panel?.querySelector('[data-cash-summary-dialog]');
        if (event.type === 'cash-session-closed') {
            returnButton = null;
            returnSession = null;
        }
        if (dialog) openSummary(dialog);
    });
    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;
        const button = event.target.closest('[data-cash-history-summary]');
        if (button) { returnButton = button;returnSession = button.dataset.cashHistorySummary; }
        const dialog = event.target.closest('[data-cash-summary-close]')?.closest('dialog');
        if (dialog) {
            dialog.close();
            restoreFocus();
        }
    }, true);
    // Se emiten después de resolver el resumen o confirmar/recuperar el cierre.
    document.addEventListener('cash-closing-summary-ready', showSummary);
    document.addEventListener('cash-session-closed', showSummary);
    const start = () => {
        initialize();
        new MutationObserver(initialize).observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['open'] });
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
})();
