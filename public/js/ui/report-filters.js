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
