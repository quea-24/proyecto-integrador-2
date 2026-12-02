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
                    <th>N° Orden</th><th>Producto</th><th>Planificado (qq)</th>
                    <th>Producido</th><th>Merma</th>
                    <th>Fecha Inicio</th><th>Estado / Casilla Secado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($ordenes as $o): ?>
                <?php
                    $badges = [
                        'planificada' => 'info',
                        'en_proceso'  => 'warning',
                        'en_secado'   => 'primary',
                        'completada'  => 'success',
                        'cancelada'   => 'danger'
                    ];
                    $secadoListo = !empty($o['secado_listo']);
                    $defDias     = (float)($o['tiempo_secado_dias'] ?? 2.00);
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['numero_orden']) ?></strong></td>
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
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= $o['fecha_inicio'] ?></td>
                    <td>
                        <?php if ($o['estado'] === 'en_secado' && !empty($o['secado_id'])): ?>
                            <span class="badge badge-<?= $secadoListo ? 'success' : 'warning' ?>" data-secado-badge="<?= (int)$o['secado_id'] ?>">
                                <?= $secadoListo ? '¡SECO - LISTO!' : 'EN SECADO' ?>
                            </span>
                            <small class="d-block text-muted">
                                Planta <?= htmlspecialchars($o['secado_planta'] ?? '') ?> · <strong><?= htmlspecialchars($o['casilla_codigo'] ?? '') ?></strong>
                                (<?= Secado::formatearDias((float)($o['secado_tiempo_dias'] ?? 0)) ?>)
                            </small>
                            <small class="d-block font-weight-bold <?= $secadoListo ? 'text-success' : 'text-primary' ?>"
                                   data-secado-timer="<?= (int)$o['secado_id'] ?>"
                                   data-segundos-restantes="<?= (int)($o['secado_segundos_restantes'] ?? 0) ?>"
                                   data-total-segundos="<?= max(1, (int)round((float)($o['secado_tiempo_dias'] ?? 2) * 86400)) ?>">
                                <?= $secadoListo ? '¡00:00:00 (SECO)!' : 'Calculando...' ?>
                            </small>
                        <?php else: ?>
                            <span class="badge badge-<?= $badges[$o['estado']] ?? 'info' ?>"><?= strtoupper(str_replace('_', ' ', $o['estado'])) ?></span>
                            <?php if (!empty($o['casilla_codigo']) && $o['estado'] === 'completada'): ?>
                                <small class="d-block text-muted">Secado: Planta <?= htmlspecialchars($o['secado_planta']) ?> · <?= htmlspecialchars($o['casilla_codigo']) ?></small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td style="white-space:nowrap;">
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
                            <button type="button"
                                    class="btn btn-sm btn-warning font-weight-bold mr-1 btn-enviar-secado"
                                    data-orden-id="<?= (int)$o['id'] ?>"
                                    data-orden-num="<?= htmlspecialchars($o['numero_orden']) ?>"
                                    data-producto="<?= htmlspecialchars($o['producto']) ?>"
                                    data-dias="<?= htmlspecialchars((string)$defDias) ?>">
                                <i class="fas fa-temperature-high mr-1"></i> Enviar a Secado (Obligatorio)
                            </button>
                        <?php elseif ($o['estado'] === 'en_secado'): ?>
                            <a href="index.php?c=secado&a=index" class="btn btn-sm btn-outline-primary mr-1" title="Ver casillas o modificar días de secado">
                                <i class="fas fa-stopwatch mr-1"></i> Secado
                            </a>
                            <a href="index.php?c=produccion&a=completar&id=<?= $o['id'] ?>" class="btn btn-sm <?= $secadoListo ? 'btn-success font-weight-bold' : 'btn-outline-success' ?>">
                                <i class="fas fa-box-open mr-1"></i> Pasar a Terminado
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

<!-- Modal Enviar a Secado desde Producción -->
<div class="modal fade" id="modalProdSecado" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="index.php?c=secado&a=iniciar" class="modal-content" style="border-radius:12px;">
            <div class="modal-header bg-warning">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-temperature-high mr-2"></i>Enviar Orden a Secado (Planta A / B)
                </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="orden_produccion_id" id="prodSecOrdenId">
                <input type="hidden" name="redirect_to" value="produccion">
                <div class="alert alert-light border mb-3">
                    <div><strong>Orden:</strong> <span id="prodSecOrdenLabel"></span></div>
                    <div><strong>Fideo:</strong> <span id="prodSecProdLabel"></span></div>
                </div>
                <div class="form-row">
                    <div class="form-group col-5">
                        <label>Planta <span class="text-danger">*</span></label>
                        <select id="prodSecPlanta" class="form-control font-weight-bold" required>
                            <option value="A">Planta A</option>
                            <option value="B">Planta B</option>
                        </select>
                    </div>
                    <div class="form-group col-7">
                        <label>Casilla Libre <span class="text-danger">*</span></label>
                        <select name="casilla_id" id="prodSecCasilla" class="form-control font-weight-bold" required>
                            <option value="">-- Seleccione casilla --</option>
                            <?php foreach ($casillasDisponibles ?? [] as $cd): ?>
                                <option value="<?= (int)$cd['id'] ?>" data-planta="<?= htmlspecialchars($cd['planta']) ?>">
                                    Planta <?= htmlspecialchars($cd['planta']) ?> · <?= htmlspecialchars($cd['codigo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Días de Secado <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="dias" id="prodSecDias" class="form-control font-weight-bold" step="0.01" min="0.01" max="30" required>
                        <div class="input-group-append"><span class="input-group-text font-weight-bold">días</span></div>
                    </div>
                    <small class="form-text text-muted">El tiempo se mide en días y puede modificarse después.</small>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label>Temperatura (°C)</label>
                        <input type="number" name="temperatura" class="form-control" step="0.5" value="55.0">
                    </div>
                    <div class="form-group col-6">
                        <label>Humedad Objetivo (%)</label>
                        <input type="number" name="humedad_objetivo" class="form-control" step="0.5" value="12.5">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="2" placeholder="Opcional..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning font-weight-bold" <?= empty($casillasDisponibles) ? 'disabled' : '' ?>>
                    <i class="fas fa-play mr-1"></i> Iniciar Secado
                </button>
            </div>
        </form>
    </div>
</div>

<script>
$(function(){
    $('#tablaOrdenes').DataTable({ pageLength: 15, order: [[0,'desc']] });

    function filtrarProdCasillas() {
        const planta = $('#prodSecPlanta').val();
        let firstVal = '';
        $('#prodSecCasilla option').each(function() {
            const val = $(this).val();
            if (!val) return;
            const ok = $(this).data('planta') === planta;
            $(this).toggle(ok).prop('disabled', !ok);
            if (ok && !firstVal) firstVal = val;
        });
        $('#prodSecCasilla').val(firstVal);
    }

    $('#prodSecPlanta').on('change', filtrarProdCasillas);

    $(document).on('click', '.btn-enviar-secado', function() {
        $('#prodSecOrdenId').val(this.dataset.ordenId);
        $('#prodSecOrdenLabel').text(this.dataset.ordenNum);
        $('#prodSecProdLabel').text(this.dataset.producto);
        $('#prodSecDias').val(this.dataset.dias);
        filtrarProdCasillas();
        $('#modalProdSecado').modal('show');
    });
});
</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
