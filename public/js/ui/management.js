(() => {
    'use strict';
    const root = document.querySelector('.management');
    if (!root) return;

    const dialog = root.querySelector('dialog[data-management-form]');
    if (dialog) {
        const form = dialog.querySelector('form');
        const error = root.querySelector(':scope > [role="alert"]');
        const opener = root.querySelector('[data-ui-dialog-open]');
        if (error) {
            error.tabIndex = -1;
            form.prepend(error);
        }
        dialog.addEventListener('close', () => {
            if (dialog.dataset.returnUrl) {
                location.replace(dialog.dataset.returnUrl);
                return;
            }
            error?.remove();
            form.reset();
            for (const input of form.querySelectorAll('input:not([type="hidden"])')) {
                input.value = input.name === 'position' ? '0' : '';
            }
            opener.focus();
        });
        dialog.querySelector('input[name="name"]').autofocus = true;
        if (dialog.dataset.returnUrl || error) {
            dialog.showModal();
            error?.focus();
        }
    }

    const tabs = [...root.querySelectorAll('.employee-tabs [role="tab"]')];
    function activate(tab) {
        for (const item of tabs) {
            const active = item === tab;
            item.setAttribute('aria-selected', String(active));
            item.tabIndex = active ? 0 : -1;
            document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
        }
        tab.focus();
    }
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(tab));
        tab.addEventListener('keydown', event => {
            const target = {ArrowRight: index + 1, ArrowLeft: index - 1, Home: 0, End: tabs.length - 1}[event.key];
            if (target === undefined) return;
            event.preventDefault();
            activate(tabs[(target + tabs.length) % tabs.length]);
        });
    });

    const headers = root.querySelectorAll('[data-permission-sort]');
    headers.forEach(button => button.addEventListener('click', () => {
        const header = button.closest('th');
        const body = header.closest('table').tBodies[0];
        const desc = header.getAttribute('aria-sort') === 'ascending';
        for (const other of headers) {
            other.closest('th').setAttribute('aria-sort', other === button ? (desc ? 'descending' : 'ascending') : 'none');
            other.querySelector('span').textContent = other === button ? (desc ? '↓' : '↑') : '↕';
        }
        const key = row => row.cells[header.cellIndex].textContent.trim();
        const collator = new Intl.Collator('es', {sensitivity: 'base'});
        const rows = [...body.rows].sort((a, b) => collator.compare(key(a), key(b)) * (desc ? -1 : 1));
        body.append(...rows);
    }));
})();
