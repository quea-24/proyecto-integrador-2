<?php
$pageTitle  = 'Órdenes de Carguío a Camiones';
$activeMenu = 'carguio';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-truck-loading mr-2" style="color:#4e73df"></i> Órdenes de Carguío a Camiones</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=carguio&a=create" class="btn btn-primary shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Nueva Orden de Carguío
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    <!-- Tarjetas KPI de Despacho -->
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="info-box bg-white shadow-sm" style="border-radius:12px;">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-truck"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Carguíos del Mes</span>
                    <span class="info-box-number" style="font-size:1.4rem;"><?= (int)($kpis['total_carguios'] ?? 0) ?></span>
                    <small class="text-primary font-weight-bold">Camiones despachados</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="info-box bg-white shadow-sm" style="border-radius:12px;">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-boxes"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Producto Despachado</span>
                    <span class="info-box-number" style="font-size:1.4rem;"><?= number_format($kpis['total_bultos_despachados'] ?? 0, 1) ?></span>
                    <small class="text-muted">Bolsas de fideo cargadas</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-12">
            <div class="info-box bg-white shadow-sm" style="border-radius:12px;">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-hand-holding-usd"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Valor Total Despachado</span>
                    <span class="info-box-number text-success" style="font-size:1.4rem;">Bs <?= number_format($kpis['total_valorizado_bs'] ?? 0, 2) ?></span>
                    <small class="text-success font-weight-bold">Total facturado / valorizado</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Listado de Órdenes de Carguío -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-bold"><i class="fas fa-clipboard-list mr-2 text-primary"></i>Historial de Despachos y Carguíos</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tablaCarguio">
                    <thead>
                        <tr>
                            <th>N° Orden</th>
                            <th>Fecha y Hora</th>
                            <th>Chofer / Conductor</th>
                            <th>Placa Camión</th>
                            <th>Destino / Cliente</th>
                            <th>Cantidad Cargada</th>
                            <th>Total Valorizado</th>
                            <th>Despachado por</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ordenes as $o): ?>
                            <?php $esAnulado = ($o['estado'] === 'anulado'); ?>
                            <tr style="<?= $esAnulado ? 'background:rgba(231,74,59,.04);opacity:.75;' : '' ?>">
                                <td>
                                    <strong class="text-primary font-weight-bold"><?= htmlspecialchars($o['numero_orden']) ?></strong>
                                </td>
                                <td>
                                    <?= date('d/m/Y H:i', strtotime($o['fecha_carguio'])) ?>
                                </td>
                                <td>
                                    <i class="fas fa-user mr-1 text-muted"></i>
                                    <strong><?= htmlspecialchars($o['chofer']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge badge-dark px-2 py-1 font-weight-bold" style="letter-spacing:1px;">
                                        <i class="fas fa-car mr-1 text-warning"></i><?= htmlspecialchars($o['placa']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= !empty($o['destino']) ? htmlspecialchars($o['destino']) : '<span class="text-muted">Planta Principal</span>' ?>
                                </td>
                                <td>
                                    <strong><?= number_format($o['total_bultos'], 1) ?></strong>
                                    <small class="text-muted">unidades</small>
                                </td>
                                <td>
                                    <strong class="text-success">Bs <?= number_format($o['total_precio'], 2) ?></strong>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($o['usuario_nombre']) ?></small>
                                </td>
                                <td>
                                    <?php if ($esAnulado): ?>
                                        <span class="badge badge-danger">ANULADO</span>
                                    <?php else: ?>
                                        <span class="badge badge-success"><i class="fas fa-check mr-1"></i>DESPACHADO</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center" style="white-space:nowrap;">
                                    <a href="index.php?c=carguio&a=imprimir&id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary mr-1" title="Ver e Imprimir Orden de Carga">
                                        <i class="fas fa-print mr-1"></i> Imprimir
                                    </a>
                                    <?php if (!$esAnulado): ?>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmAction('¿Está seguro de anular la orden <?= htmlspecialchars(addslashes($o['numero_orden'])) ?>? Se reingresará el stock a inventario.', 'index.php?c=carguio&a=anular&id=<?= $o['id'] ?>', 'Anular Carguío')"
                                                title="Anular carguío y devolver producto a stock">
                                            <i class="fas fa-times"></i>
                                        </button>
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

<script>
$(function(){
    $('#tablaCarguio').DataTable({
        pageLength: 15,
        order: [[0, 'desc']],
        language: {
            search: "Buscar carguío:",
            lengthMenu: "Mostrar _MENU_ órdenes",
            info: "Mostrando _START_ a _END_ de _TOTAL_ órdenes",
            paginate: { next: "Siguiente", previous: "Anterior" }
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

