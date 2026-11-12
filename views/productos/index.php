<?php
$pageTitle  = 'Productos Terminados';
$activeMenu = 'productos';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-box-open mr-2" style="color:#4e73df"></i> Productos Terminados</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=productos&a=create" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Nuevo Producto
                </a>
            </div>
        </div>
    </div>
</div>
<section class="content">
<div class="container-fluid">

<?php if (!empty($alertasProductos)): ?>
<div class="alert alert-dismissible fade show" style="background:linear-gradient(135deg,#fff8e6 0%,#fdf0ef 100%);border-left:4px solid #e74a3b;border:none;border-left:4px solid #e74a3b !important;border-radius:10px;">
    <div class="d-flex align-items-center">
        <div style="background:rgba(231,74,59,.12);border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;margin-right:12px;flex-shrink:0;">
            <i class="fas fa-exclamation-triangle text-danger"></i>
        </div>
        <div>
            <strong class="text-danger"><i class="fas fa-bell mr-1"></i><?= count($alertasProductos) ?> producto(s) con stock bajo o agotado:</strong><br>
            <span style="font-size:.85rem;color:#856404;">
                <?php
                $items = [];
                foreach ($alertasProductos as $ap) {
                    $label = match($ap['nivel']) { 'agotado' => '🔴', 'critico' => '🔴', 'bajo' => '🟡', default => '🔵' };
                    $items[] = $label . ' ' . htmlspecialchars($ap['nombre']);
                }
                echo implode(' · ', $items);
                ?>
            </span>
        </div>
    </div>
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-list mr-2"></i>Listado de Productos</h3></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover" id="tablaProductos">
            <thead>
                <tr>
                    <th>Código</th><th>Nombre</th><th>Unidad</th>
                    <th>Stock Actual</th><th>Stock Mínimo</th>
                    <th>Nivel</th><th>Precio Venta</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($productos as $p): ?>
                <?php
                    $bajo = $p['stock_actual'] <= $p['stock_minimo'];
                    $pctProd = ($p['stock_minimo'] > 0) ? min(100, round($p['stock_actual'] / $p['stock_minimo'] * 100, 1)) : 100;
                    if ($p['stock_actual'] == 0) {
                        $barColorProd = '#e74a3b'; $estadoLabel = 'AGOTADO'; $estadoBadge = 'danger';
                    } elseif ($bajo && $pctProd <= 50) {
                        $barColorProd = '#e74a3b'; $estadoLabel = 'CRÍTICO'; $estadoBadge = 'danger';
                    } elseif ($bajo) {
                        $barColorProd = '#f6c23e'; $estadoLabel = 'BAJO'; $estadoBadge = 'warning';
                    } else {
                        $barColorProd = '#1cc88a'; $estadoLabel = 'OK'; $estadoBadge = 'success';
                    }
                ?>
                <tr style="<?= ($p['stock_actual'] == 0) ? 'background:rgba(231,74,59,.04);' : '' ?>">
                    <td><span class="badge badge-info"><?= htmlspecialchars($p['codigo']) ?></span></td>
                    <td>
                        <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                        <?php if (!empty($p['descripcion'])): ?>
                            <br><small class="text-muted"><?= htmlspecialchars($p['descripcion']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-secondary"><?= $p['unidad'] ?></span></td>
                    <td>
                        <strong class="<?= $bajo ? 'text-danger' : 'text-success' ?>"><?= number_format($p['stock_actual'],2) ?></strong>
                    </td>
                    <td><?= number_format($p['stock_minimo'],2) ?></td>
                    <td style="min-width:110px;">
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1 mr-2" style="height:6px;border-radius:4px;background:#f0f2f5;">
                                <div class="progress-bar" style="width:<?= min($pctProd, 100) ?>%;background:<?= $barColorProd ?>;border-radius:4px;"></div>
                            </div>
                            <small class="font-weight-bold" style="min-width:32px;color:<?= $barColorProd ?>;"><?= number_format($pctProd, 0) ?>%</small>
                        </div>
                    </td>
                    <td>Bs <?= number_format($p['precio_venta'],2) ?></td>
                    <td>
                        <span class="badge badge-<?= $estadoBadge ?>">
                            <i class="fas fa-<?= ($estadoLabel === 'OK') ? 'check-circle' : (($estadoLabel === 'AGOTADO') ? 'times-circle' : 'exclamation-circle') ?> mr-1"></i><?= $estadoLabel ?>
                        </span>
                    </td>
<<<<<<< HEAD
                    <td style="white-space:nowrap;">
                        <a href="index.php?c=recetas&a=edit&producto_id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning mr-1" title="Ver / Modificar Receta de este Fideo">
                            <i class="fas fa-scroll mr-1"></i> Receta
                        </a>
                        <a href="index.php?c=productos&a=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary mr-1" title="Editar Producto">
=======
                    <td>
                        <a href="index.php?c=productos&a=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary mr-1">
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger"
                            onclick="confirmAction('Esto eliminará el producto «<?= htmlspecialchars(addslashes($p['nombre'])) ?>».',
                            'index.php?c=productos&a=delete&id=<?= $p['id'] ?>',
<<<<<<< HEAD
                            'Eliminar Producto')" title="Eliminar Producto">
=======
                            'Eliminar Producto')">
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                            <i class="fas fa-trash"></i>
                        </button>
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
<script>$(function(){ $('#tablaProductos').DataTable({ pageLength: 15 }); });</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
