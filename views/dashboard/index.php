<?php
$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';
require_once __DIR__ . '/../layout/header.php';
?>

<!-- Content Header + Hero Quick Actions -->
<div class="content-header">
    <div class="container-fluid">
        <div class="p-4 mb-2 text-white shadow-sm"
             style="background:linear-gradient(135deg,#1e1b4b 0%,#4f46e5 60%,#2563eb 100%);border-radius:18px;">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-3 mb-lg-0">
                    <span class="badge mb-2" style="background:rgba(251,191,36,.2);color:#fbbf24;font-size:.72rem;">
                        <i class="fas fa-industry mr-1"></i> INDUSTRIA DE PASTAS «Q DÍAZ»
                    </span>
                    <h1 class="m-0 text-white" style="color:#fff !important;font-size:1.55rem !important;">
                        ¡Hola, <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Administrador') ?>!
                    </h1>
                    <p class="mb-0 mt-1" style="color:rgba(255,255,255,.82);font-size:.86rem;">
                        Resumen en tiempo real de planta, secado en casillas, compras y despachos · <?= date('d/m/Y') ?>
                    </p>
                </div>
                <div class="col-lg-6 text-lg-right">
                    <a href="index.php?c=produccion&a=create" class="btn btn-light font-weight-bold text-primary mr-1 mb-1">
                        <i class="fas fa-plus-circle mr-1"></i> Nueva Orden
                    </a>
                    <a href="index.php?c=secado&a=index" class="btn btn-warning font-weight-bold mr-1 mb-1">
                        <i class="fas fa-temperature-high mr-1"></i> Secado (A/B)
                    </a>
                    <a href="index.php?c=compras&a=create" class="btn btn-success font-weight-bold mr-1 mb-1">
                        <i class="fas fa-cart-plus mr-1"></i> Compra MP
                    </a>
                    <a href="index.php?c=carguio&a=create" class="btn btn-info font-weight-bold mr-1 mb-1 text-white">
                        <i class="fas fa-truck-loading mr-1"></i> Carguío
                    </a>
                    <a href="index.php?c=asistente&a=index" class="btn font-weight-bold mb-1 text-white" style="background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);">
                        <i class="fas fa-robot mr-1"></i> Q Díaz IA
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<!-- ── KPI ROW 1 ──────────────────────────────────────────── -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-seedling"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Materias Primas</span>
                <span class="info-box-number"><?= $totalMp ?></span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-box-open"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Productos</span>
                <span class="info-box-number"><?= $totalProd ?></span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-industry"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Producido (mes)</span>
                <span class="info-box-number"><?= number_format($kpis['total_producido_kg'] ?? 0, 1) ?> <small>qq</small></span>
                <small class="text-muted">Quintales procesados</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box" style="<?= ($totalAlertas > 0) ? 'border-left:4px solid var(--danger);' : '' ?>">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-exclamation-triangle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Alertas de Stock</span>
                <span class="info-box-number"><?= $totalAlertas ?></span>
                <?php if ($totalAlertas > 0): ?>
                <small class="text-danger"><i class="fas fa-arrow-up mr-1"></i><?= count($alertas) ?> MP · <?= count($alertasProductos) ?> Prod</small>
                <?php else: ?>
                <small class="text-success"><i class="fas fa-check mr-1"></i>Todo OK</small>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ── KPI ROW 2: PRODUCCIÓN Y CARGUÍO A CAMIONES ───────────── -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Órdenes Completadas</span>
                <span class="info-box-number"><?= $kpis['completadas'] ?? 0 ?></span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon elevation-1" style="background:#6f42c1"><i class="fas fa-spinner"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">En Proceso / Secado</span>
                <span class="info-box-number"><?= ($kpis['planificadas'] ?? 0) + ($kpis['en_proceso'] ?? 0) + ($kpis['en_secado'] ?? 0) ?></span>
                <small class="text-muted">
                    <?= (int)($kpisSecado['secando_en_curso'] ?? 0) ?> secando · <?= (int)($kpisSecado['listos_para_terminado'] ?? 0) ?> listos
                </small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-shopping-cart"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Compras MP (Mes)</span>
                <span class="info-box-number">Bs <?= number_format((float)($kpisCompras['gasto_mes'] ?? 0), 0) ?></span>
                <small class="text-muted">
                    <a href="index.php?c=compras&a=index" class="text-muted">
                        <?= (int)($kpisCompras['compras_mes'] ?? 0) ?> compras · Merma <?= number_format($kpis['pct_merma_prom'] ?? 0, 1) ?>%
                    </a>
                </small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box" style="border-left:3px solid #1cc88a;">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-truck-loading"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Carguíos a Camiones</span>
                <span class="info-box-number"><?= (int)($kpisCarguio['total_carguios'] ?? 0) ?></span>
                <small class="text-success font-weight-bold">
                    <a href="index.php?c=carguio&a=index" class="text-success">
                        <?= number_format($kpisCarguio['total_bultos_despachados'] ?? 0, 0) ?> bolsas cargadas <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- ══ ALERTA BANNER SUPERIOR (si hay alertas críticas) ══ -->
<?php
    $criticosMP = array_filter($alertas, fn($a) => in_array($a['nivel'], ['agotado', 'critico']));
    $criticosProd = array_filter($alertasProductos, fn($a) => in_array($a['nivel'], ['agotado', 'critico']));
    $totalCriticos = count($criticosMP) + count($criticosProd);
?>
<?php if ($totalCriticos > 0): ?>
<div class="row">
    <div class="col-12">
        <div class="alert" style="background:linear-gradient(135deg, #e74a3b 0%, #be2617 100%);color:#fff;border:none;border-radius:12px;box-shadow:0 4px 15px rgba(231,74,59,.3);">
            <div class="d-flex align-items-center">
                <div style="background:rgba(255,255,255,.2);border-radius:50%;width:50px;height:50px;display:flex;align-items:center;justify-content:center;margin-right:16px;">
                    <i class="fas fa-exclamation-triangle fa-lg"></i>
                </div>
                <div>
                    <strong style="font-size:1rem;"><i class="fas fa-bell mr-1"></i> ¡Atención! <?= $totalCriticos ?> alerta<?= ($totalCriticos > 1) ? 's' : '' ?> crítica<?= ($totalCriticos > 1) ? 's' : '' ?> de stock</strong>
                    <p class="mb-0" style="font-size:.85rem;opacity:.9;">
                        <?php
                        $nombres = [];
                        foreach ($criticosMP as $c) $nombres[] = $c['nombre'] . ' (MP)';
                        foreach ($criticosProd as $c) $nombres[] = $c['nombre'] . ' (Prod)';
                        echo implode(' · ', array_slice($nombres, 0, 5));
                        if (count($nombres) > 5) echo ' y ' . (count($nombres) - 5) . ' más...';
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ── TABLES ROW ─────────────────────────────────────────── -->
<div class="row">
    <!-- Alertas de Stock — Materias Primas -->
    <div class="col-lg-6">
        <div class="card" style="<?= (!empty($alertas)) ? 'border-top:3px solid var(--danger) !important;' : '' ?>">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-seedling text-warning mr-2"></i>Alertas MP — Reabastecimiento
                    <?php if (!empty($alertas)): ?>
                    <span class="badge badge-danger ml-2" style="font-size:.7rem;"><?= count($alertas) ?></span>
                    <?php endif; ?>
                </h3>
                <a href="index.php?c=materias_primas&a=index" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-external-link-alt mr-1"></i> Ver todas
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($alertas)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                        <p class="mb-0">Todas las materias primas están en nivel óptimo.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Materia Prima</th><th>Stock</th><th>Mínimo</th><th>Nivel</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php foreach ($alertas as $a): ?>
                        <?php
                            $pct = min(100, max(0, (float)($a['pct_stock'] ?? 0)));
                            $barColor = match(true) {
                                $a['nivel'] === 'agotado' => '#e74a3b',
                                $a['nivel'] === 'critico' => '#e74a3b',
                                $a['nivel'] === 'bajo'    => '#f6c23e',
                                default                   => '#36b9cc',
                            };
                            $badgeClass = match($a['nivel']) {
                                'agotado' => 'danger',
                                'critico' => 'danger',
                                'bajo'    => 'warning',
                                default   => 'info',
                            };
                            $nivelLabel = match($a['nivel']) {
                                'agotado' => 'AGOTADO',
                                'critico' => 'CRÍTICO',
                                'bajo'    => 'BAJO',
                                default   => 'ADVERTENCIA',
                            };
                        ?>
                        <tr style="<?= ($a['nivel'] === 'agotado') ? 'background:rgba(231,74,59,.06);' : '' ?>">
                            <td class="font-weight-bold">
                                <?= htmlspecialchars($a['nombre']) ?>
                            </td>
                            <td>
                                <span class="font-weight-bold <?= ($a['nivel'] === 'agotado' || $a['nivel'] === 'critico') ? 'text-danger' : 'text-warning' ?>">
                                    <?= number_format($a['stock_actual'], 1) ?>
                                </span> <?= $a['unidad'] ?>
                            </td>
                            <td><?= number_format($a['stock_minimo'], 1) ?> <?= $a['unidad'] ?></td>
                            <td style="min-width:100px;">
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 mr-2" style="height:6px;border-radius:4px;background:#f0f2f5;">
                                        <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $barColor ?>;border-radius:4px;transition:width .6s ease;"></div>
                                    </div>
                                    <small class="font-weight-bold" style="min-width:32px;color:<?= $barColor ?>;"><?= number_format($pct, 0) ?>%</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-<?= $badgeClass ?>">
                                    <i class="fas fa-<?= ($a['nivel'] === 'agotado') ? 'times-circle' : 'exclamation-circle' ?> mr-1"></i><?= $nivelLabel ?>
                                </span>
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

    <!-- Alertas de Stock — Productos Terminados -->
    <div class="col-lg-6">
        <div class="card" style="<?= (!empty($alertasProductos)) ? 'border-top:3px solid var(--warning) !important;' : '' ?>">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-box-open text-danger mr-2"></i>Alertas Productos — Stock Bajo
                    <?php if (!empty($alertasProductos)): ?>
                    <span class="badge badge-warning ml-2" style="font-size:.7rem;"><?= count($alertasProductos) ?></span>
                    <?php endif; ?>
                </h3>
                <a href="index.php?c=productos&a=index" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-external-link-alt mr-1"></i> Ver todos
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($alertasProductos)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                        <p class="mb-0">Todos los productos están en nivel óptimo.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Producto</th><th>Stock</th><th>Mínimo</th><th>Nivel</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php foreach ($alertasProductos as $ap): ?>
                        <?php
                            $pct = min(100, max(0, (float)($ap['pct_stock'] ?? 0)));
                            $barColor = match(true) {
                                $ap['nivel'] === 'agotado' => '#e74a3b',
                                $ap['nivel'] === 'critico' => '#e74a3b',
                                $ap['nivel'] === 'bajo'    => '#f6c23e',
                                default                    => '#36b9cc',
                            };
                            $badgeClass = match($ap['nivel']) {
                                'agotado' => 'danger',
                                'critico' => 'danger',
                                'bajo'    => 'warning',
                                default   => 'info',
                            };
                            $nivelLabel = match($ap['nivel']) {
                                'agotado' => 'AGOTADO',
                                'critico' => 'CRÍTICO',
                                'bajo'    => 'BAJO',
                                default   => 'ADVERTENCIA',
                            };
                        ?>
                        <tr style="<?= ($ap['nivel'] === 'agotado') ? 'background:rgba(231,74,59,.06);' : '' ?>">
                            <td class="font-weight-bold">
                                <?= htmlspecialchars($ap['nombre']) ?>
                                <br><small class="text-muted"><?= htmlspecialchars($ap['codigo'] ?? '') ?></small>
                            </td>
                            <td>
                                <span class="font-weight-bold <?= ($ap['nivel'] === 'agotado' || $ap['nivel'] === 'critico') ? 'text-danger' : 'text-warning' ?>">
                                    <?= number_format($ap['stock_actual'], 1) ?>
                                </span> <?= $ap['unidad'] ?>
                            </td>
                            <td><?= number_format($ap['stock_minimo'], 1) ?> <?= $ap['unidad'] ?></td>
                            <td style="min-width:100px;">
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 mr-2" style="height:6px;border-radius:4px;background:#f0f2f5;">
                                        <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $barColor ?>;border-radius:4px;transition:width .6s ease;"></div>
                                    </div>
                                    <small class="font-weight-bold" style="min-width:32px;color:<?= $barColor ?>;"><?= number_format($pct, 0) ?>%</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-<?= $badgeClass ?>">
                                    <i class="fas fa-<?= ($ap['nivel'] === 'agotado') ? 'times-circle' : 'exclamation-circle' ?> mr-1"></i><?= $nivelLabel ?>
                                </span>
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

<?php if (!empty($lotesSecadoActivos)): ?>
<?php $secadosListosDash = array_filter($lotesSecadoActivos, fn($s) => !empty($s['esta_seco'])); ?>
<div class="row">
    <div class="col-12">
        <div class="card" style="border-top:3px solid <?= !empty($secadosListosDash) ? '#1cc88a' : '#f6c23e' ?> !important;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-temperature-high <?= !empty($secadosListosDash) ? 'text-success' : 'text-warning' ?> mr-2"></i>
                    Control de Secado en Curso
                    <?php if (!empty($secadosListosDash)): ?>
                        <span class="badge badge-success ml-2"><?= count($secadosListosDash) ?> ¡Seco y Listo!</span>
                    <?php endif; ?>
                </h3>
                <a href="index.php?c=secado&a=index" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-sliders-h mr-1"></i> Ir a Control de Secado
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>N° Orden</th><th>Planta / Casilla</th><th>Fideo</th><th>Restante</th><th>Estado</th><th>Acción</th></tr></thead>
                    <tbody>
                    <?php foreach ($lotesSecadoActivos as $ls): ?>
                        <?php $listoDash = !empty($ls['esta_seco']); ?>
                        <tr class="<?= $listoDash ? 'table-success' : '' ?>" data-secado-row="<?= (int)$ls['id'] ?>">
                            <td><strong><?= htmlspecialchars($ls['numero_orden']) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $ls['planta'] === 'A' ? 'primary' : 'secondary' ?>">Planta <?= htmlspecialchars($ls['planta']) ?></span>
                                <strong class="ml-1"><?= htmlspecialchars($ls['casilla_codigo']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($ls['producto_nombre']) ?></td>
                            <td>
                                <strong class="<?= $listoDash ? 'text-success' : 'text-primary' ?>"
                                        data-secado-timer="<?= (int)$ls['id'] ?>"
                                        data-segundos-restantes="<?= (int)$ls['segundos_restantes'] ?>"
                                        data-total-segundos="<?= max(1, (int)round((float)$ls['tiempo_configurado_dias'] * 86400)) ?>">
                                    <?= $listoDash ? '¡00:00:00 (SECO)!' : 'Calculando...' ?>
                                </strong>
                            </td>
                            <td>
                                <span class="badge badge-<?= $listoDash ? 'success' : 'warning' ?>" data-secado-badge="<?= (int)$ls['id'] ?>">
                                    <?= $listoDash ? '¡SECO - LISTO!' : 'SECANDO' ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?c=produccion&a=completar&id=<?= (int)$ls['orden_produccion_id'] ?>"
                                   class="btn btn-sm <?= $listoDash ? 'btn-success font-weight-bold' : 'btn-outline-success' ?>">
                                    <i class="fas fa-box-open mr-1"></i> Pasar a Terminado
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ── ÚLTIMAS ÓRDENES ────────────────────────────────────── -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-industry text-primary mr-2"></i>Últimas Órdenes de Producción</h3>
                <a href="index.php?c=produccion&a=index" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-external-link-alt mr-1"></i> Ver todas
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($ultimasOrdenes)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-clipboard fa-2x mb-2"></i>
                        <p class="mb-0">No hay órdenes registradas.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>N° Orden</th><th>Producto</th><th>Cant.</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php foreach ($ultimasOrdenes as $o): ?>
                        <tr>
                            <td><span class="badge badge-light border"><?= htmlspecialchars($o['numero_orden']) ?></span></td>
                            <td><?= htmlspecialchars($o['producto']) ?></td>
                            <td><?= $o['cantidad_planificada'] ?> qq</td>
                            <td>
                                <?php $badges = ['planificada'=>'info','en_proceso'=>'warning','en_secado'=>'primary','completada'=>'success','cancelada'=>'danger']; ?>
                                <span class="badge badge-<?= $badges[$o['estado']] ?? 'info' ?>"><?= strtoupper(str_replace('_', ' ', $o['estado'])) ?></span>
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

<!-- ── CHARTS ──────────────────────────────────────────────── -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-chart-bar text-primary mr-2"></i>Stock Actual vs. Stock Mínimo</h3>
                <a href="index.php?c=productos&a=index" class="btn btn-xs btn-outline-primary">Ver Catálogo</a>
            </div>
            <div class="card-body">
                <canvas id="stockChart" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-pie text-info mr-2"></i>Estado de Órdenes (Mes)</h3>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="ordenesDonutChart" height="210"></canvas>
            </div>
        </div>
    </div>
</div>

</div><!-- /.container-fluid -->
</section>

<script>
const labels = <?= json_encode(array_column($stockProductos, 'nombre')) ?>;
const actual  = <?= json_encode(array_map(fn($p) => (float)$p['stock_actual'], $stockProductos)) ?>;
const minimo  = <?= json_encode(array_map(fn($p) => (float)$p['stock_minimo'], $stockProductos)) ?>;

const ctx = document.getElementById('stockChart').getContext('2d');
const barGrad = ctx.createLinearGradient(0, 0, 0, 300);
barGrad.addColorStop(0, 'rgba(79, 70, 229, 0.88)');
barGrad.addColorStop(1, 'rgba(59, 130, 246, 0.45)');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels,
        datasets: [
            {
                label: 'Stock Actual (Bolsas)',
                data: actual,
                backgroundColor: barGrad,
                borderColor: '#4f46e5',
                borderWidth: 1,
                borderRadius: 8,
            },
            {
                label: 'Stock Mínimo',
                data: minimo,
                type: 'line',
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,.12)',
                borderWidth: 2,
                borderDash: [5,5],
                pointBackgroundColor: '#ef4444',
                fill: false,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: { cornerRadius: 10 }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(148,163,184,.15)' },
                title: { display: true, text: 'Bolsas / Unidades' }
            },
            x: { grid: { display: false } }
        }
    }
});

const ctxDonut = document.getElementById('ordenesDonutChart').getContext('2d');
new Chart(ctxDonut, {
    type: 'doughnut',
    data: {
        labels: ['Planificadas', 'En Proceso', 'En Secado', 'Completadas'],
        datasets: [{
            data: [
                <?= (int)($kpis['planificadas'] ?? 0) ?>,
                <?= (int)($kpis['en_proceso'] ?? 0) ?>,
                <?= (int)($kpis['en_secado'] ?? 0) ?>,
                <?= (int)($kpis['completadas'] ?? 0) ?>
            ],
            backgroundColor: ['#06b6d4', '#f59e0b', '#4f46e5', '#10b981'],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        cutout: '66%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true } }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
