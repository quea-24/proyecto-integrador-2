<?php
$pageTitle  = 'Recetas de Fideos y Fórmulas';
$activeMenu = 'recetas';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-scroll mr-2" style="color:#4e73df"></i> Fórmulas y Recetas de Fideos</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=productos&a=index" class="btn btn-outline-secondary mr-2">
                    <i class="fas fa-box-open mr-1"></i> Ver Productos
                </a>
                <a href="index.php?c=produccion&a=index" class="btn btn-primary shadow-sm">
                    <i class="fas fa-industry mr-1"></i> Ir a Producción
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    <!-- Tarjeta informativa: Norma 1 Quintal = 50 kg -->
    <div class="callout callout-info mb-4" style="border-left: 4px solid #4e73df; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.05);">
        <div class="d-flex align-items-center">
            <div class="mr-3" style="font-size: 2.2rem; color: #4e73df;">
                <i class="fas fa-balance-scale"></i>
            </div>
            <div>
                <h5 class="mb-1 font-weight-bold text-dark">
                    Formulación Industrial por Quintal de Harina (1 Quintal = 50 kg)
                </h5>
                <p class="mb-0 text-muted" style="font-size: .88rem;">
                    En la fábrica, cada <strong>quintal (qq) equivale a 50 kg de harina de trigo</strong>.
                    Configure las cantidades requeridas de harina, agua, sal y aditivos para amasar 1 quintal. 
                    El sistema calculará automáticamente el costo de materia prima y el rendimiento esperado en <strong>bolsas de fideo</strong>.
                </p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-radius:12px;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3" style="border-radius:12px 12px 0 0;">
            <h3 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-list mr-2 text-primary"></i> Catálogo de Fideos y Formulación Actual
            </h3>
            <span class="badge badge-primary px-3 py-2 font-weight-bold" style="font-size:.82rem;">
                <i class="fas fa-box mr-1"></i> <?= count($productos) ?> Variedades en Bolsa
            </span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tablaRecetas">
                    <thead class="bg-light">
                        <tr>
                            <th>Código</th>
                            <th>Variedad de Fideo</th>
                            <th>Presentación</th>
                            <th>Rendimiento / qq (50kg)</th>
                            <th>Ingredientes</th>
                            <th>Costo MP / qq (50kg)</th>
                            <th>Costo MP / Bolsa</th>
                            <th>Stock Disponible</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p): ?>
                            <?php 
                                $tieneReceta = (int)$p['total_ingredientes'] > 0;

                                // Determinar rendimiento en bolsas por cada 50 kg de harina
                                $pesoBolsaKg = 0.500;
                                $nombreUpper = strtoupper($p['nombre'] . ' ' . $p['codigo']);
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
                                $bolsasPorQq = round(50.0 / $pesoBolsaKg, 1);
                                $costoBolsa  = ($tieneReceta && $bolsasPorQq > 0) ? ($p['costo_estimado_qq'] / $bolsasPorQq) : 0;
                            ?>
                            <tr>
                                <td><span class="badge badge-info font-weight-bold"><?= htmlspecialchars($p['codigo']) ?></span></td>
                                <td>
                                    <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                                    <?php if (!empty($p['descripcion'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($p['descripcion']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-secondary font-weight-bold">
                                        <i class="fas fa-shopping-bag mr-1"></i> <?= htmlspecialchars($p['unidad']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-light border border-info text-info font-weight-bold px-2 py-1" style="font-size:.85rem;">
                                        <?= number_format($bolsasPorQq, 0) ?> bolsas / qq
                                    </span>
                                    <small class="text-muted d-block"><?= ($pesoBolsaKg >= 1) ? ($pesoBolsaKg . 'kg') : (($pesoBolsaKg*1000) . 'g') ?> c/u</small>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $tieneReceta ? 'success' : 'danger' ?>" style="font-size:.82rem; padding: 5px 10px;">
                                        <i class="fas fa-<?= $tieneReceta ? 'check-circle' : 'exclamation-circle' ?> mr-1"></i>
                                        <?= (int)$p['total_ingredientes'] ?> ingredientes
                                    </span>
                                </td>
                                <td>
                                    <?php if ($tieneReceta): ?>
                                        <strong class="text-dark font-weight-bold">Bs <?= number_format($p['costo_estimado_qq'], 2) ?></strong>
                                        <small class="text-muted d-block">por los 50 kg de harina</small>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($tieneReceta): ?>
                                        <strong class="text-success font-weight-bold">Bs <?= number_format($costoBolsa, 2) ?></strong>
                                        <small class="text-muted d-block">por bolsa terminada</small>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="<?= $p['stock_actual'] <= 0 ? 'text-danger' : 'text-success' ?>">
                                        <?= number_format($p['stock_actual'], 1) ?>
                                    </strong>
                                    <small class="text-muted">bolsas</small>
                                </td>
                                <td>
                                    <?php if ($tieneReceta): ?>
                                        <span class="badge badge-light border border-success text-success font-weight-bold">
                                            <i class="fas fa-check mr-1"></i> Configurada
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-light border border-danger text-danger font-weight-bold">
                                            <i class="fas fa-times mr-1"></i> Sin ingredientes
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center" style="white-space:nowrap;">
                                    <a href="index.php?c=recetas&a=edit&producto_id=<?= $p['id'] ?>" class="btn btn-sm btn-primary shadow-sm" title="Modificar ingredientes de la receta">
                                        <i class="fas fa-edit mr-1"></i> Modificar Receta
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</section>

<script>
$(function(){
    $('#tablaRecetas').DataTable({
        pageLength: 15,
        language: {
            search: "Buscar variedad de fideo:",
            lengthMenu: "Mostrar _MENU_ variedades",
            info: "Mostrando _START_ a _END_ de _TOTAL_ variedades",
            paginate: { next: "Siguiente", previous: "Anterior" }
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
