<?php
// models/Usuario.php

require_once __DIR__ . '/Model.php';

class Usuario extends Model {
    protected string $table = 'usuarios';

    /** Busca un usuario por username para autenticación */
    public function findByUsername(string $username): array|false {
        $stmt = $this->db->prepare(
            "SELECT u.*, r.nombre AS rol_nombre, r.permisos
             FROM usuarios u
             JOIN roles r ON u.rol_id = r.id
             WHERE u.username = ? AND u.activo = 1"
        );
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    /** Lista todos los usuarios con su rol */
    public function getAll(string $extra = ''): array {
        return $this->db->query(
            "SELECT u.id, u.nombre, u.username, u.activo, u.creado_en, r.nombre AS rol
             FROM usuarios u JOIN roles r ON u.rol_id = r.id
             ORDER BY u.id DESC"
        )->fetchAll();
    }

    /** Verifica si el username ya existe (para validación) */
    public function usernameExists(string $username, int $excludeId = 0): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM usuarios WHERE username = ? AND id != ?"
        );
        $stmt->execute([$username, $excludeId]);
        return (bool) $stmt->fetchColumn();
    }

    /** Hashea la contraseña antes de guardar */
    public function hashPassword(string $plain): string {
        return password_hash($plain, PASSWORD_BCRYPT);
    }

    /** Verifica la contraseña */
    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }
}
