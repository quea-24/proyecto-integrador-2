<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión – Sistema Q Díaz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <style>
        * { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        body {
            background: radial-gradient(circle at 20% 20%, rgba(79, 70, 229, .28) 0%, transparent 45%),
                        linear-gradient(135deg, #0b1120 0%, #1e1b4b 55%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .login-wrapper { width: 100%; max-width: 420px; padding: 0 20px; }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.42);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
            padding: 34px 30px 26px;
            text-align: center;
        }
        .login-header h1 { color: #fff; font-size: 1.5rem; font-weight: 800; margin: 0 0 4px; }
        .login-header p  { color: rgba(255,255,255,.8); font-size: .85rem; margin: 0; }
        .login-body { padding: 32px; }
        .form-group label { font-weight: 700; font-size: .8rem; color: #334155; }
        .input-group-text {
            background: #f8fafc; border: 1.5px solid #e2e8f0; border-right: none;
            border-radius: 10px 0 0 10px !important;
            color: #64748b;
        }
        .form-control {
            border: 1.5px solid #e2e8f0; border-left: none;
            border-radius: 0 10px 10px 0 !important;
            padding: 10px 14px; font-size: .9rem;
        }
        .form-control:focus { border-color: #4f46e5; box-shadow: none; }
        .input-group:focus-within .input-group-text { border-color: #4f46e5; color: #4f46e5; }
        .btn-login {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            border: none; border-radius: 10px;
            color: #fff; font-weight: 700; font-size: .95rem;
            padding: 12px; width: 100%;
            box-shadow: 0 8px 20px rgba(79,70,229,.32);
            transition: all .2s;
        }
        .btn-login:hover { opacity: .95; transform: translateY(-1px); box-shadow: 0 10px 24px rgba(79,70,229,.42); }
        .login-footer { padding: 8px 32px 26px; text-align: center; }
        .alert { border-radius: 10px; font-size: .85rem; border: none; }
        .alert-danger  { background: #fef2f2; color: #991b1b; }
        .alert-warning { background: #fffbeb; color: #92400e; }
        .toggle-pass { cursor: pointer; background: #f8fafc; border: 1.5px solid #e2e8f0; border-left: none; border-radius: 0 10px 10px 0 !important; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <img src="public/img/logo.png" alt="Logo Q Díaz" style="width: 112px; height: 112px; object-fit: cover; margin-bottom: 14px; border-radius: 50%; border: 4px solid rgba(255,255,255,0.28);">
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
                <div class="form-group mb-3">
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
                               placeholder="Ingrese su contraseña" required style="border-radius: 0 !important;">
                        <div class="input-group-append">
                            <span class="input-group-text toggle-pass" onclick="togglePass()" title="Mostrar/Ocultar contraseña">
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
            <p class="mb-0" style="font-size:.76rem;color:#94a3b8;">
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
