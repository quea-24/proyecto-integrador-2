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
    <div class="mt-2">
        <a href="index.php?c=inventario&a=registrar" class="btn btn-sm btn-light font-weight-bold text-danger">
            <i class="fas fa-plus-circle mr-1"></i> Ir a Registrar Entrada en Inventario
        </a>
    </div>
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
<?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-industry mr-2"></i>Datos de la Orden</h3>
        </div>
        <div class="card-body">
            <div class="callout callout-info mb-4">
                <h5><i class="fas fa-info-circle mr-2"></i>Producción por Quintales (1 qq = 50 kg de Harina)</h5>
                Ingrese la cantidad de <strong>quintales de harina (50 kg c/u)</strong> a procesar. El sistema verificará y descontará las materias primas del inventario según la receta configurada.
            </div>
            <form method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label><i class="fas fa-box-open mr-1 text-muted"></i> Producto / Variedad de Fideo <span class="text-danger">*</span></label>
                            <select name="producto_id" id="selectProducto" class="form-control" required>
                                <option value="">-- Seleccione un producto --</option>
                                <?php $selProd = (int)($_POST['producto_id'] ?? 0); ?>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= $selProd === (int)$p['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['nombre']) ?> (<?= $p['codigo'] ?> - <?= $p['unidad'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-weight-hanging mr-1 text-primary"></i> Cantidad a Ingresar (Quintales - qq) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="cantidad_planificada" id="inputQuintales" class="form-control font-weight-bold" step="0.01" min="0.1" required placeholder="Ej: 2.00 o 5.00" value="<?= htmlspecialchars($_POST['cantidad_planificada'] ?? '') ?>">
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold bg-light">qq</span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Cantidad de quintales de harina a procesar (1 qq = 50 kg).</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-calendar mr-1 text-muted"></i> Fecha de Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" class="form-control" required value="<?= htmlspecialchars($_POST['fecha_inicio'] ?? date('Y-m-d')) ?>">
                        </div>
                    </div>
                </div>

                <!-- Vista previa en tiempo real de insumos requeridos vs stock -->
                <div id="previewInsumos" class="mb-3" style="display:none;">
                    <div class="card card-outline card-secondary mb-0">
                        <div class="card-header py-2 d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold" style="font-size:.85rem;">
                                <i class="fas fa-flask mr-1 text-primary"></i> Verificación de Insumos en Almacén
                            </span>
                            <span id="maxQuintalesBadge" class="badge badge-info"></span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0" style="font-size:.83rem;">
                                <thead>
                                    <tr>
                                        <th>Materia Prima</th>
                                        <th>Por 1 qq</th>
                                        <th>Necesario</th>
                                        <th>Stock Actual</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody id="previewInsumosBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-comment mr-1 text-muted"></i> Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="3" placeholder="Notas adicionales sobre la producción..."><?= htmlspecialchars($_POST['observaciones'] ?? '') ?></textarea>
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
<script>
(function() {
    const formulasMap = <?= json_encode($formulasMap ?? [], JSON_UNESCAPED_UNICODE) ?>;
    const selProd = document.getElementById('selectProducto');
    const inpQQ   = document.getElementById('inputQuintales');
    const box     = document.getElementById('previewInsumos');
    const tbody   = document.getElementById('previewInsumosBody');
    const maxBadge = document.getElementById('maxQuintalesBadge');

    function actualizarPreview() {
        const prodId = selProd.value;
        const qq = parseFloat(inpQQ.value) || 0;
        const items = formulasMap[prodId] || [];

        if (!prodId || items.length === 0) {
            box.style.display = 'none';
            return;
        }

        let maxQQ = Infinity;
        let rowsHtml = '';

        items.forEach(item => {
            const porQQ = parseFloat(item.cantidad) || 0;
            const stock = parseFloat(item.stock_actual) || 0;
            const nec   = porQQ * qq;
            if (porQQ > 0) {
                maxQQ = Math.min(maxQQ, stock / porQQ);
            }
            const ok = qq <= 0 || stock >= nec;
            const badge = qq <= 0
                ? '<span class="badge badge-secondary">Ingrese qq</span>'
                : (ok
                    ? '<span class="badge badge-success">OK</span>'
                    : `<span class="badge badge-danger">Faltan ${(nec - stock).toFixed(2)} ${item.unidad}</span>`);

            rowsHtml += `
                <tr class="${ok ? '' : 'table-danger'}">
                    <td><strong>${item.mp_nombre}</strong></td>
                    <td>${porQQ.toFixed(2)} ${item.unidad}</td>
                    <td><strong>${nec.toFixed(2)} ${item.unidad}</strong></td>
                    <td>${stock.toFixed(2)} ${item.unidad}</td>
                    <td>${badge}</td>
                </tr>
            `;
        });

        tbody.innerHTML = rowsHtml;
        maxBadge.textContent = isFinite(maxQQ) ? `Máx. posible hoy: ${Math.floor(maxQQ * 100) / 100} qq` : '';
        box.style.display = 'block';
    }

    selProd.addEventListener('change', actualizarPreview);
    inpQQ.addEventListener('input', actualizarPreview);
    actualizarPreview();
})();
</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
