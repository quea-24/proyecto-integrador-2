<?php
$pageTitle  = 'Nueva Orden de Producción';
$activeMenu = 'produccion';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-plus-circle mr-2" style="color:#4e73df"></i> Nueva Orden de Producción</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=produccion&a=index" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>
<section class="content">
<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-8">

<?php if (!empty($error)): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-times-circle mr-2"></i><?= htmlspecialchars($error) ?>
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
<?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-industry mr-2"></i>Datos de la Orden</h3>
        </div>
        <div class="card-body">
            <div class="callout callout-info mb-4">
<<<<<<< HEAD
                <h5><i class="fas fa-info-circle mr-2"></i>Producción por Quintales (1 qq = 50 kg de Harina)</h5>
                Ingrese la cantidad de <strong>quintales de harina (50 kg c/u)</strong> a procesar. El sistema verificará y descontará las materias primas del inventario según la receta configurada.
=======
                <h5><i class="fas fa-info-circle mr-2"></i>Verificación automática</h5>
                El sistema verificará el stock de materias primas antes de crear la orden.
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
            </div>
            <form method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
<<<<<<< HEAD
                            <label><i class="fas fa-box-open mr-1 text-muted"></i> Producto / Variedad de Fideo <span class="text-danger">*</span></label>
                            <select name="producto_id" class="form-control" required>
                                <option value="">-- Seleccione un producto --</option>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (<?= $p['codigo'] ?> - <?= $p['unidad'] ?>)</option>
=======
                            <label><i class="fas fa-box-open mr-1 text-muted"></i> Producto a Fabricar <span class="text-danger">*</span></label>
                            <select name="producto_id" class="form-control" required>
                                <option value="">-- Seleccione un producto --</option>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (<?= $p['codigo'] ?>)</option>
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
<<<<<<< HEAD
                            <label><i class="fas fa-weight-hanging mr-1 text-primary"></i> Cantidad a Ingresar (Quintales - qq) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="cantidad_planificada" class="form-control font-weight-bold" step="0.01" min="0.1" required placeholder="Ej: 2.00 o 5.00">
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold bg-light">qq</span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Cantidad de quintales de harina a procesar (1 qq = 50 kg).</small>
=======
                            <label><i class="fas fa-weight mr-1 text-muted"></i> Cantidad Planificada (kg) <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_planificada" class="form-control" step="0.01" min="1" required placeholder="Ej: 100">
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-calendar mr-1 text-muted"></i> Fecha de Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-comment mr-1 text-muted"></i> Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="3" placeholder="Notas adicionales sobre la producción..."></textarea>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="index.php?c=produccion&a=index" class="btn btn-secondary mr-2">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-clipboard-check mr-1"></i> Crear Orden
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
