<?php
$pageTitle  = 'Editar Producto';
$activeMenu = 'productos';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-edit mr-2" style="color:#4e73df"></i> Editar Producto</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=productos&a=index" class="btn btn-secondary">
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
        <div class="card-header"><h3 class="card-title"><i class="fas fa-box-open mr-2"></i><?= htmlspecialchars($producto['nombre']) ?></h3></div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-barcode mr-1 text-muted"></i> Código</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($producto['codigo']) ?>" disabled>
                            <small class="form-text text-muted">El código no se puede modificar.</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-tag mr-1 text-muted"></i> Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?= htmlspecialchars($producto['nombre']) ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-ruler mr-1 text-muted"></i> Unidad <span class="text-danger">*</span></label>
                            <select name="unidad" class="form-control" required>
<<<<<<< HEAD
                                <?php foreach(['bolsa','kg','unidad'] as $u): ?>
                                    <option value="<?= $u ?>" <?= $producto['unidad']===$u?'selected':'' ?>><?= $u === 'bolsa' ? 'Bolsa de Fideo (bolsa)' : $u ?></option>
=======
                                <?php foreach(['bolsa','caja','kg','unidad'] as $u): ?>
                                    <option value="<?= $u ?>" <?= $producto['unidad']===$u?'selected':'' ?>><?= $u ?></option>
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-align-left mr-1 text-muted"></i> Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-dollar-sign mr-1 text-muted"></i> Precio Venta (Bs) <span class="text-danger">*</span></label>
                            <input type="number" name="precio_venta" class="form-control" step="0.01" min="0" required
                                   value="<?= $producto['precio_venta'] ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-cubes mr-1 text-muted"></i> Stock Actual</label>
                            <input type="number" class="form-control" value="<?= $producto['stock_actual'] ?>" disabled>
                            <small class="form-text text-muted">Se modifica vía producción/inventario.</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-level-down-alt mr-1 text-muted"></i> Stock Mínimo</label>
                            <input type="number" name="stock_minimo" class="form-control" step="0.01" min="0"
                                   value="<?= $producto['stock_minimo'] ?>">
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="index.php?c=productos&a=index" class="btn btn-secondary mr-2">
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
