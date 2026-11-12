<?php
// controllers/MateriaPrimaController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/MateriaPrima.php';

class MateriaPrimaController extends Controller {
    private MateriaPrima $model;

    public function __construct() {
        $this->model = new MateriaPrima();
    }

    public function index(): void {
        $this->requireLogin();
        $materias = $this->model->getAll();
        $alertas  = $this->model->getAlertas();
        $this->view('materias_primas/index', compact('materias', 'alertas'));
    }

    public function create(): void {
        $this->requireLogin();
        if (!$this->hasPermission('materias_primas', 'crear')) {
            $this->setFlash('danger', 'No tiene permiso para esta acción.');
            $this->redirect('index.php?c=materias_primas&a=index');
            return; // BUGFIX: faltaba return después del redirect
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre  = trim($_POST['nombre']          ?? '');
            $unidad  = trim($_POST['unidad']          ?? '');
            $stock   = (float)($_POST['stock_actual']    ?? 0);
            $minimo  = (float)($_POST['stock_minimo']    ?? 0);
            $precio  = (float)($_POST['precio_unitario'] ?? 0);

            // MEJORA: validación de campos obligatorios
            if (empty($nombre) || empty($unidad) || $stock < 0 || $minimo < 0 || $precio < 0) {
                $error = 'Complete todos los campos correctamente. Los valores numéricos no pueden ser negativos.';
            } else {
                $data = [
                    'nombre'          => $nombre,
                    'unidad'          => $unidad,
                    'stock_actual'    => $stock,
                    'stock_minimo'    => $minimo,
                    'precio_unitario' => $precio,
                ];
                $id = $this->model->create($data);
                $this->logAuditoria('CREAR', 'materias_primas', "Creó MP ID $id: $nombre");
                $this->setFlash('success', 'Materia prima registrada correctamente.');
                $this->redirect('index.php?c=materias_primas&a=index');
                return; // BUGFIX: faltaba return
            }
        }

        $this->view('materias_primas/create', compact('error'));
    }

    public function edit(): void {
        $this->requireLogin();
        if (!$this->hasPermission('materias_primas', 'editar')) {
            $this->setFlash('danger', 'No tiene permiso para esta acción.');
            $this->redirect('index.php?c=materias_primas&a=index');
            return;
        }

        $id = (int)($_GET['id'] ?? 0);
        $mp = $this->model->findById($id);
        if (!$mp) {
            $this->setFlash('danger', 'Materia prima no encontrada.');
            $this->redirect('index.php?c=materias_primas&a=index');
            return;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre  = trim($_POST['nombre']          ?? '');
            $unidad  = trim($_POST['unidad']          ?? '');
            $stock   = (float)($_POST['stock_actual']    ?? 0);
            $minimo  = (float)($_POST['stock_minimo']    ?? 0);
            $precio  = (float)($_POST['precio_unitario'] ?? 0);

            if (empty($nombre) || empty($unidad) || $stock < 0 || $minimo < 0 || $precio < 0) {
                $error = 'Complete todos los campos correctamente.';
            } else {
                $data = [
                    'nombre'          => $nombre,
                    'unidad'          => $unidad,
                    'stock_actual'    => $stock,
                    'stock_minimo'    => $minimo,
                    'precio_unitario' => $precio,
                ];
                $this->model->update($id, $data);
                $this->logAuditoria('EDITAR', 'materias_primas', "Editó MP ID $id");
                $this->setFlash('success', 'Materia prima actualizada correctamente.');
                $this->redirect('index.php?c=materias_primas&a=index');
                return;
            }
        }

        $this->view('materias_primas/edit', compact('mp', 'error'));
    }

    public function delete(): void {
        $this->requireLogin();
        if (!$this->hasPermission('materias_primas', 'eliminar')) {
            $this->setFlash('danger', 'No tiene permiso para esta acción.');
            $this->redirect('index.php?c=materias_primas&a=index');
            return;
        }
        $id = (int)($_GET['id'] ?? 0);
        $this->model->softDelete($id);
        $this->logAuditoria('ELIMINAR', 'materias_primas', "Eliminó MP ID $id");
        $this->setFlash('success', 'Materia prima eliminada.');
        $this->redirect('index.php?c=materias_primas&a=index');
    }
}

// ============================================================
// ProductoController (en el mismo archivo)
// ============================================================

require_once __DIR__ . '/../models/Producto.php';

class ProductoController extends Controller {
    private Producto $model;

    public function __construct() {
        $this->model = new Producto();
    }

    public function index(): void {
        $this->requireLogin();
        $productos = $this->model->getAll();
        $alertasProductos = $this->model->getAlertasProductos();
        $this->view('productos/index', compact('productos', 'alertasProductos'));
    }

    public function create(): void {
        $this->requireLogin();
        if (!$this->hasPermission('productos', 'crear')) {
            $this->setFlash('danger', 'No tiene permiso para esta acción.');
            $this->redirect('index.php?c=productos&a=index');
            return;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigo  = strtoupper(trim($_POST['codigo']       ?? ''));
            $nombre  = trim($_POST['nombre']       ?? '');
            $desc    = trim($_POST['descripcion']  ?? '');
            $unidad  = trim($_POST['unidad']       ?? '');
            $precio  = (float)($_POST['precio_venta']  ?? 0);
            $stock   = (float)($_POST['stock_actual']  ?? 0);
            $minimo  = (float)($_POST['stock_minimo']  ?? 0);

            if (empty($codigo) || empty($nombre) || empty($unidad) || $precio < 0) {
                $error = 'Complete todos los campos obligatorios.';
            } else {
                $data = [
                    'codigo'       => $codigo,
                    'nombre'       => $nombre,
                    'descripcion'  => $desc,
                    'unidad'       => $unidad,
                    'precio_venta' => $precio,
                    'stock_actual' => $stock,
                    'stock_minimo' => $minimo,
                ];
                $id = $this->model->create($data);
                $this->logAuditoria('CREAR', 'productos', "Creó producto ID $id: $nombre");
                $this->setFlash('success', 'Producto registrado correctamente.');
                $this->redirect('index.php?c=productos&a=index');
                return;
            }
        }
        $this->view('productos/create', compact('error'));
    }

    public function edit(): void {
        $this->requireLogin();
        if (!$this->hasPermission('productos', 'editar')) {
            $this->setFlash('danger', 'No tiene permiso para esta acción.');
            $this->redirect('index.php?c=productos&a=index');
            return;
        }
        $id      = (int)($_GET['id'] ?? 0);
        $producto = $this->model->findById($id);
        if (!$producto) {
            $this->setFlash('danger', 'Producto no encontrado.');
            $this->redirect('index.php?c=productos&a=index');
            return;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre  = trim($_POST['nombre']       ?? '');
            $desc    = trim($_POST['descripcion']  ?? '');
            $unidad  = trim($_POST['unidad']       ?? '');
            $precio  = (float)($_POST['precio_venta']  ?? 0);
            $minimo  = (float)($_POST['stock_minimo']  ?? 0);

            if (empty($nombre) || empty($unidad)) {
                $error = 'Nombre y unidad son obligatorios.';
            } else {
                $data = [
                    'nombre'       => $nombre,
                    'descripcion'  => $desc,
                    'unidad'       => $unidad,
                    'precio_venta' => $precio,
                    'stock_minimo' => $minimo,
                ];
                $this->model->update($id, $data);
                $this->logAuditoria('EDITAR', 'productos', "Editó producto ID $id");
                $this->setFlash('success', 'Producto actualizado.');
                $this->redirect('index.php?c=productos&a=index');
                return;
            }
        }
        $this->view('productos/edit', compact('producto', 'error'));
    }

    public function delete(): void {
        $this->requireLogin();
        if (!$this->hasPermission('productos', 'eliminar')) {
            $this->setFlash('danger', 'No tiene permiso para esta acción.');
            $this->redirect('index.php?c=productos&a=index');
            return;
        }
        $id = (int)($_GET['id'] ?? 0);
        $this->model->softDelete($id);
        $this->logAuditoria('ELIMINAR', 'productos', "Eliminó producto ID $id");
        $this->setFlash('success', 'Producto eliminado.');
        $this->redirect('index.php?c=productos&a=index');
    }
}
