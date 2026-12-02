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
        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Reporte de Compras a Proveedores (PDF / Excel)</h3>
                </div>
                <div class="card-body">
                    <p>Consulta el ingreso de materias primas compradas por proveedor y rango de fechas, listo para imprimir o exportar a Excel.</p>
                    <form method="GET" action="index.php">
                        <input type="hidden" name="c" value="reportes">
                        <input type="hidden" name="a" value="compras">
                        <div class="form-row">
                            <div class="form-group col-6">
                                <label>Desde:</label>
                                <input type="date" name="desde" class="form-control" required value="<?= date('Y-m-01') ?>">
                            </div>
                            <div class="form-group col-6">
                                <label>Hasta:</label>
                                <input type="date" name="hasta" class="form-control" required value="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Proveedor (opcional):</label>
                            <select name="proveedor_id" class="form-control">
                                <option value="">-- Todos los proveedores --</option>
                                <?php foreach ($proveedores ?? [] as $pr): ?>
                                    <option value="<?= (int)$pr['id'] ?>"><?= htmlspecialchars($pr['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-file-invoice-dollar mr-1"></i> Generar Reporte de Compras</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
