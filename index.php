<?php
// index.php — Front Controller (Router MVC)
// Punto de entrada único del sistema

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timeout de sesión 30 min (RNF-04)
if (!empty($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > 1800) {
    session_destroy();
    header('Location: index.php?c=auth&a=login&expired=1');
    exit;
} elseif (!empty($_SESSION['login_time'])) {
    $_SESSION['login_time'] = time();
}

// Autoload de clases
spl_autoload_register(function ($className) {
    $dirs = [
        __DIR__ . '/config/',
        __DIR__ . '/models/',
        __DIR__ . '/controllers/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/config/Database.php';

// ── Router ──────────────────────────────────────────────────
$controller = $_GET['c'] ?? 'auth';
$action     = $_GET['a'] ?? 'login';

// Mapa de controladores permitidos (whitelist de seguridad)
// BUGFIX: cada entrada ahora apunta al archivo correcto
$mapa = [
    'auth'            => ['class' => 'AuthController',        'file' => 'AuthController.php'],
    'dashboard'       => ['class' => 'DashboardController',   'file' => 'DashboardController.php'],
    'materias_primas' => ['class' => 'MateriaPrimaController','file' => 'MateriaPrimaController.php'],
    'proveedores'     => ['class' => 'ProveedorController',   'file' => 'ProveedorController.php'],
    'compras'         => ['class' => 'CompraController',      'file' => 'CompraController.php'],
    'productos'       => ['class' => 'ProductoController',    'file' => 'MateriaPrimaController.php'], // ProductoController está definido al final de este archivo
    'produccion'      => ['class' => 'ProduccionController',  'file' => 'ProduccionController.php'],
    'secado'          => ['class' => 'SecadoController',      'file' => 'SecadoController.php'],
    'recetas'         => ['class' => 'RecetaController',      'file' => 'RecetaController.php'],
    'carguio'         => ['class' => 'CarguioController',     'file' => 'CarguioController.php'],
    'inventario'      => ['class' => 'InventarioController',  'file' => 'InventarioController.php'],
    'reportes'        => ['class' => 'ReportesController',    'file' => 'ReportesController.php'],
    'asistente'       => ['class' => 'AsistenteController',   'file' => 'AsistenteController.php'],
];

if (!isset($mapa[$controller])) {
    header('HTTP/1.0 404 Not Found');
    die('<h1>404 - Módulo no encontrado</h1>');
}

$entry     = $mapa[$controller];
$className = $entry['class'];
$file      = __DIR__ . '/controllers/' . $entry['file'];

// Cargar dependencias base
require_once __DIR__ . '/controllers/Controller.php';

if (!file_exists($file)) {
    header('HTTP/1.0 404 Not Found');
    die("<h1>404 - Controlador no encontrado: {$entry['file']}</h1>");
}

require_once $file;

if (!class_exists($className)) {
    header('HTTP/1.0 404 Not Found');
    die("<h1>404 - Clase no encontrada: $className</h1>");
}

$ctrl = new $className();

// Acciones permitidas (whitelist)
if (!method_exists($ctrl, $action)) {
    header('HTTP/1.0 404 Not Found');
    die('<h1>404 - Acción no encontrada</h1>');
}

$ctrl->$action();
