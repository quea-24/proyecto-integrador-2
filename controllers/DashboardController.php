<?php
// controllers/DashboardController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/MateriaPrima.php';
require_once __DIR__ . '/../models/Producto.php';
<<<<<<< HEAD
require_once __DIR__ . '/../models/OrdenCarguio.php';
=======
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8

class DashboardController extends Controller {
    private MateriaPrima    $mpModel;
    private Producto        $prodModel;
    private OrdenProduccion $opModel;
<<<<<<< HEAD
    private OrdenCarguio    $carguioModel;

    public function __construct() {
        $this->mpModel      = new MateriaPrima();
        $this->prodModel    = new Producto();
        $this->opModel      = new OrdenProduccion();
        $this->carguioModel = new OrdenCarguio();
=======

    public function __construct() {
        $this->mpModel   = new MateriaPrima();
        $this->prodModel = new Producto();
        $this->opModel   = new OrdenProduccion();
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
    }

    /** Vista principal del dashboard (RF-13) */
    public function index(): void {
        $this->requireLogin();

        $db = Database::getInstance()->getConnection();

        // KPIs de producción del mes
        $kpis = $this->opModel->getKpis();

        // Alertas de stock bajo (RF-05) — Materias primas
        $alertas = $this->mpModel->getAlertas();

        // Alertas de stock bajo — Productos terminados
        $alertasProductos = $this->prodModel->getAlertasProductos();

        // Total combinado de alertas
        $totalAlertas = count($alertas) + count($alertasProductos);

        // Totales de inventario
        $totalMp       = $this->mpModel->count('activo = 1');
        $totalProd     = $this->prodModel->count('activo = 1');

        // Últimas 5 órdenes de producción
        $ultimasOrdenes = $db->query(
            "SELECT op.numero_orden, op.estado, op.fecha_inicio,
                    p.nombre AS producto, op.cantidad_planificada
             FROM ordenes_produccion op
             JOIN productos p ON op.producto_id = p.id
             ORDER BY op.id DESC LIMIT 5"
        )->fetchAll();

        // Stock por producto para gráfica
        $stockProductos = $db->query(
            "SELECT nombre, stock_actual, stock_minimo FROM productos WHERE activo = 1"
        )->fetchAll();

<<<<<<< HEAD
        // KPIs de carguío y despacho del mes
        $kpisCarguio = $this->carguioModel->getKpis();

        $this->view('dashboard/index', compact(
            'kpis', 'alertas', 'alertasProductos', 'totalAlertas',
            'totalMp', 'totalProd', 'ultimasOrdenes', 'stockProductos', 'kpisCarguio'
=======
        $this->view('dashboard/index', compact(
            'kpis', 'alertas', 'alertasProductos', 'totalAlertas',
            'totalMp', 'totalProd', 'ultimasOrdenes', 'stockProductos'
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
        ));
    }
}
