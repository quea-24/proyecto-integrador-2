<?php
// controllers/DashboardController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/MateriaPrima.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/OrdenCarguio.php';
require_once __DIR__ . '/../models/Secado.php';
require_once __DIR__ . '/../models/CompraMateriaPrima.php';

class DashboardController extends Controller {
    private MateriaPrima       $mpModel;
    private Producto           $prodModel;
    private OrdenProduccion    $opModel;
    private OrdenCarguio       $carguioModel;
    private Secado             $secadoModel;
    private CompraMateriaPrima $compraModel;

    public function __construct() {
        $this->mpModel      = new MateriaPrima();
        $this->prodModel    = new Producto();
        $this->opModel      = new OrdenProduccion();
        $this->carguioModel = new OrdenCarguio();
        $this->secadoModel  = new Secado();
        $this->compraModel  = new CompraMateriaPrima();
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

        // KPIs de carguío y despacho del mes
        $kpisCarguio = $this->carguioModel->getKpis();

        // KPIs y lotes activos de secado
        $kpisSecado         = $this->secadoModel->getKpis();
        $lotesSecadoActivos = $this->secadoModel->getActivos();

        // KPIs de compras a proveedores del mes
        $kpisCompras = $this->compraModel->getKpis();

        $this->view('dashboard/index', compact(
            'kpis', 'alertas', 'alertasProductos', 'totalAlertas',
            'totalMp', 'totalProd', 'ultimasOrdenes', 'stockProductos',
            'kpisCarguio', 'kpisSecado', 'lotesSecadoActivos', 'kpisCompras'
        ));
    }
}
