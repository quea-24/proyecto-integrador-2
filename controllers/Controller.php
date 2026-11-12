<?php
// controllers/Controller.php
// Clase base para todos los controladores

class Controller {
    /** Carga una vista pasándole datos */
    protected function view(string $path, array $data = []): void {
        extract($data);
        $file = __DIR__ . "/../views/{$path}.php";
        if (!file_exists($file)) {
            die("Vista no encontrada: $path");
        }
        require_once $file;
    }

    /** Redirección */
    protected function redirect(string $url): void {
        header("Location: $url");
        exit;
    }

    /** Verifica sesión activa; si no, redirige al login */
    protected function requireLogin(): void {
        if (empty($_SESSION['usuario_id'])) {
            $this->redirect('index.php?c=auth&a=login');
        }
    }

    /** Verifica permiso del usuario para una acción en un módulo */
    protected function hasPermission(string $modulo, string $accion): bool {
<<<<<<< HEAD
        if (!empty($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'Administrador') {
            return true;
        }
=======
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
        if (empty($_SESSION['permisos'])) return false;
        $permisos = json_decode($_SESSION['permisos'], true);
        return isset($permisos[$modulo]) && in_array($accion, $permisos[$modulo]);
    }

    /** Establece un mensaje flash en la sesión */
    protected function setFlash(string $tipo, string $mensaje): void {
        $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    }

    /** Registra acción en log de auditoría */
    protected function logAuditoria(string $accion, string $modulo, string $desc = ''): void {
        if (empty($_SESSION['usuario_id'])) return;
        $db   = Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "INSERT INTO log_auditoria (usuario_id, accion, modulo, descripcion, ip)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $_SESSION['usuario_id'],
            $accion,
            $modulo,
            $desc,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);
    }
}
