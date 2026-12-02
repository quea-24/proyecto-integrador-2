<?php
// controllers/ProveedorController.php
// Controlador para la administración de proveedores de materias primas

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Proveedor.php';
require_once __DIR__ . '/../models/CompraMateriaPrima.php';

class ProveedorController extends Controller {
    private Proveedor $model;
    private CompraMateriaPrima $compraModel;

    public function __construct() {
        $this->model       = new Proveedor();
        $this->compraModel = new CompraMateriaPrima();
    }

    public function index(): void {
        $this->requireLogin();
        if (!$this->hasPermission('proveedores', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para ver proveedores.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $proveedores = $this->model->getAll();
        $kpisCompras = $this->compraModel->getKpis();

        $this->view('proveedores/index', compact('proveedores', 'kpisCompras'));
    }

    public function create(): void {
        $this->requireLogin();
        if (!$this->hasPermission('proveedores', 'crear')) {
            $this->setFlash('danger', 'No tiene permiso para registrar proveedores.');
            $this->redirect('index.php?c=proveedores&a=index');
            return;
        }

        $error = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $nombre    = trim($_POST['nombre'] ?? '');
            $nitCi     = trim($_POST['nit_ci'] ?? '');
            $telefono  = trim($_POST['telefono'] ?? '');
            $correo    = trim($_POST['correo'] ?? '');
            $contacto  = trim($_POST['contacto'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $obs       = trim($_POST['observaciones'] ?? '');

            if (empty($nombre)) {
                $error = 'El nombre o razón social del proveedor es obligatorio.';
            } else {
                $id = $this->model->create([
                    'nombre'        => $nombre,
                    'nit_ci'        => $nitCi,
                    'telefono'      => $telefono,
                    'correo'        => $correo,
                    'contacto'      => $contacto,
                    'direccion'     => $direccion,
                    'observaciones' => $obs,
                ]);
                $this->logAuditoria('CREAR', 'proveedores', "Registró proveedor ID $id: $nombre");
                $this->setFlash('success', "Proveedor «$nombre» registrado correctamente.");
                $this->redirect('index.php?c=proveedores&a=index');
                return;
            }
        }

        $this->view('proveedores/create', compact('error'));
    }

    public function edit(): void {
        $this->requireLogin();
        if (!$this->hasPermission('proveedores', 'editar')) {
            $this->setFlash('danger', 'No tiene permiso para editar proveedores.');
            $this->redirect('index.php?c=proveedores&a=index');
            return;
        }

        $id        = (int)($_GET['id'] ?? 0);
        $proveedor = $this->model->findById($id);
        if (!$proveedor || empty($proveedor['activo'])) {
            $this->setFlash('danger', 'Proveedor no encontrado.');
            $this->redirect('index.php?c=proveedores&a=index');
            return;
        }

        $error = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $nombre    = trim($_POST['nombre'] ?? '');
            $nitCi     = trim($_POST['nit_ci'] ?? '');
            $telefono  = trim($_POST['telefono'] ?? '');
            $correo    = trim($_POST['correo'] ?? '');
            $contacto  = trim($_POST['contacto'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $obs       = trim($_POST['observaciones'] ?? '');

            if (empty($nombre)) {
                $error = 'El nombre o razón social del proveedor es obligatorio.';
            } else {
                $this->model->update($id, [
                    'nombre'        => $nombre,
                    'nit_ci'        => $nitCi,
                    'telefono'      => $telefono,
                    'correo'        => $correo,
                    'contacto'      => $contacto,
                    'direccion'     => $direccion,
                    'observaciones' => $obs,
                ]);
                $this->logAuditoria('EDITAR', 'proveedores', "Editó proveedor ID $id: $nombre");
                $this->setFlash('success', 'Proveedor actualizado correctamente.');
                $this->redirect('index.php?c=proveedores&a=index');
                return;
            }
        }

        $this->view('proveedores/edit', compact('proveedor', 'error'));
    }

    public function delete(): void {
        $this->requireLogin();
        if (!$this->hasPermission('proveedores', 'eliminar')) {
            $this->setFlash('danger', 'No tiene permiso para eliminar proveedores.');
            $this->redirect('index.php?c=proveedores&a=index');
            return;
        }

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->model->softDelete($id);
            $this->logAuditoria('ELIMINAR', 'proveedores', "Desactivó proveedor ID $id");
            $this->setFlash('warning', 'Proveedor eliminado del catálogo activo.');
        }

        $this->redirect('index.php?c=proveedores&a=index');
    }
}
