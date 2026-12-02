<?php
// controllers/SecadoController.php
// Controlador para la gestión de tiempos de secado (en días) por Planta A/B y Casillas

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Secado.php';
require_once __DIR__ . '/../models/Producto.php';

class SecadoController extends Controller {
    private Secado $model;
    private OrdenProduccion $opModel;

    public function __construct() {
        $this->model   = new Secado();
        $this->opModel = new OrdenProduccion();
    }

    /**
     * Vista principal: Mapa de Casillas (Planta A y Planta B), lotes en secado y configuración por días
     */
    public function index(): void {
        $this->requireLogin();
        if (!$this->hasPermission('secado', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para acceder al módulo de secado.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $casillas            = $this->model->getCasillasConEstado();
        $casillasDisponibles = $this->model->getCasillasDisponibles();
        $activos             = $this->model->getActivos();
        $pendientesSecado    = $this->model->getOrdenesPendientesSecado();
        $productosSecado     = $this->model->getProductosTiempoSecado();
        $historial           = $this->model->getHistorial(30);
        $kpis                = $this->model->getKpis();

        $this->view('secado/index', compact(
            'casillas',
            'casillasDisponibles',
            'activos',
            'pendientesSecado',
            'productosSecado',
            'historial',
            'kpis'
        ));
    }

    /**
     * Envía una orden 'en_proceso' a una casilla de secado (Planta A o B) por N días
     */
    public function iniciar(): void {
        $this->requireLogin();
        if (!$this->hasPermission('secado', 'crear')) {
            $this->setFlash('danger', 'No tiene permiso para enviar órdenes a secado.');
            $this->redirect('index.php?c=secado&a=index');
            return;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $ordenId     = (int)($_POST['orden_produccion_id'] ?? 0);
            $casillaId   = (int)($_POST['casilla_id'] ?? 0);
            $dias        = (float)($_POST['dias'] ?? 0);
            $temperatura = isset($_POST['temperatura']) && $_POST['temperatura'] !== '' ? (float)$_POST['temperatura'] : 55.0;
            $humedad     = isset($_POST['humedad_objetivo']) && $_POST['humedad_objetivo'] !== '' ? (float)$_POST['humedad_objetivo'] : 12.5;
            $obs         = trim($_POST['observaciones'] ?? '');

            try {
                if ($casillaId <= 0) {
                    throw new Exception('Debe seleccionar una Planta (A o B) y una Casilla disponible para el fideo.');
                }
                $orden = $this->opModel->findById($ordenId);
                if (!$orden) {
                    throw new Exception('Orden de producción no encontrada.');
                }

                $this->model->iniciarSecado($ordenId, $casillaId, $dias, $temperatura, $humedad, $obs, (int)$_SESSION['usuario_id']);
                $tiempoFmt = Secado::formatearDias($dias);
                $this->logAuditoria('INICIAR_SECADO', 'secado', "Orden {$orden['numero_orden']} enviada a casilla #$casillaId ($tiempoFmt)");
                $this->setFlash('success', "Orden {$orden['numero_orden']} enviada a secado ($tiempoFmt). El sistema le avisará cuando esté seco.");
            } catch (Exception $e) {
                $this->setFlash('danger', $e->getMessage());
            }

            $origen = $_POST['redirect_to'] ?? 'secado';
            if ($origen === 'produccion') {
                $this->redirect('index.php?c=produccion&a=index');
            } else {
                $this->redirect('index.php?c=secado&a=index');
            }
            return;
        }

        $this->redirect('index.php?c=secado&a=index');
    }

    /**
     * Modifica los días de secado (y opcionalmente la casilla) de un lote activo
     */
    public function modificarTiempo(): void {
        $this->requireLogin();
        if (!$this->hasPermission('secado', 'editar')) {
            $this->setFlash('danger', 'No tiene permiso para modificar el tiempo de secado.');
            $this->redirect('index.php?c=secado&a=index');
            return;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $secadoId    = (int)($_POST['secado_id'] ?? 0);
            $dias        = (float)($_POST['dias'] ?? 0);
            $casillaId   = !empty($_POST['casilla_id']) ? (int)$_POST['casilla_id'] : null;
            $modoCalculo = ($_POST['modo_calculo'] ?? 'desde_inicio') === 'desde_ahora' ? 'desde_ahora' : 'desde_inicio';
            $temperatura = isset($_POST['temperatura']) && $_POST['temperatura'] !== '' ? (float)$_POST['temperatura'] : 55.0;
            $humedad     = isset($_POST['humedad_objetivo']) && $_POST['humedad_objetivo'] !== '' ? (float)$_POST['humedad_objetivo'] : 12.5;
            $obs         = trim($_POST['observaciones'] ?? '');

            try {
                if ($secadoId <= 0 || $dias <= 0) {
                    throw new Exception('Debe indicar una cantidad de días válida mayor a 0.');
                }

                $ok = $this->model->modificarTiempoLote($secadoId, $dias, $casillaId, $temperatura, $humedad, $obs, $modoCalculo);
                if ($ok) {
                    $tiempoFmt = Secado::formatearDias($dias);
                    $this->logAuditoria('MODIFICAR_SECADO', 'secado', "Lote secado #$secadoId modificado a $tiempoFmt ($modoCalculo)");
                    $this->setFlash('success', "Tiempo de secado actualizado correctamente ($tiempoFmt).");
                } else {
                    $this->setFlash('danger', 'No se pudo actualizar el tiempo de secado.');
                }
            } catch (Exception $e) {
                $this->setFlash('danger', $e->getMessage());
            }
        }

        $this->redirect('index.php?c=secado&a=index');
    }

    /**
     * Modifica el tiempo estándar de secado (en días) de una variedad de fideo
     */
    public function configurarProducto(): void {
        $this->requireLogin();
        if (!$this->hasPermission('secado', 'editar')) {
            $this->setFlash('danger', 'No tiene permiso para configurar tiempos de secado.');
            $this->redirect('index.php?c=secado&a=index');
            return;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $productoId = (int)($_POST['producto_id'] ?? 0);
            $dias       = (float)($_POST['dias'] ?? 0);

            if ($productoId <= 0 || $dias <= 0) {
                $this->setFlash('danger', 'Seleccione un producto y un tiempo mayor a 0 días.');
            } else {
                $ok = $this->model->actualizarTiempoProducto($productoId, $dias);
                if ($ok) {
                    $tiempoFmt = Secado::formatearDias($dias);
                    $this->logAuditoria('CONFIG_SECADO', 'secado', "Tiempo estándar del producto #$productoId actualizado a $tiempoFmt");
                    $this->setFlash('success', "Tiempo estándar de secado actualizado a $tiempoFmt.");
                } else {
                    $this->setFlash('danger', 'No se pudo actualizar el tiempo del producto.');
                }
            }
        }

        $this->redirect('index.php?c=secado&a=index');
    }

    /**
     * Crea una nueva casilla de secado en Planta A o Planta B
     */
    public function crearCasilla(): void {
        $this->requireLogin();
        if (!$this->hasPermission('secado', 'crear')) {
            $this->setFlash('danger', 'No tiene permiso para crear casillas de secado.');
            $this->redirect('index.php?c=secado&a=index');
            return;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $planta    = trim($_POST['planta'] ?? '');
            $codigo    = strtoupper(trim($_POST['codigo'] ?? ''));
            $nombre    = trim($_POST['nombre'] ?? '');
            $capacidad = (float)($_POST['capacidad_qq'] ?? 25);

            try {
                if (!in_array($planta, ['A', 'B'], true) || empty($codigo) || empty($nombre)) {
                    throw new Exception('Complete planta, código y nombre de la casilla.');
                }
                $this->model->crearCasilla($planta, $codigo, $nombre, $capacidad > 0 ? $capacidad : 25.0);
                $this->logAuditoria('CREAR_CASILLA', 'secado', "Nueva casilla $codigo en Planta $planta");
                $this->setFlash('success', "Casilla $codigo agregada correctamente a Planta $planta.");
            } catch (Exception $e) {
                $this->setFlash('danger', 'No se pudo crear la casilla: ' . $e->getMessage());
            }
        }

        $this->redirect('index.php?c=secado&a=index');
    }

    /**
     * Endpoint JSON para verificar alertas de secado en tiempo real
     */
    public function estadoAjax(): void {
        if (empty($_SESSION['usuario_id'])) {
            header('Content-Type: application/json');
            echo json_encode(['activos' => [], 'listos' => []]);
            return;
        }

        $activos = $this->model->getActivos();
        $listos  = $this->model->getListosParaTerminado();

        header('Content-Type: application/json');
        echo json_encode([
            'activos' => $activos,
            'listos'  => $listos,
        ]);
    }
}
