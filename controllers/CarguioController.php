<?php
// controllers/CarguioController.php
// Controlador para la gestión de órdenes de carguío de producto terminado a camiones

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/OrdenCarguio.php';
require_once __DIR__ . '/../models/Producto.php';

class CarguioController extends Controller {
    private OrdenCarguio $model;
    private Producto $prodModel;

    public function __construct() {
        $this->model     = new OrdenCarguio();
        $this->prodModel = new Producto();
    }

    /**
     * Listado principal de órdenes de carguío
     */
    public function index(): void {
        $this->requireLogin();
        if (!$this->hasPermission('carguio', 'ver')) {
            $this->setFlash('danger', 'No tiene permisos para ver las órdenes de carguío.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $ordenes = $this->model->getAll();
        $kpis    = $this->model->getKpis();

        $this->view('carguio/index', compact('ordenes', 'kpis'));
    }

    /**
     * Formulario para registrar un nuevo carguío a camión
     */
    public function create(): void {
        $this->requireLogin();
        if (!$this->hasPermission('carguio', 'crear')) {
            $this->setFlash('danger', 'No tiene permisos para registrar órdenes de carguío.');
            $this->redirect('index.php?c=carguio&a=index');
            return;
        }

        $error = '';
        $productos = $this->prodModel->getAll();
        $numeroOrden = $this->model->generarNumeroOrden();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $chofer        = trim($_POST['chofer'] ?? '');
            $placa         = strtoupper(trim($_POST['placa'] ?? ''));
            $fechaCarguio  = trim($_POST['fecha_carguio'] ?? date('Y-m-d H:i'));
            $destino       = trim($_POST['destino'] ?? '');
            $observaciones = trim($_POST['observaciones'] ?? '');

            $prodIds       = $_POST['producto_id'] ?? [];
            $cantidades    = $_POST['cantidad'] ?? [];
            $precios       = $_POST['precio_unitario'] ?? [];

            if (empty($chofer) || empty($placa)) {
                $error = 'El nombre del chofer y la placa del vehículo son obligatorios.';
            } elseif (empty($prodIds) || !is_array($prodIds)) {
                $error = 'Debe agregar al menos un producto a la orden de carguío.';
            } else {
                $detalles = [];
                $totalBultos = 0;
                $totalPrecio = 0;

                for ($i = 0; $i < count($prodIds); $i++) {
                    $pId  = (int)($prodIds[$i] ?? 0);
                    $cant = (float)($cantidades[$i] ?? 0);
                    $prec = (float)($precios[$i] ?? 0);

                    if ($pId > 0 && $cant > 0) {
                        $subtotal = round($cant * $prec, 2);
                        $detalles[] = [
                            'producto_id'     => $pId,
                            'cantidad'        => $cant,
                            'precio_unitario' => $prec,
                            'subtotal'        => $subtotal,
                        ];
                        $totalBultos += $cant;
                        $totalPrecio += $subtotal;
                    }
                }

                if (empty($detalles)) {
                    $error = 'Ingrese cantidades válidas mayores a cero para los productos seleccionados.';
                } else {
                    $header = [
                        'numero_orden'  => $numeroOrden,
                        'chofer'        => $chofer,
                        'placa'         => $placa,
                        'fecha_carguio' => $fechaCarguio,
                        'destino'       => $destino,
                        'total_bultos'  => $totalBultos,
                        'total_precio'  => $totalPrecio,
                        'observaciones' => $observaciones,
                    ];

                    try {
                        $newId = $this->model->createOrden($header, $detalles, $_SESSION['usuario_id']);
                        if ($newId) {
                            $this->logAuditoria('CREAR', 'carguio', "Orden de carguío $numeroOrden generada (Chofer: $chofer, Placa: $placa, Total: Bs $totalPrecio)");
                            $this->setFlash('success', "Orden de carguío $numeroOrden registrada con éxito. Ya puede imprimirla.");
                            $this->redirect("index.php?c=carguio&a=imprimir&id=$newId");
                            return;
                        } else {
                            $error = 'No se pudo registrar la orden de carguío.';
                        }
                    } catch (Exception $e) {
                        $error = $e->getMessage();
                    }
                }
            }
        }

        $this->view('carguio/create', compact('productos', 'numeroOrden', 'error'));
    }

    /**
     * Vista de impresión y detalle oficial de la orden de carguío
     */
    public function imprimir(): void {
        $this->requireLogin();
        if (!$this->hasPermission('carguio', 'ver')) {
            $this->setFlash('danger', 'No tiene permisos para ver esta orden.');
            $this->redirect('index.php?c=carguio&a=index');
            return;
        }

        $id = (int)($_GET['id'] ?? 0);
        $orden = $this->model->findById($id);

        if (!$orden) {
            $this->setFlash('danger', 'Orden de carguío no encontrada.');
            $this->redirect('index.php?c=carguio&a=index');
            return;
        }

        $detalles = $this->model->getDetalle($id);

        $this->view('carguio/imprimir', compact('orden', 'detalles'));
    }

    /**
     * Anular una orden de carguío y reintegrar el stock
     */
    public function anular(): void {
        $this->requireLogin();
        if (!$this->hasPermission('carguio', 'editar') && !$this->hasPermission('carguio', 'eliminar')) {
            $this->setFlash('danger', 'No tiene permisos para anular órdenes de carguío.');
            $this->redirect('index.php?c=carguio&a=index');
            return;
        }

        $id = (int)($_GET['id'] ?? 0);
        $orden = $this->model->findById($id);

        if (!$orden) {
            $this->setFlash('danger', 'Orden no encontrada.');
            $this->redirect('index.php?c=carguio&a=index');
            return;
        }

        if ($orden['estado'] === 'anulado') {
            $this->setFlash('warning', 'La orden ya se encuentra anulada.');
            $this->redirect('index.php?c=carguio&a=index');
            return;
        }

        $ok = $this->model->anular($id, $_SESSION['usuario_id']);
        if ($ok) {
            $this->logAuditoria('ANULAR', 'carguio', "Anuló orden de carguío {$orden['numero_orden']} y reintegró stock");
            $this->setFlash('warning', "Orden de carguío {$orden['numero_orden']} anulada y stock devuelto a inventario.");
        } else {
            $this->setFlash('danger', 'No se pudo anular la orden de carguío.');
        }

        $this->redirect('index.php?c=carguio&a=index');
    }
}
