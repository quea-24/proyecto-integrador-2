<?php
$pageTitle  = 'Reporte de Compras de Materia Prima';
$activeMenu = 'reportes';
require_once __DIR__ . '/../layout/header.php';
?>
<style>
@media print {
    body { background: #fff !important; }
    .main-sidebar, .main-header, .main-footer, .btn-print, .breadcrumb, .filter-card { display: none !important; }
    .content-wrapper { margin-left: 0 !important; background: #fff !important; }
    .card { border: none !important; box-shadow: none !important; }
    .table-print th { background-color: #f2f2f2 !important; -webkit-print-color-adjust: exact; }
    .print-header { text-align: center; margin-bottom: 20px; }
}
</style>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-file-invoice-dollar mr-2 text-success"></i> Reporte de Compras a Proveedores</h1>
            </div>
            <div class="col-sm-6 text-right btn-print">
                <a href="index.php?c=reportes&a=comprasCsv&desde=<?= urlencode($desde) ?>&hasta=<?= urlencode($hasta) ?>&proveedor_id=<?= (int)($proveedorId ?? 0) ?>"
                   class="btn btn-success mr-1">
                    <i class="fas fa-file-excel mr-1"></i> Exportar Excel (CSV)
                </a>
                <button onclick="window.print()" class="btn btn-primary mr-1">
                    <i class="fas fa-print mr-1"></i> Imprimir / PDF
                </button>
                <a href="index.php?c=reportes&a=index" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    <!-- Filtros rápidos -->
    <div class="card filter-card">
        <div class="card-body py-3">
            <form method="GET" action="index.php" class="form-row align-items-end">
                <input type="hidden" name="c" value="reportes">
                <input type="hidden" name="a" value="compras">
                <div class="form-group col-md-3 mb-md-0">
                    <label>Desde</label>
                    <input type="date" name="desde" class="form-control" value="<?= htmlspecialchars($desde) ?>" required>
                </div>
                <div class="form-group col-md-3 mb-md-0">
                    <label>Hasta</label>
                    <input type="date" name="hasta" class="form-control" value="<?= htmlspecialchars($hasta) ?>" required>
                </div>
                <div class="form-group col-md-4 mb-md-0">
                    <label>Proveedor</label>
                    <select name="proveedor_id" class="form-control">
                        <option value="">-- Todos los proveedores --</option>
                        <?php foreach ($proveedores as $pr): ?>
                            <option value="<?= (int)$pr['id'] ?>" <?= ((int)($proveedorId ?? 0) === (int)$pr['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pr['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2 mb-0">
                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-filter mr-1"></i> Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-5">
            <div class="print-header">
                <h2 class="font-weight-bold mb-1">Industria de Pastas «Q Díaz»</h2>
                <h4>Reporte de Compras de Materia Prima a Proveedores</h4>
                <p class="mb-0">
                    <strong>Periodo:</strong> <?= date('d/m/Y', strtotime($desde)) ?> al <?= date('d/m/Y', strtotime($hasta)) ?>
                    <?php if (!empty($proveedorSeleccionado)): ?>
                        · <strong>Proveedor:</strong> <?= htmlspecialchars($proveedorSeleccionado['nombre']) ?>
                    <?php endif; ?>
                </p>
            </div>

            <div class="row mb-4 mt-3">
                <div class="col-sm-4">
                    <div class="p-3 bg-light rounded border">
                        <small class="text-muted text-uppercase d-block">Compras Registradas</small>
                        <strong style="font-size:1.3rem;"><?= (int)$resumen['total_compras'] ?></strong>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-3 bg-light rounded border">
                        <small class="text-muted text-uppercase d-block">Total Invertido (Bs)</small>
                        <strong class="text-success" style="font-size:1.3rem;">Bs <?= number_format((float)$resumen['total_gastado_bs'], 2) ?></strong>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-3 bg-light rounded border">
                        <small class="text-muted text-uppercase d-block">Compras Anuladas</small>
                        <strong class="text-danger" style="font-size:1.3rem;"><?= (int)$resumen['total_anuladas'] ?></strong>
                    </div>
                </div>
            </div>

            <?php if (!empty($resumenProveedores)): ?>
            <h5 class="font-weight-bold mb-2">Resumen por Proveedor</h5>
            <table class="table table-bordered table-sm table-print mb-4">
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>NIT / CI</th>
                        <th class="text-center">N° Compras</th>
                        <th class="text-right">Total Comprado (Bs)</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($resumenProveedores as $rp): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($rp['proveedor_nombre']) ?></strong></td>
                        <td><?= htmlspecialchars($rp['nit_ci'] ?: '—') ?></td>
                        <td class="text-center"><?= (int)$rp['num_compras'] ?></td>
                        <td class="text-right font-weight-bold">Bs <?= number_format((float)$rp['total_bs'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>

            <h5 class="font-weight-bold mb-2">Detalle de Ingresos por Compra</h5>
            <table class="table table-bordered table-print">
                <thead>
                    <tr>
                        <th>N° Compra</th>
                        <th>Fecha Compra</th>
                        <th>Proveedor</th>
                        <th>Factura</th>
                        <th>Insumos Ingresados</th>
                        <th>Estado</th>
                        <th class="text-right">Total (Bs)</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($compras)): ?>
                    <tr><td colspan="7" class="text-center">No hay compras registradas en este rango de fechas.</td></tr>
                <?php else: ?>
                    <?php foreach ($compras as $c): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($c['numero_compra']) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($c['fecha_compra'])) ?></td>
                        <td><?= htmlspecialchars($c['proveedor_nombre']) ?></td>
                        <td><?= htmlspecialchars($c['numero_factura'] ?: '—') ?></td>
                        <td style="font-size:.85rem;"><?= htmlspecialchars($c['detalle_resumen'] ?? '—') ?></td>
                        <td><?= strtoupper($c['estado']) ?></td>
                        <td class="text-right font-weight-bold">Bs <?= number_format((float)$c['total_compra'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>

            <div class="mt-5 text-center">
                <p class="mb-1">___________________________________</p>
                <p>Firma Responsable de Almacén / Compras</p>
            </div>
        </div>
    </div>

</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
