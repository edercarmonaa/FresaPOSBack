/* Visibilidad de fechas por período; los formularios conservan sus peticiones GET. */
(() => {
    'use strict';
    document.querySelectorAll('[data-report-range]').forEach(select => {
        const sync = () => {
            const custom = select.value === 'custom';
            select.form.querySelectorAll('[data-report-date-field]').forEach(field => {
                field.hidden = !custom;
                field.querySelector('[data-report-date]').disabled = !custom;
            });
        };
        select.addEventListener('change', sync);
        sync();
    });
})();

/* Aviso visual local: distingue selecciones modificadas del reporte aplicado. */
(() => {
    'use strict';
    const form = document.querySelector(':is(.ui-report-commercial-page,.ui-report-cash-page) form.report-filters');
    const notice = document.querySelector(':is(.ui-report-commercial-page,.ui-report-cash-page) [data-report-draft]');
    if (!form || !notice) return;
    const values = () => JSON.stringify([...new FormData(form)].sort(([a], [b]) => a.localeCompare(b)));
    const applied = values();
    const update = event => {
        if (event.target.form === form) notice.hidden = values() === applied;
    };
    document.addEventListener('input', update);
    document.addEventListener('change', update);
})();
