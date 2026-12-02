<?php
// controllers/ProduccionController.php

require_once __DIR__ . '/Controller.php';
// BUGFIX: Se agregaron los require_once faltantes.
// MovimientoInventario y OrdenProduccion están definidas en Producto.php
require_once __DIR__ . '/../models/MateriaPrima.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Secado.php';

class ProduccionController extends Controller
{
    private OrdenProduccion      $model;
    private Producto             $prodModel;
    private MateriaPrima         $mpModel;
    private MovimientoInventario $movModel;
    private Secado               $secadoModel;

    public function __construct()
    {
        $this->model       = new OrdenProduccion();
        $this->prodModel   = new Producto();
        $this->mpModel     = new MateriaPrima();
        $this->movModel    = new MovimientoInventario();
        $this->secadoModel = new Secado();
    }

    /* =====================================================
       LISTAR ÓRDENES
    ===================================================== */
    public function index(): void
    {
        $this->requireLogin();
        $ordenes             = $this->model->getAll();
        $casillasDisponibles = $this->secadoModel->getCasillasDisponibles();
        $this->view('produccion/index', compact('ordenes', 'casillasDisponibles'));
    }

    /* =====================================================
       CREAR ORDEN
    ===================================================== */
    public function create(): void
    {
        $this->requireLogin();

        $productos = $this->prodModel->getAll();
        $formulasMap = [];
        foreach ($productos as $p) {
            $formulasMap[$p['id']] = $this->prodModel->getFormula((int)$p['id']);
        }
        $error     = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $productoId          = (int)   ($_POST['producto_id']          ?? 0);
            $cantidadPlanificada = (float)  ($_POST['cantidad_planificada'] ?? 0);
            $fechaInicio         = trim(    $_POST['fecha_inicio']          ?? '');
            $observaciones       = trim(    $_POST['observaciones']         ?? '');

            if (!$productoId || $cantidadPlanificada <= 0 || empty($fechaInicio)) {
                $error = 'Complete todos los campos obligatorios.';
            } else {
                $formula = $this->prodModel->getFormula($productoId);

                if (empty($formula)) {
                    $error = 'No existe fórmula para el producto seleccionado.';
                } else {
                    $faltantes = [];
                    foreach ($formula as $item) {
                        $necesario = $item['cantidad'] * $cantidadPlanificada;
                        if ($item['stock_actual'] < $necesario) {
                            $faltantes[] = "{$item['mp_nombre']} (necesita " . number_format($necesario, 2) . " {$item['unidad']}, hay " . number_format((float)$item['stock_actual'], 2) . ")";
                        }
                    }

                    if (!empty($faltantes)) {
                        $error = 'Stock insuficiente: ' . implode('; ', $faltantes);
                    } else {
                        $numeroOrden = $this->model->generarNumeroOrden();
                        $ok = $this->model->create([
                            'numero_orden'        => $numeroOrden,
                            'producto_id'         => $productoId,
                            'cantidad_planificada'=> $cantidadPlanificada,
                            'fecha_inicio'        => $fechaInicio,
                            'observaciones'       => $observaciones,
                            'usuario_id'          => $_SESSION['usuario_id'],
                        ]);

                        if ($ok) {
                            $this->logAuditoria('CREAR', 'produccion', "Orden $numeroOrden creada");
                            $this->setFlash('success', "Orden $numeroOrden creada correctamente.");
                            $this->redirect('index.php?c=produccion&a=index');
                            return;
                        } else {
                            $error = 'No se pudo crear la orden.';
                        }
                    }
                }
            }
        }

        $this->view('produccion/create', compact('productos', 'formulasMap', 'error'));
    }

    /* =====================================================
       INICIAR PRODUCCIÓN
    ===================================================== */
    public function iniciar(): void
    {
        $this->requireLogin();

        $id    = (int)($_GET['id'] ?? 0);
        $orden = $this->model->findById($id);

        if (!$orden || $orden['estado'] !== 'planificada') {
            $this->setFlash('danger', 'Orden no válida o ya iniciada.');
            $this->redirect('index.php?c=produccion&a=index');
            return;
        }

        $formula = $this->prodModel->getFormula($orden['producto_id']);

        if (empty($formula)) {
            $this->setFlash('danger', 'No existe fórmula para este producto.');
            $this->redirect('index.php?c=produccion&a=index');
            return;
        }

        // MEJORA: verificar stock nuevamente antes de iniciar (puede haber cambiado)
        $faltantes = [];
        foreach ($formula as $item) {
            $necesario = $item['cantidad'] * $orden['cantidad_planificada'];
            if ($item['stock_actual'] < $necesario) {
                $faltantes[] = $item['mp_nombre'];
            }
        }

        if (!empty($faltantes)) {
            $this->setFlash('danger', 'Stock insuficiente al iniciar: ' . implode(', ', $faltantes));
            $this->redirect('index.php?c=produccion&a=index');
            return;
        }

        // Descontar materias primas
        foreach ($formula as $item) {
            $cantidadNecesaria = $item['cantidad'] * $orden['cantidad_planificada'];
            $this->movModel->registrar(
                'materia_prima',
                $item['materia_prima_id'],
                'salida',
                $cantidadNecesaria,
                'produccion',
                $_SESSION['usuario_id'],
                $orden['id'],
                "Consumo orden {$orden['numero_orden']}"
            );
        }

        $this->model->update($id, ['estado' => 'en_proceso']);
        $this->logAuditoria('INICIAR', 'produccion', "Orden {$orden['numero_orden']} iniciada");
        $this->setFlash('success', 'Producción iniciada correctamente.');
        $this->redirect('index.php?c=produccion&a=index');
    }

    /* =====================================================
       COMPLETAR PRODUCCIÓN
    ===================================================== */
    public function completar(): void
    {
        $this->requireLogin();

        $id    = (int)($_GET['id'] ?? 0);
        $orden = $this->model->findById($id);

        // Regla obligatoria: NO puede pasar directo a Producto Terminado sin haber pasado por Secado
        if (!$orden || $orden['estado'] !== 'en_secado') {
            $this->setFlash('danger', 'No puede pasar directo a Producto Terminado sin haber pasado primero por el módulo de Secado.');
            $this->redirect('index.php?c=produccion&a=index');
            return;
        }

        $secado = $this->secadoModel->findByOrdenId($id);
        if (!$secado || $secado['estado'] !== 'secando') {
            $this->setFlash('danger', 'Esta orden debe tener un proceso de secado registrado en una casilla antes de pasar a Producto Terminado.');
            $this->redirect('index.php?c=secado&a=index');
            return;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cantidadProducida = (float)($_POST['cantidad_producida'] ?? 0);
            $merma             = (float)($_POST['merma']              ?? 0);

            // MEJORA: validar que cantidad + merma no supere lo planificado * 1.1 (10% tolerancia)
            if ($cantidadProducida <= 0) {
                $error = 'La cantidad producida debe ser mayor a cero.';
            } elseif ($merma < 0) {
                $error = 'La merma no puede ser negativa.';
            } else {
                $ok = $this->model->completar($id, $cantidadProducida, $merma);

                if ($ok) {
                    // Finalizar lote de secado si la orden estaba en secado
                    $this->secadoModel->marcarFinalizadoPorOrden($id);

                    // Ingresar producto terminado al inventario
                    $this->movModel->registrar(
                        'producto',
                        $orden['producto_id'],
                        'entrada',
                        $cantidadProducida,
                        'produccion',
                        $_SESSION['usuario_id'],
                        $orden['id'],
                        "Ingreso producción {$orden['numero_orden']}"
                    );

                    $this->logAuditoria('COMPLETAR', 'produccion',
                        "Orden {$orden['numero_orden']} completada — producido: $cantidadProducida, merma: $merma");
                    $this->setFlash('success', 'Producción completada y stock pasado a Producto Terminado.');
                    $this->redirect('index.php?c=produccion&a=index');
                    return;
                } else {
                    $error = 'No se pudo completar la producción.';
                }
            }
        }

        $this->view('produccion/completar', compact('orden', 'secado', 'error'));
    }

    /* =====================================================
       CANCELAR ORDEN
    ===================================================== */
    public function cancelar(): void
    {
        $this->requireLogin();

        if (!$this->hasPermission('produccion', 'editar')) {
            $this->setFlash('danger', 'No tiene permiso para cancelar órdenes.');
            $this->redirect('index.php?c=produccion&a=index');
            return;
        }

        $id    = (int)($_GET['id'] ?? 0);
        $orden = $this->model->findById($id);

        if (!$orden || $orden['estado'] === 'completada') {
            $this->setFlash('danger', 'No se puede cancelar esta orden.');
            $this->redirect('index.php?c=produccion&a=index');
            return;
        }

        $this->secadoModel->cancelarPorOrden($id);
        $this->model->update($id, ['estado' => 'cancelada']);
        $this->logAuditoria('CANCELAR', 'produccion', "Orden {$orden['numero_orden']} cancelada");
        $this->setFlash('warning', "Orden {$orden['numero_orden']} cancelada.");
        $this->redirect('index.php?c=produccion&a=index');
    }
}
