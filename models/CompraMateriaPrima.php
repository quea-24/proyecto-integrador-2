<?php
// models/CompraMateriaPrima.php
// Modelo para el registro de compras de materia prima a proveedores e ingreso automático a inventario/Kardex

require_once __DIR__ . '/Model.php';

class CompraMateriaPrima extends Model {
    protected string $table = 'compras_materia_prima';

    /**
     * Genera número correlativo de compra (ej: CMP-2026-0001)
     */
    public function generarNumeroCompra(): string {
        $anio  = date('Y');
        $stmt  = $this->db->prepare("SELECT COUNT(*) FROM compras_materia_prima WHERE YEAR(creado_en) = ?");
        $stmt->execute([$anio]);
        $count = (int)$stmt->fetchColumn() + 1;
        return sprintf('CMP-%d-%04d', $anio, $count);
    }

    /**
     * Listado general de compras de materia prima
     */
    public function getAll(string $extra = ''): array {
        return $this->db->query(
            "SELECT c.*,
                    pr.nombre AS proveedor_nombre,
                    pr.nit_ci AS proveedor_nit,
                    pr.telefono AS proveedor_telefono,
                    u.nombre AS responsable,
                    COUNT(d.id) AS total_items
             FROM compras_materia_prima c
             JOIN proveedores pr ON c.proveedor_id = pr.id
             JOIN usuarios u     ON c.usuario_id   = u.id
             LEFT JOIN compras_materia_prima_detalle d ON c.id = d.compra_id
             GROUP BY c.id
             ORDER BY c.fecha_compra DESC, c.id DESC"
        )->fetchAll();
    }

    /**
     * Obtiene una compra específica con datos completos del proveedor y su responsable
     */
    public function findCompraById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT c.*,
                    pr.nombre AS proveedor_nombre,
                    pr.nit_ci AS proveedor_nit,
                    pr.telefono AS proveedor_telefono,
                    pr.correo AS proveedor_correo,
                    pr.contacto AS proveedor_contacto,
                    pr.direccion AS proveedor_direccion,
                    u.nombre AS responsable
             FROM compras_materia_prima c
             JOIN proveedores pr ON c.proveedor_id = pr.id
             JOIN usuarios u     ON c.usuario_id   = u.id
             WHERE c.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene los ítems comprados de una orden de compra
     */
    public function getDetalle(int $compraId): array {
        $stmt = $this->db->prepare(
            "SELECT d.*, mp.nombre AS mp_nombre, mp.unidad AS mp_unidad
             FROM compras_materia_prima_detalle d
             JOIN materias_primas mp ON d.materia_prima_id = mp.id
             WHERE d.compra_id = ?
             ORDER BY mp.nombre ASC"
        );
        $stmt->execute([$compraId]);
        return $stmt->fetchAll();
    }

    /**
     * Registra la compra completa, incrementa stock en materias_primas e inserta en movimientos_inventario (Kardex)
     */
    public function registrarCompra(array $header, array $detalles, int $usuarioId): int {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                "INSERT INTO compras_materia_prima
                 (numero_compra, proveedor_id, fecha_compra, numero_factura, total_compra, estado, observaciones, usuario_id)
                 VALUES (?, ?, ?, ?, ?, 'registrada', ?, ?)"
            );
            $stmt->execute([
                $header['numero_compra'],
                $header['proveedor_id'],
                $header['fecha_compra'],
                $header['numero_factura'],
                $header['total_compra'],
                $header['observaciones'],
                $usuarioId,
            ]);
            $compraId = (int)$this->db->lastInsertId();

            $stmtDet = $this->db->prepare(
                "INSERT INTO compras_materia_prima_detalle
                 (compra_id, materia_prima_id, cantidad, precio_unitario, subtotal)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmtStock = $this->db->prepare(
                "UPDATE materias_primas
                 SET stock_actual = stock_actual + ?,
                     precio_unitario = CASE WHEN ? > 0 THEN ? ELSE precio_unitario END
                 WHERE id = ? AND activo = 1"
            );

            $stmtMov = $this->db->prepare(
                "INSERT INTO movimientos_inventario
                 (tipo_item, item_id, tipo_movimiento, cantidad, motivo, referencia_id, usuario_id, observaciones)
                 VALUES ('materia_prima', ?, 'entrada', ?, 'compra', ?, ?, ?)"
            );

            $facturaTxt = !empty($header['numero_factura']) ? "Fact: {$header['numero_factura']}" : 'Sin factura';

            foreach ($detalles as $item) {
                $mpId = (int)$item['materia_prima_id'];
                $cant = (float)$item['cantidad'];
                $prec = (float)$item['precio_unitario'];
                $sub  = (float)$item['subtotal'];

                $stmtDet->execute([$compraId, $mpId, $cant, $prec, $sub]);
                $stmtStock->execute([$cant, $prec, $prec, $mpId]);
                $stmtMov->execute([
                    $mpId,
                    $cant,
                    $compraId,
                    $usuarioId,
                    "Compra {$header['numero_compra']} ({$facturaTxt}) - Fecha: {$header['fecha_compra']}",
                ]);
            }

            $this->db->commit();
            return $compraId;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Anula una compra y revierte el stock ingresado (validando stock disponible)
     */
    public function anularCompra(int $compraId, int $usuarioId): bool {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT * FROM compras_materia_prima WHERE id = ? FOR UPDATE");
            $stmt->execute([$compraId]);
            $compra = $stmt->fetch();

            if (!$compra || $compra['estado'] === 'anulada') {
                throw new Exception('La compra no existe o ya se encuentra anulada.');
            }

            $detalles = $this->getDetalle($compraId);
            $stmtCheck = $this->db->prepare("SELECT nombre, stock_actual FROM materias_primas WHERE id = ? FOR UPDATE");
            $stmtSub   = $this->db->prepare("UPDATE materias_primas SET stock_actual = stock_actual - ? WHERE id = ?");
            $stmtMov   = $this->db->prepare(
                "INSERT INTO movimientos_inventario
                 (tipo_item, item_id, tipo_movimiento, cantidad, motivo, referencia_id, usuario_id, observaciones)
                 VALUES ('materia_prima', ?, 'salida', ?, 'ajuste', ?, ?, ?)"
            );

            foreach ($detalles as $d) {
                $mpId = (int)$d['materia_prima_id'];
                $cant = (float)$d['cantidad'];

                $stmtCheck->execute([$mpId]);
                $mp = $stmtCheck->fetch();
                if (!$mp || (float)$mp['stock_actual'] < $cant) {
                    $nombreMp = $mp['nombre'] ?? "#$mpId";
                    throw new Exception("No se puede anular: parte del stock de {$nombreMp} ya fue utilizado en producción.");
                }

                $stmtSub->execute([$cant, $mpId]);
                $stmtMov->execute([$mpId, $cant, $compraId, $usuarioId, "Anulación de compra {$compra['numero_compra']}"]);
            }

            $this->db->prepare("UPDATE compras_materia_prima SET estado = 'anulada' WHERE id = ?")
                     ->execute([$compraId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Reporte de compras filtrado por fechas y proveedor
     */
    public function getReporteCompras(string $desde, string $hasta, ?int $proveedorId = null): array {
        $sql = "
            SELECT c.*,
                   pr.nombre AS proveedor_nombre,
                   pr.nit_ci AS proveedor_nit,
                   u.nombre AS responsable,
                   GROUP_CONCAT(CONCAT(mp.nombre, ' (', d.cantidad, ' ', mp.unidad, ')') ORDER BY mp.nombre SEPARATOR ', ') AS detalle_resumen
            FROM compras_materia_prima c
            JOIN proveedores pr ON c.proveedor_id = pr.id
            JOIN usuarios u     ON c.usuario_id   = u.id
            LEFT JOIN compras_materia_prima_detalle d ON c.id = d.compra_id
            LEFT JOIN materias_primas mp ON d.materia_prima_id = mp.id
            WHERE c.fecha_compra BETWEEN ? AND ?
        ";
        $params = [$desde, $hasta];

        if ($proveedorId !== null && $proveedorId > 0) {
            $sql .= " AND c.proveedor_id = ?";
            $params[] = $proveedorId;
        }

        $sql .= " GROUP BY c.id ORDER BY c.fecha_compra DESC, c.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $compras = $stmt->fetchAll();

        // Resumen por proveedor en el periodo
        $sqlProv = "
            SELECT pr.id, pr.nombre AS proveedor_nombre, pr.nit_ci,
                   COUNT(c.id) AS num_compras,
                   COALESCE(SUM(c.total_compra), 0) AS total_bs
            FROM compras_materia_prima c
            JOIN proveedores pr ON c.proveedor_id = pr.id
            WHERE c.estado = 'registrada'
              AND c.fecha_compra BETWEEN ? AND ?
        ";
        $paramsProv = [$desde, $hasta];
        if ($proveedorId !== null && $proveedorId > 0) {
            $sqlProv .= " AND c.proveedor_id = ?";
            $paramsProv[] = $proveedorId;
        }
        $sqlProv .= " GROUP BY pr.id, pr.nombre, pr.nit_ci ORDER BY total_bs DESC";

        $stmtProv = $this->db->prepare($sqlProv);
        $stmtProv->execute($paramsProv);
        $resumenProveedores = $stmtProv->fetchAll();

        // Totales generales (solo registradas)
        $registradas = array_filter($compras, fn($c) => $c['estado'] === 'registrada');
        $resumen = [
            'total_compras'    => count($registradas),
            'total_anuladas'   => count($compras) - count($registradas),
            'total_gastado_bs' => array_sum(array_column($registradas, 'total_compra')),
        ];

        return compact('compras', 'resumenProveedores', 'resumen');
    }

    /**
     * KPIs del mes actual
     */
    public function getKpis(): array {
        return $this->db->query(
            "SELECT
                COUNT(CASE WHEN estado = 'registrada' THEN 1 END) AS compras_mes,
                COALESCE(SUM(CASE WHEN estado = 'registrada' THEN total_compra ELSE 0 END), 0) AS gasto_mes
             FROM compras_materia_prima
             WHERE MONTH(fecha_compra) = MONTH(CURDATE()) AND YEAR(fecha_compra) = YEAR(CURDATE())"
        )->fetch() ?: ['compras_mes' => 0, 'gasto_mes' => 0];
    }
}
