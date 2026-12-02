</div><!-- /.content-wrapper -->

<footer class="main-footer">
    <strong>© 2026 Industria de Pastas «Q Díaz» · El Alto, Bolivia</strong>
    <div class="float-right d-none d-sm-inline-block">
        Sistema de Información Integrado <b>v1.0</b>
    </div>
</footer>

</div><!-- ./wrapper -->

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// DataTables default config
$.fn.dataTable.defaults.language = {
    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
};

// Auto-dismiss flash alerts after 4s
setTimeout(function(){
    $('.alert.fade').alert('close');
}, 4000);

// SweetAlert confirm global helper
window.confirmAction = function(message, url, title = '¿Estás seguro?') {
    Swal.fire({
        title: title,
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-check mr-1"></i> Sí, confirmar',
        cancelButtonText: '<i class="fas fa-times mr-1"></i> Cancelar',
        borderRadius: '12px',
        customClass: { popup: 'rounded-xl' }
    }).then((result) => {
        if (result.isConfirmed) window.location.href = url;
    });
    return false;
};
// Dark Mode Logic
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('darkModeToggle');
    if (!toggleBtn) return;
    const icon = toggleBtn.querySelector('i');
    const currentTheme = localStorage.getItem('theme');
    
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (icon) icon.classList.replace('fa-moon', 'fa-sun');
    }
    
    toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        document.body.classList.toggle('dark-mode');
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            if (icon) icon.classList.replace('fa-moon', 'fa-sun');
        } else {
            localStorage.setItem('theme', 'light');
            if (icon) icon.classList.replace('fa-sun', 'fa-moon');
        }
    });
});

// ── Monitor Global de Secado de Fideos (Temporizador por Días y Avisos en Tiempo Real) ──
(function() {
    const secadosData = <?= json_encode(array_map(function($s) {
        return [
            'id'                 => (int)$s['id'],
            'orden_id'           => (int)$s['orden_produccion_id'],
            'numero_orden'       => $s['numero_orden'],
            'producto'           => $s['producto_nombre'],
            'planta'             => $s['planta'] ?? 'A',
            'casilla'            => $s['casilla_codigo'] ?? '',
            'segundos_restantes' => (int)$s['segundos_restantes'],
            'total_segundos'     => max(1, (int)round((float)$s['tiempo_configurado_dias'] * 86400)),
        ];
    }, $__secadosActivosGlobal ?? []), JSON_UNESCAPED_UNICODE) ?>;

    if (!Array.isArray(secadosData) || secadosData.length === 0) return;

    const loadedAt = Date.now();

    function formatSegundos(seg) {
        if (seg <= 0) return '¡00:00:00 (SECO)!';
        const d = Math.floor(seg / 86400);
        const rem = seg % 86400;
        const h = Math.floor(rem / 3600);
        const m = Math.floor((rem % 3600) / 60);
        const s = rem % 60;
        const pad = (n) => String(n).padStart(2, '0');
        return d > 0 ? `${d}d ${pad(h)}:${pad(m)}:${pad(s)}` : `${pad(h)}:${pad(m)}:${pad(s)}`;
    }

    function playChime() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(1174.66, ctx.currentTime + 0.18);
            gain.gain.setValueAtTime(0.08, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.45);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.45);
        } catch (e) {}
    }

    let modalAbierto = false;
    function notificarSeco(item) {
        const ackKey = 'secado_aviso_' + item.id;
        if (sessionStorage.getItem(ackKey) === '1' || modalAbierto) return;
        modalAbierto = true;
        playChime();

        Swal.fire({
            title: '🍝 ¡Fideo Seco y Listo!',
            html: `La orden <strong>${item.numero_orden}</strong> (<strong>${item.producto}</strong>) en <strong>Planta ${item.planta} · Casilla ${item.casilla}</strong> cumplió su tiempo de secado y ya puede pasar a <strong>Producto Terminado</strong>.`,
            icon: 'success',
            showCancelButton: true,
            confirmButtonColor: '#1cc88a',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-box-open mr-1"></i> Pasar a Prod. Terminado',
            cancelButtonText: 'Recordar luego'
        }).then((result) => {
            modalAbierto = false;
            sessionStorage.setItem(ackKey, '1');
            if (result.isConfirmed) {
                window.location.href = `index.php?c=produccion&a=completar&id=${item.orden_id}`;
            }
        });
    }

    function actualizarContadores() {
        const transcurridoMs = Date.now() - loadedAt;
        const transcurridoSeg = Math.floor(transcurridoMs / 1000);

        secadosData.forEach(item => {
            const rest = item.segundos_restantes - transcurridoSeg;
            const timerEls = document.querySelectorAll(`[data-secado-timer="${item.id}"]`);
            const barEls   = document.querySelectorAll(`[data-secado-bar="${item.id}"]`);
            const pctEls   = document.querySelectorAll(`[data-secado-pct="${item.id}"]`);
            const badgeEls = document.querySelectorAll(`[data-secado-badge="${item.id}"]`);

            timerEls.forEach(el => {
                el.textContent = formatSegundos(rest);
                if (rest <= 0) {
                    el.classList.remove('text-primary');
                    el.classList.add('text-success');
                }
            });

            const pct = rest <= 0
                ? 100
                : Math.min(100, Math.max(0, Math.round(((item.total_segundos - rest) / item.total_segundos) * 100)));

            barEls.forEach(bar => {
                bar.style.width = pct + '%';
                if (rest <= 0) {
                    bar.classList.remove('bg-warning', 'progress-bar-striped', 'progress-bar-animated');
                    bar.classList.add('bg-success');
                }
            });

            pctEls.forEach(p => { p.textContent = pct + '%'; });

            if (rest <= 0) {
                badgeEls.forEach(b => {
                    b.classList.remove('badge-warning');
                    b.classList.add('badge-success');
                    b.innerHTML = '<i class="fas fa-check-circle mr-1"></i> ¡SECO - LISTO!';
                });
                const row = document.querySelector(`[data-secado-row="${item.id}"]`);
                if (row) row.classList.add('table-success');

                notificarSeco(item);
            }
        });
    }

    actualizarContadores();
    setInterval(actualizarContadores, 1000);
})();
</script>

<?php if (!empty($_SESSION['usuario_id']) && ($activeMenu ?? '') !== 'asistente'): ?>
<!-- ── WIDGET FLOTANTE GLOBAL: ASISTENTE IA Q DÍAZ ─────────── -->
<style>
@media print { #qdiazIaWidget, #qdiazIaBtn { display: none !important; } }
#qdiazIaBtn {
    position: fixed; bottom: 24px; right: 24px; z-index: 1050;
    background: linear-gradient(135deg, #6f42c1 0%, #4e73df 100%);
    color: #fff; border: none; border-radius: 50px; padding: 11px 18px;
    box-shadow: 0 6px 20px rgba(111,66,193,.38); font-weight: 600; cursor: pointer;
}
#qdiazIaWidget {
    position: fixed; bottom: 80px; right: 24px; z-index: 1050;
    width: 350px; max-width: calc(100vw - 32px); display: none;
    border-radius: 14px; overflow: hidden; box-shadow: 0 12px 32px rgba(0,0,0,.22);
    background: #fff; border: 1px solid #e0e4ec;
}
body.dark-mode #qdiazIaWidget { background: #343a40; border-color: #4b545c; }
body.dark-mode #qdiazIaMsgs { background: #2d3238 !important; color: #fff; }
</style>

<button type="button" id="qdiazIaBtn" title="Consultar al Asistente IA de Q Díaz">
    <i class="fas fa-robot mr-1"></i> Q Díaz IA
</button>

<div id="qdiazIaWidget">
    <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background:linear-gradient(135deg,#6f42c1 0%,#4e73df 100%);">
        <div>
            <strong><i class="fas fa-robot mr-1"></i> Q Díaz IA</strong>
            <small class="d-block" style="opacity:.85;font-size:.72rem;">Asistente operativo y predictivo</small>
        </div>
        <div>
            <a href="index.php?c=asistente&a=index" class="text-white mr-2" title="Abrir panel completo"><i class="fas fa-expand-alt"></i></a>
            <button type="button" id="qdiazIaClose" class="close text-white" style="opacity:1;"><span>&times;</span></button>
        </div>
    </div>
    <div id="qdiazIaMsgs" class="p-3" style="height:260px;overflow-y:auto;background:#f8f9fc;font-size:.84rem;">
        <div class="p-2 mb-2 bg-white text-dark rounded shadow-sm" style="border-left:3px solid #6f42c1;">
            👋 ¿En qué te ayudo hoy? Pregúntame sobre compras urgentes, secado en Planta A/B o cuántos quintales puedes producir.
        </div>
    </div>
    <div class="p-2 bg-white border-top">
        <div class="mb-2">
            <button type="button" class="btn btn-xs btn-outline-primary mr-1 ia-w-chip" data-q="¿Qué debo comprar urgente?">Compras</button>
            <button type="button" class="btn btn-xs btn-outline-warning mr-1 ia-w-chip" data-q="Estado de secado en Planta A y B">Secado</button>
            <button type="button" class="btn btn-xs btn-outline-info ia-w-chip" data-q="Proyección del mes y recomendaciones futuras">Futuro</button>
        </div>
        <form id="qdiazIaForm" class="input-group input-group-sm">
            <input type="text" id="qdiazIaInput" class="form-control" placeholder="Escribe tu pregunta...">
            <div class="input-group-append">
                <button class="btn text-white" style="background:#6f42c1;" type="submit"><i class="fas fa-paper-plane"></i></button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn    = document.getElementById('qdiazIaBtn');
    const widget = document.getElementById('qdiazIaWidget');
    const close  = document.getElementById('qdiazIaClose');
    const form   = document.getElementById('qdiazIaForm');
    const inp    = document.getElementById('qdiazIaInput');
    const msgs   = document.getElementById('qdiazIaMsgs');
    if (!btn || !widget) return;

    btn.addEventListener('click', () => {
        widget.style.display = (widget.style.display === 'block') ? 'none' : 'block';
        if (widget.style.display === 'block') inp.focus();
    });
    close.addEventListener('click', () => { widget.style.display = 'none'; });

    function addMsg(user, html) {
        const d = document.createElement('div');
        d.className = user ? 'p-2 mb-2 text-white rounded ml-auto' : 'p-2 mb-2 bg-white text-dark rounded shadow-sm';
        d.style.maxWidth = '92%';
        if (user) d.style.background = '#4e73df';
        else d.style.borderLeft = '3px solid #6f42c1';
        d.innerHTML = html;
        msgs.appendChild(d);
        msgs.scrollTop = msgs.scrollHeight;
    }

    function ask(q) {
        if (!q.trim()) return;
        addMsg(true, q.replace(/</g, '&lt;').replace(/>/g, '&gt;'));
        inp.value = '';
        const fd = new FormData();
        fd.append('pregunta', q);
        fetch('index.php?c=asistente&a=preguntar', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => addMsg(false, d.respuesta_html || 'Sin respuesta.'))
            .catch(() => addMsg(false, 'Error de conexión.'));
    }

    form.addEventListener('submit', e => { e.preventDefault(); ask(inp.value); });
    document.querySelectorAll('.ia-w-chip').forEach(c => c.addEventListener('click', () => ask(c.dataset.q)));
});
</script>
<?php endif; ?>
</body>
</html>
