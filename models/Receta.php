<?php
// models/Receta.php
// Modelo para la gestión de fórmulas e ingredientes de fideos y pastas (BOM)

require_once __DIR__ . '/Model.php';

class Receta extends Model {
    protected string $table = 'formulas';

    /**
     * Obtiene el listado de productos con el conteo de ingredientes en su receta y costo estimado
     */
    public function getProductosConReceta(): array {
        $sql = "
            SELECT p.id, p.codigo, p.nombre, p.descripcion, p.unidad, p.precio_venta, p.stock_actual,
                   COUNT(f.id) AS total_ingredientes,
                   COALESCE(SUM(f.cantidad * mp.precio_unitario), 0) AS costo_estimado_qq
            FROM productos p
            LEFT JOIN formulas f ON p.id = f.producto_id
            LEFT JOIN materias_primas mp ON f.materia_prima_id = mp.id AND mp.activo = 1
            WHERE p.activo = 1
            GROUP BY p.id, p.codigo, p.nombre, p.descripcion, p.unidad, p.precio_venta, p.stock_actual
            ORDER BY p.nombre ASC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Obtiene los ingredientes configurados en la receta de un producto específico
     */
    public function getDetalleReceta(int $productoId): array {
        $stmt = $this->db->prepare("
            SELECT f.id AS formula_id,
                   f.producto_id,
                   f.materia_prima_id,
                   f.cantidad,
                   mp.nombre AS mp_nombre,
                   mp.unidad AS mp_unidad,
                   mp.stock_actual AS mp_stock,
                   mp.precio_unitario AS mp_precio,
                   ROUND(f.cantidad * mp.precio_unitario, 2) AS subtotal_costo
            FROM formulas f
            JOIN materias_primas mp ON f.materia_prima_id = mp.id
            WHERE f.producto_id = ? AND mp.activo = 1
            ORDER BY mp.nombre ASC
        ");
        $stmt->execute([$productoId]);
        return $stmt->fetchAll();
    }

    /**
     * Verifica si una materia prima ya está en la receta del producto
     */
    public function existeIngrediente(int $productoId, int $mpId, ?int $excludeFormulaId = null): bool {
        $sql = "SELECT COUNT(*) FROM formulas WHERE producto_id = ? AND materia_prima_id = ?";
        $params = [$productoId, $mpId];
        if ($excludeFormulaId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeFormulaId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return ((int)$stmt->fetchColumn()) > 0;
    }

    /**
     * Agrega un ingrediente a la receta
     */
    public function addIngrediente(int $productoId, int $mpId, float $cantidad): bool {
        if ($this->existeIngrediente($productoId, $mpId)) {
            // Si ya existe, actualizamos sumando o reemplazando
            $stmt = $this->db->prepare("
                UPDATE formulas SET cantidad = ? WHERE producto_id = ? AND materia_prima_id = ?
            ");
            return $stmt->execute([$cantidad, $productoId, $mpId]);
        }

        $stmt = $this->db->prepare("
            INSERT INTO formulas (producto_id, materia_prima_id, cantidad)
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$productoId, $mpId, $cantidad]);
    }

    /**
     * Actualiza la cantidad de un ingrediente en la receta
     */
    public function updateCantidad(int $formulaId, float $cantidad): bool {
        $stmt = $this->db->prepare("UPDATE formulas SET cantidad = ? WHERE id = ?");
        return $stmt->execute([$cantidad, $formulaId]);
    }

    /**
     * Elimina un ingrediente de la receta
     */
    public function deleteIngrediente(int $formulaId): bool {
        $stmt = $this->db->prepare("DELETE FROM formulas WHERE id = ?");
        return $stmt->execute([$formulaId]);
    }

    /**
     * Obtiene materias primas disponibles que aún NO están en la receta del producto
     */
    public function getMateriasPrimasDisponibles(int $productoId): array {
        $stmt = $this->db->prepare("
            SELECT mp.* 
            FROM materias_primas mp
            WHERE mp.activo = 1
              AND mp.id NOT IN (SELECT materia_prima_id FROM formulas WHERE producto_id = ?)
            ORDER BY mp.nombre ASC
        ");
        $stmt->execute([$productoId]);
        return $stmt->fetchAll();
    }
}

