/* Ordenación del conjunto filtrado mediante Livewire o la consulta GET de reportes. */
(() => {
    'use strict';
    const definitions = [
        ['.ui-reasons-table table', {0:'code',1:'name',2:'operation',3:'description',4:'display_order',5:'is_active'}, 'display_order','asc'],
        ['.ui-catalog-module[aria-label="Administración de productos"] table', {1:'name',2:'category',3:'price',4:'is_active'}, 'name','asc'],
        ['.ui-catalog-module[aria-label="Administración de categorías"] table', {0:'name',1:'is_active',2:'display_order'}, 'display_order','asc'],
        ['.cash-movement-table', {0:'occurred_at',1:'amount',2:'concept'}, 'occurred_at','desc'],
        ['.ui-cash-history-table', {0:'register_name',1:'closed_at',2:'cash_session_id',3:'expected_cash',4:'counted_cash',5:'difference'}, 'closed_at','desc'],
        ['.ui-auth-sessions table', {0:'channel',1:'created_at',2:'last_activity_at',3:'expires_at',4:'state'}, 'default','asc'],
    ];
    const busy = new WeakSet();
    let queued = false;
    const component = table => {
        const root = table.closest('[wire\\:id]');
        return root && window.Livewire ? window.Livewire.find(root.getAttribute('wire:id')) : null;
    };
    const set = (node, key, value) => { if (node.getAttribute(key) !== value) node.setAttribute(key, value); };
    const enhance = (table, fields, sort, direction, report = null) => {
        const wire = report ? null : component(table);
        sort = wire?.$get('sort') ?? sort;
        direction = wire?.$get('direction') ?? direction;
        table.querySelectorAll('thead th').forEach((th,index) => {
            const field = fields[index];
            if (!field) return;
            let control = th.querySelector('[data-table-sort-key]');
            if (!control) {
                const label = th.textContent.trim();
                control = document.createElement(report ? 'a' : 'button');
                if (!report) control.type = 'button';
                control.className = 'ui-table-sort';
                control.dataset.tableSortKey = field;
                const text = document.createElement('span');text.textContent = label;
                const indicator = document.createElement('span');indicator.className = 'ui-table-sort-indicator';indicator.setAttribute('aria-hidden','true');
                control.append(text,indicator);th.replaceChildren(control);
            }
            const current = sort === field;
            const next = current && direction === 'asc' ? 'desc' : 'asc';
            set(th,'aria-sort',current ? (direction === 'asc' ? 'ascending' : 'descending') : 'none');
            const indicator = control.querySelector('.ui-table-sort-indicator');
            const symbol = current ? (direction === 'asc' ? '▲' : '▼') : '↕';
            if (indicator.textContent !== symbol) indicator.textContent = symbol;
            const label = control.firstElementChild.textContent;
            set(control,'aria-label',`${label}: ordenar ${next === 'asc' ? 'ascendente' : 'descendente'}`);
            if (report) {
                const url = new URL(location.href);url.search = '';
                for (const [key,value] of Object.entries(report.filters)) if (value !== null && value !== '') url.searchParams.set(key,String(value));
                url.searchParams.set('sort',field);url.searchParams.set('direction',next);url.searchParams.set('page','1');
                set(control,'href',url.href);
            } else {
                control.disabled = busy.has(table);
            }
        });
    };
    const initialize = () => {
        definitions.forEach(([selector,fields,sort,direction]) => document.querySelectorAll(selector).forEach(table => enhance(table,fields,sort,direction)));
        const json = document.getElementById('report-table-sorting');
        if (json) {
            const report = JSON.parse(json.textContent);
            const fields = Object.fromEntries(report.fields.map((field,index) => [index,field]).filter(([,field]) => report.allowed.includes(field)));
            document.querySelectorAll('.report-table').forEach(table => enhance(table,fields,report.sort,report.direction,report));
            document.documentElement.setAttribute('data-table-sorting-ready','true');
        }
    };
    const refresh = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => { queued = false;initialize(); });
    };
    document.addEventListener('click', async event => {
        if (!(event.target instanceof Element)) return;
        const control = event.target.closest('button[data-table-sort-key]');
        if (!control) return;
        const table = control.closest('table'), wire = component(table);
        if (!wire || busy.has(table)) return;
        busy.add(table);set(table,'aria-busy','true');initialize();
        try {
            await wire.$call('sortBy',control.dataset.tableSortKey);
            table.parentElement.querySelector('[data-table-sort-error]')?.remove();
        } catch {
            let notice = table.parentElement.querySelector('[data-table-sort-error]');
            if (!notice) { notice = document.createElement('p');notice.dataset.tableSortError = '';notice.setAttribute('role','status');table.parentElement.append(notice); }
            notice.textContent = 'No se pudo ordenar la tabla. Intenta nuevamente.';
        } finally {
            busy.delete(table);table.removeAttribute('aria-busy');refresh();
        }
    });
    const start = () => { refresh();new MutationObserver(refresh).observe(document.body,{childList:true,subtree:true}); };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',start,{once:true});
    else start();
})();
