<?php
$pageTitle  = 'Nueva Orden de Carguío';
$activeMenu = 'carguio';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-truck-loading mr-2" style="color:#4e73df"></i> Registrar Orden de Carguío a Camión</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=carguio&a=index" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<?php if (!empty($error)): ?>
<div class="alert alert-danger alert-dismissible fade show shadow-sm">
    <i class="fas fa-exclamation-triangle mr-2"></i><?= htmlspecialchars($error) ?>
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
<?php endif; ?>

<form method="POST" id="formCarguio" action="index.php?c=carguio&a=create">
    <div class="row">
        <!-- DATOS DEL TRANSPORTE Y CONDUCTOR -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4" style="border-radius:12px;">
                <div class="card-header bg-primary text-white" style="border-radius:12px 12px 0 0;">
                    <h5 class="card-title mb-0 font-weight-bold">
                        <i class="fas fa-truck mr-2"></i> Datos del Camión y Chofer
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label><i class="fas fa-hashtag mr-1 text-muted"></i> N° de Orden</label>
                        <input type="text" class="form-control font-weight-bold bg-light" value="<?= htmlspecialchars($numeroOrden) ?>" readonly>
                        <small class="text-muted">Correlativo asignado automáticamente.</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-id-card mr-1 text-primary"></i> Nombre del Chofer / Conductor <span class="text-danger">*</span></label>
                        <input type="text" name="chofer" class="form-control" required placeholder="Ej: Juan Carlos Pérez Morales" autofocus>
                        <small class="text-muted">Nombre completo del chofer que retira la carga.</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-car mr-1 text-primary"></i> Placa del Vehículo / Camión <span class="text-danger">*</span></label>
                        <input type="text" name="placa" class="form-control text-uppercase font-weight-bold" required placeholder="Ej: 3482-LKR">
                        <small class="text-muted">Placa de control vehicular del camión.</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt mr-1 text-muted"></i> Fecha y Hora de Carguío <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="fecha_carguio" class="form-control" required value="<?= date('Y-m-d\TH:i') ?>">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt mr-1 text-muted"></i> Destino / Cliente</label>
                        <input type="text" name="destino" class="form-control" placeholder="Ej: Mercado Central, Distribuidora El Alto">
                    </div>

                    <div class="form-group mb-0">
                        <label><i class="fas fa-comment-alt mr-1 text-muted"></i> Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="3" placeholder="Notas sobre el estado del camión, precintos, etc..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCTOS TERMINADOS A CARGAR -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4" style="border-radius:12px;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0 font-weight-bold">
                        <i class="fas fa-boxes mr-2 text-primary"></i> Producto Terminado a Cargar
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAgregarFila">
                        <i class="fas fa-plus mr-1"></i> Agregar Otro Producto
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0" id="tablaDetalles">
                            <thead class="bg-light">
                                <tr>
                                    <th style="min-width: 240px;">Producto Terminado <span class="text-danger">*</span></th>
                                    <th style="width: 130px;">Stock Actual</th>
                                    <th style="width: 150px;">Cantidad a Cargar <span class="text-danger">*</span></th>
                                    <th style="width: 140px;">Precio Unit. (Bs) <span class="text-danger">*</span></th>
                                    <th style="width: 140px;">Subtotal (Bs)</th>
                                    <th style="width: 50px;" class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody id="filasCarguio">
                                <!-- Fila 1 inicial -->
                                <tr class="fila-producto">
                                    <td>
                                        <select name="producto_id[]" class="form-control select-producto" required onchange="onProductoChange(this)">
                                            <option value="">-- Seleccionar Producto --</option>
                                            <?php foreach ($productos as $p): ?>
                                                <option value="<?= $p['id'] ?>" 
                                                        data-precio="<?= $p['precio_venta'] ?>" 
                                                        data-stock="<?= $p['stock_actual'] ?>" 
                                                        data-unidad="<?= htmlspecialchars($p['unidad']) ?>">
                                                    <?= htmlspecialchars($p['nombre']) ?> (<?= $p['codigo'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <span class="stock-badge badge badge-secondary py-2 px-2 d-block text-center font-weight-bold">—</span>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="cantidad[]" class="form-control font-weight-bold input-cantidad" step="0.01" min="0.01" required placeholder="0" oninput="calcularFila(this)">
                                            <div class="input-group-append">
                                                <span class="input-group-text unidad-text">Und</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Bs</span>
                                            </div>
                                            <input type="number" name="precio_unitario[]" class="form-control font-weight-bold input-precio" step="0.01" min="0" required placeholder="0.00" oninput="calcularFila(this)">
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm font-weight-bold text-success subtotal-input bg-light" value="0.00" readonly>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFila(this)" title="Quitar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="2" class="text-right">TOTALES DEL CARGUÍO:</td>
                                    <td>
                                        <span class="text-primary h6 font-weight-bold mb-0" id="totalBultosLabel">0.00</span>
                                        <small class="text-muted">bolsas</small>
                                    </td>
                                    <td class="text-right">Total Bs:</td>
                                    <td>
                                        <span class="text-success h5 font-weight-bold mb-0" id="totalMontoLabel">Bs 0.00</span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted small">
                        <i class="fas fa-info-circle mr-1"></i> El sistema descontará automáticamente la cantidad cargada del inventario de productos terminados.
                    </span>
                    <div>
                        <a href="index.php?c=carguio&a=index" class="btn btn-secondary mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm" id="btnGuardar">
                            <i class="fas fa-check-circle mr-1"></i> Generar Orden de Carga
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

</div>
</section>

<!-- Template oculto de fila para duplicar dinámicamente -->
<template id="plantillaFila">
    <tr class="fila-producto">
        <td>
            <select name="producto_id[]" class="form-control select-producto" required onchange="onProductoChange(this)">
                <option value="">-- Seleccionar Producto --</option>
                <?php foreach ($productos as $p): ?>
                    <option value="<?= $p['id'] ?>" 
                            data-precio="<?= $p['precio_venta'] ?>" 
                            data-stock="<?= $p['stock_actual'] ?>" 
                            data-unidad="<?= htmlspecialchars($p['unidad']) ?>">
                        <?= htmlspecialchars($p['nombre']) ?> (<?= $p['codigo'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <span class="stock-badge badge badge-secondary py-2 px-2 d-block text-center font-weight-bold">—</span>
        </td>
        <td>
            <div class="input-group input-group-sm">
                <input type="number" name="cantidad[]" class="form-control font-weight-bold input-cantidad" step="0.01" min="0.01" required placeholder="0" oninput="calcularFila(this)">
                <div class="input-group-append">
                    <span class="input-group-text unidad-text">Und</span>
                </div>
            </div>
        </td>
        <td>
            <div class="input-group input-group-sm">
                <div class="input-group-prepend">
                    <span class="input-group-text">Bs</span>
                </div>
                <input type="number" name="precio_unitario[]" class="form-control font-weight-bold input-precio" step="0.01" min="0" required placeholder="0.00" oninput="calcularFila(this)">
            </div>
        </td>
        <td>
            <input type="text" class="form-control form-control-sm font-weight-bold text-success subtotal-input bg-light" value="0.00" readonly>
        </td>
        <td class="text-center align-middle">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFila(this)" title="Quitar">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

<script>
function onProductoChange(selectEl) {
    const row = selectEl.closest('tr');
    const opt = selectEl.options[selectEl.selectedIndex];
    const stockBadge = row.querySelector('.stock-badge');
    const precioInput = row.querySelector('.input-precio');
    const unidadText = row.querySelector('.unidad-text');
    const cantidadInput = row.querySelector('.input-cantidad');

    if (opt && opt.value) {
        const precio = parseFloat(opt.dataset.precio || 0);
        const stock  = parseFloat(opt.dataset.stock || 0);
        const unidad = opt.dataset.unidad || 'Und';

        stockBadge.textContent = stock.toFixed(1) + ' ' + unidad;
        stockBadge.className = 'stock-badge badge py-2 px-2 d-block text-center font-weight-bold ' + 
                               (stock <= 0 ? 'badge-danger' : (stock < 50 ? 'badge-warning' : 'badge-success'));
        
        precioInput.value = precio.toFixed(2);
        unidadText.textContent = unidad;
        cantidadInput.setAttribute('max', stock);
    } else {
        stockBadge.textContent = '—';
        stockBadge.className = 'stock-badge badge badge-secondary py-2 px-2 d-block text-center font-weight-bold';
        precioInput.value = '';
        unidadText.textContent = 'Und';
        cantidadInput.removeAttribute('max');
    }
    calcularFila(selectEl);
}

function calcularFila(elem) {
    const row = elem.closest('tr');
    const cant = parseFloat(row.querySelector('.input-cantidad').value || 0);
    const prec = parseFloat(row.querySelector('.input-precio').value || 0);
    const subtotal = cant * prec;
    row.querySelector('.subtotal-input').value = subtotal.toFixed(2);
    calcularTotales();
}

function calcularTotales() {
    let totalBultos = 0;
    let totalMonto  = 0;

    document.querySelectorAll('.fila-producto').forEach(row => {
        const cant = parseFloat(row.querySelector('.input-cantidad').value || 0);
        const prec = parseFloat(row.querySelector('.input-precio').value || 0);
        totalBultos += cant;
        totalMonto  += (cant * prec);
    });

    document.getElementById('totalBultosLabel').textContent = totalBultos.toFixed(2);
    document.getElementById('totalMontoLabel').textContent = 'Bs ' + totalMonto.toFixed(2);
}

function eliminarFila(btn) {
    const filas = document.querySelectorAll('.fila-producto');
    if (filas.length <= 1) {
        alert('Debe conservar al menos un producto en la orden de carguío.');
        return;
    }
    btn.closest('tr').remove();
    calcularTotales();
}

document.getElementById('btnAgregarFila').addEventListener('click', function() {
    const tpl = document.getElementById('plantillaFila');
    const clone = tpl.content.cloneNode(true);
    document.getElementById('filasCarguio').appendChild(clone);
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

