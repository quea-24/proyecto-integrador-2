<?php
$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';
require_once __DIR__ . '/../layout/header.php';
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-tachometer-alt mr-2" style="color:#4e73df"></i> Panel Principal</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active"><i class="far fa-calendar mr-1"></i><?= date('d/m/Y') ?></li>
                </ol>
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
<<<<<<< HEAD
                <span class="info-box-number"><?= number_format($kpis['total_producido_kg'] ?? 0, 1) ?> <small>qq</small></span>
                <small class="text-muted">Quintales procesados</small>
=======
                <span class="info-box-number"><?= number_format($kpis['total_producido_kg'] ?? 0, 1) ?> <small>kg</small></span>
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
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

<<<<<<< HEAD
<!-- ── KPI ROW 2: PRODUCCIÓN Y CARGUÍO A CAMIONES ───────────── -->
<div class="row">
    <div class="col-lg-3 col-6">
=======
<!-- ── KPI ROW 2 ──────────────────────────────────────────── -->
<div class="row">
    <div class="col-lg-4 col-6">
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Órdenes Completadas</span>
                <span class="info-box-number"><?= $kpis['completadas'] ?? 0 ?></span>
            </div>
        </div>
    </div>
<<<<<<< HEAD
    <div class="col-lg-3 col-6">
=======
    <div class="col-lg-4 col-6">
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
        <div class="info-box">
            <span class="info-box-icon elevation-1" style="background:#6f42c1"><i class="fas fa-spinner"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">En Proceso / Planif.</span>
                <span class="info-box-number"><?= ($kpis['planificadas'] ?? 0) + ($kpis['en_proceso'] ?? 0) ?></span>
            </div>
        </div>
    </div>
<<<<<<< HEAD
    <div class="col-lg-3 col-6">
=======
    <div class="col-lg-4 col-6">
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
        <div class="info-box">
            <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-chart-line"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">% Merma Promedio</span>
                <span class="info-box-number"><?= number_format($kpis['pct_merma_prom'] ?? 0, 1) ?>%</span>
            </div>
        </div>
    </div>
<<<<<<< HEAD
    <div class="col-lg-3 col-6">
        <div class="info-box" style="border-left:3px solid #1cc88a;">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-truck-loading"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Carguíos a Camiones</span>
                <span class="info-box-number"><?= (int)($kpisCarguio['total_carguios'] ?? 0) ?></span>
                <small class="text-success font-weight-bold">
                    <a href="index.php?c=carguio&a=index" class="text-success">
                        <?= number_format($kpisCarguio['total_bultos_despachados'] ?? 0, 0) ?> bultos cargados <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </small>
            </div>
        </div>
    </div>
=======
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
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
                            <td><?= $o['cantidad_planificada'] ?> kg</td>
                            <td>
                                <?php $badges = ['planificada'=>'info','en_proceso'=>'warning','completada'=>'success','cancelada'=>'danger']; ?>
                                <span class="badge badge-<?= $badges[$o['estado']] ?? 'info' ?>"><?= strtoupper($o['estado']) ?></span>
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

<!-- ── CHART ──────────────────────────────────────────────── -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-bar text-primary mr-2"></i>Stock de Productos Terminados</h3>
            </div>
            <div class="card-body">
                <canvas id="stockChart" height="80"></canvas>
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
new Chart(ctx, {
    type: 'bar',
    data: {
        labels,
        datasets: [
            {
                label: 'Stock Actual',
                data: actual,
                backgroundColor: 'rgba(78,115,223,.7)',
                borderColor: '#4e73df',
                borderWidth: 1,
                borderRadius: 6,
            },
            {
                label: 'Stock Mínimo',
                data: minimo,
                type: 'line',
                borderColor: '#e74a3b',
                backgroundColor: 'rgba(231,74,59,.1)',
                borderWidth: 2,
                borderDash: [5,5],
                pointBackgroundColor: '#e74a3b',
                fill: false,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: { cornerRadius: 8 }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,.05)' },
                title: { display: true, text: 'Unidades / Bolsas' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
