<?php
$pageTitle  = 'Registrar Movimiento';
$activeMenu = 'inventario';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-exchange-alt mr-2" style="color:#4e73df"></i> Registrar Movimiento</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=inventario&a=index" class="btn btn-secondary">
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
        <div class="card-header"><h3 class="card-title"><i class="fas fa-clipboard mr-2"></i>Datos del Movimiento</h3></div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tipo de Item <span class="text-danger">*</span></label>
                            <select name="tipo_item" class="form-control" required id="tipoItem" onchange="actualizarItems()">
                                <option value="materia_prima">Materia Prima</option>
                                <option value="producto">Producto Terminado</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Item <span class="text-danger">*</span></label>
                            <select name="item_id" class="form-control" required id="selectItem">
                                <optgroup label="Materias Primas" id="grupoMP">
                                    <?php foreach ($mps as $m): ?>
                                        <option value="<?= $m['id'] ?>" data-tipo="materia_prima">
<<<<<<< HEAD
                                            <?= htmlspecialchars($m['nombre']) ?> (Stock: <?= $m['stock_actual'] ?> <?= $m['unidad'] === 'quintal' ? 'qq (50kg)' : $m['unidad'] ?>)
=======
                                            <?= htmlspecialchars($m['nombre']) ?> (Stock: <?= $m['stock_actual'] ?> <?= $m['unidad'] ?>)
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="Productos Terminados" id="grupoProd" style="display:none">
                                    <?php foreach ($productos as $p): ?>
                                        <option value="<?= $p['id'] ?>" data-tipo="producto">
<<<<<<< HEAD
                                            <?= htmlspecialchars($p['nombre']) ?> (Stock: <?= $p['stock_actual'] ?> bolsas)
=======
                                            <?= htmlspecialchars($p['nombre']) ?> (Stock: <?= $p['stock_actual'] ?>)
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tipo de Movimiento <span class="text-danger">*</span></label>
                            <select name="tipo_movimiento" class="form-control" required>
                                <option value="entrada">⬆ Entrada (compra / recepción)</option>
                                <option value="salida">⬇ Salida (consumo / despacho)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Cantidad <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad" class="form-control" step="0.01" min="0.01" required placeholder="0.00">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Motivo <span class="text-danger">*</span></label>
                            <select name="motivo" class="form-control" required>
                                <option value="compra">Compra a proveedor</option>
                                <option value="ajuste">Ajuste de inventario</option>
                                <option value="venta">Venta a cliente</option>
                                <option value="devolucion">Devolución</option>
                                <option value="merma">Merma / pérdida</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="2" placeholder="Notas adicionales..."></textarea>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="index.php?c=inventario&a=index" class="btn btn-secondary mr-2">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Registrar Movimiento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
</section>
<script>
function actualizarItems() {
    const tipo = document.getElementById('tipoItem').value;
    const select = document.getElementById('selectItem');
    const grupoMP = document.getElementById('grupoMP');
    const grupoProd = document.getElementById('grupoProd');

    // Mostrar/ocultar optgroups
    grupoMP.style.display   = tipo === 'materia_prima' ? '' : 'none';
    grupoProd.style.display  = tipo === 'producto'      ? '' : 'none';

    // Deshabilitar opciones del grupo oculto para que no sean seleccionables
    grupoMP.querySelectorAll('option').forEach(o => o.disabled = tipo !== 'materia_prima');
    grupoProd.querySelectorAll('option').forEach(o => o.disabled = tipo !== 'producto');

    // Seleccionar la primera opción visible
    const visibleOptions = select.querySelectorAll('option:not([disabled])');
    if (visibleOptions.length > 0) {
        select.value = visibleOptions[0].value;
    }
}
// Ejecutar al cargar para estado inicial correcto
document.addEventListener('DOMContentLoaded', actualizarItems);
</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
