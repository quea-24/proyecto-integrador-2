<?php
$pageTitle  = 'Reportes';
$activeMenu = 'reportes';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0"><i class="fas fa-file-pdf mr-2" style="color:#4e73df"></i> Módulo de Reportes</h1>
    </div>
</div>
<section class="content">
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Reporte de Producción (PDF)</h3>
                </div>
                <div class="card-body">
                    <p>Genera un reporte detallado de las órdenes de producción por mes. Ideal para imprimir o guardar como PDF.</p>
                    <form method="GET" action="index.php">
                        <input type="hidden" name="c" value="reportes">
                        <input type="hidden" name="a" value="produccion">
                        <div class="form-group">
                            <label>Mes de reporte:</label>
                            <input type="month" name="mes" class="form-control" required value="<?= date('Y-m') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-file-pdf mr-1"></i> Generar Reporte</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
