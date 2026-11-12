// public/js/main.js — Sistema Q Díaz

document.addEventListener('DOMContentLoaded', () => {

    // ── Búsqueda en tabla ─────────────────────────────────────
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    }

    // ── Auto-ocultar alertas flash después de 4s ──────────────
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ── Confirmar eliminaciones ───────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

    // ── Calcular % merma en tiempo real ──────────────────────
    const cantProd  = document.querySelector('[name="cantidad_producida"]');
    const mermaFld  = document.querySelector('[name="merma"]');
    if (cantProd && mermaFld) {
        const planificado = parseFloat(cantProd.max) || 0;
        const calcPct = () => {
            const prod  = parseFloat(cantProd.value) || 0;
            const merma = parseFloat(mermaFld.value) || 0;
            const pct   = planificado > 0 ? (merma / planificado * 100).toFixed(1) : 0;
            let hint = mermaFld.parentElement.querySelector('.form__hint');
            if (!hint) { hint = document.createElement('small'); hint.className = 'form__hint'; mermaFld.after(hint); }
            hint.textContent = `Merma: ${pct}% sobre lo planificado (${planificado} kg)`;
        };
        cantProd.addEventListener('input', calcPct);
        mermaFld.addEventListener('input', calcPct);
    }

    // ── Highlight sidebar link activo ────────────────────────
    const url = window.location.search;
    document.querySelectorAll('.sidebar__link').forEach(link => {
        if (link.href && link.href.includes(url)) link.classList.add('active');
    });

});
