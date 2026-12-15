/* Pestañas visuales: conserva los componentes Livewire montados y sus formularios. */
(() => {
    'use strict';
    const states = new WeakMap();
    let sequence = 0;
    let queued = false;
    const attribute = (node, name, value) => {
        if (node.getAttribute(name) !== value) node.setAttribute(name, value);
    };
    const paint = state => {
        for (const { key, panel, button } of state.entries) {
            const active = state.selected === key;
            attribute(button, 'aria-selected', String(active));
            attribute(button, 'tabindex', active ? '0' : '-1');
            attribute(panel, 'role', 'tabpanel');
            attribute(panel, 'aria-labelledby', button.id);
            attribute(panel, 'tabindex', '0');
            if (panel.hidden !== !active) panel.hidden = !active;
        }
    };
    const enhance = root => {
        let state = states.get(root);
        if (!state) {
            // Una sustitución de Livewire puede copiar la barra sin sus manejadores de eventos.
            root.querySelectorAll(':scope > .ui-cash-tabs').forEach(tabs => tabs.remove());
            const tabs = document.createElement('div');
            tabs.className = 'ui-cash-tabs';
            tabs.setAttribute('role', 'tablist');
            tabs.setAttribute('aria-label', 'Operaciones de caja');
            tabs.setAttribute('wire:ignore', '');
            state = { tabs, entries: [], selected: null, signature: '', prefix: `ui-cash-tabs-${++sequence}` };
            states.set(root, state);
            tabs.addEventListener('click', event => {
                const entry = state.entries.find(item => item.button === event.target.closest('[role="tab"]'));
                if (entry) { state.selected = entry.key;paint(state); }
            });
            tabs.addEventListener('keydown', event => {
                const index = state.entries.findIndex(item => item.button === event.target);
                if (index < 0) return;
                let next;
                if (event.key === 'ArrowRight') next = (index + 1) % state.entries.length;
                else if (event.key === 'ArrowLeft') next = (index + state.entries.length - 1) % state.entries.length;
                else if (event.key === 'Home') next = 0;
                else if (event.key === 'End') next = state.entries.length - 1;
                else return;
                event.preventDefault();
                state.selected = state.entries[next].key;
                paint(state);
                state.entries[next].button.focus();
            });
        }
        const available = [
            ['movements', 'Movimientos de efectivo', '.cash-movements'],
            ['closing', 'Arqueo y cierre', '.cash-closing > [data-cash-tab-panel="closing"]'],
            ['history', 'Historial de cierres', '.cash-closing > [data-cash-tab-panel="history"]'],
        ].map(([key, label, selector]) => ({ key, label, panel: root.querySelector(`:scope > ${selector}`) })).filter(item => item.panel);
        if (!available.length) {
            state.tabs.remove();
            return;
        }
        const signature = available.map(item => item.key).join('|');
        if (state.signature !== signature) {
            state.signature = signature;
            state.entries = available.map(item => {
                const button = document.createElement('button');
                button.type = 'button';
                button.id = `${state.prefix}-${item.key}-tab`;
                button.setAttribute('role', 'tab');
                button.textContent = item.label;
                return { ...item, button };
            });
            state.tabs.replaceChildren(...state.entries.map(item => item.button));
        } else {
            state.entries.forEach((entry, index) => { entry.panel = available[index].panel; });
        }
        for (const entry of state.entries) {
            if (!entry.panel.id) entry.panel.id = `${state.prefix}-${entry.key}-panel`;
            attribute(entry.button, 'aria-controls', entry.panel.id);
        }
        if (!state.entries.some(entry => entry.key === state.selected)) state.selected = state.entries[0].key;
        const anchor = available[0].panel.closest('.cash-closing') ?? available[0].panel;
        if (state.tabs.nextElementSibling !== anchor) root.insertBefore(state.tabs, anchor);
        paint(state);
    };
    const refresh = () => {
        if (queued) return;
        queued = true;
        queueMicrotask(() => {
            queued = false;
            document.querySelectorAll('.ui-cash-module').forEach(enhance);
        });
    };
    const start = () => {
        new MutationObserver(refresh).observe(document.body, {
            childList: true, subtree: true, attributes: true,
            attributeFilter: ['hidden', 'role', 'aria-labelledby', 'id'],
        });
        refresh();
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
})();
