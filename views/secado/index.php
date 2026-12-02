<?php
$pageTitle  = 'Control de Secado por Plantas y Casillas';
$activeMenu = 'secado';
require_once __DIR__ . '/../layout/header.php';

$listosAhora = array_filter($activos, fn($s) => !empty($s['esta_seco']));
$casillasA   = array_filter($casillas, fn($c) => $c['planta'] === 'A');
$casillasB   = array_filter($casillas, fn($c) => $c['planta'] === 'B');
?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-7">
                <h1 class="m-0">
                    <i class="fas fa-temperature-high mr-2" style="color:#f6c23e"></i>
                    Control de Secado (Planta A y Planta B)
                </h1>
                <small class="text-muted">Control por días, asignación obligatoria a casillas por planta y pase a Producto Terminado</small>
            </div>
            <div class="col-sm-5 text-right">
                <button type="button" class="btn btn-outline-secondary mr-1" data-toggle="modal" data-target="#modalNuevaCasilla">
                    <i class="fas fa-plus mr-1"></i> Nueva Casilla
                </button>
                <a href="index.php?c=produccion&a=index" class="btn btn-outline-primary mr-1">
                    <i class="fas fa-industry mr-1"></i> Producción
                </a>
                <a href="index.php?c=productos&a=index" class="btn btn-outline-success">
                    <i class="fas fa-box-open mr-1"></i> Prod. Terminados
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<!-- ── BANNER DE AVISO CUANDO YA ESTÁ SECO ─────────────────── -->
<?php if (!empty($listosAhora)): ?>
<div class="alert shadow-sm mb-4" style="background:linear-gradient(135deg,#1cc88a 0%,#13855c 100%);color:#fff;border:none;border-radius:12px;">
    <div class="d-flex flex-wrap align-items-center justify-content-between">
        <div class="d-flex align-items-center mb-2 mb-md-0">
            <div style="background:rgba(255,255,255,.22);border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;margin-right:14px;">
                <i class="fas fa-bell fa-lg fa-shake"></i>
            </div>
            <div>
                <h5 class="mb-0 font-weight-bold">
                    ¡Atención! <?= count($listosAhora) ?> lote<?= count($listosAhora) > 1 ? 's' : '' ?> de fideo ya está<?= count($listosAhora) > 1 ? 'n' : '' ?> seco<?= count($listosAhora) > 1 ? 's' : '' ?>
                </h5>
                <small style="opacity:.92;">
                    <?php $primerListo = reset($listosAhora); ?>
                    <strong><?= htmlspecialchars($primerListo['producto_nombre']) ?></strong> (<?= htmlspecialchars($primerListo['numero_orden']) ?>) en
                    <strong>Planta <?= htmlspecialchars($primerListo['planta']) ?> · Casilla <?= htmlspecialchars($primerListo['casilla_codigo']) ?></strong>
                    está listo para pasar a Producto Terminado.
                </small>
            </div>
        </div>
        <div>
            <a href="index.php?c=produccion&a=completar&id=<?= (int)$primerListo['orden_produccion_id'] ?>"
               class="btn btn-light font-weight-bold text-success shadow-sm">
                <i class="fas fa-check-double mr-1"></i> Pasar <?= htmlspecialchars($primerListo['numero_orden']) ?> a Prod. Terminado
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ── KPIs DE SECADO ──────────────────────────────────────── -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-hourglass-half text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Casillas Secando</span>
                <span class="info-box-number"><?= (int)($kpis['secando_en_curso'] ?? 0) ?></span>
                <small class="text-muted">En Planta A / B</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box" style="<?= ((int)($kpis['listos_para_terminado'] ?? 0) > 0) ? 'border-left:4px solid #1cc88a;' : '' ?>">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Secos Listos</span>
                <span class="info-box-number text-success"><?= (int)($kpis['listos_para_terminado'] ?? 0) ?></span>
                <small class="text-muted">Para Prod. Terminado</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-th"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Casillas Libres</span>
                <span class="info-box-number"><?= count($casillasDisponibles) ?> <small>/ <?= count($casillas) ?></small></span>
                <small class="text-muted"><?= count($pendientesSecado) ?> orden(es) por ingresar</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-calendar-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Finalizados (Mes)</span>
                <span class="info-box-number"><?= (int)($kpis['finalizados_mes'] ?? 0) ?></span>
                <small class="text-muted">Pasados a almacén</small>
            </div>
        </div>
    </div>
</div>

<!-- ── MAPA DE CASILLAS: PLANTA A Y PLANTA B ───────────────── -->
<div class="row">
    <?php foreach (['A' => ['titulo' => 'Planta A — Casillas de Secado', 'color' => '#4e73df', 'items' => $casillasA],
                    'B' => ['titulo' => 'Planta B — Casillas de Secado', 'color' => '#6f42c1', 'items' => $casillasB]] as $plKey => $plInfo): ?>
    <div class="col-lg-6">
        <div class="card" style="border-top:3px solid <?= $plInfo['color'] ?> !important;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-warehouse mr-2" style="color:<?= $plInfo['color'] ?>;"></i>
                    <?= $plInfo['titulo'] ?>
                </h3>
                <?php
                    $ocupadas = count(array_filter($plInfo['items'], fn($x) => !empty($x['secado_id'])));
                    $totalPl  = count($plInfo['items']);
                ?>
                <span class="badge badge-light border">
                    <?= $ocupadas ?> / <?= $totalPl ?> ocupadas
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                <?php foreach ($plInfo['items'] as $cas): ?>
                    <?php
                        $ocupada   = !empty($cas['secado_id']);
                        $estaSeco  = !empty($cas['esta_seco']);
                        $borderClr = !$ocupada ? '#dee2e6' : ($estaSeco ? '#1cc88a' : '#f6c23e');
                        $bgStyle   = !$ocupada ? 'background:#fafbfc;' : ($estaSeco ? 'background:rgba(28,200,138,.08);' : 'background:rgba(246,194,62,.08);');
                    ?>
                    <div class="col-md-6 mb-3">
                        <div class="p-3 h-100 d-flex flex-column justify-content-between"
                             style="border:2px solid <?= $borderClr ?>;border-radius:10px;<?= $bgStyle ?>"
                             data-secado-row="<?= $ocupada ? (int)$cas['secado_id'] : '' ?>">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong style="font-size:.95rem;">
                                        <i class="fas fa-border-all mr-1 text-muted"></i><?= htmlspecialchars($cas['codigo']) ?>
                                    </strong>
                                    <?php if (!$ocupada): ?>
                                        <span class="badge badge-secondary">LIBRE</span>
                                    <?php elseif ($estaSeco): ?>
                                        <span class="badge badge-success" data-secado-badge="<?= (int)$cas['secado_id'] ?>">
                                            <i class="fas fa-check-circle mr-1"></i> ¡SECO - LISTO!
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning" data-secado-badge="<?= (int)$cas['secado_id'] ?>">
                                            <i class="fas fa-spinner fa-spin mr-1"></i> SECANDO
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($ocupada): ?>
                                    <div class="font-weight-bold text-dark" style="font-size:.9rem;">
                                        <?= htmlspecialchars($cas['producto_nombre']) ?>
                                    </div>
                                    <div class="text-muted mb-2" style="font-size:.78rem;">
                                        Orden: <strong><?= htmlspecialchars($cas['numero_orden']) ?></strong> ·
                                        <?= number_format((float)$cas['cantidad_planificada'], 2) ?> qq ·
                                        Config: <strong><?= Secado::formatearDias((float)$cas['tiempo_configurado_dias']) ?></strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="font-weight-bold <?= $estaSeco ? 'text-success' : 'text-primary' ?>"
                                               data-secado-timer="<?= (int)$cas['secado_id'] ?>"
                                               data-segundos-restantes="<?= (int)$cas['segundos_restantes'] ?>"
                                               data-total-segundos="<?= max(1, (int)round((float)$cas['tiempo_configurado_dias'] * 86400)) ?>">
                                            <?= $estaSeco ? '¡00:00:00 (SECO)!' : 'Calculando...' ?>
                                        </small>
                                        <small class="text-muted" data-secado-pct="<?= (int)$cas['secado_id'] ?>"></small>
                                    </div>
                                    <div class="progress mb-2" style="height:6px;border-radius:4px;background:#e9ecef;">
                                        <div class="progress-bar <?= $estaSeco ? 'bg-success' : 'bg-warning progress-bar-striped progress-bar-animated' ?>"
                                             data-secado-bar="<?= (int)$cas['secado_id'] ?>"
                                             style="width:0%;border-radius:4px;"></div>
                                    </div>
                                <?php else: ?>
                                    <div class="text-muted my-2" style="font-size:.82rem;">
                                        <i class="fas fa-check text-success mr-1"></i> Casilla disponible<br>
                                        <small>Capacidad: <?= number_format((float)$cas['capacidad_qq'], 0) ?> qq · Planta <?= htmlspecialchars($cas['planta']) ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="pt-1">
                                <?php if ($ocupada): ?>
                                    <div class="btn-group btn-group-sm w-100">
                                        <button type="button"
                                                class="btn btn-outline-primary btn-modificar-tiempo"
                                                data-id="<?= (int)$cas['secado_id'] ?>"
                                                data-orden="<?= htmlspecialchars($cas['numero_orden']) ?>"
                                                data-producto="<?= htmlspecialchars($cas['producto_nombre']) ?>"
                                                data-casilla-id="<?= (int)$cas['id'] ?>"
                                                data-casilla-label="Planta <?= htmlspecialchars($cas['planta']) ?> · <?= htmlspecialchars($cas['codigo']) ?>"
                                                data-dias="<?= htmlspecialchars((string)$cas['tiempo_configurado_dias']) ?>"
                                                data-temp="<?= htmlspecialchars((string)$cas['temperatura']) ?>"
                                                data-hum="<?= htmlspecialchars((string)$cas['humedad_objetivo']) ?>"
                                                data-obs="">
                                            <i class="fas fa-edit"></i> Días
                                        </button>
                                        <a href="index.php?c=produccion&a=completar&id=<?= (int)$cas['orden_produccion_id'] ?>"
                                           class="btn <?= $estaSeco ? 'btn-success font-weight-bold' : 'btn-outline-success' ?>">
                                            <i class="fas fa-box-open"></i> Terminado
                                        </a>
                                    </div>
                                <?php elseif (!empty($pendientesSecado)): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning btn-block font-weight-bold btn-asignar-casilla"
                                            data-casilla-id="<?= (int)$cas['id'] ?>"
                                            data-planta="<?= htmlspecialchars($cas['planta']) ?>">
                                        <i class="fas fa-plus-circle mr-1"></i> Ingresar Fideo Aquí
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ── TABLA 1: LOTES ACTIVOS EN CÁMARAS / CASILLAS ────────── -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="fas fa-wind mr-2 text-warning"></i> Detalle de Lotes en Secado
            <span class="badge badge-warning ml-1"><?= count($activos) ?></span>
        </h3>
        <span class="text-muted" style="font-size:.82rem;">
            <i class="fas fa-info-circle mr-1"></i> Ninguna orden puede pasar a Producto Terminado sin pasar por Secado
        </span>
    </div>
    <div class="card-body">
        <?php if (empty($activos)): ?>
            <div class="text-center py-3 text-muted">
                <p class="mb-0">No hay fideos secándose actualmente en Planta A ni en Planta B.</p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Planta / Casilla</th>
                    <th>Variedad de Fideo</th>
                    <th>Duración (Días)</th>
                    <th>Inicio / Fin Est.</th>
                    <th style="min-width:190px;">Progreso / Restante</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($activos as $s): ?>
                <?php
                    $totalSeg = max(1, (int)round((float)$s['tiempo_configurado_dias'] * 86400));
                    $restSeg  = (int)$s['segundos_restantes'];
                    $transSeg = max(0, (int)$s['segundos_transcurridos']);
                    $pct      = min(100, max(0, round(($transSeg / $totalSeg) * 100, 1)));
                    $listo    = ($restSeg <= 0);
                ?>
                <tr class="<?= $listo ? 'table-success' : '' ?>" data-secado-row="<?= (int)$s['id'] ?>">
                    <td>
                        <strong><?= htmlspecialchars($s['numero_orden']) ?></strong>
                        <small class="d-block text-muted"><?= number_format((float)$s['cantidad_planificada'], 2) ?> qq</small>
                    </td>
                    <td>
                        <span class="badge badge-<?= $s['planta'] === 'A' ? 'primary' : 'purple' ?>" style="<?= $s['planta'] === 'B' ? 'background:#6f42c1;color:#fff;' : '' ?>">
                            Planta <?= htmlspecialchars($s['planta']) ?>
                        </span>
                        <strong class="ml-1"><?= htmlspecialchars($s['casilla_codigo']) ?></strong>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($s['producto_nombre']) ?></strong>
                        <small class="d-block text-muted"><?= htmlspecialchars($s['producto_codigo']) ?></small>
                    </td>
                    <td>
                        <span class="badge badge-light border font-weight-bold" style="font-size:.85rem;">
                            <i class="fas fa-calendar-day mr-1 text-primary"></i>
                            <?= Secado::formatearDias((float)$s['tiempo_configurado_dias']) ?>
                        </span>
                    </td>
                    <td style="font-size:.82rem;">
                        <div><i class="fas fa-play text-muted mr-1"></i><?= date('d/m H:i', strtotime($s['fecha_inicio_secado'])) ?></div>
                        <div><i class="fas fa-flag-checkered text-primary mr-1"></i><strong><?= date('d/m H:i', strtotime($s['fecha_fin_estimada'])) ?></strong></div>
                    </td>
                    <td>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="font-weight-bold <?= $listo ? 'text-success' : 'text-primary' ?>"
                                  data-secado-timer="<?= (int)$s['id'] ?>"
                                  data-segundos-restantes="<?= $restSeg ?>"
                                  data-total-segundos="<?= $totalSeg ?>">
                                <?= $listo ? '¡00:00:00 (SECO)!' : 'Calculando...' ?>
                            </span>
                            <small class="text-muted" data-secado-pct="<?= (int)$s['id'] ?>"><?= $pct ?>%</small>
                        </div>
                        <div class="progress" style="height:8px;border-radius:6px;background:#e9ecef;">
                            <div class="progress-bar <?= $listo ? 'bg-success' : 'bg-warning progress-bar-striped progress-bar-animated' ?>"
                                 data-secado-bar="<?= (int)$s['id'] ?>"
                                 style="width:<?= $pct ?>%;border-radius:6px;"></div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-<?= $listo ? 'success' : 'warning' ?>" data-secado-badge="<?= (int)$s['id'] ?>">
                            <?php if ($listo): ?>
                                <i class="fas fa-check-circle mr-1"></i> ¡SECO - LISTO!
                            <?php else: ?>
                                <i class="fas fa-spinner fa-spin mr-1"></i> SECANDO
                            <?php endif; ?>
                        </span>
                    </td>
                    <td style="white-space:nowrap;">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary mr-1 btn-modificar-tiempo"
                                data-id="<?= (int)$s['id'] ?>"
                                data-orden="<?= htmlspecialchars($s['numero_orden']) ?>"
                                data-producto="<?= htmlspecialchars($s['producto_nombre']) ?>"
                                data-casilla-id="<?= (int)$s['casilla_id'] ?>"
                                data-casilla-label="Planta <?= htmlspecialchars($s['planta']) ?> · <?= htmlspecialchars($s['casilla_codigo']) ?>"
                                data-dias="<?= htmlspecialchars((string)$s['tiempo_configurado_dias']) ?>"
                                data-temp="<?= htmlspecialchars((string)$s['temperatura']) ?>"
                                data-hum="<?= htmlspecialchars((string)$s['humedad_objetivo']) ?>"
                                data-obs="<?= htmlspecialchars((string)($s['observaciones'] ?? '')) ?>">
                            <i class="fas fa-edit mr-1"></i> Modificar Días
                        </button>
                        <a href="index.php?c=produccion&a=completar&id=<?= (int)$s['orden_produccion_id'] ?>"
                           class="btn btn-sm <?= $listo ? 'btn-success font-weight-bold shadow-sm' : 'btn-outline-success' ?>">
                            <i class="fas fa-box-open mr-1"></i> Pasar a Terminado
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ── TABLA 2: ÓRDENES EN PROCESO PENDIENTES DE SECADO ─────── -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-arrow-circle-right mr-2 text-info"></i> Órdenes en Proceso Pendientes de Ingresar a Casilla de Secado
            <span class="badge badge-info ml-1"><?= count($pendientesSecado) ?></span>
        </h3>
    </div>
    <div class="card-body">
        <?php if (empty($pendientesSecado)): ?>
            <p class="text-muted mb-0 text-center py-2">
                No hay órdenes en estado <strong>En Proceso</strong> pendientes de entrar a secado.
                <a href="index.php?c=produccion&a=create" class="ml-1">Crear nueva orden de producción</a>.
            </p>
        <?php else: ?>
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>N° Orden</th>
                    <th>Producto / Variedad</th>
                    <th>Harina (qq)</th>
                    <th>Fecha Inicio</th>
                    <th>Tiempo Estándar</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pendientesSecado as $op): ?>
                <?php $defDias = (float)($op['tiempo_secado_dias'] ?? 2.00); ?>
                <tr>
                    <td><strong><?= htmlspecialchars($op['numero_orden']) ?></strong></td>
                    <td><?= htmlspecialchars($op['producto_nombre']) ?></td>
                    <td><span class="badge badge-light border"><?= number_format((float)$op['cantidad_planificada'], 2) ?> qq</span></td>
                    <td><?= htmlspecialchars($op['fecha_inicio']) ?></td>
                    <td><span class="badge badge-secondary"><?= Secado::formatearDias($defDias) ?></span></td>
                    <td>
                        <button type="button"
                                class="btn btn-sm btn-warning font-weight-bold btn-iniciar-secado"
                                data-orden-id="<?= (int)$op['id'] ?>"
                                data-orden-num="<?= htmlspecialchars($op['numero_orden']) ?>"
                                data-producto="<?= htmlspecialchars($op['producto_nombre']) ?>"
                                data-dias="<?= htmlspecialchars((string)$defDias) ?>">
                            <i class="fas fa-temperature-high mr-1"></i> Asignar Planta y Casilla
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <!-- ── CONFIGURACIÓN DE DÍAS POR PRODUCTO (MODIFICABLE) ───── -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-sliders-h mr-2 text-primary"></i> Días Estándar de Secado por Variedad
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Actual</th>
                            <th style="width:200px;">Modificar (Días)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($productosSecado as $ps): ?>
                        <?php $pDias = (float)($ps['tiempo_secado_dias'] ?? 2.00); ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($ps['nombre']) ?></strong>
                                <small class="d-block text-muted"><?= htmlspecialchars($ps['codigo']) ?></small>
                            </td>
                            <td>
                                <span class="badge badge-light border"><?= Secado::formatearDias($pDias) ?></span>
                            </td>
                            <td>
                                <form method="POST" action="index.php?c=secado&a=configurarProducto" class="form-inline flex-nowrap">
                                    <input type="hidden" name="producto_id" value="<?= (int)$ps['id'] ?>">
                                    <div class="input-group input-group-sm mr-1" style="width:130px;">
                                        <input type="number" name="dias" class="form-control font-weight-bold" step="0.01" min="0.01" max="30" value="<?= htmlspecialchars((string)$pDias) ?>">
                                        <div class="input-group-append"><span class="input-group-text">días</span></div>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary" title="Guardar días estándar">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ── HISTORIAL DE SECADOS FINALIZADOS ───────────────────── -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-2 text-success"></i> Historial Reciente de Secado
                </h3>
            </div>
            <div class="card-body p-0">
                <?php if (empty($historial)): ?>
                    <div class="text-center py-4 text-muted">
                        <p class="mb-0">Aún no hay registros históricos de secado.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Planta / Casilla</th>
                            <th>Fideo</th>
                            <th>Días</th>
                            <th>Producido</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($historial as $h): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($h['numero_orden']) ?></strong></td>
                            <td>
                                <span class="badge badge-light border">Planta <?= htmlspecialchars($h['planta']) ?> · <?= htmlspecialchars($h['casilla_codigo']) ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($h['producto_nombre']) ?>
                                <small class="d-block text-muted"><?= $h['fecha_fin_real'] ? date('d/m H:i', strtotime($h['fecha_fin_real'])) : '' ?></small>
                            </td>
                            <td><?= Secado::formatearDias((float)$h['tiempo_configurado_dias']) ?></td>
                            <td>
                                <?php if ((float)$h['cantidad_producida'] > 0): ?>
                                    <strong class="text-success"><?= number_format((float)$h['cantidad_producida'], 2) ?></strong>
                                    <small class="text-muted"><?= htmlspecialchars($h['producto_unidad']) ?></small>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</div>
</section>

<!-- ── MODAL: ENVIAR ORDEN A CASILLA DE SECADO ─────────────── -->
<div class="modal fade" id="modalIniciarSecado" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="index.php?c=secado&a=iniciar" class="modal-content" style="border-radius:12px;">
            <div class="modal-header bg-warning">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-temperature-high mr-2"></i>Enviar Fideo a Casilla de Secado
                </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="redirect_to" value="secado">

                <div class="form-group">
                    <label>Orden de Producción (En Proceso) <span class="text-danger">*</span></label>
                    <select name="orden_produccion_id" id="iniciarOrdenSelect" class="form-control font-weight-bold" required>
                        <option value="">-- Seleccione una orden --</option>
                        <?php foreach ($pendientesSecado as $op): ?>
                            <option value="<?= (int)$op['id'] ?>" data-dias="<?= htmlspecialchars((string)($op['tiempo_secado_dias'] ?? 2.00)) ?>">
                                <?= htmlspecialchars($op['numero_orden']) ?> — <?= htmlspecialchars($op['producto_nombre']) ?> (<?= number_format((float)$op['cantidad_planificada'], 2) ?> qq)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group col-5">
                        <label>Planta <span class="text-danger">*</span></label>
                        <select id="iniciarPlantaSelect" class="form-control font-weight-bold" required>
                            <option value="A">Planta A</option>
                            <option value="B">Planta B</option>
                        </select>
                    </div>
                    <div class="form-group col-7">
                        <label>Casilla Disponible <span class="text-danger">*</span></label>
                        <select name="casilla_id" id="iniciarCasillaSelect" class="form-control font-weight-bold" required>
                            <option value="">-- Seleccione casilla --</option>
                            <?php foreach ($casillasDisponibles as $cd): ?>
                                <option value="<?= (int)$cd['id'] ?>" data-planta="<?= htmlspecialchars($cd['planta']) ?>">
                                    Planta <?= htmlspecialchars($cd['planta']) ?> · <?= htmlspecialchars($cd['codigo']) ?> (Cap. <?= number_format((float)$cd['capacidad_qq'], 0) ?> qq)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Días de Secado <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="dias" id="iniciarDias" class="form-control font-weight-bold" step="0.01" min="0.01" max="30" required>
                        <div class="input-group-append"><span class="input-group-text font-weight-bold">días</span></div>
                    </div>
                    <small class="form-text text-muted">Ej.: 1, 1.5, 2, 3 días (modificable en cualquier momento).</small>
                </div>

                <div class="form-row">
                    <div class="form-group col-6">
                        <label>Temperatura (°C)</label>
                        <input type="number" name="temperatura" class="form-control" step="0.5" value="55.0">
                    </div>
                    <div class="form-group col-6">
                        <label>Humedad Objetivo (%)</label>
                        <input type="number" name="humedad_objetivo" class="form-control" step="0.5" value="12.5">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="2" placeholder="Notas sobre el lote o cámara..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning font-weight-bold" <?= empty($casillasDisponibles) || empty($pendientesSecado) ? 'disabled' : '' ?>>
                    <i class="fas fa-play mr-1"></i> Iniciar Secado
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ── MODAL: MODIFICAR DÍAS / CASILLA DE SECADO ───────────── -->
<div class="modal fade" id="modalModificarSecado" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="index.php?c=secado&a=modificarTiempo" class="modal-content" style="border-radius:12px;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-edit mr-2"></i>Modificar Tiempo de Secado (Días)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="secado_id" id="modSecadoId">
                <div class="alert alert-light border mb-3">
                    <div><strong>Orden:</strong> <span id="modOrdenLabel"></span></div>
                    <div><strong>Fideo:</strong> <span id="modProductoLabel"></span></div>
                    <div><strong>Ubicación actual:</strong> <span id="modCasillaLabel"></span></div>
                </div>
                <div class="form-group">
                    <label>¿Cómo aplicar la nueva duración?</label>
                    <select name="modo_calculo" class="form-control">
                        <option value="desde_inicio">Días totales desde que inició el secado</option>
                        <option value="desde_ahora">Contar estos días restantes a partir de AHORA</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label>Días de Secado <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="dias" id="modDias" class="form-control font-weight-bold" step="0.01" min="0.01" max="30" required>
                            <div class="input-group-append"><span class="input-group-text">días</span></div>
                        </div>
                    </div>
                    <div class="form-group col-6">
                        <label>Mover a otra Casilla (opcional)</label>
                        <select name="casilla_id" id="modCasillaSelect" class="form-control">
                            <option value="">Mantener ubicación actual</option>
                            <?php foreach ($casillasDisponibles as $cd): ?>
                                <option value="<?= (int)$cd['id'] ?>">
                                    Planta <?= htmlspecialchars($cd['planta']) ?> · <?= htmlspecialchars($cd['codigo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label>Temperatura (°C)</label>
                        <input type="number" name="temperatura" id="modTemp" class="form-control" step="0.5">
                    </div>
                    <div class="form-group col-6">
                        <label>Humedad Objetivo (%)</label>
                        <input type="number" name="humedad_objetivo" id="modHum" class="form-control" step="0.5">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Observaciones / Motivo del ajuste</label>
                    <textarea name="observaciones" id="modObs" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ── MODAL: CREAR NUEVA CASILLA ─────────────────────────── -->
<div class="modal fade" id="modalNuevaCasilla" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <form method="POST" action="index.php?c=secado&a=crearCasilla" class="modal-content" style="border-radius:12px;">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-2"></i>Nueva Casilla</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Planta <span class="text-danger">*</span></label>
                    <select name="planta" class="form-control" required>
                        <option value="A">Planta A</option>
                        <option value="B">Planta B</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Código <span class="text-danger">*</span></label>
                    <input type="text" name="codigo" class="form-control" required placeholder="Ej: A-07 o B-07">
                </div>
                <div class="form-group">
                    <label>Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" class="form-control" required placeholder="Ej: Casilla A-07">
                </div>
                <div class="form-group mb-0">
                    <label>Capacidad (qq)</label>
                    <input type="number" name="capacidad_qq" class="form-control" step="1" min="1" value="25">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary btn-sm">Crear Casilla</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const plantaSel  = document.getElementById('iniciarPlantaSelect');
    const casillaSel = document.getElementById('iniciarCasillaSelect');
    const ordenSel   = document.getElementById('iniciarOrdenSelect');
    const diasInp    = document.getElementById('iniciarDias');

    function filtrarCasillasPorPlanta(planta, preselectCasillaId = '') {
        let firstVisible = '';
        Array.from(casillaSel.options).forEach(opt => {
            if (!opt.value) return;
            const match = opt.dataset.planta === planta;
            opt.style.display = match ? '' : 'none';
            opt.disabled = !match;
            if (match && !firstVisible) firstVisible = opt.value;
        });
        casillaSel.value = preselectCasillaId || firstVisible;
    }

    if (plantaSel && casillaSel) {
        plantaSel.addEventListener('change', function() {
            filtrarCasillasPorPlanta(this.value);
        });
        filtrarCasillasPorPlanta(plantaSel.value);
    }

    if (ordenSel && diasInp) {
        ordenSel.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.dias) {
                diasInp.value = opt.dataset.dias;
            }
        });
    }

    document.querySelectorAll('.btn-iniciar-secado').forEach(function(btn) {
        btn.addEventListener('click', function() {
            ordenSel.value = this.dataset.ordenId;
            diasInp.value  = this.dataset.dias;
            filtrarCasillasPorPlanta(plantaSel.value);
            $('#modalIniciarSecado').modal('show');
        });
    });

    document.querySelectorAll('.btn-asignar-casilla').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const pl = this.dataset.planta;
            const cid = this.dataset.casillaId;
            plantaSel.value = pl;
            filtrarCasillasPorPlanta(pl, cid);
            if (ordenSel.options.length > 1) {
                ordenSel.selectedIndex = 1;
                const opt = ordenSel.options[1];
                if (opt && opt.dataset.dias) diasInp.value = opt.dataset.dias;
            }
            $('#modalIniciarSecado').modal('show');
        });
    });

    document.querySelectorAll('.btn-modificar-tiempo').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('modSecadoId').value = this.dataset.id;
            document.getElementById('modOrdenLabel').textContent = this.dataset.orden;
            document.getElementById('modProductoLabel').textContent = this.dataset.producto;
            document.getElementById('modCasillaLabel').textContent = this.dataset.casillaLabel;
            document.getElementById('modDias').value = this.dataset.dias;
            document.getElementById('modTemp').value = this.dataset.temp;
            document.getElementById('modHum').value = this.dataset.hum;
            document.getElementById('modObs').value = this.dataset.obs;
            document.getElementById('modCasillaSelect').value = '';
            $('#modalModificarSecado').modal('show');
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
