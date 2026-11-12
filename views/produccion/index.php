<?php
$pageTitle  = 'Órdenes de Producción';
$activeMenu = 'produccion';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-industry mr-2" style="color:#4e73df"></i> Órdenes de Producción</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=produccion&a=create" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Nueva Orden
                </a>
            </div>
        </div>
    </div>
</div>
<section class="content">
<div class="container-fluid">
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-clipboard-list mr-2"></i>Listado de Órdenes</h3></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover" id="tablaOrdenes">
            <thead>
                <tr>
<<<<<<< HEAD
                    <th>N° Orden</th><th>Producto</th><th>Planificado (qq)</th>
                    <th>Producido</th><th>Merma</th>
=======
                    <th>N° Orden</th><th>Producto</th><th>Plan. (kg)</th>
                    <th>Producido (kg)</th><th>Merma</th>
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                    <th>Fecha Inicio</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($ordenes as $o): ?>
                <?php $badges = ['planificada'=>'info','en_proceso'=>'warning','completada'=>'success','cancelada'=>'danger']; ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['numero_orden']) ?></strong></td>
<<<<<<< HEAD
                    <td>
                        <?= htmlspecialchars($o['producto']) ?>
                        <small class="text-muted d-block"><?= htmlspecialchars($o['unidad']) ?></small>
                    </td>
                    <td>
                        <span class="badge badge-light border font-weight-bold" style="font-size:.9rem;">
                            <?= number_format($o['cantidad_planificada'], 2) ?> qq
                        </span>
                    </td>
                    <td>
                        <?php if($o['cantidad_producida'] > 0): ?>
                            <strong class="text-success"><?= number_format($o['cantidad_producida'], 2) ?></strong>
                            <small class="text-muted"><?= htmlspecialchars($o['unidad']) ?></small>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td>
                        <?php if($o['cantidad_producida'] > 0): ?>
                            <?= number_format($o['merma'], 2) ?>
                            <small class="text-muted">(<?= $o['cantidad_planificada']>0 ? number_format($o['merma']/$o['cantidad_planificada']*100, 1) : 0 ?>%)</small>
=======
                    <td><?= htmlspecialchars($o['producto']) ?></td>
                    <td><?= number_format($o['cantidad_planificada'],2) ?></td>
                    <td><?= number_format($o['cantidad_producida'],2) ?></td>
                    <td>
                        <?php if($o['cantidad_producida']>0): ?>
                            <?= number_format($o['merma'],2) ?> kg
                            <small class="text-muted">(<?= $o['cantidad_planificada']>0 ? number_format($o['merma']/$o['cantidad_planificada']*100,1) : 0 ?>%)</small>
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= $o['fecha_inicio'] ?></td>
                    <td><span class="badge badge-<?= $badges[$o['estado']] ?? 'info' ?>"><?= strtoupper($o['estado']) ?></span></td>
                    <td>
                        <?php if ($o['estado'] === 'planificada'): ?>
                            <button class="btn btn-sm btn-outline-success mr-1"
                                onclick="confirmAction('Se descontarán las materias primas del stock.',
                                'index.php?c=produccion&a=iniciar&id=<?= $o['id'] ?>',
                                'Iniciar Producción')">
                                <i class="fas fa-play"></i> Iniciar
                            </button>
                            <button class="btn btn-sm btn-outline-danger"
                                onclick="confirmAction('La orden quedará cancelada.',
                                'index.php?c=produccion&a=cancelar&id=<?= $o['id'] ?>',
                                'Cancelar Orden')">
                                <i class="fas fa-times"></i>
                            </button>
                        <?php elseif ($o['estado'] === 'en_proceso'): ?>
                            <a href="index.php?c=produccion&a=completar&id=<?= $o['id'] ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-check mr-1"></i> Completar
                            </a>
                        <?php endif; ?>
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
<script>$(function(){ $('#tablaOrdenes').DataTable({ pageLength: 15, order: [[0,'desc']] }); });</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
