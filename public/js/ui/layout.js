/* Disclosures de presentación; no intercepta destinos, HTTP ni Livewire. */
(() => {
    'use strict';
    const root = document.documentElement;
    const mobile = matchMedia('(max-width: 1023px)');
    let preferencesReturn;
    let navigationFocus;
    const navigationControls = '#ui-navigation, [data-ui-menu-toggle]';
    const visible = node => !!node?.getClientRects().length && getComputedStyle(node).visibility !== 'hidden';
    const disclosures = () => document.querySelectorAll('.ui-app-header .ui-shell-disclosure');
    const closeGroups = except => disclosures().forEach(group => { if (group !== except) group.open = false; });
    const sync = () => {
        const toggle = document.querySelector('[data-ui-menu-toggle]');
        const expanded = !mobile.matches || root.dataset.uiNavOpen === 'true';
        toggle?.setAttribute('aria-expanded', String(expanded));
        toggle?.setAttribute('aria-label', expanded ? 'Cerrar menú principal' : 'Abrir menú principal');
        disclosures().forEach(group => group.querySelector('summary')?.setAttribute('aria-expanded', String(group.open)));
    };
    const closeNavigation = () => { closeGroups(); root.dataset.uiNavOpen = 'false'; sync(); };
    const focusNavigation = () => {
        const active = document.querySelector('#ui-navigation [aria-current="page"]');
        const entry = active?.closest('details')?.querySelector('summary') || active
            || document.querySelector('#ui-navigation summary, #ui-navigation a');
        if (visible(entry)) entry.focus({preventScroll:true});
    };
    const onNavigationWidthChange = () => {
        const current = document.activeElement;
        const previous = current === document.body ? navigationFocus : current;
        const cameFromNavigation = previous?.closest(navigationControls);
        closeNavigation();
        if (!cameFromNavigation || (previous === document.activeElement && visible(previous))) return;
        if (mobile.matches) document.querySelector('[data-ui-menu-toggle]')?.focus({preventScroll:true});
        else focusNavigation();
    };
    const syncAppearance = () => {
        const label = `Apariencia: ${{ auto: 'Automático', light: 'Claro', dark: 'Oscuro' }[window.FresaUITheme.get()]}`;
        const trigger = document.querySelector('[data-ui-appearance]>summary');
        trigger?.setAttribute('aria-label', label);
        trigger?.setAttribute('title', label);
        document.querySelectorAll('[data-ui-theme-option]').forEach(option => option.setAttribute('aria-pressed', String(option.dataset.uiThemeOption === window.FresaUITheme.get())));
    };
    document.addEventListener('toggle', event => {
        const group = event.target;
        if (group instanceof HTMLDetailsElement && group.classList.contains('ui-shell-disclosure')) {
            if (group.open) closeGroups(group);
            sync();
        }
    }, true);
    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;
        const target = event.target;
        if (!target.closest(navigationControls)) navigationFocus = undefined;
        const themeOption = target.closest('[data-ui-theme-option]');
        if (themeOption) window.FresaUITheme.set(themeOption.dataset.uiThemeOption);
        if (target.closest('[data-ui-menu-toggle]')) {
            const opening = root.dataset.uiNavOpen !== 'true';
            closeGroups(); root.dataset.uiNavOpen = String(opening); sync();
            if (opening) document.querySelector('#ui-navigation summary, #ui-navigation a')?.focus();
        } else if (target.closest('[data-ui-menu-close]') || target.closest('#ui-navigation a')) {
            closeNavigation();
            if (target.closest('[data-ui-menu-close]')) document.querySelector('[data-ui-menu-toggle]')?.focus();
        } else if (!target.closest('.ui-shell-disclosure')) {
            closeGroups();
        }
        if (target.closest('[data-ui-open-preferences]')) {
            const dialog = document.getElementById('ui-preferences');
            if (dialog && !dialog.open) {
                preferencesReturn = target.closest('details')?.querySelector('summary') || document.activeElement;
                closeNavigation(); dialog.showModal();
            }
        }
        if (target.closest('[data-ui-close-preferences]')) document.getElementById('ui-preferences')?.close();
        if (target.closest('[data-ui-reset-preferences]')) window.FresaUIPreferences.reset();
    });
    document.addEventListener('focusin', event => {
        if (!(event.target instanceof Element)) return;
        if (event.target !== document.body) {
            navigationFocus = event.target.closest(navigationControls) ? event.target : undefined;
        }
        closeGroups(event.target.closest('.ui-shell-disclosure'));
        if (mobile.matches && root.dataset.uiNavOpen === 'true' && !event.target.closest(`${navigationControls}, [data-ui-menu-close]`)) {
            root.dataset.uiNavOpen = 'false'; sync();
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        const group = document.querySelector('.ui-app-header .ui-shell-disclosure[open]');
        if (group) { event.preventDefault(); group.open = false; group.querySelector('summary')?.focus(); sync(); }
        else if (mobile.matches && root.dataset.uiNavOpen === 'true') {
            event.preventDefault(); closeNavigation(); document.querySelector('[data-ui-menu-toggle]')?.focus();
        }
    });
    document.getElementById('ui-preferences')?.addEventListener('close', () => {
        if (preferencesReturn?.isConnected && visible(preferencesReturn)) preferencesReturn.focus();
    });
    const header = document.getElementById('ui-app-header');
    if (header) new ResizeObserver(() => {
        const height = `${header.getBoundingClientRect().height}px`;
        header.style.setProperty('--ui-shell-height', height);
        root.style.setProperty('--ui-shell-height', height);
    }).observe(header);
    mobile.addEventListener('change', onNavigationWidthChange);
    document.addEventListener('livewire:navigated', closeNavigation);
    document.addEventListener('ui:preferences', syncAppearance);
    syncAppearance();
    sync();
})();
