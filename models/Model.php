<?php
// models/Model.php
// Clase base abstracta para todos los modelos (POO - Herencia)

require_once __DIR__ . '/../config/Database.php';

abstract class Model {
    protected PDO    $db;
    protected string $table  = '';
    protected string $pk     = 'id';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // ── CRUD genérico ──────────────────────────────────────────

    /** Devuelve todos los registros activos */
    public function getAll(string $extra = ''): array {
        $sql = "SELECT * FROM {$this->table} $extra";
        return $this->db->query($sql)->fetchAll();
    }

    /** Busca por PK */
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->pk} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Cuenta filas de la tabla */
    public function count(string $where = '1'): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE $where");
        return (int) $stmt->fetchColumn();
    }

    /** Inserta un registro (array campo => valor) */
    public function create(array $data): int {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)"
        );
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    /** Actualiza por PK */
    public function update(int $id, array $data): bool {
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET $set WHERE {$this->pk} = ?"
        );
        return $stmt->execute([...array_values($data), $id]);
    }

    /** Eliminado lógico (campo activo = 0) */
    public function softDelete(int $id): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET activo = 0 WHERE {$this->pk} = ?"
        );
        return $stmt->execute([$id]);
    }

    /** Elimina físicamente */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->pk} = ?");
        return $stmt->execute([$id]);
    }
}
