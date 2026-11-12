<?php
$pageTitle  = 'Editar Materia Prima';
$activeMenu = 'materias_primas';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-edit mr-2" style="color:#4e73df"></i> Editar Materia Prima</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=materias_primas&a=index" class="btn btn-secondary">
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
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-seedling mr-2"></i><?= htmlspecialchars($mp['nombre']) ?></h3></div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($mp['nombre']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Unidad de Medida <span class="text-danger">*</span></label>
                            <select name="unidad" class="form-control">
<<<<<<< HEAD
                                <?php foreach(['quintal','kg','lt','unidad','g'] as $u): ?>
                                    <option value="<?= $u ?>" <?= $mp['unidad']===$u?'selected':'' ?>><?= $u === 'quintal' ? 'quintal (50 kg)' : $u ?></option>
=======
                                <?php foreach(['kg','lt','unidad','g'] as $u): ?>
                                    <option value="<?= $u ?>" <?= $mp['unidad']===$u?'selected':'' ?>><?= $u ?></option>
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Stock Actual <span class="text-danger">*</span></label>
                            <input type="number" name="stock_actual" class="form-control" step="0.01" min="0" value="<?= $mp['stock_actual'] ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Stock Mínimo <span class="text-danger">*</span></label>
                            <input type="number" name="stock_minimo" class="form-control" step="0.01" min="0" value="<?= $mp['stock_minimo'] ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Precio Unitario (Bs) <span class="text-danger">*</span></label>
                            <input type="number" name="precio_unitario" class="form-control" step="0.01" min="0" value="<?= $mp['precio_unitario'] ?>">
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="index.php?c=materias_primas&a=index" class="btn btn-secondary mr-2">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Actualizar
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
