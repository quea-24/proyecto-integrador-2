<?php
// controllers/ReportesController.php

require_once __DIR__ . '/Controller.php';

class ReportesController extends Controller {
    public function index(): void {
        $this->requireLogin();
        if (!$this->hasPermission('reportes', 'ver')) {
            $this->setFlash('danger', 'No tiene permiso para ver reportes.');
            $this->redirect('index.php?c=dashboard&a=index');
            return;
        }

        $this->view('reportes/index');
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
}
