<?php
$pageTitle  = 'Completar Orden';
$activeMenu = 'produccion';
require_once __DIR__ . '/../layout/header.php';
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-check-circle mr-2 text-success"></i> Completar Orden</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="index.php?c=produccion&a=index" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>
<section class="content">
<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-7">
    <div class="card">
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3">
            <i class="fas fa-times-circle mr-2"></i><?= htmlspecialchars($error) ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
        <?php endif; ?>
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-industry mr-2"></i><?= htmlspecialchars($orden['numero_orden']) ?></h3>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-primary"><i class="fas fa-box"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Producto</span>
                            <span class="info-box-number" style="font-size:1rem;"><?= htmlspecialchars($orden['producto']) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-warning"><i class="fas fa-weight-hanging"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Harina Ingresada</span>
                            <span class="info-box-number"><?= number_format($orden['cantidad_planificada'], 2) ?> qq</span>
                            <small class="text-muted">Quintales (50 kg c/u)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-info"><i class="fas fa-calendar"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Fecha Inicio</span>
                            <span class="info-box-number" style="font-size:1rem;"><?= $orden['fecha_inicio'] ?></span>
                            <small class="text-muted">Inicio de línea</small>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($secado)): ?>
                <?php if (!empty($secado['esta_seco'])): ?>
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-check-circle mr-2"></i>
                        <strong>¡Fideo seco y listo!</strong> Proveniente de
                        <strong>Planta <?= htmlspecialchars($secado['planta']) ?> · <?= htmlspecialchars($secado['casilla_codigo']) ?></strong>
                        (<?= Secado::formatearDias((float)$secado['tiempo_configurado_dias']) ?>).
                        Registre las bolsas obtenidas para ingresarlas a <strong>Producto Terminado</strong>.
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-hourglass-half mr-2"></i>
                        <strong>Secado aún en curso en Planta <?= htmlspecialchars($secado['planta']) ?> · <?= htmlspecialchars($secado['casilla_codigo']) ?>:</strong>
                        Tiempo restante:
                        <strong data-secado-timer="<?= (int)$secado['id'] ?>"
                                data-segundos-restantes="<?= (int)$secado['segundos_restantes'] ?>"
                                data-total-segundos="<?= max(1, (int)round((float)$secado['tiempo_configurado_dias'] * 86400)) ?>">calculando...</strong>
                        (Configurado: <?= Secado::formatearDias((float)$secado['tiempo_configurado_dias']) ?>).
                        Si verificó la humedad física del fideo, puede confirmar el pase a Producto Terminado o ajustar los días en Control de Secado.
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-check mr-1 text-success"></i> Cantidad Producida Obtenida (<?= htmlspecialchars($orden['unidad']) ?>) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="cantidad_producida" class="form-control font-weight-bold"
                                       step="0.01" min="0.01" required placeholder="Ej: 180.00">
                                <div class="input-group-append">
                                    <span class="input-group-text"><?= htmlspecialchars($orden['unidad']) ?></span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Bolsas terminadas que ingresan al stock disponible.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-minus-circle mr-1 text-warning"></i> Merma / Pérdida</label>
                            <div class="input-group">
                                <input type="number" name="merma" class="form-control" step="0.01" min="0" value="0">
                                <div class="input-group-append">
                                    <span class="input-group-text">qq / kg</span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Material que no pasó el control de calidad.</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="index.php?c=produccion&a=index" class="btn btn-secondary mr-2">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check mr-1"></i> Confirmar Producción
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
</section>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
