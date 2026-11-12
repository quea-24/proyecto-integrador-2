<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Q Díaz | <?= $pageTitle ?? 'Panel' ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <!-- Custom overrides -->
    <style>
        :root {
            --primary: #4e73df;
            --success: #1cc88a;
            --warning: #f6c23e;
            --danger:  #e74a3b;
            --info:    #36b9cc;
            --dark:    #1a1a2e;
            --sidebar-bg: #1a1a2e;
            --sidebar-hover: rgba(255,255,255,.08);
        }

        body { font-family: 'Inter', sans-serif !important; background: #f0f2f5 !important; }

        /* Sidebar */
        .main-sidebar { background: var(--sidebar-bg) !important; box-shadow: 4px 0 20px rgba(0,0,0,.3); }
        .brand-link { background: rgba(78,115,223,.2) !important; border-bottom: 1px solid rgba(255,255,255,.08) !important; padding: 14px 16px !important; }
        .brand-text { font-weight: 700 !important; font-size: 1.1rem; letter-spacing: .3px; color: #fff !important; }
        .brand-text small { color: rgba(255,255,255,.5) !important; font-size: .7rem; display: block; font-weight: 400; }
        .nav-sidebar .nav-link { color: rgba(255,255,255,.7) !important; border-radius: 8px !important; margin: 2px 8px !important; transition: all .2s !important; }
        .nav-sidebar .nav-link:hover, .nav-sidebar .nav-link.active { color: #fff !important; background: var(--sidebar-hover) !important; }
        .nav-sidebar .nav-link.active { background: rgba(78,115,223,.3) !important; border-left: 3px solid var(--primary) !important; }
        .nav-sidebar .nav-link p { font-size: .875rem !important; font-weight: 500 !important; }
        .nav-sidebar .nav-link .nav-icon { color: rgba(255,255,255,.5) !important; }
        .nav-sidebar .nav-link.active .nav-icon, .nav-sidebar .nav-link:hover .nav-icon { color: var(--primary) !important; }
        .nav-header { color: rgba(255,255,255,.35) !important; font-size: .68rem !important; font-weight: 700 !important; letter-spacing: 1.5px !important; padding: 12px 16px 4px !important; }
        .user-panel { background: rgba(255,255,255,.05) !important; border-bottom: 1px solid rgba(255,255,255,.08) !important; padding: 12px 16px !important; }
        .user-panel .info a { color: #fff !important; font-weight: 600 !important; font-size: .9rem !important; }
        .user-panel .info span { color: rgba(255,255,255,.5) !important; font-size: .75rem !important; }
        .user-panel img { border: 2px solid rgba(78,115,223,.6) !important; }

        /* Topbar */
        .main-header.navbar { background: #fff !important; box-shadow: 0 2px 12px rgba(0,0,0,.06) !important; border-bottom: 1px solid #e8ecf0 !important; }
        .navbar-nav .nav-link { color: #5a6475 !important; }
        .breadcrumb-item a, .breadcrumb-item.active { font-size: .82rem; }

        /* Content */
        .content-wrapper { background: #f0f2f5 !important; }
        .content-header h1 { font-size: 1.4rem !important; font-weight: 700 !important; color: #1a1a2e !important; }
        .content-header .breadcrumb { background: none; font-size: .8rem; }

        /* Cards */
        .card { border: none !important; border-radius: 12px !important; box-shadow: 0 2px 12px rgba(0,0,0,.06) !important; }
        .card-header { border-radius: 12px 12px 0 0 !important; background: #fff !important; border-bottom: 1px solid #f0f2f5 !important; padding: 16px 20px !important; }
        .card-header .card-title { font-size: 1rem !important; font-weight: 600 !important; color: #1a1a2e !important; margin: 0 !important; }
        .card-body { padding: 20px !important; }

        /* Info boxes (KPI) */
        .info-box { border-radius: 12px !important; box-shadow: 0 2px 12px rgba(0,0,0,.06) !important; border: none !important; min-height: 90px !important; }
        .info-box-icon { border-radius: 12px 0 0 12px !important; font-size: 1.6rem !important; width: 80px !important; }
        .info-box-number { font-size: 1.6rem !important; font-weight: 700 !important; }
        .info-box-text { font-size: .8rem !important; font-weight: 600 !important; text-transform: uppercase; letter-spacing: .5px; }

        /* Buttons */
        .btn { border-radius: 8px !important; font-weight: 500 !important; font-size: .85rem !important; padding: 8px 16px !important; transition: all .2s !important; }
        .btn-primary { background: var(--primary) !important; border-color: var(--primary) !important; }
        .btn-sm { padding: 5px 12px !important; font-size: .8rem !important; }

        /* Tables */
        .table thead th { background: #f8f9fc; color: #6c757d; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; border-bottom: 2px solid #e8ecf0 !important; border-top: none !important; padding: 12px 16px !important; }
        .table td { padding: 12px 16px !important; vertical-align: middle !important; font-size: .88rem !important; border-color: #f0f2f5 !important; }
        .table tbody tr:hover { background: #f8f9fc; }

        /* Badges */
        .badge { border-radius: 6px !important; font-weight: 600 !important; font-size: .75rem !important; padding: 4px 10px !important; }

        /* Forms */
        .form-control { border-radius: 8px !important; border: 1.5px solid #e0e4ec !important; font-size: .875rem !important; padding: 9px 14px !important; transition: border-color .2s !important; }
        .form-control:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px rgba(78,115,223,.12) !important; }
        label { font-weight: 500 !important; font-size: .85rem !important; color: #495057 !important; }

        /* Sidebar logout */
        .nav-link-danger { color: rgba(231,74,59,.8) !important; }
        .nav-link-danger:hover { color: #e74a3b !important; background: rgba(231,74,59,.1) !important; }

        /* Footer */
        .main-footer { background: #fff !important; border-top: 1px solid #e8ecf0 !important; font-size: .8rem !important; color: #9aa0aa !important; padding: 14px 20px !important; }

        /* Alert custom */
        .alert { border-radius: 10px !important; border: none !important; font-size: .875rem !important; }
        .alert-warning { background: #fff8e6; color: #856404; }
        .alert-danger  { background: #fdf0ef; color: #842029; }
        .alert-success { background: #edf7f1; color: #155724; }

        /* DataTables */
        .dataTables_wrapper .dataTables_filter input { border-radius: 8px !important; border: 1.5px solid #e0e4ec !important; padding: 6px 12px !important; font-size: .85rem !important; }
        .dataTables_wrapper .dataTables_length select { border-radius: 8px !important; border: 1.5px solid #e0e4ec !important; padding: 4px 8px !important; }
        .page-link { border-radius: 6px !important; color: var(--primary) !important; }

        /* Animations & Hover Effects */
        .info-box, .card, .btn { transition: all 0.3s ease-in-out !important; }
        .info-box:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .card:hover { box-shadow: 0 8px 15px rgba(0,0,0,0.05) !important; }
        .btn:hover { filter: brightness(1.1); transform: scale(1.02); }
        .table-hover tbody tr { transition: background-color 0.2s ease; }
        .table-hover tbody tr:hover { transform: scale(1.002); background-color: rgba(78, 115, 223, 0.05) !important; }
        .nav-sidebar .nav-link { transition: all 0.3s ease !important; }
        .nav-sidebar .nav-link:hover { padding-left: 20px !important; }
        
        /* Dark Mode Overrides */
        body.dark-mode { background: #343a40 !important; color: #fff; }
        body.dark-mode .main-header.navbar { background: #343a40 !important; border-bottom: 1px solid #4b545c !important; }
        body.dark-mode .content-wrapper { background: #454d55 !important; }
        body.dark-mode .card, body.dark-mode .info-box { background: #343a40 !important; color: #fff !important; }
        body.dark-mode .card-header { background: #343a40 !important; border-bottom: 1px solid #4b545c !important; }
        body.dark-mode .card-header .card-title, body.dark-mode .content-header h1 { color: #fff !important; }
        body.dark-mode .table thead th { background: #4b545c; color: #fff; border-bottom: 2px solid #343a40 !important; }
        body.dark-mode .table td { border-color: #4b545c !important; color: #fff !important; }
        body.dark-mode .table tbody tr:hover { background: #4b545c; color: #fff; }
        body.dark-mode .navbar-nav .nav-link { color: #c2c7d0 !important; }
        body.dark-mode .main-footer { background: #343a40 !important; border-top: 1px solid #4b545c !important; }
        body.dark-mode .form-control { background: #454d55 !important; color: #fff !important; border-color: #6c757d !important; }
        body.dark-mode label { color: #c2c7d0 !important; }
        body.dark-mode .dataTables_wrapper .dataTables_filter input, body.dark-mode .dataTables_wrapper .dataTables_length select { background: #454d55 !important; color: #fff !important; border-color: #6c757d !important; }

        /* ══ Notification Bell Animations ══ */
        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: .8; }
        }
        @keyframes bell-shake {
            0%, 100% { transform: rotate(0deg); }
            10% { transform: rotate(14deg); }
            20% { transform: rotate(-12deg); }
            30% { transform: rotate(10deg); }
            40% { transform: rotate(-8deg); }
            50% { transform: rotate(0deg); }
        }
        .fa-shake { animation: bell-shake 2s ease-in-out infinite; }
        #navAlertDropdown .dropdown-item:hover { background: rgba(78,115,223,.04) !important; }
        #alertDropdownMenu::-webkit-scrollbar { width: 5px; }
        #alertDropdownMenu::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
        #alertDropdownMenu .progress { transition: width .5s ease; }

        /* Dark mode for alert dropdown */
        body.dark-mode #alertDropdownMenu { background: #343a40 !important; }
        body.dark-mode #alertDropdownMenu .dropdown-item { color: #fff !important; border-color: #4b545c !important; }
        body.dark-mode #alertDropdownMenu .dropdown-item:hover { background: rgba(255,255,255,.08) !important; }
        body.dark-mode #alertDropdownMenu .progress { background: #4b545c !important; }
        body.dark-mode #alertDropdownMenu div[style*="background:#fafbfc"] { background: #2d3238 !important; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<!-- ═══════════════════════ NAVBAR TOP ═══════════════════════ -->
<?php
// Cargar alertas globales para el navbar (se ejecuta en cada página)
if (!empty($_SESSION['usuario_id'])) {
    require_once __DIR__ . '/../../models/MateriaPrima.php';
    require_once __DIR__ . '/../../models/Producto.php';
    $__mpModel   = new MateriaPrima();
    $__prodModel = new Producto();
    $__alertasMp   = $__mpModel->getAlertas();
    $__alertasProd = $__prodModel->getAlertasProductos();
    $__totalAlertasGlobal = count($__alertasMp) + count($__alertasProd);
    // Contar críticos (agotado + critico)
    $__criticosCount = 0;
    foreach ($__alertasMp as $__a) { if (in_array($__a['nivel'], ['agotado','critico'])) $__criticosCount++; }
    foreach ($__alertasProd as $__a) { if (in_array($__a['nivel'], ['agotado','critico'])) $__criticosCount++; }
}
?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="index.php?c=dashboard&a=index" class="nav-link text-muted" style="font-size:.85rem;">
                <i class="fas fa-home me-1"></i> Inicio
            </a>
        </li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" href="#" id="darkModeToggle" title="Modo Oscuro/Claro">
                <i class="fas fa-moon"></i>
            </a>
        </li>

        <!-- ══ CAMPANA DE NOTIFICACIONES DE STOCK ══ -->
        <?php if (!empty($_SESSION['usuario_id'])): ?>
        <li class="nav-item dropdown" id="navAlertDropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false" title="Alertas de Stock" id="alertBellBtn">
                <i class="fas fa-bell <?= ($__totalAlertasGlobal > 0) ? 'fa-shake' : '' ?>" style="<?= ($__totalAlertasGlobal > 0) ? 'color:var(--danger);' : '' ?>font-size:1.1rem;"></i>
                <?php if ($__totalAlertasGlobal > 0): ?>
                <span class="badge badge-<?= ($__criticosCount > 0) ? 'danger' : 'warning' ?> navbar-badge"
                      style="font-size:.65rem;padding:2px 5px;top:6px;right:2px;animation:pulse-badge 2s infinite;">
                    <?= $__totalAlertasGlobal ?>
                </span>
                <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow-lg" id="alertDropdownMenu"
                 style="border:none;border-radius:14px;min-width:380px;max-height:480px;overflow-y:auto;">

                <!-- Header del dropdown -->
                <div style="background:linear-gradient(135deg,#e74a3b 0%,#be2617 100%);padding:14px 18px;border-radius:14px 14px 0 0;">
                    <span class="text-white font-weight-bold" style="font-size:.95rem;">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Alertas de Stock
                    </span>
                    <span class="badge badge-light float-right" style="font-size:.75rem;margin-top:2px;">
                        <?= $__totalAlertasGlobal ?> alerta<?= ($__totalAlertasGlobal !== 1) ? 's' : '' ?>
                    </span>
                </div>

                <?php if ($__totalAlertasGlobal === 0): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-2" style="opacity:.6;"></i>
                        <p class="text-muted mb-0" style="font-size:.85rem;">Todo el stock está en nivel óptimo</p>
                    </div>
                <?php else: ?>

                    <!-- Materias Primas con alerta -->
                    <?php if (!empty($__alertasMp)): ?>
                    <div style="padding:8px 14px 4px;"><span class="text-muted" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
                        <i class="fas fa-seedling mr-1"></i>Materias Primas (<?= count($__alertasMp) ?>)
                    </span></div>
                    <?php foreach (array_slice($__alertasMp, 0, 5) as $__alerta): ?>
                        <?php
                            $__badgeClass = match($__alerta['nivel']) {
                                'agotado' => 'danger',
                                'critico' => 'danger',
                                'bajo'    => 'warning',
                                default   => 'info',
                            };
                            $__nivelLabel = match($__alerta['nivel']) {
                                'agotado' => 'AGOTADO',
                                'critico' => 'CRÍTICO',
                                'bajo'    => 'BAJO',
                                default   => 'ADVERTENCIA',
                            };
                            $__pct = min(100, max(0, (float)($__alerta['pct_stock'] ?? 0)));
                            $__barColor = ($__pct <= 25) ? '#e74a3b' : (($__pct <= 50) ? '#f6c23e' : '#36b9cc');
                        ?>
                        <a href="index.php?c=materias_primas&a=index" class="dropdown-item border-bottom" style="white-space:normal;padding:10px 14px;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong style="font-size:.83rem;"><?= htmlspecialchars($__alerta['nombre']) ?></strong>
                                <span class="badge badge-<?= $__badgeClass ?>" style="font-size:.65rem;"><?= $__nivelLabel ?></span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:.75rem;color:#6c757d;">
                                <span>Stock: <b><?= number_format($__alerta['stock_actual'], 1) ?></b> <?= $__alerta['unidad'] ?></span>
                                <span>Mín: <?= number_format($__alerta['stock_minimo'], 1) ?> <?= $__alerta['unidad'] ?></span>
                            </div>
                            <div class="progress mt-1" style="height:4px;border-radius:4px;background:#f0f2f5;">
                                <div class="progress-bar" style="width:<?= $__pct ?>%;background:<?= $__barColor ?>;border-radius:4px;"></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (count($__alertasMp) > 5): ?>
                        <div class="text-center py-1">
                            <a href="index.php?c=materias_primas&a=index" class="text-primary" style="font-size:.75rem;">
                                +<?= count($__alertasMp) - 5 ?> más...
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <!-- Productos con alerta -->
                    <?php if (!empty($__alertasProd)): ?>
                    <div style="padding:8px 14px 4px;"><span class="text-muted" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
                        <i class="fas fa-box-open mr-1"></i>Productos Terminados (<?= count($__alertasProd) ?>)
                    </span></div>
                    <?php foreach (array_slice($__alertasProd, 0, 5) as $__alerta): ?>
                        <?php
                            $__badgeClass = match($__alerta['nivel']) {
                                'agotado' => 'danger',
                                'critico' => 'danger',
                                'bajo'    => 'warning',
                                default   => 'info',
                            };
                            $__nivelLabel = match($__alerta['nivel']) {
                                'agotado' => 'AGOTADO',
                                'critico' => 'CRÍTICO',
                                'bajo'    => 'BAJO',
                                default   => 'ADVERTENCIA',
                            };
                            $__pct = min(100, max(0, (float)($__alerta['pct_stock'] ?? 0)));
                            $__barColor = ($__pct <= 25) ? '#e74a3b' : (($__pct <= 50) ? '#f6c23e' : '#36b9cc');
                        ?>
                        <a href="index.php?c=productos&a=index" class="dropdown-item border-bottom" style="white-space:normal;padding:10px 14px;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong style="font-size:.83rem;"><?= htmlspecialchars($__alerta['nombre']) ?></strong>
                                <span class="badge badge-<?= $__badgeClass ?>" style="font-size:.65rem;"><?= $__nivelLabel ?></span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:.75rem;color:#6c757d;">
                                <span>Stock: <b><?= number_format($__alerta['stock_actual'], 1) ?></b> <?= $__alerta['unidad'] ?></span>
                                <span>Mín: <?= number_format($__alerta['stock_minimo'], 1) ?> <?= $__alerta['unidad'] ?></span>
                            </div>
                            <div class="progress mt-1" style="height:4px;border-radius:4px;background:#f0f2f5;">
                                <div class="progress-bar" style="width:<?= $__pct ?>%;background:<?= $__barColor ?>;border-radius:4px;"></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (count($__alertasProd) > 5): ?>
                        <div class="text-center py-1">
                            <a href="index.php?c=productos&a=index" class="text-primary" style="font-size:.75rem;">
                                +<?= count($__alertasProd) - 5 ?> más...
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php endif; ?>

                <?php endif; ?>

                <!-- Footer del dropdown -->
                <div style="padding:10px 14px;border-top:1px solid #f0f2f5;background:#fafbfc;border-radius:0 0 14px 14px;">
                    <a href="index.php?c=dashboard&a=index" class="text-center d-block text-primary" style="font-size:.82rem;font-weight:600;">
                        <i class="fas fa-tachometer-alt mr-1"></i> Ver Dashboard completo
                    </a>
                </div>
            </div>
        </li>
        <?php endif; ?>

        <li class="nav-item">
            <span class="nav-link text-muted" style="font-size:.82rem;">
                <i class="far fa-clock me-1"></i> <?= date('d/m/Y H:i') ?>
            </span>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user-circle fa-lg" style="color:var(--primary)"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow" style="border:none;border-radius:12px;min-width:200px;">
                <span class="dropdown-item-text font-weight-bold" style="font-size:.85rem;">
                    <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>
                </span>
                <span class="dropdown-item-text text-muted" style="font-size:.78rem;">
                    <?= htmlspecialchars($_SESSION['usuario_rol'] ?? '') ?>
                </span>
                <div class="dropdown-divider"></div>
                <a href="index.php?c=auth&a=logout" class="dropdown-item text-danger" style="font-size:.85rem;">
                    <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                </a>
            </div>
        </li>
    </ul>
</nav>

<!-- ═══════════════════════ SIDEBAR ═══════════════════════════ -->
<aside class="main-sidebar sidebar-dark-primary elevation-2">
    <a href="index.php?c=dashboard&a=index" class="brand-link">
        <img src="public/img/logo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .9">
        <span class="brand-text">
            Q Díaz
            <small>Sistema Integrado v1.0</small>
        </span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <div style="width:34px;height:34px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.9rem;">
                    <?= strtoupper(substr($_SESSION['usuario_nombre'] ?? 'U', 0, 1)) ?>
                </div>
            </div>
            <div class="info ml-2">
                <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?></a>
                <span><?= htmlspecialchars($_SESSION['usuario_rol'] ?? '') ?></span>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-header">MENÚ PRINCIPAL</li>

                <li class="nav-item">
                    <a href="index.php?c=dashboard&a=index" class="nav-link <?= ($activeMenu==='dashboard') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=materias_primas&a=index" class="nav-link <?= ($activeMenu==='materias_primas') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-seedling"></i>
                        <p>Materias Primas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=productos&a=index" class="nav-link <?= ($activeMenu==='productos') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-box-open"></i>
                        <p>Productos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=produccion&a=index" class="nav-link <?= ($activeMenu==='produccion') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-industry"></i>
                        <p>Producción</p>
                    </a>
                </li>
                <li class="nav-item">
<<<<<<< HEAD
                    <a href="index.php?c=recetas&a=index" class="nav-link <?= ($activeMenu==='recetas') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-scroll"></i>
                        <p>Recetas / Fórmulas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=carguio&a=index" class="nav-link <?= ($activeMenu==='carguio') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-truck-loading"></i>
                        <p>Órdenes de Carguío</p>
                    </a>
                </li>
                <li class="nav-item">
=======
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
                    <a href="index.php?c=inventario&a=index" class="nav-link <?= ($activeMenu==='inventario') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Inventario</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=reportes&a=index" class="nav-link <?= ($activeMenu==='reportes') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-pdf"></i>
                        <p>Reportes</p>
                    </a>
                </li>

                <li class="nav-header">CUENTA</li>
                <li class="nav-item">
                    <a href="index.php?c=auth&a=logout" class="nav-link nav-link-danger">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Cerrar Sesión</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

<!-- ═══════════════════════ CONTENT ═══════════════════════════ -->
<div class="content-wrapper">
    <!-- Flash Message -->
    <?php if (!empty($_SESSION['flash'])): ?>
    <div style="position:fixed;top:70px;right:20px;z-index:9999;min-width:300px;">
        <div class="alert alert-<?= $_SESSION['flash']['tipo'] === 'success' ? 'success' : ($_SESSION['flash']['tipo'] === 'danger' ? 'danger' : 'warning') ?> alert-dismissible fade show shadow">
            <i class="fas fa-<?= $_SESSION['flash']['tipo'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?> mr-2"></i>
            <?= htmlspecialchars($_SESSION['flash']['mensaje']) ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    </div>
    <?php unset($_SESSION['flash']); endif; ?>
