(() => {
    'use strict';

    function setVisibility(button, field, visible) {
        field.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
    }

    function clearSecrets(container) {
        for (const field of container.querySelectorAll('[data-account-secret]')) {
            field.value = '';
            const button = field.parentElement.querySelector('[data-account-visibility]');
            if (button) setVisibility(button, field, false);
        }
    }

    document.addEventListener('click', event => {
        const button = event.target.closest('[data-account-visibility]');
        if (!button) return;
        const field = document.getElementById(button.getAttribute('aria-controls'));
        setVisibility(button, field, field.type === 'password');
    });

    const center = document.querySelector('[data-account-center]');
    if (!center) {
        window.addEventListener('pageshow', event => {
            if (event.persisted) clearSecrets(document);
        });
        return;
    }

    const tablist = center.querySelector('[role="tablist"]');
    const tabs = Array.from(tablist.querySelectorAll('[data-account-tab]'));
    const operations = new Map(Array.from(center.querySelectorAll('[data-account-operation]'), form => {
        const operation = form.dataset.accountOperation;
        const opener = document.getElementById('account-open-' + operation);
        const panel = opener.closest('[role="tabpanel"]');
        const tab = document.getElementById(panel.getAttribute('aria-labelledby'));
        return [operation, {form, opener, tab}];
    }));

    const storageKey = 'fresapos.account.return';
    function takeOperation() {
        try {
            const operation = sessionStorage.getItem(storageKey);
            sessionStorage.removeItem(storageKey);
            return operations.get(operation);
        } catch {
            return undefined;
        }
    }

    function select(tab, {focus = false, historyMethod} = {}) {
        const oldPanel = document.activeElement?.closest('[role="tabpanel"]');
        const currentPanel = document.getElementById(tab.getAttribute('aria-controls'));
        if (focus || (oldPanel && oldPanel !== currentPanel)) tab.focus({preventScroll: true});
        for (const candidate of tabs) {
            const selected = candidate === tab;
            candidate.tabIndex = selected ? 0 : -1;
            candidate.setAttribute('aria-selected', String(selected));
            document.getElementById(candidate.getAttribute('aria-controls')).hidden = !selected;
        }
        const hash = '#account-' + tab.dataset.accountTab;
        if (historyMethod && location.hash !== hash) history[historyMethod](history.state, '', hash);
    }

    const findHashTab = () => tabs.find(tab => location.hash === '#account-' + tab.dataset.accountTab);
    const restoreTab = () => select(findHashTab() ?? tabs[0]);

    tablist.addEventListener('click', event => {
        const tab = event.target.closest('[data-account-tab]');
        if (tab) select(tab, {historyMethod: 'pushState'});
    });

    tablist.addEventListener('keydown', event => {
        const position = tabs.indexOf(event.target);
        if (position < 0) return;
        let next;
        switch (event.key) {
            case 'ArrowLeft': next = (position + tabs.length - 1) % tabs.length; break;
            case 'ArrowRight': next = (position + 1) % tabs.length; break;
            case 'Home': next = 0; break;
            case 'End': next = tabs.length - 1; break;
            default: return;
        }
        event.preventDefault();
        select(tabs[next], {focus: true, historyMethod: 'pushState'});
    });

    center.addEventListener('submit', event => {
        const operation = event.target.dataset.accountOperation;
        if (!operations.has(operation)) return;
        try {
            // Preserve the presentation context only. Never copy form values.
            sessionStorage.setItem(storageKey, operation);
        } catch {
            // The native form still submits when browsing storage is unavailable.
        }
    });

    function resetDialog(dialog) {
        dialog.querySelector('form').reset();
        clearSecrets(dialog);
        dialog.querySelectorAll('[aria-invalid="true"]').forEach(field => {
            field.setAttribute('aria-invalid', 'false');
            field.removeAttribute('aria-describedby');
        });
        dialog.querySelectorAll('.account-field-error, [data-account-dialog-errors]').forEach(error => error.hidden = true);
    }

    center.addEventListener('close', event => {
        const dialog = event.target;
        if (!dialog.matches('.account-credential-dialog') || dialog.open) return;
        resetDialog(dialog);
    }, true);

    const navigation = performance.getEntriesByType('navigation')[0];
    const operation = takeOperation();
    const errors = center.querySelector('[data-account-errors]');
    if (errors) {
        for (const candidate of operations.values()) {
            if (candidate !== operation || navigation?.type === 'back_forward') {
                resetDialog(candidate.form.closest('dialog'));
            }
        }
    }
    if (operation && navigation?.type !== 'back_forward') {
        select(operation.tab, {historyMethod: 'replaceState'});
        if (errors) {
            const dialog = operation.form.closest('dialog');
            const fields = operation.form.querySelector('.account-credential-fields');
            errors.dataset.accountDialogErrors = '';
            fields.prepend(errors);
            // Use the shared dialog opener for its focus trapping and focus restoration.
            operation.opener.click();
            const invalid = dialog.querySelector('[aria-invalid="true"]');
            (invalid ?? errors).focus();
        }
    } else {
        restoreTab();
    }

    window.addEventListener('popstate', restoreTab);
    window.addEventListener('hashchange', restoreTab);
    window.addEventListener('pageshow', event => {
        if (!event.persisted) return;
        center.querySelectorAll('.account-credential-dialog').forEach(dialog => {
            if (dialog.open) dialog.close();
            resetDialog(dialog);
        });
        restoreTab();
    });
})();
