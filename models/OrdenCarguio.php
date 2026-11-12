<?php
// models/OrdenCarguio.php
// Modelo para la gestión de órdenes de carguío y despacho a camiones de productos terminados

require_once __DIR__ . '/Model.php';

class OrdenCarguio extends Model {
    protected string $table = 'ordenes_carguio';

    /**
     * Obtiene todas las órdenes de carguío con datos de auditoría
     */
    public function getAll(string $extra = ''): array {
        $sql = "
            SELECT oc.*, u.nombre AS usuario_nombre
            FROM ordenes_carguio oc
            JOIN usuarios u ON oc.usuario_id = u.id
            ORDER BY oc.id DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Obtiene una orden por su ID con datos del despachador
     */
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("
            SELECT oc.*, u.nombre AS usuario_nombre, u.username
            FROM ordenes_carguio oc
            JOIN usuarios u ON oc.usuario_id = u.id
            WHERE oc.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene el detalle de productos de una orden de carguío
     */
    public function getDetalle(int $ordenCarguioId): array {
        $stmt = $this->db->prepare("
            SELECT ocd.*, p.nombre AS producto_nombre, p.codigo AS producto_codigo, p.unidad AS producto_unidad
            FROM ordenes_carguio_detalle ocd
            JOIN productos p ON ocd.producto_id = p.id
            WHERE ocd.orden_carguio_id = ?
            ORDER BY ocd.id ASC
        ");
        $stmt->execute([$ordenCarguioId]);
        return $stmt->fetchAll();
    }

    /**
     * Genera un número correlativo seguro para la orden de carguío (ej: OC-2026-0001)
     */
    public function generarNumeroOrden(): string {
        $anio = date('Y');
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM ordenes_carguio WHERE YEAR(fecha_carguio) = ?
        ");
        $stmt->execute([$anio]);
        $count = (int)$stmt->fetchColumn() + 1;
        return sprintf('OC-%d-%04d', $anio, $count);
    }

    /**
     * Registra una orden de carguío completa, descuenta el stock de productos terminados
     * y registra el movimiento de inventario en una única transacción atómica.
     */
    public function createOrden(array $header, array $detalles, int $usuarioId): int|false {
        if (empty($detalles)) return false;

        try {
            $this->db->beginTransaction();

            // 1. Validar que cada producto tenga stock suficiente
            foreach ($detalles as $item) {
                $check = $this->db->prepare("SELECT stock_actual, nombre FROM productos WHERE id = ? FOR UPDATE");
                $check->execute([$item['producto_id']]);
                $prod = $check->fetch();
                if (!$prod || (float)$prod['stock_actual'] < (float)$item['cantidad']) {
                    $disponible = $prod ? $prod['stock_actual'] : 0;
                    $nombreProd = $prod ? $prod['nombre'] : 'Producto #' . $item['producto_id'];
                    $this->db->rollBack();
                    throw new Exception("Stock insuficiente para '$nombreProd'. Disponible: $disponible, solicitado: {$item['cantidad']}");
                }
            }

            // 2. Insertar cabecera de la orden de carguío
            $numeroOrden = $header['numero_orden'] ?? $this->generarNumeroOrden();
            $stmt = $this->db->prepare("
                INSERT INTO ordenes_carguio
                (numero_orden, chofer, placa, fecha_carguio, destino, total_bultos, total_precio, estado, observaciones, usuario_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'cargado', ?, ?)
            ");
            $stmt->execute([
                $numeroOrden,
                $header['chofer'],
                $header['placa'],
                $header['fecha_carguio'] ?? date('Y-m-d H:i:s'),
                $header['destino'] ?? null,
                $header['total_bultos'],
                $header['total_precio'],
                $header['observaciones'] ?? null,
                $usuarioId
            ]);
            $ordenId = (int)$this->db->lastInsertId();

            // 3. Insertar detalles, descontar stock de productos y asentar en movimientos_inventario
            $stmtDetalle = $this->db->prepare("
                INSERT INTO ordenes_carguio_detalle
                (orden_carguio_id, producto_id, cantidad, precio_unitario, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmtStock = $this->db->prepare("
                UPDATE productos SET stock_actual = stock_actual - ? WHERE id = ?
            ");

            $stmtMov = $this->db->prepare("
                INSERT INTO movimientos_inventario
                (tipo_item, item_id, tipo_movimiento, cantidad, motivo, referencia_id, usuario_id, observaciones)
                VALUES ('producto', ?, 'salida', ?, 'carguio_camion', ?, ?, ?)
            ");

            foreach ($detalles as $d) {
                $stmtDetalle->execute([
                    $ordenId,
                    $d['producto_id'],
                    $d['cantidad'],
                    $d['precio_unitario'],
                    $d['subtotal']
                ]);

                $stmtStock->execute([$d['cantidad'], $d['producto_id']]);

                $obsMov = "Carguío camión {$header['placa']} - Chofer: {$header['chofer']} (Orden $numeroOrden)";
                $stmtMov->execute([
                    $d['producto_id'],
                    $d['cantidad'],
                    $ordenId,
                    $usuarioId,
                    $obsMov
                ]);
            }

            $this->db->commit();
            return $ordenId;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("Error al crear orden de carguio: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Anula una orden de carguío y devuelve el stock a productos terminados
     */
    public function anular(int $id, int $usuarioId): bool {
        try {
            $this->db->beginTransaction();

            $orden = $this->findById($id);
            if (!$orden || $orden['estado'] === 'anulado') {
                $this->db->rollBack();
                return false;
            }

            $detalles = $this->getDetalle($id);

            // Reintegrar stock y registrar movimiento de entrada por anulación
            $stmtStock = $this->db->prepare("
                UPDATE productos SET stock_actual = stock_actual + ? WHERE id = ?
            ");

            $stmtMov = $this->db->prepare("
                INSERT INTO movimientos_inventario
                (tipo_item, item_id, tipo_movimiento, cantidad, motivo, referencia_id, usuario_id, observaciones)
                VALUES ('producto', ?, 'entrada', ?, 'anulacion_carguio', ?, ?, ?)
            ");

            foreach ($detalles as $d) {
                $stmtStock->execute([$d['cantidad'], $d['producto_id']]);

                $obsMov = "Anulación de carguío orden {$orden['numero_orden']} - Chofer: {$orden['chofer']}";
                $stmtMov->execute([
                    $d['producto_id'],
                    $d['cantidad'],
                    $id,
                    $usuarioId,
                    $obsMov
                ]);
            }

            $stmtUpdate = $this->db->prepare("
                UPDATE ordenes_carguio SET estado = 'anulado' WHERE id = ?
            ");
            $stmtUpdate->execute([$id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("Error al anular orden de carguio: " . $e->getMessage());
            return false;
        }
    }

    /**
     * KPIs de carguío para el dashboard
     */
    public function getKpis(): array {
        return $this->db->query("
            SELECT 
                COUNT(*) AS total_carguios,
                COALESCE(SUM(total_bultos), 0) AS total_bultos_despachados,
                COALESCE(SUM(total_precio), 0) AS total_valorizado_bs
            FROM ordenes_carguio
            WHERE estado = 'cargado'
              AND MONTH(fecha_carguio) = MONTH(CURDATE())
              AND YEAR(fecha_carguio) = YEAR(CURDATE())
        ")->fetch();
    }
}

