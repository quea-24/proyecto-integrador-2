<?php
$pageTitle  = 'Reporte Producción';
$activeMenu = 'reportes';
require_once __DIR__ . '/../layout/header.php';
?>
<style>
/* Estilos específicos para impresión */
@media print {
    body { background: #fff !important; }
    .main-sidebar, .main-header, .main-footer, .btn-print, .breadcrumb { display: none !important; }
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
                <h1 class="m-0">Reporte de Producción</h1>
            </div>
            <div class="col-sm-6 text-right btn-print">
                <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print mr-1"></i> Imprimir a PDF</button>
                <a href="index.php?c=reportes&a=index" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">
    <div class="card">
        <div class="card-body p-5">
            <div class="print-header">
                <h2>Industria de Pastas «Q Díaz»</h2>
                <h4>Reporte Mensual de Producción</h4>
                <p><strong>Periodo:</strong> <?= htmlspecialchars($mes) ?></p>
            </div>
            
            <div class="row mb-4">
                <div class="col-sm-4">
<<<<<<< HEAD
                    <strong>Total Harina Procesada:</strong> <?= number_format($resumen['total_planificado'], 2) ?> qq
                </div>
                <div class="col-sm-4">
                    <strong>Total Producido:</strong> <?= number_format($resumen['total_producido'], 2) ?> qq
                </div>
                <div class="col-sm-4">
                    <strong>Total Merma:</strong> <?= number_format($resumen['total_merma'], 2) ?> qq
=======
                    <strong>Total Planificado:</strong> <?= number_format($resumen['total_planificado'], 2) ?> kg
                </div>
                <div class="col-sm-4">
                    <strong>Total Producido:</strong> <?= number_format($resumen['total_producido'], 2) ?> kg
                </div>
                <div class="col-sm-4">
                    <strong>Total Merma:</strong> <?= number_format($resumen['total_merma'], 2) ?> kg
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                </div>
            </div>

            <table class="table table-bordered table-print">
                <thead>
                    <tr>
                        <th>N° Orden</th>
                        <th>Producto</th>
                        <th>Estado</th>
<<<<<<< HEAD
                        <th>Plan. (qq)</th>
                        <th>Prod. (qq)</th>
                        <th>Merma (qq)</th>
=======
                        <th>Plan. (kg)</th>
                        <th>Prod. (kg)</th>
                        <th>Merma (kg)</th>
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                        <th>Fecha Inicio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ordenes)): ?>
                        <tr><td colspan="7" class="text-center">No hay registros para este periodo.</td></tr>
                    <?php else: ?>
                        <?php foreach($ordenes as $o): ?>
                        <tr>
                            <td><?= htmlspecialchars($o['numero_orden']) ?></td>
                            <td><?= htmlspecialchars($o['producto']) ?></td>
                            <td><?= strtoupper($o['estado']) ?></td>
                            <td><?= number_format($o['cantidad_planificada'], 2) ?></td>
                            <td><?= number_format($o['cantidad_producida'], 2) ?></td>
                            <td><?= number_format($o['merma'], 2) ?></td>
                            <td><?= $o['fecha_inicio'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="mt-5 text-center">
                <p>___________________________________</p>
                <p>Firma Responsable de Producción</p>
            </div>
        </div>
    </div>
</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
