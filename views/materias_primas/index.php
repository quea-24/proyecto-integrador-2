<?php
$pageTitle  = 'Materias Primas';
$activeMenu = 'materias_primas';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-seedling mr-2" style="color:#4e73df"></i> Materias Primas</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=compras&a=create" class="btn btn-success mr-1">
                    <i class="fas fa-cart-plus mr-1"></i> Registrar Compra
                </a>
                <a href="index.php?c=materias_primas&a=create" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Nueva Materia Prima
                </a>
            </div>
        </div>
    </div>
</div>
<section class="content">
<div class="container-fluid">

<?php if (!empty($alertas)): ?>
<div class="alert alert-dismissible fade show" style="background:linear-gradient(135deg,#fff8e6 0%,#fdf0ef 100%);border:none;border-left:4px solid #e74a3b !important;border-radius:10px;">
    <div class="d-flex align-items-center">
        <div style="background:rgba(231,74,59,.12);border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;margin-right:12px;flex-shrink:0;">
            <i class="fas fa-exclamation-triangle text-danger"></i>
        </div>
        <div>
            <strong class="text-danger"><i class="fas fa-bell mr-1"></i><?= count($alertas) ?> materia(s) con stock bajo o agotada(s):</strong><br>
            <span style="font-size:.85rem;color:#856404;">
                <?php
                $items = [];
                foreach ($alertas as $al) {
                    $label = match($al['nivel']) { 'agotado' => '🔴', 'critico' => '🔴', 'bajo' => '🟡', default => '🔵' };
                    $items[] = $label . ' ' . htmlspecialchars($al['nombre']);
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
    <div class="card-header"><h3 class="card-title"><i class="fas fa-list mr-2"></i>Listado de Materias Primas</h3></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover" id="tablaMP">
            <thead>
                <tr>
                    <th>#</th><th>Nombre</th><th>Unidad</th>
                    <th>Stock Actual</th><th>Stock Mínimo</th>
                    <th>Nivel</th><th>Precio Unit.</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($materias as $mp): ?>
                <?php
                    $esAlerta = $mp['stock_actual'] <= $mp['stock_minimo'];
                    $pctMp = ($mp['stock_minimo'] > 0) ? min(100, round($mp['stock_actual'] / $mp['stock_minimo'] * 100, 1)) : 100;
                    if ($mp['stock_actual'] == 0) {
                        $barColorMp = '#e74a3b'; $estadoLabelMp = 'AGOTADO'; $estadoBadgeMp = 'danger';
                    } elseif ($esAlerta && $pctMp <= 50) {
                        $barColorMp = '#e74a3b'; $estadoLabelMp = 'CRÍTICO'; $estadoBadgeMp = 'danger';
                    } elseif ($esAlerta) {
                        $barColorMp = '#f6c23e'; $estadoLabelMp = 'BAJO'; $estadoBadgeMp = 'warning';
                    } else {
                        $barColorMp = '#1cc88a'; $estadoLabelMp = 'OK'; $estadoBadgeMp = 'success';
                    }
                ?>
                <tr style="<?= ($mp['stock_actual'] == 0) ? 'background:rgba(231,74,59,.04);' : '' ?>">
                    <td><?= $mp['id'] ?></td>
                    <td><strong><?= htmlspecialchars($mp['nombre']) ?></strong></td>
                    <td>
                        <span class="badge badge-secondary"><?= $mp['unidad'] ?></span>
                        <?php if ($mp['unidad'] === 'quintal'): ?>
                            <small class="d-block text-primary font-weight-bold">1 qq = 50 kg</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="font-weight-bold <?= $esAlerta ? 'text-danger' : 'text-success' ?>">
                            <?= number_format($mp['stock_actual'], 2) ?>
                        </span>
                    </td>
                    <td><?= number_format($mp['stock_minimo'], 2) ?></td>
                    <td style="min-width:110px;">
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1 mr-2" style="height:6px;border-radius:4px;background:#f0f2f5;">
                                <div class="progress-bar" style="width:<?= min($pctMp, 100) ?>%;background:<?= $barColorMp ?>;border-radius:4px;"></div>
                            </div>
                            <small class="font-weight-bold" style="min-width:32px;color:<?= $barColorMp ?>;"><?= number_format($pctMp, 0) ?>%</small>
                        </div>
                    </td>
                    <td>Bs <?= number_format($mp['precio_unitario'], 2) ?></td>
                    <td>
                        <span class="badge badge-<?= $estadoBadgeMp ?>">
                            <i class="fas fa-<?= ($estadoLabelMp === 'OK') ? 'check-circle' : (($estadoLabelMp === 'AGOTADO') ? 'times-circle' : 'exclamation-circle') ?> mr-1"></i><?= $estadoLabelMp ?>
                        </span>
                    </td>
                    <td>
                        <a href="index.php?c=materias_primas&a=edit&id=<?= $mp['id'] ?>" class="btn btn-sm btn-outline-primary mr-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger"
                            onclick="confirmAction('Esta acción eliminará «<?= htmlspecialchars(addslashes($mp['nombre'])) ?>» permanentemente.',
                            'index.php?c=materias_primas&a=delete&id=<?= $mp['id'] ?>',
                            'Eliminar Materia Prima')">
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

<script>
$(function() {
    $('#tablaMP').DataTable({ pageLength: 15, order: [[0,'asc']] });
});
</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
