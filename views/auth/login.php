<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión – Sistema Q Díaz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper { width: 100%; max-width: 420px; padding: 0 20px; }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.35);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            padding: 36px 32px 28px;
            text-align: center;
        }
        .login-icon {
            width: 72px; height: 72px;
            background: rgba(255,255,255,.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin: 0 auto 16px;
        }
        .login-header h1 { color: #fff; font-size: 1.5rem; font-weight: 700; margin: 0 0 4px; }
        .login-header p  { color: rgba(255,255,255,.7); font-size: .85rem; margin: 0; }
        .login-body { padding: 32px; }
        .form-group label { font-weight: 600; font-size: .82rem; color: #495057; }
        .input-group-text {
            background: #f8f9fc; border: 1.5px solid #e0e4ec; border-right: none;
            border-radius: 10px 0 0 10px !important;
            color: #6c757d;
        }
        .form-control {
            border: 1.5px solid #e0e4ec; border-left: none;
            border-radius: 0 10px 10px 0 !important;
            padding: 10px 14px; font-size: .9rem;
        }
        .form-control:focus { border-color: #4e73df; box-shadow: none; }
        .form-control:focus + .input-group-text,
        .input-group:focus-within .input-group-text { border-color: #4e73df; }
        .input-group:focus-within .input-group-text { border-color: #4e73df; }
        .btn-login {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none; border-radius: 10px;
            color: #fff; font-weight: 600; font-size: .95rem;
            padding: 12px; width: 100%;
            transition: all .2s;
        }
        .btn-login:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(78,115,223,.4); }
        .login-footer { padding: 16px 32px 28px; text-align: center; }
        .hint-box {
            background: #f8f9fc; border-radius: 10px; padding: 10px 14px;
            font-size: .8rem; color: #6c757d; border: 1px dashed #dee2e6;
        }
        .alert { border-radius: 10px; font-size: .875rem; border: none; }
        .alert-danger  { background: #fdf0ef; color: #842029; }
        .alert-warning { background: #fff8e6; color: #856404; }
        .toggle-pass { cursor: pointer; background: #f8f9fc; border: 1.5px solid #e0e4ec; border-left: none; border-radius: 0 10px 10px 0 !important; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <img src="public/img/logo.png" alt="Logo Fideos Victoria" style="width: 130px; height: auto; margin-bottom: 15px; border-radius: 50%; border: 4px solid rgba(255,255,255,0.2);">
            <h1>Sistema Q Díaz</h1>
            <p>Gestión de Inventarios y Producción</p>
        </div>
        <div class="login-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($_GET['expired'])): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-clock mr-2"></i>Su sesión expiró por inactividad. Vuelva a iniciar sesión.
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?c=auth&a=login">
                <div class="form-group mb-4">
                    <label>Usuario</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user fa-sm"></i></span>
                        </div>
                        <input type="text" name="username" class="form-control"
                               placeholder="Ingrese su usuario" required autofocus
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label>Contraseña</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-lock fa-sm"></i></span>
                        </div>
                        <input type="password" name="password" class="form-control" id="passInput"
                               placeholder="Ingrese su contraseña" required>
                        <div class="input-group-append">
                            <span class="input-group-text toggle-pass" onclick="togglePass()">
                                <i class="fas fa-eye fa-sm" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
                </button>
            </form>
        </div>
        <div class="login-footer">
            <p class="mt-3 mb-0" style="font-size:.75rem;color:#adb5bd;">
                © 2026 Industria de Pastas «Q Díaz» · El Alto, Bolivia
            </p>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const inp = document.getElementById('passInput');
    const ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        inp.type = 'password';
        ico.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
