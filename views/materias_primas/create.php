<?php
$pageTitle  = 'Nueva Materia Prima';
$activeMenu = 'materias_primas';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-plus-circle mr-2" style="color:#4e73df"></i> Nueva Materia Prima</h1>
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
        <div class="card-header"><h3 class="card-title"><i class="fas fa-seedling mr-2"></i>Datos de la Materia Prima</h3></div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-tag mr-1 text-muted"></i> Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required placeholder="Ej: Harina de Trigo">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-ruler mr-1 text-muted"></i> Unidad de Medida <span class="text-danger">*</span></label>
                            <select name="unidad" class="form-control" required>
<<<<<<< HEAD
                                <option value="quintal">Quintal (1 qq = 50 kg)</option>
=======
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                                <option value="kg">Kilogramo (kg)</option>
                                <option value="lt">Litro (lt)</option>
                                <option value="unidad">Unidad</option>
                                <option value="g">Gramo (g)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-cubes mr-1 text-muted"></i> Stock Actual <span class="text-danger">*</span></label>
                            <input type="number" name="stock_actual" class="form-control" step="0.01" min="0" required value="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-level-down-alt mr-1 text-muted"></i> Stock Mínimo <span class="text-danger">*</span></label>
                            <input type="number" name="stock_minimo" class="form-control" step="0.01" min="0" required value="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label><i class="fas fa-dollar-sign mr-1 text-muted"></i> Precio Unitario (Bs) <span class="text-danger">*</span></label>
                            <input type="number" name="precio_unitario" class="form-control" step="0.01" min="0" required value="0">
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php?c=materias_primas&a=index" class="btn btn-secondary mr-2">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Guardar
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
