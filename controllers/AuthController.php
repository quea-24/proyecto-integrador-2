<?php
// controllers/AuthController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController extends Controller {
    private Usuario $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    /** GET/POST: Formulario de login */
    public function login(): void {
        // Si ya hay sesión, ir al dashboard
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirect('index.php?c=dashboard&a=index');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $usuario = $this->usuarioModel->findByUsername($username);

            if ($usuario && $this->usuarioModel->verifyPassword($password, $usuario['password'])) {
                // Registrar sesión (RF-02)
                $_SESSION['usuario_id']     = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol']    = $usuario['rol_nombre'];
                $_SESSION['permisos']       = $usuario['permisos'];
                $_SESSION['login_time']     = time();

                $this->logAuditoria('LOGIN', 'auth', "Usuario {$username} inició sesión");
                $this->redirect('index.php?c=dashboard&a=index');
            } else {
                $error = 'Credenciales incorrectas. Intente nuevamente.';
            }
        }

        $this->view('auth/login', ['error' => $error]);
    }

    /** Cierra la sesión */
    public function logout(): void {
        if (!empty($_SESSION['usuario_id'])) {
            $this->logAuditoria('LOGOUT', 'auth', "Usuario {$_SESSION['usuario_nombre']} cerró sesión");
        }
        session_destroy();
        $this->redirect('index.php?c=auth&a=login');
    }
}
