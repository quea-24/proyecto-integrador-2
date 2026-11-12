<?php
$pageTitle  = 'Orden de Carguío ' . htmlspecialchars($orden['numero_orden']);
$activeMenu = 'carguio';
require_once __DIR__ . '/../layout/header.php';
?>

<style>
/* ══ ESTILOS DE PANTALLA Y DOCUMENTO DE CARGUÍO ══ */
.carguio-document {
    background: #fff;
    border-radius: 12px;
    padding: 35px 40px;
    box-shadow: 0 4px 20px rgba(0,0,0,.08);
    margin-bottom: 30px;
    border: 1px solid #e2e8f0;
}

.doc-header-brand h2 {
    font-size: 1.5rem;
    font-weight: 800;
    color: #1a1a2e;
    letter-spacing: .5px;
    margin-bottom: 2px;
    text-transform: uppercase;
}

.doc-header-brand p {
    font-size: .85rem;
    color: #64748b;
    margin-bottom: 0;
}

.doc-badge-order {
    background: #f8fafc;
    border: 2px solid #4e73df;
    border-radius: 10px;
    padding: 12px 20px;
    text-align: right;
}

.doc-badge-order .order-number {
    font-size: 1.4rem;
    font-weight: 800;
    color: #4e73df;
    display: block;
    letter-spacing: 1px;
}

.doc-title-banner {
    background: linear-gradient(135deg, #1a1a2e 0%, #2d3748 100%);
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    margin: 20px 0;
    text-align: center;
    font-weight: 700;
    font-size: 1.05rem;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.doc-info-box {
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #edf2f7;
    padding: 15px;
    height: 100%;
}

.doc-info-box dt {
    font-size: .78rem;
    color: #64748b;
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 2px;
}

.doc-info-box dd {
    font-size: .95rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 10px;
}

.doc-table th {
    background: #f1f5f9 !important;
    color: #334155 !important;
    font-weight: 700;
    font-size: .8rem;
    text-transform: uppercase;
    border-top: none !important;
}

.doc-table td {
    font-size: .88rem;
    padding: 10px 12px !important;
    border-color: #e2e8f0 !important;
}

.signatures-section {
    margin-top: 50px;
    padding-top: 20px;
}

.signature-line {
    border-top: 1.5px solid #475569;
    padding-top: 8px;
    text-align: center;
}

.signature-line strong {
    font-size: .85rem;
    display: block;
    color: #1e293b;
}

.signature-line small {
    color: #64748b;
    font-size: .75rem;
}

/* ══ ESTILOS DE IMPRESIÓN PROFESIONAL ══ */
@media print {
    body {
        background: #fff !important;
        color: #000 !important;
    }
    .main-sidebar, .main-header, .main-footer, .no-print, .content-header, .breadcrumb {
        display: none !important;
    }
    .content-wrapper {
        margin-left: 0 !important;
        background: #fff !important;
        padding: 0 !important;
    }
    .carguio-document {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .doc-title-banner {
        background: #1a1a2e !important;
        color: #fff !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .doc-badge-order {
        border-color: #000 !important;
    }
    .doc-table th {
        background-color: #e2e8f0 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .badge-success {
        border: 1px solid #16a34a !important;
        color: #16a34a !important;
        background: transparent !important;
    }
    .badge-dark {
        border: 1px solid #000 !important;
        color: #000 !important;
        background: transparent !important;
    }
}
</style>

<div class="content-header no-print">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-print mr-2 text-primary"></i> Orden de Carguío para Camión</h1>
            </div>
            <div class="col-sm-6 text-right">
                <button onclick="window.print()" class="btn btn-primary px-3 shadow-sm mr-2">
                    <i class="fas fa-print mr-1"></i> Imprimir Orden de Carga
                </button>
                <a href="index.php?c=carguio&a=create" class="btn btn-outline-primary mr-2">
                    <i class="fas fa-plus mr-1"></i> Nuevo Carguío
                </a>
                <a href="index.php?c=carguio&a=index" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-10 col-xl-9">

    <!-- HOJA FORMAL DE ORDEN DE CARGUÍO -->
    <div class="carguio-document">
        
        <!-- ENCABEZADO OFICIAL -->
        <div class="row align-items-center">
            <div class="col-7">
                <div class="doc-header-brand">
                    <h2>Industria de Pastas «Q Díaz»</h2>
                    <p>
                        <strong>Control y Logística de Despacho a Camiones</strong><br>
                        Fábrica y Almacén Central de Pastas Alimenticias<br>
                        Tel: (+591) 2-2849100 · La Paz, Bolivia
                    </p>
                </div>
            </div>
            <div class="col-5">
                <div class="doc-badge-order">
                    <small class="text-muted text-uppercase font-weight-bold">Orden de Carguío N°</small>
                    <span class="order-number"><?= htmlspecialchars($orden['numero_orden']) ?></span>
                    <small class="text-muted">Fecha: <?= date('d/m/Y H:i', strtotime($orden['fecha_carguio'])) ?></small>
                </div>
            </div>
        </div>

        <!-- BANNER DE TÍTULO -->
        <div class="doc-title-banner">
            <i class="fas fa-truck-loading mr-2"></i> Orden de Carguío y Despacho de Producto Terminado
        </div>

        <!-- DATOS DEL TRANSPORTE Y RESPONSABLES -->
        <div class="row mb-3">
            <div class="col-md-6 mb-2">
                <div class="doc-info-box">
                    <h6 class="font-weight-bold text-primary mb-3" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;">
                        <i class="fas fa-truck mr-1"></i> Datos del Transporte y Chofer
                    </h6>
                    <dl class="mb-0">
                        <dt>Chofer / Conductor que cargó:</dt>
                        <dd class="text-uppercase" style="font-size:1.05rem;color:#0f172a;">
                            <i class="fas fa-user-check text-success mr-1"></i> <?= htmlspecialchars($orden['chofer']) ?>
                        </dd>

                        <dt>Placa del Camión / Vehículo:</dt>
                        <dd>
                            <span class="badge badge-dark px-2 py-1" style="font-size:1rem;letter-spacing:1.5px;">
                                <i class="fas fa-car text-warning mr-1"></i> <?= htmlspecialchars($orden['placa']) ?>
                            </span>
                        </dd>

                        <dt>Destino / Cliente:</dt>
                        <dd><?= !empty($orden['destino']) ? htmlspecialchars($orden['destino']) : 'Distribución General / Mercado Mayorista' ?></dd>
                    </dl>
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <div class="doc-info-box">
                    <h6 class="font-weight-bold text-primary mb-3" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;">
                        <i class="fas fa-warehouse mr-1"></i> Datos de Planta y Despacho
                    </h6>
                    <dl class="mb-0">
                        <dt>Responsable de Almacén (Despachado por):</dt>
                        <dd><?= htmlspecialchars($orden['usuario_nombre']) ?></dd>

                        <dt>Estado de la Orden:</dt>
                        <dd>
                            <?php if ($orden['estado'] === 'cargado'): ?>
                                <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> CARGADO Y DESPACHADO</span>
                            <?php else: ?>
                                <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> ANULADO</span>
                            <?php endif; ?>
                        </dd>

                        <dt>Observaciones / Notas:</dt>
                        <dd class="text-muted" style="font-weight:400;font-size:.85rem;">
                            <?= !empty($orden['observaciones']) ? htmlspecialchars($orden['observaciones']) : 'Carguío completado sin observaciones en garita de control.' ?>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- TABLA DE DETALLE DE PRODUCTOS CARGADOS -->
        <h6 class="font-weight-bold text-dark mt-4 mb-2" style="font-size:.88rem;text-transform:uppercase;letter-spacing:.5px;">
            <i class="fas fa-boxes mr-1 text-primary"></i> Detalle de Pastas y Productos Cargados en el Camión
        </h6>
        <div class="table-responsive">
            <table class="table table-bordered doc-table">
                <thead>
                    <tr>
                        <th style="width: 40px;" class="text-center">#</th>
                        <th style="width: 100px;">Código</th>
                        <th>Descripción del Producto Terminado</th>
                        <th style="width: 110px;" class="text-center">Unidad</th>
                        <th style="width: 140px;" class="text-right">Cantidad Cargada</th>
                        <th style="width: 130px;" class="text-right">Precio Unit. (Bs)</th>
                        <th style="width: 140px;" class="text-right">Subtotal (Bs)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($detalles as $d): ?>
                        <tr>
                            <td class="text-center font-weight-bold text-muted"><?= $i++ ?></td>
                            <td><span class="badge badge-light border font-weight-bold"><?= htmlspecialchars($d['producto_codigo']) ?></span></td>
                            <td><strong><?= htmlspecialchars($d['producto_nombre']) ?></strong></td>
                            <td class="text-center"><span class="badge badge-secondary"><?= htmlspecialchars($d['producto_unidad']) ?></span></td>
                            <td class="text-right font-weight-bold" style="font-size:.95rem;">
                                <?= number_format($d['cantidad'], 2) ?>
                            </td>
                            <td class="text-right">Bs <?= number_format($d['precio_unitario'], 2) ?></td>
                            <td class="text-right font-weight-bold text-dark">
                                Bs <?= number_format($d['subtotal'], 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:#f8fafc; font-size:.95rem;">
                        <td colspan="4" class="text-right font-weight-bold text-uppercase">
                            Total Cantidad Cargada en el Camión:
                        </td>
                        <td class="text-right font-weight-bold text-primary">
                            <?= number_format($orden['total_bultos'], 2) ?> bolsas
                        </td>
                        <td class="text-right font-weight-bold text-uppercase">
                            Total Importe:
                        </td>
                        <td class="text-right font-weight-bold text-success" style="font-size:1.1rem;">
                            Bs <?= number_format($orden['total_precio'], 2) ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="p-3 my-3 bg-light rounded border text-muted" style="font-size:.8rem;">
            <strong>Declaración de Conformidad:</strong>
            El transportista y chofer declara haber recibido la cantidad exacta de producto terminado arriba indicada en perfectas condiciones de embalaje, higiene y sellado para su posterior distribución.
        </div>

        <!-- SECCIÓN DE FIRMAS DE CONFORMIDAD -->
        <div class="row signatures-section">
            <div class="col-4">
                <div class="signature-line">
                    <br><br>
                    <strong><?= htmlspecialchars($orden['chofer']) ?></strong>
                    <small>Firma Chofer / Conductor Receptor</small><br>
                    <small>Placa: <?= htmlspecialchars($orden['placa']) ?> | C.I.: ______________</small>
                </div>
            </div>
            <div class="col-4">
                <div class="signature-line">
                    <br><br>
                    <strong><?= htmlspecialchars($orden['usuario_nombre']) ?></strong>
                    <small>Encargado de Despacho y Almacén</small><br>
                    <small>Industria de Pastas Q Díaz</small>
                </div>
            </div>
            <div class="col-4">
                <div class="signature-line">
                    <br><br>
                    <strong>Control de Seguridad / Garita</strong>
                    <small>Inspección de Salida de Planta</small><br>
                    <small>Hora de Salida: ________:________</small>
                </div>
            </div>
        </div>

    </div>

</div>
</div>
</div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

