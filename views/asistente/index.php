<?php
$pageTitle  = 'Asistente IA Predictivo';
$activeMenu = 'asistente';
require_once __DIR__ . '/../layout/header.php';

$sec = $analisis['secado'];
$fin = $analisis['finanzas_mes'];
$salud = (int)$analisis['salud_planta'];
$saludColor = $salud >= 80 ? '#1cc88a' : ($salud >= 60 ? '#f6c23e' : '#e74a3b');
?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-8">
                <h1 class="m-0">
                    <i class="fas fa-robot mr-2" style="color:#6f42c1"></i>
                    Q Díaz IA — Asistente Operativo y Análisis Futuro
                </h1>
                <small class="text-muted">Predicción de agotamiento de stock, capacidad de producción, compras sugeridas y proyección mensual</small>
            </div>
            <div class="col-sm-4 text-right">
                <a href="index.php?c=compras&a=create" class="btn btn-success btn-sm mr-1">
                    <i class="fas fa-cart-plus mr-1"></i> Comprar Insumos
                </a>
                <a href="index.php?c=secado&a=index" class="btn btn-warning btn-sm font-weight-bold">
                    <i class="fas fa-temperature-high mr-1"></i> Ver Secado
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<!-- ── KPIs PREDICTIVOS ────────────────────────────────────── -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box" style="border-left:4px solid <?= $saludColor ?>;">
            <span class="info-box-icon elevation-1" style="background:<?= $saludColor ?>;color:#fff;"><i class="fas fa-heartbeat"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Salud Operativa</span>
                <span class="info-box-number"><?= $salud ?>%</span>
                <small class="text-muted"><?= (int)$analisis['riesgo_critico'] ?> insumo(s) en alerta</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-shopping-basket"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Reposición Sugerida</span>
                <span class="info-box-number">Bs <?= number_format((float)$analisis['costo_reposicion_bs'], 0) ?></span>
                <small class="text-muted">Cobertura 15 días</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon elevation-1" style="background:#6f42c1;color:#fff;"><i class="fas fa-chart-line"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Proyección Despacho</span>
                <span class="info-box-number">Bs <?= number_format((float)$fin['proyeccion_despacho_bs'], 0) ?></span>
                <small class="text-muted">Estimado fin de mes</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-warehouse"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Casillas Libres</span>
                <span class="info-box-number">A: <?= $sec['libres_a'] ?> · B: <?= $sec['libres_b'] ?></span>
                <small class="text-muted"><?= count($sec['listos']) ?> lote(s) listos</small>
            </div>
        </div>
    </div>
</div>

<!-- ── CHAT IA + RESUMEN DE ACCIONES FUTURAS ───────────────── -->
<div class="row">
    <div class="col-lg-7">
        <div class="card card-outline card-primary" style="border-top-color:#6f42c1 !important;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-comments mr-2" style="color:#6f42c1;"></i> Chat con Asistente Q Díaz IA
                </h3>
                <span class="badge badge-success"><i class="fas fa-circle mr-1" style="font-size:.55rem;"></i> Conectado a datos en vivo</span>
            </div>
            <div class="card-body" id="iaChatBody" style="height:360px;overflow-y:auto;background:#f8f9fc;">
                <div class="p-3 mb-3 bg-white shadow-sm" style="border-radius:12px;border-left:4px solid #6f42c1;">
                    <div class="font-weight-bold mb-1" style="color:#6f42c1;"><i class="fas fa-robot mr-1"></i> Q Díaz IA</div>
                    <div style="font-size:.9rem;">
                        ¡Hola! Estoy analizando tu fábrica en tiempo real. Puedes preguntarme sobre:
                        <ul class="mb-1 mt-1 pl-3">
                            <li>Qué materias primas debes comprar pronto y a qué proveedor</li>
                            <li>Cuántos quintales de fideo puedes producir hoy</li>
                            <li>Estado de secado y casillas libres en <strong>Planta A</strong> y <strong>Planta B</strong></li>
                            <li>Proyecciones de despacho e inversión para fin de mes</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white">
                <div class="mb-2" id="iaQuickChips">
                    <button type="button" class="btn btn-xs btn-outline-primary mr-1 mb-1 ia-chip" data-q="¿Qué debo comprar urgente?">¿Qué comprar urgente?</button>
                    <button type="button" class="btn btn-xs btn-outline-success mr-1 mb-1 ia-chip" data-q="¿Cuántos quintales puedo producir hoy?">Capacidad de producción</button>
                    <button type="button" class="btn btn-xs btn-outline-warning mr-1 mb-1 ia-chip" data-q="Estado de secado en Planta A y B">Secado Planta A y B</button>
                    <button type="button" class="btn btn-xs btn-outline-info mb-1 ia-chip" data-q="Proyección del mes y recomendaciones futuras">Proyección futura</button>
                </div>
                <form id="iaChatForm" class="input-group">
                    <input type="text" id="iaChatInput" class="form-control" placeholder="Escribe tu consulta aquí... Ej: ¿Cómo está el stock de Sal?">
                    <div class="input-group-append">
                        <button type="submit" class="btn text-white font-weight-bold" style="background:#6f42c1;">
                            <i class="fas fa-paper-plane mr-1"></i> Preguntar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-bullseye mr-2 text-danger"></i> Decisiones Recomendadas Hoy</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($sec['listos'])): ?>
                <div class="callout callout-success py-2 px-3 mb-3">
                    <strong><i class="fas fa-check-circle mr-1 text-success"></i> Fideos Secos Listos (<?= count($sec['listos']) ?>):</strong>
                    <div style="font-size:.84rem;" class="mt-1">
                        <?php foreach ($sec['listos'] as $l): ?>
                            <div>
                                • <strong><?= htmlspecialchars($l['numero_orden']) ?></strong> (<?= htmlspecialchars($l['producto_nombre']) ?>) en
                                <strong>Planta <?= htmlspecialchars($l['planta']) ?> · <?= htmlspecialchars($l['casilla_codigo']) ?></strong> —
                                <a href="index.php?c=produccion&a=completar&id=<?= (int)$l['orden_produccion_id'] ?>" class="font-weight-bold text-success">Pasar a Terminado</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($sec['pendientes'])): ?>
                <div class="callout callout-warning py-2 px-3 mb-3">
                    <strong><i class="fas fa-temperature-high mr-1 text-warning"></i> Órdenes Esperando Casilla (<?= count($sec['pendientes']) ?>):</strong>
                    <div style="font-size:.84rem;" class="mt-1">
                        Se sugiere ubicar en <strong><?= $sec['primera_libre_a'] ? "Planta A ({$sec['primera_libre_a']})" : "Planta B ({$sec['primera_libre_b']})" ?></strong>.
                        <a href="index.php?c=secado&a=index" class="font-weight-bold">Ir a asignar →</a>
                    </div>
                </div>
                <?php endif; ?>

                <div class="callout callout-info py-2 px-3 mb-0">
                    <strong><i class="fas fa-chart-pie mr-1 text-info"></i> Proyección Mensual Estimada:</strong>
                    <ul class="mb-0 mt-1 pl-3" style="font-size:.85rem;">
                        <li>Carguíos realizados este mes: <strong><?= $fin['carguios_ordenes'] ?></strong> (<?= number_format($fin['carguios_bolsas'], 0) ?> bolsas · Bs <?= number_format($fin['carguios_bs'], 2) ?>)</li>
                        <li>Proyección cierre de mes (despachos): <strong>Bs <?= number_format($fin['proyeccion_despacho_bs'], 2) ?></strong></li>
                        <li>Compras acumuladas este mes: <strong><?= $fin['compras_ordenes'] ?></strong> (Bs <?= number_format($fin['compras_bs'], 2) ?>)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── PRONÓSTICO DE AGOTAMIENTO Y COMPRAS SUGERIDAS ───────── -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-hourglass-end mr-2 text-danger"></i> Pronóstico de Stock y Compras Futuras (Horizonte 15 días)
        </h3>
        <a href="index.php?c=compras&a=create" class="btn btn-sm btn-success"><i class="fas fa-cart-plus mr-1"></i> Registrar Compra</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Materia Prima</th>
                    <th>Stock Actual / Mín.</th>
                    <th>Consumo (30d)</th>
                    <th>Cobertura Est.</th>
                    <th>Prioridad</th>
                    <th>Compra Sugerida</th>
                    <th>Último Proveedor</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($analisis['pronostico_compras'] as $pc): ?>
                <?php
                    $pBadge = match($pc['prioridad']) {
                        'URGENTE' => 'danger',
                        'ALTA'    => 'danger',
                        'MEDIA'   => 'warning',
                        default   => 'success',
                    };
                ?>
                <tr class="<?= $pc['prioridad'] === 'ALTA' || $pc['prioridad'] === 'URGENTE' ? 'table-danger' : '' ?>">
                    <td><strong><?= htmlspecialchars($pc['nombre']) ?></strong></td>
                    <td>
                        <strong><?= number_format($pc['stock_actual'], 2) ?></strong> / <?= number_format($pc['stock_minimo'], 2) ?>
                        <small class="text-muted"><?= htmlspecialchars($pc['unidad']) ?></small>
                    </td>
                    <td><?= number_format($pc['consumo_30d'], 2) ?> <small class="text-muted"><?= htmlspecialchars($pc['unidad']) ?></small></td>
                    <td>
                        <?php if ($pc['dias_restantes'] !== null): ?>
                            <strong>~<?= $pc['dias_restantes'] ?> días</strong>
                        <?php else: ?>
                            <span class="text-muted">Sin consumo rec.</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-<?= $pBadge ?>"><?= $pc['prioridad'] ?></span></td>
                    <td>
                        <?php if ($pc['sugerido_comprar'] > 0): ?>
                            <strong class="text-primary"><?= number_format($pc['sugerido_comprar'], 2) ?> <?= htmlspecialchars($pc['unidad']) ?></strong>
                            <small class="d-block text-muted">~Bs <?= number_format($pc['costo_estimado'], 2) ?></small>
                        <?php else: ?>
                            <span class="text-success">Stock suficiente</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:.85rem;"><?= htmlspecialchars($pc['ultimo_proveedor']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<!-- ── CAPACIDAD MÁXIMA DE PRODUCCIÓN POR RECETA ──────────── -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-industry mr-2 text-primary"></i> Capacidad Máxima de Producción con el Stock Actual
        </h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Variedad de Fideo</th>
                    <th>Stock Actual (Bolsas)</th>
                    <th>Secado Estándar</th>
                    <th>Costo Receta / qq</th>
                    <th>Máximo Producible Hoy</th>
                    <th>Insumo Limitante (Cuello de Botella)</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($analisis['capacidad_produccion'] as $cp): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($cp['nombre']) ?></strong> <small class="text-muted">(<?= htmlspecialchars($cp['codigo']) ?>)</small></td>
                    <td><?= number_format($cp['stock_actual'], 0) ?> <small class="text-muted">bolsas</small></td>
                    <td><?= Secado::formatearDias($cp['tiempo_secado_dias']) ?></td>
                    <td>Bs <?= number_format($cp['costo_qq'], 2) ?></td>
                    <td>
                        <?php if ($cp['tiene_receta']): ?>
                            <span class="badge badge-<?= $cp['max_qq'] >= 10 ? 'success' : ($cp['max_qq'] > 0 ? 'warning' : 'danger') ?>" style="font-size:.88rem;">
                                <?= number_format((float)$cp['max_qq'], 2) ?> qq
                            </span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Sin receta</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:.85rem;"><?= htmlspecialchars($cp['cuello_botella']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatBody = document.getElementById('iaChatBody');
    const chatForm = document.getElementById('iaChatForm');
    const chatInp  = document.getElementById('iaChatInput');

    function appendBubble(isUser, html) {
        const div = document.createElement('div');
        div.className = isUser ? 'p-3 mb-2 text-white ml-auto' : 'p-3 mb-3 bg-white shadow-sm';
        div.style.borderRadius = '12px';
        div.style.maxWidth = '88%';
        if (isUser) {
            div.style.background = '#4e73df';
            div.innerHTML = `<div style="font-size:.88rem;">${html}</div>`;
        } else {
            div.style.borderLeft = '4px solid #6f42c1';
            div.innerHTML = `<div class="font-weight-bold mb-1" style="color:#6f42c1;"><i class="fas fa-robot mr-1"></i> Q Díaz IA</div><div style="font-size:.88rem;">${html}</div>`;
        }
        chatBody.appendChild(div);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function enviarPregunta(texto) {
        if (!texto.trim()) return;
        const safeText = texto.replace(/</g, '&lt;').replace(/>/g, '&gt;');
        appendBubble(true, safeText);
        chatInp.value = '';

        const formData = new FormData();
        formData.append('pregunta', texto);

        fetch('index.php?c=asistente&a=preguntar', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                appendBubble(false, data.respuesta_html || 'No se pudo procesar la consulta.');
            })
            .catch(() => {
                appendBubble(false, 'Error de conexión al consultar al asistente.');
            });
    }

    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        enviarPregunta(chatInp.value);
    });

    document.querySelectorAll('.ia-chip').forEach(btn => {
        btn.addEventListener('click', function() {
            enviarPregunta(this.dataset.q);
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
