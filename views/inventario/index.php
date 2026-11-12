<?php
$pageTitle  = 'Historial de Inventario';
$activeMenu = 'inventario';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-clipboard-list mr-2" style="color:#4e73df"></i> Movimientos de Inventario</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=inventario&a=registrar" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Registrar Movimiento
                </a>
            </div>
        </div>
    </div>
</div>
<section class="content">
<div class="container-fluid">
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-history mr-2"></i>Historial de Movimientos</h3></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover" id="tablaInv">
            <thead>
                <tr>
                    <th>Fecha</th><th>Tipo Item</th><th>Item</th>
                    <th>Movimiento</th><th>Cantidad</th><th>Motivo</th><th>Usuario</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($movimientos as $m): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($m['creado_en'])) ?></td>
                    <td>
                        <?= $m['tipo_item'] === 'materia_prima'
                            ? '<span class="badge badge-info">MP</span>'
                            : '<span class="badge badge-purple" style="background:#6f42c1;color:#fff">PT</span>' ?>
                    </td>
                    <td class="font-weight-bold"><?= htmlspecialchars($m['item_nombre'] ?? '—') ?></td>
                    <td>
                        <?= $m['tipo_movimiento'] === 'entrada'
                            ? '<span class="badge badge-success"><i class="fas fa-arrow-up mr-1"></i>ENTRADA</span>'
                            : '<span class="badge badge-danger"><i class="fas fa-arrow-down mr-1"></i>SALIDA</span>' ?>
                    </td>
                    <td><strong><?= number_format($m['cantidad'],2) ?></strong></td>
                    <td><?= htmlspecialchars($m['motivo']) ?></td>
                    <td><i class="fas fa-user mr-1 text-muted"></i><?= htmlspecialchars($m['usuario']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>
</section>
<script>$(function(){ $('#tablaInv').DataTable({ pageLength: 20, order: [[0,'desc']] }); });</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
