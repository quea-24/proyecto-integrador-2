<?php
// controllers/CompraController.php
// Controlador para registrar ingresos por compra de materias primas a proveedores

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/CompraMateriaPrima.php';
require_once __DIR__ . '/../models/Proveedor.php';
require_once __DIR__ . '/../models/MateriaPrima.php';

class CompraController extends Controller {
    private CompraMateriaPrima $model;
    private Proveedor $provModel;
    private MateriaPrima $mpModel;

    public function __construct() {
        $this->model     = new CompraMateriaPrima();
        $this->provModel = new Proveedor();
        $this->mpModel   = new MateriaPrima();
    }

    /**
     * Listado de compras de materia prima
     */
    public function index(): void {
        $this->requireLogin();
        if (!$this->hasPermission('compras', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para ver compras.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $compras = $this->model->getAll();
        $kpis    = $this->model->getKpis();

        $this->view('compras/index', compact('compras', 'kpis'));
    }

    /**
     * Registrar nueva compra de materia prima (guarda proveedor, fecha de compra y suma stock)
     */
    public function create(): void {
        $this->requireLogin();
        if (!$this->hasPermission('compras', 'crear')) {
            $this->setFlash('danger', 'No tiene permiso para registrar compras.');
            $this->redirect('index.php?c=compras&a=index');
            return;
        }

        $error         = '';
        $proveedores   = $this->provModel->getAll();
        $materias      = $this->mpModel->getAll();
        $numeroCompra  = $this->model->generarNumeroCompra();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $proveedorId   = (int)($_POST['proveedor_id'] ?? 0);
            $fechaCompra   = trim($_POST['fecha_compra'] ?? date('Y-m-d'));
            $numeroFactura = trim($_POST['numero_factura'] ?? '');
            $obs           = trim($_POST['observaciones'] ?? '');

            $mpIds      = $_POST['materia_prima_id'] ?? [];
            $cantidades = $_POST['cantidad'] ?? [];
            $precios    = $_POST['precio_unitario'] ?? [];

            if ($proveedorId <= 0 || empty($fechaCompra)) {
                $error = 'Debe seleccionar un proveedor y la fecha de compra.';
            } elseif (empty($mpIds) || !is_array($mpIds)) {
                $error = 'Debe agregar al menos una materia prima comprada.';
            } else {
                $detalles    = [];
                $totalCompra = 0;

                for ($i = 0; $i < count($mpIds); $i++) {
                    $mpId = (int)($mpIds[$i] ?? 0);
                    $cant = (float)($cantidades[$i] ?? 0);
                    $prec = (float)($precios[$i] ?? 0);

                    if ($mpId > 0 && $cant > 0 && $prec >= 0) {
                        $sub = round($cant * $prec, 2);
                        $detalles[] = [
                            'materia_prima_id' => $mpId,
                            'cantidad'         => $cant,
                            'precio_unitario'  => $prec,
                            'subtotal'         => $sub,
                        ];
                        $totalCompra += $sub;
                    }
                }

                if (empty($detalles)) {
                    $error = 'Ingrese cantidades válidas mayores a cero para los insumos comprados.';
                } else {
                    try {
                        $newId = $this->model->registrarCompra([
                            'numero_compra'  => $numeroCompra,
                            'proveedor_id'   => $proveedorId,
                            'fecha_compra'   => $fechaCompra,
                            'numero_factura' => $numeroFactura,
                            'total_compra'   => round($totalCompra, 2),
                            'observaciones'  => $obs,
                        ], $detalles, (int)$_SESSION['usuario_id']);

                        $this->logAuditoria('CREAR', 'compras', "Registró compra $numeroCompra (Fecha: $fechaCompra, Total: Bs $totalCompra)");
                        $this->setFlash('success', "Compra $numeroCompra registrada. El stock de materia prima fue actualizado.");
                        $this->redirect("index.php?c=compras&a=imprimir&id=$newId");
                        return;
                    } catch (Exception $e) {
                        $error = 'Error al registrar la compra: ' . $e->getMessage();
                    }
                }
            }
        }

        $this->view('compras/create', compact('proveedores', 'materias', 'numeroCompra', 'error'));
    }

    /**
     * Comprobante imprimible de ingreso por compra
     */
    public function imprimir(): void {
        $this->requireLogin();
        if (!$this->hasPermission('compras', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para ver esta compra.');
            $this->redirect('index.php?c=compras&a=index');
            return;
        }

        $id     = (int)($_GET['id'] ?? 0);
        $compra = $this->model->findCompraById($id);
        if (!$compra) {
            $this->setFlash('danger', 'Compra no encontrada.');
            $this->redirect('index.php?c=compras&a=index');
            return;
        }

        $detalles = $this->model->getDetalle($id);
        $this->view('compras/imprimir', compact('compra', 'detalles'));
    }

    /**
     * Anular una compra y revertir el ingreso en stock
     */
    public function anular(): void {
        $this->requireLogin();
        if (!$this->hasPermission('compras', 'editar') && !$this->hasPermission('compras', 'eliminar')) {
            $this->setFlash('danger', 'No tiene permiso para anular compras.');
            $this->redirect('index.php?c=compras&a=index');
            return;
        }

        $id = (int)($_GET['id'] ?? 0);
        try {
            $this->model->anularCompra($id, (int)$_SESSION['usuario_id']);
            $this->logAuditoria('ANULAR', 'compras', "Anuló compra ID $id y revirtió stock");
            $this->setFlash('warning', 'Compra anulada y stock revertido correctamente.');
        } catch (Exception $e) {
            $this->setFlash('danger', $e->getMessage());
        }

        $this->redirect('index.php?c=compras&a=index');
    }
}
