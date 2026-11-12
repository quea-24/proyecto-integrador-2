<?php
// controllers/RecetaController.php
// Controlador para gestión y modificación de recetas e ingredientes de fideos

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Receta.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/MateriaPrima.php';

class RecetaController extends Controller {
    private Receta $recetaModel;
    private Producto $prodModel;
    private MateriaPrima $mpModel;

    public function __construct() {
        $this->recetaModel = new Receta();
        $this->prodModel   = new Producto();
        $this->mpModel     = new MateriaPrima();
    }

    /**
     * Listado general de productos y estado de sus recetas
     */
    public function index(): void {
        $this->requireLogin();
        if (!$this->hasPermission('recetas', 'ver')) {
            $this->setFlash('danger', 'No tiene permisos para acceder al módulo de recetas.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $productos = $this->recetaModel->getProductosConReceta();
        $this->view('recetas/index', compact('productos'));
    }

    /**
     * Ver y editar la receta de un producto específico
     */
    public function edit(): void {
        $this->requireLogin();
        if (!$this->hasPermission('recetas', 'editar') && !$this->hasPermission('recetas', 'ver')) {
            $this->setFlash('danger', 'No tiene permisos para modificar recetas.');
            $this->redirect('index.php?c=recetas&a=index');
            return;
        }

        $productoId = (int)($_GET['producto_id'] ?? $_GET['id'] ?? 0);
        $producto   = $this->prodModel->findById($productoId);

        if (!$producto) {
            $this->setFlash('danger', 'Producto no encontrado.');
            $this->redirect('index.php?c=recetas&a=index');
            return;
        }

        $error = '';

        // Si es una petición POST para actualizar cantidades existentes
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'actualizar_cantidades') {
            if (!$this->hasPermission('recetas', 'editar')) {
                $this->setFlash('danger', 'No tiene permisos para editar la receta.');
                $this->redirect("index.php?c=recetas&a=edit&producto_id=$productoId");
                return;
            }

            $cantidades = $_POST['cantidades'] ?? [];
            if (!empty($cantidades) && is_array($cantidades)) {
                $actualizados = 0;
                foreach ($cantidades as $formulaId => $cantidad) {
                    $formulaId = (int)$formulaId;
                    $cantidad  = (float)$cantidad;
                    if ($formulaId > 0 && $cantidad >= 0) {
                        $this->recetaModel->updateCantidad($formulaId, $cantidad);
                        $actualizados++;
                    }
                }
                $this->logAuditoria('EDITAR', 'recetas', "Actualizó cantidades de receta de {$producto['nombre']} ($actualizados ingredientes)");
                $this->setFlash('success', 'Cantidades de la receta actualizadas correctamente.');
                $this->redirect("index.php?c=recetas&a=edit&producto_id=$productoId");
                return;
            } else {
                $error = 'No se proporcionaron cantidades válidas.';
            }
        }

        $ingredientes = $this->recetaModel->getDetalleReceta($productoId);
        $materiasDisponibles = $this->recetaModel->getMateriasPrimasDisponibles($productoId);

        $this->view('recetas/edit', compact('producto', 'ingredientes', 'materiasDisponibles', 'error'));
    }

    /**
     * Agrega un nuevo ingrediente (materia prima) a la receta
     */
    public function agregarIngrediente(): void {
        $this->requireLogin();
        if (!$this->hasPermission('recetas', 'crear') && !$this->hasPermission('recetas', 'editar')) {
            $this->setFlash('danger', 'No tiene permisos para agregar ingredientes.');
            $this->redirect('index.php?c=recetas&a=index');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productoId     = (int)($_POST['producto_id'] ?? 0);
            $materiaPrimaId = (int)($_POST['materia_prima_id'] ?? 0);
            $cantidad       = (float)($_POST['cantidad'] ?? 0);

            if ($productoId <= 0 || $materiaPrimaId <= 0 || $cantidad <= 0) {
                $this->setFlash('danger', 'Seleccione una materia prima válida e ingrese una cantidad mayor a cero.');
                $this->redirect("index.php?c=recetas&a=edit&producto_id=$productoId");
                return;
            }

            $ok = $this->recetaModel->addIngrediente($productoId, $materiaPrimaId, $cantidad);
            if ($ok) {
                $this->logAuditoria('AGREGAR_INGREDIENTE', 'recetas', "Agregó MP $materiaPrimaId a producto $productoId (Cant: $cantidad)");
                $this->setFlash('success', 'Ingrediente agregado a la receta exitosamente.');
            } else {
                $this->setFlash('danger', 'No se pudo agregar el ingrediente a la receta.');
            }

            $this->redirect("index.php?c=recetas&a=edit&producto_id=$productoId");
            return;
        }

        $this->redirect('index.php?c=recetas&a=index');
    }

    /**
     * Quita un ingrediente de la receta
     */
    public function eliminarIngrediente(): void {
        $this->requireLogin();
        if (!$this->hasPermission('recetas', 'eliminar') && !$this->hasPermission('recetas', 'editar')) {
            $this->setFlash('danger', 'No tiene permisos para eliminar ingredientes de la receta.');
            $this->redirect('index.php?c=recetas&a=index');
            return;
        }

        $formulaId  = (int)($_GET['formula_id'] ?? 0);
        $productoId = (int)($_GET['producto_id'] ?? 0);

        if ($formulaId <= 0 || $productoId <= 0) {
            $this->setFlash('danger', 'Parámetros inválidos para eliminar el ingrediente.');
            $this->redirect('index.php?c=recetas&a=index');
            return;
        }

        $ok = $this->recetaModel->deleteIngrediente($formulaId);
        if ($ok) {
            $this->logAuditoria('ELIMINAR_INGREDIENTE', 'recetas', "Eliminó ingrediente formula_id $formulaId del producto $productoId");
            $this->setFlash('warning', 'Ingrediente removido de la receta.');
        } else {
            $this->setFlash('danger', 'No se pudo eliminar el ingrediente.');
        }

        $this->redirect("index.php?c=recetas&a=edit&producto_id=$productoId");
    }
}
