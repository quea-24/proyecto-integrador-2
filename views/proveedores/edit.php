<?php
$pageTitle  = 'Editar Proveedor';
$activeMenu = 'proveedores';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-edit mr-2" style="color:#4e73df"></i> Editar Proveedor</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=proveedores&a=index" class="btn btn-secondary">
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
        <div class="card-header"><h3 class="card-title"><i class="fas fa-truck mr-2"></i><?= htmlspecialchars($proveedor['nombre']) ?></h3></div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Nombre / Razón Social <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?= htmlspecialchars($proveedor['nombre']) ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>NIT / CI</label>
                            <input type="text" name="nit_ci" class="form-control"
                                   value="<?= htmlspecialchars($proveedor['nit_ci'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Teléfono / Celular</label>
                            <input type="text" name="telefono" class="form-control"
                                   value="<?= htmlspecialchars($proveedor['telefono'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control"
                                   value="<?= htmlspecialchars($proveedor['correo'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Persona de Contacto</label>
                            <input type="text" name="contacto" class="form-control"
                                   value="<?= htmlspecialchars($proveedor['contacto'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" name="direccion" class="form-control"
                           value="<?= htmlspecialchars($proveedor['direccion'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Observaciones / Rubro</label>
                    <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($proveedor['observaciones'] ?? '') ?></textarea>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="index.php?c=proveedores&a=index" class="btn btn-secondary mr-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Actualizar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
