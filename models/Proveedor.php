<?php
// models/Proveedor.php
// Modelo para la gestión de proveedores de materias primas

require_once __DIR__ . '/Model.php';

class Proveedor extends Model {
    protected string $table = 'proveedores';

    /**
     * Lista todos los proveedores activos con resumen de sus compras
     */
    public function getAll(string $extra = ''): array {
        return $this->db->query(
            "SELECT pr.*,
                    COUNT(CASE WHEN c.estado = 'registrada' THEN 1 END) AS total_compras,
                    COALESCE(SUM(CASE WHEN c.estado = 'registrada' THEN c.total_compra ELSE 0 END), 0) AS total_comprado_bs,
                    MAX(CASE WHEN c.estado = 'registrada' THEN c.fecha_compra END) AS ultima_compra
             FROM proveedores pr
             LEFT JOIN compras_materia_prima c ON pr.id = c.proveedor_id
             WHERE pr.activo = 1
             GROUP BY pr.id
             ORDER BY pr.nombre ASC"
        )->fetchAll();
    }
}
