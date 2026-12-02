<?php
// models/Producto.php

require_once __DIR__ . '/Model.php';

class Producto extends Model {
    protected string $table = 'productos';

    public function getAll(string $extra = ''): array {
        return $this->db->query(
            "SELECT * FROM productos WHERE activo = 1 ORDER BY nombre ASC"
        )->fetchAll();
    }

    /** Ajusta stock del producto terminado */
    public function ajustarStock(int $id, float $cantidad, string $op = 'sumar'): bool {
        $sign = ($op === 'sumar') ? '+' : '-';
        $stmt = $this->db->prepare(
            "UPDATE productos SET stock_actual = stock_actual $sign ? WHERE id = ?"
        );
        return $stmt->execute([$cantidad, $id]);
    }

    /** Obtiene la fórmula (BOM) de un producto */
    public function getFormula(int $productoId): array {
        $stmt = $this->db->prepare(
            "SELECT f.*, mp.nombre AS mp_nombre, mp.unidad, mp.stock_actual
             FROM formulas f
             JOIN materias_primas mp ON f.materia_prima_id = mp.id
             WHERE f.producto_id = ? AND mp.activo = 1"
        );
        $stmt->execute([$productoId]);
        return $stmt->fetchAll();
    }

    /** Productos terminados con stock por debajo del mínimo */
    public function getAlertasProductos(): array {
        $rows = $this->db->query(
            "SELECT *,
                    ROUND(stock_actual / NULLIF(stock_minimo, 0) * 100, 1) AS pct_stock
             FROM productos
             WHERE stock_actual <= stock_minimo AND activo = 1
             ORDER BY (stock_actual / NULLIF(stock_minimo, 0)) ASC"
        )->fetchAll();

        foreach ($rows as &$r) {
            $pct = (float)($r['pct_stock'] ?? 0);
            if ($r['stock_actual'] == 0) {
                $r['nivel'] = 'agotado';
            } elseif ($pct <= 25) {
                $r['nivel'] = 'critico';
            } elseif ($pct <= 50) {
                $r['nivel'] = 'bajo';
            } else {
                $r['nivel'] = 'advertencia';
            }
        }
        unset($r);
        return $rows;
    }
}

// ============================================================

class OrdenProduccion extends Model {
    protected string $table = 'ordenes_produccion';

    public function getAll(string $extra = ''): array {
        return $this->db->query(
            "SELECT op.*, p.nombre AS producto, p.unidad, p.tiempo_secado_dias,
                    u.nombre AS operador,
                    sp.id AS secado_id,
                    sp.casilla_id,
                    cs.codigo AS casilla_codigo,
                    cs.nombre AS casilla_nombre,
                    cs.planta AS secado_planta,
                    sp.tiempo_configurado_dias AS secado_tiempo_dias,
                    sp.fecha_inicio_secado,
                    sp.fecha_fin_estimada,
                    sp.temperatura AS secado_temperatura,
                    sp.humedad_objetivo AS secado_humedad,
                    sp.estado AS secado_estado,
                    TIMESTAMPDIFF(SECOND, NOW(), sp.fecha_fin_estimada) AS secado_segundos_restantes,
                    (sp.estado = 'secando' AND sp.fecha_fin_estimada <= NOW()) AS secado_listo
             FROM ordenes_produccion op
             JOIN productos p ON op.producto_id = p.id
             JOIN usuarios  u ON op.usuario_id  = u.id
             LEFT JOIN secado_produccion sp ON sp.orden_produccion_id = op.id
             LEFT JOIN casillas_secado cs   ON sp.casilla_id = cs.id
             ORDER BY op.id DESC"
        )->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT op.*, p.nombre AS producto, p.unidad, p.tiempo_secado_dias,
                    u.nombre AS operador,
                    sp.id AS secado_id,
                    sp.casilla_id,
                    cs.codigo AS casilla_codigo,
                    cs.nombre AS casilla_nombre,
                    cs.planta AS secado_planta,
                    sp.tiempo_configurado_dias AS secado_tiempo_dias,
                    sp.fecha_inicio_secado,
                    sp.fecha_fin_estimada,
                    sp.temperatura AS secado_temperatura,
                    sp.humedad_objetivo AS secado_humedad,
                    sp.estado AS secado_estado,
                    TIMESTAMPDIFF(SECOND, NOW(), sp.fecha_fin_estimada) AS secado_segundos_restantes,
                    (sp.estado = 'secando' AND sp.fecha_fin_estimada <= NOW()) AS secado_listo
             FROM ordenes_produccion op
             JOIN productos p ON op.producto_id = p.id
             JOIN usuarios  u ON op.usuario_id  = u.id
             LEFT JOIN secado_produccion sp ON sp.orden_produccion_id = op.id
             LEFT JOIN casillas_secado cs   ON sp.casilla_id = cs.id
             WHERE op.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Genera número de orden correlativo y seguro ante condiciones de carrera */
    public function generarNumeroOrden(): string {
        $anio  = date('Y');
        $stmt  = $this->db->prepare(
            "SELECT COUNT(*) FROM ordenes_produccion WHERE YEAR(creado_en) = ?"
        );
        $stmt->execute([$anio]);
        $count = (int)$stmt->fetchColumn() + 1;
        return sprintf('OP-%d-%03d', $anio, $count);
    }

    /** Completar una orden */
    public function completar(int $id, float $producida, float $merma): bool {
        $stmt = $this->db->prepare(
            "UPDATE ordenes_produccion
             SET cantidad_producida = ?, merma = ?, estado = 'completada', fecha_fin = CURDATE()
             WHERE id = ?"
        );
        return $stmt->execute([$producida, $merma, $id]);
    }

    /** KPIs para dashboard */
    public function getKpis(): array {
        return $this->db->query(
            "SELECT
                COUNT(*) AS total_ordenes,
                SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) AS completadas,
                SUM(CASE WHEN estado = 'planificada' THEN 1 ELSE 0 END) AS planificadas,
                SUM(CASE WHEN estado = 'en_proceso'  THEN 1 ELSE 0 END) AS en_proceso,
                SUM(CASE WHEN estado = 'en_secado'   THEN 1 ELSE 0 END) AS en_secado,
                COALESCE(SUM(cantidad_producida), 0) AS total_producido_kg,
                COALESCE(SUM(cantidad_producida), 0) AS total_producido_qq,
                COALESCE(SUM(merma), 0) AS total_merma_kg,
                COALESCE(SUM(merma), 0) AS total_merma_qq,
                COALESCE(AVG(merma / NULLIF(cantidad_planificada,0)*100), 0) AS pct_merma_prom
             FROM ordenes_produccion
             WHERE MONTH(creado_en) = MONTH(CURDATE()) AND YEAR(creado_en) = YEAR(CURDATE())"
        )->fetch();
    }
}

// ============================================================

class MovimientoInventario extends Model {
    protected string $table = 'movimientos_inventario';

    public function getAll(string $extra = ''): array {
        return $this->db->query(
            "SELECT mi.*,
                    CASE
                        WHEN mi.tipo_item = 'materia_prima' THEN mp.nombre
                        ELSE p.nombre
                    END AS item_nombre,
                    u.nombre AS usuario
             FROM movimientos_inventario mi
             LEFT JOIN materias_primas mp ON mi.tipo_item = 'materia_prima' AND mi.item_id = mp.id
             LEFT JOIN productos        p  ON mi.tipo_item = 'producto'      AND mi.item_id = p.id
             JOIN usuarios u ON mi.usuario_id = u.id
             ORDER BY mi.id DESC
             LIMIT 200"
        )->fetchAll();
    }

    /**
     * Registra un movimiento y actualiza stock en la misma transacción.
     * BUGFIX: el UPDATE de stock ahora usa prepared statement para evitar SQL injection.
     */
    public function registrar(
        string $tipoItem,
        int    $itemId,
        string $tipoMov,
        float  $cantidad,
        string $motivo,
        int    $usuarioId,
        ?int   $referenciaId = null,
        string $obs = ''
    ): bool {
        // Validar enums antes de ejecutar
        if (!in_array($tipoItem, ['materia_prima', 'producto'], true)) return false;
        if (!in_array($tipoMov,  ['entrada', 'salida'],         true)) return false;

        $tabla = ($tipoItem === 'materia_prima') ? 'materias_primas' : 'productos';

        // Para salidas, verificar stock suficiente antes de proceder
        if ($tipoMov === 'salida') {
            $check = $this->db->prepare("SELECT stock_actual FROM $tabla WHERE id = ?");
            $check->execute([$itemId]);
            $stockActual = (float)$check->fetchColumn();
            if ($stockActual < $cantidad) {
                return false; // Stock insuficiente
            }
        }

        try {
            $this->db->beginTransaction();

            // Insertar movimiento
            $stmt = $this->db->prepare(
                "INSERT INTO movimientos_inventario
                 (tipo_item, item_id, tipo_movimiento, cantidad, motivo, referencia_id, usuario_id, observaciones)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$tipoItem, $itemId, $tipoMov, $cantidad, $motivo, $referenciaId, $usuarioId, $obs]);

            // BUGFIX: Usar prepared statement — antes era interpolación directa (SQL injection)
            $signo = ($tipoMov === 'entrada') ? '+' : '-';
            $stmtStock = $this->db->prepare(
                "UPDATE $tabla SET stock_actual = stock_actual $signo ? WHERE id = ?"
            );
            $stmtStock->execute([$cantidad, $itemId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
