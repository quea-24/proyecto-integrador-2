<?php
$pageTitle  = 'Registrar Compra de Materia Prima';
$activeMenu = 'compras';
require_once __DIR__ . '/../layout/header.php';

$selProvId = (int)($_POST['proveedor_id'] ?? ($_GET['proveedor_id'] ?? 0));
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-cart-plus mr-2" style="color:#1cc88a"></i> Nueva Compra de Materia Prima</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=proveedores&a=create" class="btn btn-outline-primary mr-1">
                    <i class="fas fa-user-plus mr-1"></i> Nuevo Proveedor
                </a>
                <a href="index.php?c=compras&a=index" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<?php if (!empty($error)): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-times-circle mr-2"></i><?= htmlspecialchars($error) ?>
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
<?php endif; ?>

<form method="POST" id="formCompra">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-file-invoice mr-2"></i>Datos del Proveedor y Compra</h3>
            <span class="badge badge-light border font-weight-bold" style="font-size:.9rem;"><?= htmlspecialchars($numeroCompra) ?></span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Proveedor <span class="text-danger">*</span></label>
                        <select name="proveedor_id" class="form-control font-weight-bold" required>
                            <option value="">-- Seleccione un proveedor --</option>
                            <?php foreach ($proveedores as $pr): ?>
                                <option value="<?= (int)$pr['id'] ?>" <?= $selProvId === (int)$pr['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pr['nombre']) ?><?= !empty($pr['nit_ci']) ? ' (NIT/CI: ' . htmlspecialchars($pr['nit_ci']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Fecha de Compra <span class="text-danger">*</span></label>
                        <input type="date" name="fecha_compra" class="form-control font-weight-bold" required
                               value="<?= htmlspecialchars($_POST['fecha_compra'] ?? date('Y-m-d')) ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>N° Factura / Recibo</label>
                        <input type="text" name="numero_factura" class="form-control" placeholder="Ej: FAC-00142"
                               value="<?= htmlspecialchars($_POST['numero_factura'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="form-group mb-0">
                <label>Observaciones</label>
                <input type="text" name="observaciones" class="form-control" placeholder="Detalle adicional de la entrega o compra..."
                       value="<?= htmlspecialchars($_POST['observaciones'] ?? '') ?>">
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-seedling mr-2 text-success"></i>Materias Primas Compradas</h3>
            <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" id="btnAgregarFila">
                <i class="fas fa-plus mr-1"></i> Agregar Insumo
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
            <table class="table table-bordered mb-0" id="tablaItemsCompra">
                <thead>
                    <tr>
                        <th style="width:36%;">Materia Prima</th>
                        <th style="width:14%;">Unidad / Stock</th>
                        <th style="width:16%;">Cantidad Comprada</th>
                        <th style="width:16%;">Precio Unit. (Bs)</th>
                        <th style="width:13%;">Subtotal (Bs)</th>
                        <th style="width:5%;"></th>
                    </tr>
                </thead>
                <tbody id="tbodyItemsCompra"></tbody>
                <tfoot>
                    <tr class="bg-light">
                        <td colspan="4" class="text-right font-weight-bold" style="font-size:1.05rem;">TOTAL COMPRA:</td>
                        <td class="font-weight-bold text-success" style="font-size:1.1rem;">Bs <span id="totalCompraLbl">0.00</span></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <a href="index.php?c=compras&a=index" class="btn btn-secondary mr-2">Cancelar</a>
            <button type="submit" class="btn btn-success font-weight-bold">
                <i class="fas fa-save mr-1"></i> Registrar Compra e Ingresar Stock
            </button>
        </div>
    </div>
</form>

</div>
</section>

<script>
(function() {
    const materias = <?= json_encode(array_map(function($m) {
        return [
            'id'     => (int)$m['id'],
            'nombre' => $m['nombre'],
            'unidad' => $m['unidad'],
            'stock'  => (float)$m['stock_actual'],
            'precio' => (float)$m['precio_unitario'],
        ];
    }, $materias), JSON_UNESCAPED_UNICODE) ?>;

    const tbody = document.getElementById('tbodyItemsCompra');
    const totalLbl = document.getElementById('totalCompraLbl');

    function recalcular() {
        let total = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const cant = parseFloat(tr.querySelector('.inp-cant').value) || 0;
            const prec = parseFloat(tr.querySelector('.inp-prec').value) || 0;
            const sub  = cant * prec;
            tr.querySelector('.sub-lbl').textContent = sub.toFixed(2);
            total += sub;
        });
        totalLbl.textContent = total.toFixed(2);
    }

    function crearFila() {
        const tr = document.createElement('tr');
        let opts = '<option value="">-- Seleccione insumo --</option>';
        materias.forEach(m => {
            opts += `<option value="${m.id}" data-unidad="${m.unidad}" data-stock="${m.stock}" data-precio="${m.precio}">${m.nombre} (${m.unidad})</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="materia_prima_id[]" class="form-control sel-mp" required>${opts}</select>
            </td>
            <td class="align-middle text-muted info-mp">—</td>
            <td>
                <input type="number" name="cantidad[]" class="form-control font-weight-bold inp-cant" step="0.01" min="0.01" required placeholder="0.00">
            </td>
            <td>
                <input type="number" name="precio_unitario[]" class="form-control inp-prec" step="0.01" min="0" required value="0.00">
            </td>
            <td class="align-middle font-weight-bold text-primary">
                Bs <span class="sub-lbl">0.00</span>
            </td>
            <td class="align-middle text-center">
                <button type="button" class="btn btn-sm btn-outline-danger btn-quitar" title="Quitar fila"><i class="fas fa-trash"></i></button>
            </td>
        `;

        const sel  = tr.querySelector('.sel-mp');
        const info = tr.querySelector('.info-mp');
        const prec = tr.querySelector('.inp-prec');

        sel.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.value) {
                const un = opt.dataset.unidad;
                const st = parseFloat(opt.dataset.stock).toFixed(2);
                const pr = parseFloat(opt.dataset.precio).toFixed(2);
                info.innerHTML = `<span class="badge badge-secondary">${un}</span><small class="d-block">Stock: ${st}</small>`;
                prec.value = pr;
            } else {
                info.textContent = '—';
                prec.value = '0.00';
            }
            recalcular();
        });

        tr.querySelector('.inp-cant').addEventListener('input', recalcular);
        prec.addEventListener('input', recalcular);
        tr.querySelector('.btn-quitar').addEventListener('click', function() {
            if (tbody.querySelectorAll('tr').length > 1) {
                tr.remove();
                recalcular();
            }
        });

        tbody.appendChild(tr);
    }

    document.getElementById('btnAgregarFila').addEventListener('click', crearFila);
    crearFila();
})();
</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
