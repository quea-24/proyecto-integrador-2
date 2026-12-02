<?php
$pageTitle  = 'Compras de Materia Prima';
$activeMenu = 'compras';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-shopping-cart mr-2" style="color:#1cc88a"></i> Compras de Materia Prima</h1>
                <small class="text-muted">Registro de ingreso de insumos por proveedor y actualización automática de stock</small>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=reportes&a=compras" class="btn btn-outline-info mr-1">
                    <i class="fas fa-file-alt mr-1"></i> Reporte de Compras
                </a>
                <a href="index.php?c=compras&a=create" class="btn btn-success">
                    <i class="fas fa-plus mr-1"></i> Registrar Nueva Compra
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<div class="row">
    <div class="col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-receipt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Compras Registradas (Mes)</span>
                <span class="info-box-number"><?= (int)($kpis['compras_mes'] ?? 0) ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Invertido (Mes)</span>
                <span class="info-box-number">Bs <?= number_format((float)($kpis['gasto_mes'] ?? 0), 2) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-history mr-2"></i>Historial de Compras e Ingresos</h3></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover" id="tablaCompras">
            <thead>
                <tr>
                    <th>N° Compra</th>
                    <th>Fecha Compra</th>
                    <th>Proveedor</th>
                    <th>Factura / Nota</th>
                    <th>Ítems</th>
                    <th>Total (Bs)</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($compras as $c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['numero_compra']) ?></strong></td>
                    <td><strong><?= date('d/m/Y', strtotime($c['fecha_compra'])) ?></strong></td>
                    <td>
                        <strong><?= htmlspecialchars($c['proveedor_nombre']) ?></strong>
                        <?php if (!empty($c['proveedor_nit'])): ?>
                            <small class="d-block text-muted">NIT/CI: <?= htmlspecialchars($c['proveedor_nit']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($c['numero_factura'] ?: '—') ?></td>
                    <td><span class="badge badge-light border"><?= (int)$c['total_items'] ?> insumo(s)</span></td>
                    <td><strong class="text-success">Bs <?= number_format((float)$c['total_compra'], 2) ?></strong></td>
                    <td>
                        <span class="badge badge-<?= $c['estado'] === 'registrada' ? 'success' : 'danger' ?>">
                            <?= strtoupper($c['estado']) ?>
                        </span>
                    </td>
                    <td style="white-space:nowrap;">
                        <a href="index.php?c=compras&a=imprimir&id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary mr-1" title="Ver comprobante e imprimir">
                            <i class="fas fa-print"></i> Imprimir
                        </a>
                        <?php if ($c['estado'] === 'registrada'): ?>
                        <button class="btn btn-sm btn-outline-danger"
                            onclick="confirmAction('Esto anulará la compra «<?= htmlspecialchars($c['numero_compra']) ?>» y descontará el stock ingresado.',
                            'index.php?c=compras&a=anular&id=<?= (int)$c['id'] ?>',
                            'Anular Compra')" title="Anular Compra">
                            <i class="fas fa-ban"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

</div>
</section>
<script>$(function(){ $('#tablaCompras').DataTable({ pageLength: 15, order: [[1,'desc'],[0,'desc']] }); });</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
