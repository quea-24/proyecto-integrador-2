<?php
// controllers/InventarioController.php
// BUGFIX: Este controlador faltaba — el router lo referenciaba pero el archivo no existía.

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Producto.php';   // Contiene MovimientoInventario

class InventarioController extends Controller
{
    private MovimientoInventario $movModel;

    public function __construct()
    {
        $this->movModel = new MovimientoInventario();
    }

    /** Listado de movimientos de inventario */
    public function index(): void
    {
        $this->requireLogin();
        $movimientos = $this->movModel->getAll();
        $this->view('inventario/index', compact('movimientos'));
    }

    /** Registrar entrada manual de materia prima o producto */
    public function registrar(): void
    {
        $this->requireLogin();

        if (!$this->hasPermission('inventario', 'crear')) {
            $this->setFlash('danger', 'No tiene permiso para esta acción.');
            $this->redirect('index.php?c=inventario&a=index');
            return;
        }

        $error = '';

        // Cargar listas para el formulario
        $db  = Database::getInstance()->getConnection();
        $mps = $db->query("SELECT id, nombre, stock_actual, unidad FROM materias_primas WHERE activo = 1 ORDER BY nombre")->fetchAll();
        $productos = $db->query("SELECT id, nombre, stock_actual FROM productos WHERE activo = 1 ORDER BY nombre")->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipoItem = $_POST['tipo_item']   ?? '';
            $itemId   = (int)($_POST['item_id']    ?? 0);
            $tipoMov  = $_POST['tipo_movimiento'] ?? '';
            $cantidad = (float)($_POST['cantidad'] ?? 0);
            $motivo   = trim($_POST['motivo']      ?? '');
            $obs      = trim($_POST['observaciones'] ?? '');

            if (!in_array($tipoItem, ['materia_prima', 'producto']) ||
                !$itemId || !in_array($tipoMov, ['entrada', 'salida']) ||
                $cantidad <= 0 || empty($motivo)) {
                $error = 'Complete todos los campos obligatorios correctamente.';
            } else {
                $ok = $this->movModel->registrar(
                    $tipoItem,
                    $itemId,
                    $tipoMov,
                    $cantidad,
                    $motivo,
                    $_SESSION['usuario_id'],
                    null,
                    $obs
                );

                if ($ok) {
                    $this->logAuditoria('REGISTRAR', 'inventario',
                        "Movimiento $tipoMov de $cantidad en $tipoItem ID $itemId");
                    $this->setFlash('success', 'Movimiento registrado correctamente.');
                    $this->redirect('index.php?c=inventario&a=index');
                    return;
                } else {
                    $error = 'No se pudo registrar el movimiento. Verifique el stock disponible.';
                }
            }
        }

        $this->view('inventario/registrar', compact('mps', 'productos', 'error'));
    }
}
