<?php
// controllers/ReportesController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/CompraMateriaPrima.php';
require_once __DIR__ . '/../models/Proveedor.php';

class ReportesController extends Controller {
    public function index(): void {
        $this->requireLogin();
        if (!$this->hasPermission('reportes', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para ver reportes.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $provModel   = new Proveedor();
        $proveedores = $provModel->getAll();

        $this->view('reportes/index', compact('proveedores'));
    }

    public function produccion(): void {
        $this->requireLogin();
        if (!$this->hasPermission('reportes', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para ver reportes.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $db = Database::getInstance()->getConnection();
        
        $mes = $_GET['mes'] ?? date('Y-m');
        
        $sql = "SELECT op.numero_orden, p.nombre as producto, op.cantidad_planificada, 
                       op.cantidad_producida, op.merma, op.fecha_inicio, op.fecha_fin, op.estado 
                FROM ordenes_produccion op 
                JOIN productos p ON op.producto_id = p.id 
                WHERE DATE_FORMAT(op.creado_en, '%Y-%m') = ? 
                ORDER BY op.creado_en DESC";
                
        $stmt = $db->prepare($sql);
        $stmt->execute([$mes]);
        $ordenes = $stmt->fetchAll();

        // Resumen
        $resumen = [
            'total_planificado' => array_sum(array_column($ordenes, 'cantidad_planificada')),
            'total_producido' => array_sum(array_column($ordenes, 'cantidad_producida')),
            'total_merma' => array_sum(array_column($ordenes, 'merma'))
        ];

        $this->view('reportes/produccion', compact('ordenes', 'mes', 'resumen'));
    }

    /**
     * Reporte de Compras de Materia Prima por Proveedores y Fechas (Imprimible / PDF)
     */
    public function compras(): void {
        $this->requireLogin();
        if (!$this->hasPermission('reportes', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para ver reportes.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $desde       = $_GET['desde'] ?? date('Y-m-01');
        $hasta       = $_GET['hasta'] ?? date('Y-m-d');
        $proveedorId = !empty($_GET['proveedor_id']) ? (int)$_GET['proveedor_id'] : null;

        $compraModel = new CompraMateriaPrima();
        $provModel   = new Proveedor();

        $reporte            = $compraModel->getReporteCompras($desde, $hasta, $proveedorId);
        $compras            = $reporte['compras'];
        $resumenProveedores = $reporte['resumenProveedores'];
        $resumen            = $reporte['resumen'];
        $proveedores        = $provModel->getAll();

        $proveedorSeleccionado = null;
        if ($proveedorId) {
            $proveedorSeleccionado = $provModel->findById($proveedorId);
        }

        $this->view('reportes/compras', compact(
            'compras',
            'resumenProveedores',
            'resumen',
            'desde',
            'hasta',
            'proveedorId',
            'proveedorSeleccionado',
            'proveedores'
        ));
    }

    /**
     * Exportar Reporte de Compras a Excel (CSV)
     */
    public function comprasCsv(): void {
        $this->requireLogin();
        if (!$this->hasPermission('reportes', 'ver')) {
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $desde       = $_GET['desde'] ?? date('Y-m-01');
        $hasta       = $_GET['hasta'] ?? date('Y-m-d');
        $proveedorId = !empty($_GET['proveedor_id']) ? (int)$_GET['proveedor_id'] : null;

        $compraModel = new CompraMateriaPrima();
        $reporte     = $compraModel->getReporteCompras($desde, $hasta, $proveedorId);

        header('Content-Type: text/csv; charset=UTF-8');
        header("Content-Disposition: attachment; filename=\"reporte_compras_{$desde}_a_{$hasta}.csv\"");

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 para Excel
        fputcsv($out, ['N° Compra', 'Fecha Compra', 'Proveedor', 'NIT/CI', 'Factura', 'Insumos Comprados', 'Total (Bs)', 'Estado', 'Registrado Por'], ';');

        foreach ($reporte['compras'] as $c) {
            fputcsv($out, [
                $c['numero_compra'],
                $c['fecha_compra'],
                $c['proveedor_nombre'],
                $c['proveedor_nit'] ?? '',
                $c['numero_factura'] ?? '',
                $c['detalle_resumen'] ?? '',
                number_format((float)$c['total_compra'], 2, '.', ''),
                strtoupper($c['estado']),
                $c['responsable'],
            ], ';');
        }
        fclose($out);
        exit;
    }
}
