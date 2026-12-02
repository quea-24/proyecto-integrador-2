<?php
$pageTitle  = 'Proveedores de Materia Prima';
$activeMenu = 'proveedores';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-truck mr-2" style="color:#4e73df"></i> Proveedores</h1>
                <small class="text-muted">Catálogo de proveedores para compra e ingreso de materias primas</small>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=compras&a=create" class="btn btn-success mr-1">
                    <i class="fas fa-cart-plus mr-1"></i> Registrar Compra de MP
                </a>
                <a href="index.php?c=proveedores&a=create" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Nuevo Proveedor
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<div class="row">
    <div class="col-lg-4 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-handshake"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Proveedores Activos</span>
                <span class="info-box-number"><?= count($proveedores) ?></span>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-file-invoice"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Compras del Mes</span>
                <span class="info-box-number"><?= (int)($kpisCompras['compras_mes'] ?? 0) ?></span>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-coins text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Inversión en MP (Mes)</span>
                <span class="info-box-number">Bs <?= number_format((float)($kpisCompras['gasto_mes'] ?? 0), 2) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fas fa-list mr-2"></i>Listado de Proveedores</h3>
        <a href="index.php?c=reportes&a=compras" class="btn btn-sm btn-outline-info">
            <i class="fas fa-chart-bar mr-1"></i> Ver Reporte de Compras
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover" id="tablaProveedores">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Razón Social / Nombre</th>
                    <th>NIT / CI</th>
                    <th>Teléfono / Correo</th>
                    <th>Contacto</th>
                    <th>Compras</th>
                    <th>Total Comprado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($proveedores as $pr): ?>
                <tr>
                    <td><?= (int)$pr['id'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($pr['nombre']) ?></strong>
                        <?php if (!empty($pr['direccion'])): ?>
                            <small class="d-block text-muted"><i class="fas fa-map-marker-alt mr-1"></i><?= htmlspecialchars($pr['direccion']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($pr['nit_ci'] ?: '—') ?></td>
                    <td>
                        <?php if (!empty($pr['telefono'])): ?>
                            <div><i class="fas fa-phone mr-1 text-muted"></i><?= htmlspecialchars($pr['telefono']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($pr['correo'])): ?>
                            <small class="text-muted"><i class="fas fa-envelope mr-1"></i><?= htmlspecialchars($pr['correo']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($pr['contacto'] ?: '—') ?></td>
                    <td>
                        <span class="badge badge-info"><?= (int)$pr['total_compras'] ?></span>
                        <?php if (!empty($pr['ultima_compra'])): ?>
                            <small class="d-block text-muted">Últ: <?= date('d/m/Y', strtotime($pr['ultima_compra'])) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><strong class="text-success">Bs <?= number_format((float)$pr['total_comprado_bs'], 2) ?></strong></td>
                    <td style="white-space:nowrap;">
                        <a href="index.php?c=compras&a=create&proveedor_id=<?= (int)$pr['id'] ?>" class="btn btn-sm btn-outline-success mr-1" title="Registrar compra a este proveedor">
                            <i class="fas fa-cart-plus"></i>
                        </a>
                        <a href="index.php?c=proveedores&a=edit&id=<?= (int)$pr['id'] ?>" class="btn btn-sm btn-outline-primary mr-1" title="Editar proveedor">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger"
                            onclick="confirmAction('Esto eliminará al proveedor «<?= htmlspecialchars(addslashes($pr['nombre'])) ?>» del catálogo activo.',
                            'index.php?c=proveedores&a=delete&id=<?= (int)$pr['id'] ?>',
                            'Eliminar Proveedor')" title="Eliminar">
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
<script>$(function(){ $('#tablaProveedores').DataTable({ pageLength: 15, order: [[1,'asc']] }); });</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
