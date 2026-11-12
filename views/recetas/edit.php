<?php
$pageTitle  = 'Modificar Receta - ' . htmlspecialchars($producto['nombre']);
$activeMenu = 'recetas';
require_once __DIR__ . '/../layout/header.php';

$totalCostoReceta = 0;
foreach ($ingredientes as $ing) {
    $totalCostoReceta += (float)($ing['subtotal_costo'] ?? 0);
}

// Determinación del gramaje y rendimiento en bolsas por cada quintal (50 kg de harina)
$pesoBolsaKg = 0.500; // Por defecto 500g (0.5 kg)
$nombreUpper = strtoupper($producto['nombre'] . ' ' . $producto['codigo']);

if (strpos($nombreUpper, '11.34') !== false) {
    $pesoBolsaKg = 11.340;
} elseif (strpos($nombreUpper, '1KG') !== false || strpos($nombreUpper, '1 KG') !== false) {
    $pesoBolsaKg = 1.000;
} elseif (strpos($nombreUpper, '400G') !== false || strpos($nombreUpper, '400') !== false) {
    $pesoBolsaKg = 0.400;
} elseif (strpos($nombreUpper, '250G') !== false || strpos($nombreUpper, '250') !== false) {
    $pesoBolsaKg = 0.250;
} elseif (strpos($nombreUpper, '500G') !== false || strpos($nombreUpper, '500') !== false) {
    $pesoBolsaKg = 0.500;
}

// 1 Quintal = 50 kg de Harina
$bolsasPorQuintal = ($pesoBolsaKg > 0) ? round(50.0 / $pesoBolsaKg, 1) : 100;
$costoPorBolsa    = ($bolsasPorQuintal > 0) ? ($totalCostoReceta / $bolsasPorQuintal) : 0;
$precioVentaBolsa = (float)$producto['precio_venta'];
$margenBolsa      = $precioVentaBolsa - $costoPorBolsa;
$margenPct        = ($precioVentaBolsa > 0) ? ($margenBolsa / $precioVentaBolsa * 100) : 0;
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-7">
                <h1 class="m-0">
                    <i class="fas fa-mortar-pestle mr-2 text-primary"></i> 
                    Receta de: <span class="text-primary"><?= htmlspecialchars($producto['nombre']) ?></span>
                </h1>
            </div>
            <div class="col-sm-5 text-right">
                <a href="index.php?c=recetas&a=index" class="btn btn-secondary mr-2">
                    <i class="fas fa-arrow-left mr-1"></i> Volver a Recetas
                </a>
                <a href="index.php?c=produccion&a=create" class="btn btn-success shadow-sm">
                    <i class="fas fa-industry mr-1"></i> Producir este Fideo
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<?php if (!empty($error)): ?>
<div class="alert alert-danger alert-dismissible fade show shadow-sm">
    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
<?php endif; ?>

<!-- ── BANNER DESTACADO DE QUINTAL = 50 KG ── -->
<div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #1a1a2e 0%, #2b3a67 100%); border-radius: 12px; color: #fff;">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div class="d-flex align-items-center mb-2 mb-md-0">
                <div class="mr-3" style="width: 52px; height: 52px; background: rgba(78,115,223,0.3); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; color: #60a5fa;">
                    <i class="fas fa-weight-hanging"></i>
                </div>
                <div>
                    <h5 class="mb-1 font-weight-bold" style="letter-spacing: .3px;">
                        Norma de Formulación: 1 Quintal (qq) = 50 kg de Harina
                    </h5>
                    <p class="mb-0 text-light" style="font-size: .88rem; opacity: .9;">
                        Cada quintal de harina ingresado a la amasadora contiene exactamente <strong>50 kg</strong>. 
                        Con esta base de 50 kg, esta receta rinde aproximadamente 
                        <strong class="text-warning font-weight-bold" style="font-size: 1rem;"><?= number_format($bolsasPorQuintal, 1) ?> bolsas de fideo</strong>.
                    </p>
                </div>
            </div>
            <div class="text-md-right mt-2 mt-md-0">
                <span class="badge badge-warning text-dark px-3 py-2 font-weight-bold" style="font-size: .95rem; border-radius: 8px;">
                    <i class="fas fa-box mr-1"></i> Rinde: <?= number_format($bolsasPorQuintal, 0) ?> bolsas / qq
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ── TARJETAS DE RESUMEN DEL PRODUCTO, COSTO Y RENDIMIENTO ── -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box bg-white shadow-sm" style="border-radius:12px;">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-box-open"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Variedad / Código</span>
                <span class="info-box-number" style="font-size:1.05rem;"><?= htmlspecialchars($producto['codigo']) ?></span>
                <small class="text-muted font-weight-bold">Presentación: Bolsa <?= ($pesoBolsaKg >= 1) ? ($pesoBolsaKg . ' kg') : (($pesoBolsaKg * 1000) . ' g') ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box bg-white shadow-sm" style="border-radius:12px; border-left: 3px solid #17a2b8;">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cubes"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Rendimiento por qq (50kg)</span>
                <span class="info-box-number text-info" style="font-size:1.35rem;" id="rendimientoBolsasVal"><?= number_format($bolsasPorQuintal, 1) ?></span>
                <small class="text-muted">Bolsas de fideo obtenidas</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box bg-white shadow-sm" style="border-radius:12px; border-left: 3px solid #ffc107;">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-coins text-dark"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Costo MP / Quintal (50kg)</span>
                <span class="info-box-number text-dark" style="font-size:1.35rem;" id="costoQqCard">Bs <?= number_format($totalCostoReceta, 2) ?></span>
                <small class="text-muted">Por los 50 kg de harina</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box bg-white shadow-sm" style="border-radius:12px; border-left: 3px solid #28a745;">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-tags"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Costo MP por Bolsa</span>
                <span class="info-box-number text-success" style="font-size:1.35rem;" id="costoBolsaCard">Bs <?= number_format($costoPorBolsa, 2) ?></span>
                <small class="text-success font-weight-bold" id="margenBolsaCard">
                    Margen: Bs <?= number_format($margenBolsa, 2) ?> (<?= number_format($margenPct, 0) ?>%)
                </small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- COLUMNA PRINCIPAL: TABLA DE INGREDIENTES Y MODIFICACIÓN -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0" style="border-radius:12px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3" style="border-radius:12px 12px 0 0;">
                <div>
                    <h3 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-utensils mr-2 text-primary"></i> Ingredientes de la Receta (por cada Quintal = 50 kg de Harina)
                    </h3>
                </div>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-info" onclick="cargarValoresEstandar50kg()" title="Cargar proporciones estándar recomendadas para 50 kg">
                        <i class="fas fa-magic mr-1"></i> Cargar Estándar (50 kg)
                    </button>
                </div>
            </div>
            
            <form method="POST" action="index.php?c=recetas&a=edit&producto_id=<?= $producto['id'] ?>">
                <input type="hidden" name="action" value="actualizar_cantidades">
                <div class="card-body p-0">
                    <?php if (empty($ingredientes)): ?>
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-mortar-pestle fa-3x mb-3 text-secondary" style="opacity:.4;"></i>
                            <h5>No hay ingredientes asignados a esta receta</h5>
                            <p class="text-muted mb-0">Utilice el panel de la derecha para agregar los ingredientes necesarios (Harina de Trigo, Sal, Agua, Huevos, Colorante, etc.).</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tablaIngredientes">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Ingrediente / Materia Prima</th>
                                        <th>Stock en Almacén</th>
                                        <th style="width: 220px;">Cantidad requerida por qq (50kg)</th>
                                        <th>Precio Unit.</th>
                                        <th>Subtotal (Bs)</th>
                                        <th class="text-center" style="width: 70px;">Quitar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ingredientes as $ing): ?>
                                        <?php 
                                            $esHarina = (stripos($ing['mp_nombre'], 'Harina') !== false); 
                                        ?>
                                        <tr style="<?= $esHarina ? 'background: rgba(78, 115, 223, 0.04);' : '' ?>">
                                            <td>
                                                <strong class="text-dark"><?= htmlspecialchars($ing['mp_nombre']) ?></strong>
                                                <?php if ($esHarina): ?>
                                                    <span class="badge badge-primary ml-1 font-weight-bold" title="1 quintal equivale a 50 kg de harina">
                                                        <i class="fas fa-weight-hanging mr-1"></i> 1 qq = 50 kg
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary ml-1"><?= htmlspecialchars($ing['mp_unidad']) ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="<?= $ing['mp_stock'] <= 0 ? 'text-danger font-weight-bold' : 'text-muted' ?>">
                                                    <?= number_format($ing['mp_stock'], 2) ?> <?= htmlspecialchars($ing['mp_unidad']) ?>
                                                </span>
                                                <?php if ($esHarina): ?>
                                                    <small class="d-block text-muted font-weight-bold">
                                                        (= <?= number_format($ing['mp_stock'] * 50, 1) ?> kg)
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" 
                                                           name="cantidades[<?= $ing['formula_id'] ?>]" 
                                                           class="form-control font-weight-bold input-cantidad" 
                                                           step="0.0001" 
                                                           min="0.0001" 
                                                           value="<?= htmlspecialchars($ing['cantidad']) ?>" 
                                                           data-precio="<?= $ing['mp_precio'] ?>"
                                                           data-es-harina="<?= $esHarina ? '1' : '0' ?>"
                                                           data-mp-nombre="<?= htmlspecialchars(strtolower($ing['mp_nombre'])) ?>"
                                                           required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-white font-weight-bold">
                                                            <?= $esHarina ? 'qq (50kg)' : htmlspecialchars($ing['mp_unidad']) ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <?php if ($esHarina): ?>
                                                    <small class="text-primary font-weight-bold d-block mt-1">
                                                        <i class="fas fa-info-circle mr-1"></i> 1 qq = 50 kg de harina
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>Bs <?= number_format($ing['mp_precio'], 2) ?></td>
                                            <td>
                                                <strong class="text-primary subtotal-val" style="font-size:.95rem;">
                                                    Bs <?= number_format($ing['subtotal_costo'], 2) ?>
                                                </strong>
                                            </td>
                                            <td class="text-center">
                                                <a href="index.php?c=recetas&a=eliminarIngrediente&formula_id=<?= $ing['formula_id'] ?>&producto_id=<?= $producto['id'] ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('¿Está seguro de quitar <?= htmlspecialchars(addslashes($ing['mp_nombre'])) ?> de la receta?')"
                                                   title="Eliminar este ingrediente de la receta">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="4" class="text-right text-uppercase" style="font-size:.85rem;">
                                            Costo Total de Materia Prima por Quintal (50 kg de Harina):
                                        </td>
                                        <td colspan="2">
                                            <span class="text-success h5 font-weight-bold mb-0" id="totalCostoLabel">
                                                Bs <?= number_format($totalCostoReceta, 2) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-right text-uppercase" style="font-size:.85rem;">
                                            Costo Estimado de Materia Prima por Bolsa de Fideo (<?= number_format($bolsasPorQuintal, 1) ?> bolsas):
                                        </td>
                                        <td colspan="2">
                                            <span class="text-primary h6 font-weight-bold mb-0" id="costoPorBolsaFoot">
                                                Bs <?= number_format($costoPorBolsa, 2) ?> / bolsa
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($ingredientes)): ?>
                <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3" style="border-radius:0 0 12px 12px;">
                    <span class="text-muted small">
                        <i class="fas fa-info-circle mr-1 text-primary"></i> Modifique las cantidades requeridas para 1 quintal (50 kg) y presione <strong>Guardar Cambios</strong>.
                    </span>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Guardar Cambios en la Receta
                    </button>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- COLUMNA LATERAL: AGREGAR INGREDIENTE Y GUÍA 50 KG -->
    <div class="col-lg-4">
        <!-- AGREGAR NUEVO INGREDIENTE -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius:12px;">
            <div class="card-header bg-primary text-white py-3" style="border-radius:12px 12px 0 0;">
                <h5 class="card-title mb-0 font-weight-bold" style="font-size:1rem;">
                    <i class="fas fa-plus-circle mr-2"></i> Agregar Ingrediente a la Receta
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($materiasDisponibles)): ?>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-check-circle mr-1"></i> Todas las materias primas del catálogo ya forman parte de esta receta.
                    </div>
                <?php else: ?>
                    <form method="POST" action="index.php?c=recetas&a=agregarIngrediente">
                        <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">

                        <div class="form-group">
                            <label><i class="fas fa-seedling mr-1 text-muted"></i> Seleccionar Materia Prima <span class="text-danger">*</span></label>
                            <select name="materia_prima_id" id="selectMp" class="form-control" required onchange="actualizarUnidadMp()">
                                <option value="">-- Seleccionar --</option>
                                <?php foreach ($materiasDisponibles as $mp): ?>
                                    <option value="<?= $mp['id'] ?>" 
                                            data-unidad="<?= htmlspecialchars($mp['unidad']) ?>" 
                                            data-stock="<?= $mp['stock_actual'] ?>" 
                                            data-precio="<?= $mp['precio_unitario'] ?>"
                                            data-nombre="<?= htmlspecialchars($mp['nombre']) ?>">
                                        <?= htmlspecialchars($mp['nombre']) ?> 
                                        (Stock: <?= number_format($mp['stock_actual'], 2) ?> <?= $mp['unidad'] === 'quintal' ? 'qq (50kg)' : $mp['unidad'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-balance-scale mr-1 text-muted"></i> Cantidad para 1 Quintal (50 kg) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="cantidad" class="form-control font-weight-bold" step="0.0001" min="0.0001" required placeholder="Ej: 1.0000 o 25.0000">
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold" id="badgeUnidadMp">Unidad</span>
                                </div>
                            </div>
                            <small class="form-text text-muted" id="ayudaUnidadMp">
                                Cantidad de este ingrediente por cada quintal (50 kg de harina).
                            </small>
                        </div>

                        <button type="submit" class="btn btn-success btn-block shadow-sm">
                            <i class="fas fa-plus mr-1"></i> Agregar a la Receta
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- GUÍA DE EQUIVALENCIAS Y RENDIMIENTOS (1 QQ = 50 KG) -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius:12px;">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="card-title mb-0 font-weight-bold text-dark">
                    <i class="fas fa-calculator text-warning mr-2"></i> Rendimiento por Quintal (50 kg)
                </h6>
            </div>
            <div class="card-body p-3" style="font-size: .86rem;">
                <p class="text-muted mb-2">
                    En base a <strong>1 quintal de harina (50 kg)</strong>, la fábrica obtiene los siguientes rendimientos en <strong>bolsas de fideo</strong>:
                </p>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="fas fa-box text-primary mr-1"></i> Fideo 500g:</span>
                        <strong class="badge badge-primary px-2 py-1 font-weight-bold">100 bolsas / qq</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="fas fa-box text-info mr-1"></i> Tallarín 1kg:</span>
                        <strong class="badge badge-info px-2 py-1 font-weight-bold">50 bolsas / qq</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="fas fa-box text-warning mr-1"></i> Fideo Corbata 400g:</span>
                        <strong class="badge badge-warning px-2 py-1 font-weight-bold">125 bolsas / qq</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="fas fa-box text-secondary mr-1"></i> Fideo Letras 250g:</span>
                        <strong class="badge badge-secondary px-2 py-1 font-weight-bold">200 bolsas / qq</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="fas fa-box text-success mr-1"></i> Bolsa Fideo 11.34kg:</span>
                        <strong class="badge badge-success px-2 py-1 font-weight-bold">4.4 bolsas / qq</strong>
                    </li>
                </ul>

                <div class="alert alert-light border mb-0 p-2" style="font-size: .78rem;">
                    <strong>Fórmula de Costo:</strong><br>
                    Costo por Bolsa = Costo Total MP (qq) / Rendimiento (bolsas).
                </div>
            </div>
        </div>

    </div>
</div>

</div>
</section>

<script>
const bolsasPorQq = <?= json_encode($bolsasPorQuintal) ?>;
const precioVenta = <?= json_encode($precioVentaBolsa) ?>;

function actualizarUnidadMp() {
    const sel = document.getElementById('selectMp');
    const opt = sel.options[sel.selectedIndex];
    const badge = document.getElementById('badgeUnidadMp');
    const ayuda = document.getElementById('ayudaUnidadMp');

    if (opt && opt.dataset.unidad) {
        if (opt.dataset.unidad === 'quintal') {
            badge.textContent = 'qq (50kg)';
            ayuda.textContent = '1 quintal equivale exactamente a 50 kg de harina.';
        } else {
            badge.textContent = opt.dataset.unidad;
            ayuda.textContent = 'Cantidad requerida para procesar 1 quintal (50 kg de harina).';
        }
    } else {
        badge.textContent = 'Unidad';
    }
}

// Recalcular subtotales, costo por quintal y costo por bolsa en tiempo real
function recalcularTodo() {
    let totalCostoQq = 0;

    document.querySelectorAll('.input-cantidad').forEach(inp => {
        const row = inp.closest('tr');
        const precio = parseFloat(inp.dataset.precio || 0);
        const cant = parseFloat(inp.value || 0);
        const subtotal = cant * precio;
        totalCostoQq += subtotal;

        const subtotalEl = row.querySelector('.subtotal-val');
        if (subtotalEl) {
            subtotalEl.textContent = 'Bs ' + subtotal.toFixed(2);
        }
    });

    const totalLabel = document.getElementById('totalCostoLabel');
    if (totalLabel) totalLabel.textContent = 'Bs ' + totalCostoQq.toFixed(2);

    const costoQqCard = document.getElementById('costoQqCard');
    if (costoQqCard) costoQqCard.textContent = 'Bs ' + totalCostoQq.toFixed(2);

    const costoPorBolsa = (bolsasPorQq > 0) ? (totalCostoQq / bolsasPorQq) : 0;
    const costoBolsaCard = document.getElementById('costoBolsaCard');
    if (costoBolsaCard) costoBolsaCard.textContent = 'Bs ' + costoPorBolsa.toFixed(2);

    const costoPorBolsaFoot = document.getElementById('costoPorBolsaFoot');
    if (costoPorBolsaFoot) costoPorBolsaFoot.textContent = 'Bs ' + costoPorBolsa.toFixed(2) + ' / bolsa';

    const margenBolsa = precioVenta - costoPorBolsa;
    const margenPct = (precioVenta > 0) ? (margenBolsa / precioVenta * 100) : 0;
    const margenCard = document.getElementById('margenBolsaCard');
    if (margenCard) {
        margenCard.textContent = 'Margen: Bs ' + margenBolsa.toFixed(2) + ' (' + Math.round(margenPct) + '%)';
    }
}

document.querySelectorAll('.input-cantidad').forEach(inp => {
    inp.addEventListener('input', recalcularTodo);
});

// Función para cargar proporciones estándar recomendadas para 50 kg de harina
function cargarValoresEstandar50kg() {
    if (!confirm('¿Desea cargar las proporciones estándar para 1 quintal = 50 kg de harina en los campos?')) {
        return;
    }

    document.querySelectorAll('.input-cantidad').forEach(inp => {
        const nombre = inp.dataset.mpNombre || '';
        if (inp.dataset.esHarina === '1' || nombre.includes('harina')) {
            inp.value = (1.0000).toFixed(4);
        } else if (nombre.includes('agua')) {
            inp.value = (25.0000).toFixed(4); // 50% de 50 kg
        } else if (nombre.includes('sal')) {
            inp.value = (1.0000).toFixed(4); // 2% de 50 kg
        } else if (nombre.includes('colorante')) {
            inp.value = (0.0500).toFixed(4); // 50g
        } else if (nombre.includes('huevo')) {
            inp.value = (100.0000).toFixed(4); // 2 por kg
        } else if (nombre.includes('bolsa')) {
            inp.value = (4.4100).toFixed(4);
        }
    });

    recalcularTodo();
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
