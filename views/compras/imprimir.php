<?php
$pageTitle  = 'Comprobante de Compra ' . htmlspecialchars($compra['numero_compra']);
$activeMenu = 'compras';
require_once __DIR__ . '/../layout/header.php';
?>
<style>
@media print {
    body { background: #fff !important; }
    .main-sidebar, .main-header, .main-footer, .no-print, .breadcrumb { display: none !important; }
    .content-wrapper { margin-left: 0 !important; background: #fff !important; }
    .card { border: none !important; box-shadow: none !important; }
}
</style>

<div class="content-header no-print">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-file-invoice mr-2" style="color:#1cc88a"></i> Comprobante de Compra</h1>
            </div>
            <div class="col-sm-6 text-right">
                <button onclick="window.print()" class="btn btn-primary mr-1">
                    <i class="fas fa-print mr-1"></i> Imprimir / PDF
                </button>
                <a href="index.php?c=compras&a=index" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">
<div class="card">
    <div class="card-body p-5">
        <div class="row border-bottom pb-3 mb-4 align-items-center">
            <div class="col-sm-7">
                <h2 class="font-weight-bold mb-0">Industria de Pastas «Q Díaz»</h2>
                <p class="text-muted mb-0">El Alto, Bolivia · Ingreso de Compra de Materia Prima</p>
            </div>
            <div class="col-sm-5 text-sm-right">
                <h4 class="font-weight-bold text-primary mb-0"><?= htmlspecialchars($compra['numero_compra']) ?></h4>
                <span class="badge badge-<?= $compra['estado'] === 'registrada' ? 'success' : 'danger' ?>">
                    <?= strtoupper($compra['estado']) ?>
                </span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-6">
                <h6 class="text-uppercase text-muted font-weight-bold">Datos del Proveedor</h6>
                <div><strong>Razón Social:</strong> <?= htmlspecialchars($compra['proveedor_nombre']) ?></div>
                <div><strong>NIT / CI:</strong> <?= htmlspecialchars($compra['proveedor_nit'] ?: '—') ?></div>
                <div><strong>Teléfono:</strong> <?= htmlspecialchars($compra['proveedor_telefono'] ?: '—') ?></div>
                <div><strong>Contacto:</strong> <?= htmlspecialchars($compra['proveedor_contacto'] ?: '—') ?></div>
            </div>
            <div class="col-sm-6 text-sm-right">
                <h6 class="text-uppercase text-muted font-weight-bold">Datos de la Compra</h6>
                <div><strong>Fecha de Compra:</strong> <?= date('d/m/Y', strtotime($compra['fecha_compra'])) ?></div>
                <div><strong>N° Factura / Nota:</strong> <?= htmlspecialchars($compra['numero_factura'] ?: 'Sin factura') ?></div>
                <div><strong>Registrado por:</strong> <?= htmlspecialchars($compra['responsable']) ?></div>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Materia Prima</th>
                    <th>Unidad</th>
                    <th class="text-right">Cantidad</th>
                    <th class="text-right">Precio Unit. (Bs)</th>
                    <th class="text-right">Subtotal (Bs)</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($detalles as $idx => $d): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><strong><?= htmlspecialchars($d['mp_nombre']) ?></strong></td>
                    <td><?= htmlspecialchars($d['mp_unidad']) ?></td>
                    <td class="text-right"><?= number_format((float)$d['cantidad'], 2) ?></td>
                    <td class="text-right">Bs <?= number_format((float)$d['precio_unitario'], 2) ?></td>
                    <td class="text-right font-weight-bold">Bs <?= number_format((float)$d['subtotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right font-weight-bold" style="font-size:1.1rem;">TOTAL COMPRA:</td>
                    <td class="text-right font-weight-bold text-success" style="font-size:1.1rem;">Bs <?= number_format((float)$compra['total_compra'], 2) ?></td>
                </tr>
            </tfoot>
        </table>

        <?php if (!empty($compra['observaciones'])): ?>
            <p class="mt-3"><strong>Observaciones:</strong> <?= htmlspecialchars($compra['observaciones']) ?></p>
        <?php endif; ?>

        <div class="row mt-5 pt-4 text-center">
            <div class="col-6">
                <p class="mb-1">___________________________________</p>
                <small>Firma Almacén / Recepción</small>
            </div>
            <div class="col-6">
                <p class="mb-1">___________________________________</p>
                <small>Firma Proveedor / Entrega</small>
            </div>
        </div>
    </div>
</div>
</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
