<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Q Díaz | <?= $pageTitle ?? 'Panel' ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <!-- Custom UI System Q Díaz v2 -->
    <style>
        :root {
            --primary: #4f46e5;
            --primary-soft: rgba(79, 70, 229, .12);
            --success: #10b981;
            --warning: #f59e0b;
            --danger:  #ef4444;
            --info:    #06b6d4;
            --accent-gold: #fbbf24;
            --dark:    #0f172a;
            --sidebar-bg: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
            --sidebar-hover: rgba(255,255,255,.07);
            --surface-bg: #f4f6fb;
            --card-border: rgba(15, 23, 42, .06);
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
            background: var(--surface-bg) !important;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(100,116,139,.35); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(100,116,139,.55); }

        /* Page Entrance Animation */
        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .content-wrapper > .content { animation: fadeInPage .35s ease-out; }

        /* Sidebar */
        .main-sidebar {
            background: var(--sidebar-bg) !important;
            box-shadow: 6px 0 28px rgba(15, 23, 42, .22) !important;
            border-right: 1px solid rgba(255,255,255,.05);
        }
        .brand-link {
            background: linear-gradient(90deg, rgba(79,70,229,.22) 0%, rgba(245,158,11,.10) 100%) !important;
            border-bottom: 1px solid rgba(255,255,255,.08) !important;
            padding: 15px 16px !important;
        }
        .brand-text { font-weight: 800 !important; font-size: 1.12rem; letter-spacing: .2px; color: #fff !important; }
        .brand-text small { color: #cbd5e1 !important; font-size: .7rem; display: block; font-weight: 500; opacity: .75; }
        .nav-sidebar .nav-link {
            color: rgba(226,232,240,.76) !important;
            border-radius: 10px !important;
            margin: 3px 10px !important;
            padding: 9px 13px !important;
            transition: all .22s ease !important;
        }
        .nav-sidebar .nav-link:hover {
            color: #fff !important;
            background: var(--sidebar-hover) !important;
            transform: translateX(3px);
        }
        .nav-sidebar .nav-link.active {
            color: #fff !important;
            background: linear-gradient(90deg, rgba(79,70,229,.45) 0%, rgba(99,102,241,.18) 100%) !important;
            border-left: 3px solid #818cf8 !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, .22);
        }
        .nav-sidebar .nav-link p { font-size: .855rem !important; font-weight: 600 !important; }
        .nav-sidebar .nav-link .nav-icon { color: rgba(148,163,184,.78) !important; font-size: .95rem !important; transition: color .2s; }
        .nav-sidebar .nav-link.active .nav-icon,
        .nav-sidebar .nav-link:hover .nav-icon { color: #fbbf24 !important; }
        .nav-header {
            color: rgba(148,163,184,.55) !important;
            font-size: .66rem !important;
            font-weight: 800 !important;
            letter-spacing: 1.4px !important;
            padding: 14px 18px 5px !important;
            text-transform: uppercase;
        }
        .user-panel {
            background: rgba(255,255,255,.04) !important;
            border-bottom: 1px solid rgba(255,255,255,.08) !important;
            padding: 13px 16px !important;
        }
        .user-panel .info a { color: #fff !important; font-weight: 700 !important; font-size: .88rem !important; }
        .user-panel .info span { color: #94a3b8 !important; font-size: .74rem !important; }

        /* Glassmorphic Topbar */
        .main-header.navbar {
            background: rgba(255, 255, 255, .90) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 2px 16px rgba(15, 23, 42, .05) !important;
            border-bottom: 1px solid var(--card-border) !important;
        }
        .navbar-nav .nav-link { color: #475569 !important; font-weight: 500; }
        .navbar-pill-link {
            border-radius: 50px !important;
            padding: 5px 12px !important;
            margin: 4px 3px;
            font-size: .78rem !important;
            font-weight: 600 !important;
            background: #f1f5f9;
            color: #334155 !important;
            transition: all .2s;
        }
        .navbar-pill-link:hover { background: #e2e8f0; color: var(--primary) !important; }

        /* Content Header */
        .content-wrapper { background: var(--surface-bg) !important; }
        .content-header { padding: 18px 14px 10px !important; }
        .content-header h1 { font-size: 1.45rem !important; font-weight: 800 !important; color: #0f172a !important; letter-spacing: -.3px; }
        .content-header .breadcrumb { background: none; font-size: .8rem; }

        /* Modern Cards */
        .card {
            border: 1px solid var(--card-border) !important;
            border-radius: 16px !important;
            box-shadow: 0 4px 20px rgba(15, 23, 42, .04) !important;
            transition: box-shadow .25s ease, transform .25s ease !important;
        }
        .card:hover { box-shadow: 0 10px 28px rgba(15, 23, 42, .07) !important; }
        .card-header {
            border-radius: 16px 16px 0 0 !important;
            background: #fff !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 15px 20px !important;
        }
        .card-header .card-title { font-size: .98rem !important; font-weight: 700 !important; color: #0f172a !important; margin: 0 !important; }
        .card-body { padding: 20px !important; }

        /* Elevated KPI Stat Boxes */
        .info-box {
            border-radius: 16px !important;
            border: 1px solid var(--card-border) !important;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .04) !important;
            min-height: 94px !important;
            background: #fff;
            transition: transform .22s ease, box-shadow .22s ease !important;
        }
        .info-box:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(15, 23, 42, .09) !important; }
        .info-box-icon {
            border-radius: 14px !important;
            font-size: 1.45rem !important;
            width: 64px !important;
            height: 64px !important;
            margin: 14px 4px 14px 14px !important;
            box-shadow: 0 6px 14px rgba(15, 23, 42, .12) !important;
        }
        .info-box-content { padding: 12px 14px !important; }
        .info-box-number { font-size: 1.55rem !important; font-weight: 800 !important; color: #0f172a; line-height: 1.2; }
        .info-box-text { font-size: .74rem !important; font-weight: 700 !important; color: #64748b; text-transform: uppercase; letter-spacing: .6px; }

        /* Buttons */
        .btn {
            border-radius: 10px !important;
            font-weight: 600 !important;
            font-size: .84rem !important;
            padding: 8px 16px !important;
            transition: all .2s ease !important;
        }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(15,23,42,.12); }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%) !important;
            border-color: #4338ca !important;
        }
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            border-color: #059669 !important;
        }
        .btn-sm, .btn-xs { padding: 5px 11px !important; font-size: .78rem !important; border-radius: 8px !important; }

        /* Tables */
        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: .73rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .6px;
            border-bottom: 2px solid #e2e8f0 !important;
            border-top: none !important;
            padding: 12px 15px !important;
        }
        .table td { padding: 12px 15px !important; vertical-align: middle !important; font-size: .87rem !important; border-color: #f1f5f9 !important; }
        .table-hover tbody tr { transition: background-color .18s ease; }
        .table-hover tbody tr:hover { background-color: rgba(79, 70, 229, .04) !important; }

        /* Badges */
        .badge { border-radius: 8px !important; font-weight: 700 !important; font-size: .73rem !important; padding: 5px 10px !important; letter-spacing: .2px; }

        /* Forms */
        .form-control {
            border-radius: 10px !important;
            border: 1.5px solid #e2e8f0 !important;
            font-size: .875rem !important;
            padding: 9px 14px !important;
            transition: border-color .2s, box-shadow .2s !important;
        }
        .form-control:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px rgba(79,70,229,.14) !important; }
        label { font-weight: 600 !important; font-size: .83rem !important; color: #334155 !important; }

        /* Sidebar logout */
        .nav-link-danger { color: rgba(248,113,113,.85) !important; }
        .nav-link-danger:hover { color: #f87171 !important; background: rgba(239,68,68,.12) !important; }

        /* Footer */
        .main-footer { background: #fff !important; border-top: 1px solid #e2e8f0 !important; font-size: .8rem !important; color: #64748b !important; padding: 14px 20px !important; }

        /* Alerts & Callouts */
        .alert { border-radius: 12px !important; border: none !important; font-size: .875rem !important; }
        .alert-warning { background: #fffbeb; color: #92400e; }
        .alert-danger  { background: #fef2f2; color: #991b1b; }
        .alert-success { background: #ecfdf5; color: #065f46; }
        .callout { border-radius: 12px !important; box-shadow: 0 2px 10px rgba(15,23,42,.04) !important; }

        /* DataTables */
        .dataTables_wrapper .dataTables_filter input { border-radius: 10px !important; border: 1.5px solid #e2e8f0 !important; padding: 6px 12px !important; font-size: .85rem !important; }
        .dataTables_wrapper .dataTables_length select { border-radius: 10px !important; border: 1.5px solid #e2e8f0 !important; padding: 4px 8px !important; }
        .page-link { border-radius: 8px !important; color: var(--primary) !important; margin: 0 2px; }
        .page-item.active .page-link { background: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; }

        /* Deep Slate Dark Mode */
        body.dark-mode { background: #0b1120 !important; color: #e2e8f0 !important; }
        body.dark-mode .main-header.navbar { background: rgba(15, 23, 42, .92) !important; border-bottom: 1px solid #1e293b !important; }
        body.dark-mode .navbar-pill-link { background: #1e293b !important; color: #cbd5e1 !important; }
        body.dark-mode .content-wrapper { background: #0b1120 !important; }
        body.dark-mode .card, body.dark-mode .info-box { background: #111827 !important; color: #e2e8f0 !important; border-color: #1e293b !important; }
        body.dark-mode .card-header { background: #111827 !important; border-bottom: 1px solid #1e293b !important; }
        body.dark-mode .card-header .card-title, body.dark-mode .content-header h1, body.dark-mode .info-box-number { color: #f8fafc !important; }
        body.dark-mode .table thead th { background: #1e293b !important; color: #cbd5e1 !important; border-bottom: 2px solid #334155 !important; }
        body.dark-mode .table td { border-color: #1e293b !important; color: #e2e8f0 !important; }
        body.dark-mode .table-hover tbody tr:hover { background: rgba(99, 102, 241, .12) !important; }
        body.dark-mode .navbar-nav .nav-link { color: #cbd5e1 !important; }
        body.dark-mode .main-footer { background: #111827 !important; border-top: 1px solid #1e293b !important; color: #94a3b8 !important; }
        body.dark-mode .form-control { background: #1e293b !important; color: #f8fafc !important; border-color: #334155 !important; }
        body.dark-mode label { color: #cbd5e1 !important; }
        body.dark-mode .bg-light { background: #1e293b !important; color: #e2e8f0 !important; }
        body.dark-mode .dataTables_wrapper .dataTables_filter input, body.dark-mode .dataTables_wrapper .dataTables_length select { background: #1e293b !important; color: #fff !important; border-color: #334155 !important; }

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
        #navAlertDropdown .dropdown-item:hover { background: rgba(79,70,229,.05) !important; }
        #alertDropdownMenu::-webkit-scrollbar { width: 5px; }
        #alertDropdownMenu::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        #alertDropdownMenu .progress { transition: width .5s ease; }

        /* Dark mode for alert dropdown */
        body.dark-mode #alertDropdownMenu { background: #111827 !important; border: 1px solid #1e293b !important; }
        body.dark-mode #alertDropdownMenu .dropdown-item { color: #e2e8f0 !important; border-color: #1e293b !important; }
        body.dark-mode #alertDropdownMenu .dropdown-item:hover { background: rgba(255,255,255,.06) !important; }
        body.dark-mode #alertDropdownMenu .progress { background: #1e293b !important; }
        body.dark-mode #alertDropdownMenu div[style*="background:#fafbfc"] { background: #0f172a !important; }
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
    require_once __DIR__ . '/../../models/Secado.php';
    $__mpModel     = new MateriaPrima();
    $__prodModel   = new Producto();
    $__secadoModel = new Secado();
    $__alertasMp   = $__mpModel->getAlertas();
    $__alertasProd = $__prodModel->getAlertasProductos();
    $__secadosActivosGlobal = $__secadoModel->getActivos();
    $__secadosListosGlobal  = $__secadoModel->getListosParaTerminado();
    $__totalAlertasGlobal = count($__alertasMp) + count($__alertasProd) + count($__secadosListosGlobal);
    // Contar críticos (agotado + critico + secados listos)
    $__criticosCount = count($__secadosListosGlobal);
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
            <a href="index.php?c=dashboard&a=index" class="nav-link navbar-pill-link">
                <i class="fas fa-home mr-1 text-primary"></i> Inicio
            </a>
        </li>
        <li class="nav-item d-none d-md-inline-block">
            <a href="index.php?c=secado&a=index" class="nav-link navbar-pill-link">
                <i class="fas fa-temperature-high mr-1 text-warning"></i> Secado
            </a>
        </li>
        <li class="nav-item d-none d-md-inline-block">
            <a href="index.php?c=compras&a=create" class="nav-link navbar-pill-link">
                <i class="fas fa-cart-plus mr-1 text-success"></i> Compra Rápida
            </a>
        </li>
        <li class="nav-item d-none d-lg-inline-block">
            <a href="index.php?c=asistente&a=index" class="nav-link navbar-pill-link">
                <i class="fas fa-robot mr-1" style="color:#6f42c1;"></i> Q Díaz IA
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

                    <!-- Fideos secos listos para pasar a Producto Terminado -->
                    <?php if (!empty($__secadosListosGlobal)): ?>
                    <div style="padding:8px 14px 4px;background:rgba(28,200,138,.08);"><span class="text-success" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
                        <i class="fas fa-temperature-high mr-1"></i>Fideos Secos — Listos (<?= count($__secadosListosGlobal) ?>)
                    </span></div>
                    <?php foreach ($__secadosListosGlobal as $__sec): ?>
                        <a href="index.php?c=produccion&a=completar&id=<?= (int)$__sec['orden_produccion_id'] ?>" class="dropdown-item border-bottom" style="white-space:normal;padding:10px 14px;background:rgba(28,200,138,.04);">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong style="font-size:.83rem;"><?= htmlspecialchars($__sec['numero_orden']) ?> · <?= htmlspecialchars($__sec['producto_nombre']) ?></strong>
                                <span class="badge badge-success" style="font-size:.65rem;">¡SECO! LISTO</span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:.75rem;color:#155724;">
                                <span>Planta <?= htmlspecialchars($__sec['planta']) ?> · Casilla <?= htmlspecialchars($__sec['casilla_codigo']) ?></span>
                                <span class="font-weight-bold">Pasar a Prod. Terminado <i class="fas fa-arrow-right ml-1"></i></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php endif; ?>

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
                <li class="nav-header">GENERAL</li>

                <li class="nav-item">
                    <a href="index.php?c=dashboard&a=index" class="nav-link <?= ($activeMenu==='dashboard') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">ABASTECIMIENTO</li>
                <li class="nav-item">
                    <a href="index.php?c=materias_primas&a=index" class="nav-link <?= ($activeMenu==='materias_primas') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-seedling"></i>
                        <p>Materias Primas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=proveedores&a=index" class="nav-link <?= ($activeMenu==='proveedores') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>Proveedores</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=compras&a=index" class="nav-link <?= ($activeMenu==='compras') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Compras de MP</p>
                    </a>
                </li>

                <li class="nav-header">PLANTA &amp; PRODUCCIÓN</li>
                <li class="nav-item">
                    <a href="index.php?c=productos&a=index" class="nav-link <?= ($activeMenu==='productos') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-box-open"></i>
                        <p>Productos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=recetas&a=index" class="nav-link <?= ($activeMenu==='recetas') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-scroll"></i>
                        <p>Recetas / Fórmulas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=produccion&a=index" class="nav-link <?= ($activeMenu==='produccion') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-industry"></i>
                        <p>Producción</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=secado&a=index" class="nav-link <?= ($activeMenu==='secado') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-temperature-high"></i>
                        <p>
                            Control de Secado
                            <?php if (!empty($__secadosListosGlobal)): ?>
                                <span class="right badge badge-success"><?= count($__secadosListosGlobal) ?> seco<?= count($__secadosListosGlobal) > 1 ? 's' : '' ?></span>
                            <?php elseif (!empty($__secadosActivosGlobal)): ?>
                                <span class="right badge badge-warning"><?= count($__secadosActivosGlobal) ?></span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>

                <li class="nav-header">LOGÍSTICA &amp; ANÁLISIS</li>
                <li class="nav-item">
                    <a href="index.php?c=carguio&a=index" class="nav-link <?= ($activeMenu==='carguio') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-truck-loading"></i>
                        <p>Órdenes de Carguío</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=inventario&a=index" class="nav-link <?= ($activeMenu==='inventario') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Inventario / Kardex</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=reportes&a=index" class="nav-link <?= ($activeMenu==='reportes') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-pdf"></i>
                        <p>Reportes</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?c=asistente&a=index" class="nav-link <?= ($activeMenu==='asistente') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-robot"></i>
                        <p>
                            Asistente IA
                            <span class="right badge badge-info">IA</span>
                        </p>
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
