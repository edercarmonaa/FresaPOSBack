/* Navegacion superior por disclosures nativos; sin interceptar enlaces o Livewire. */
(() => {
    'use strict';
    const root = document.documentElement;
    const mobile = matchMedia('(max-width: 1023px)');
    let preferencesReturn;
    const visible = node => !!node.getClientRects().length && getComputedStyle(node).visibility !== 'hidden';
    const closeGroups = except => document.querySelectorAll('.ui-nav-group[open]').forEach(group => { if (group !== except) group.open = false; });
    const sync = () => {
        const toggle = document.querySelector('[data-ui-menu-toggle]');
        const expanded = !mobile.matches || root.dataset.uiNavOpen === 'true';
        toggle?.setAttribute('aria-expanded', String(expanded));
        toggle?.setAttribute('aria-label', expanded ? 'Cerrar menu principal' : 'Abrir menu principal');
    };
    const closeNavigation = () => { closeGroups();root.dataset.uiNavOpen = 'false';sync(); };
    document.addEventListener('toggle', event => {
        const group = event.target;
        if (group instanceof HTMLDetailsElement && group.classList.contains('ui-nav-group') && group.open) closeGroups(group);
    }, true);
    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;
        if (event.target.closest('[data-ui-menu-toggle]')) {
            root.dataset.uiNavOpen = root.dataset.uiNavOpen === 'true' ? 'false' : 'true';
            if (root.dataset.uiNavOpen !== 'true') closeGroups();
            sync();
        } else if (!event.target.closest('#ui-navigation')) closeGroups();
        if (event.target.closest('[data-ui-open-preferences]')) {
            const dialog = document.getElementById('ui-preferences');
            if (dialog && !dialog.open) { preferencesReturn = document.activeElement;dialog.showModal(); }
        }
        if (event.target.closest('[data-ui-close-preferences]')) document.getElementById('ui-preferences')?.close();
        if (event.target.closest('[data-ui-reset-preferences]')) window.FresaUIPreferences.reset();
    });
    document.addEventListener('focusin', event => {
        if (event.target instanceof Element && !event.target.closest('#ui-navigation')) closeGroups();
    });
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        const group = document.querySelector('.ui-nav-group[open]');
        if (group) { event.preventDefault();group.open = false;group.querySelector('summary')?.focus(); }
        else if (mobile.matches && root.dataset.uiNavOpen === 'true') {
            event.preventDefault();closeNavigation();document.querySelector('[data-ui-menu-toggle]')?.focus();
        }
    });
    document.getElementById('ui-preferences')?.addEventListener('close', () => {
        if (preferencesReturn?.isConnected && visible(preferencesReturn)) preferencesReturn.focus();
    });
    mobile.addEventListener('change', closeNavigation);
    document.addEventListener('livewire:navigated', closeNavigation);
    sync();
})();
