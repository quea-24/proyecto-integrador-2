<?php
// models/Secado.php
// Modelo para el control de tiempo de secado de fideos (en días) por Planta A/B y Casillas

require_once __DIR__ . '/Model.php';

class Secado extends Model {
    protected string $table = 'secado_produccion';

    /**
     * Formatea días a texto legible (ej: "1 día", "2 días", "1.5 días")
     */
    public static function formatearDias(float $dias): string {
        if ($dias <= 0) return '0 días';
        $num = rtrim(rtrim(number_format($dias, 2, '.', ''), '0'), '.');
        return ($num === '1') ? '1 día' : "$num días";
    }

    /**
     * Devuelve todas las casillas activas (Planta A y Planta B) junto con su lote actual si está ocupada
     */
    public function getCasillasConEstado(): array {
        return $this->db->query(
            "SELECT cs.*,
                    s.id AS secado_id,
                    s.orden_produccion_id,
                    s.tiempo_configurado_dias,
                    s.fecha_inicio_secado,
                    s.fecha_fin_estimada,
                    s.temperatura,
                    s.humedad_objetivo,
                    op.numero_orden,
                    op.cantidad_planificada,
                    p.nombre AS producto_nombre,
                    p.codigo AS producto_codigo,
                    TIMESTAMPDIFF(SECOND, NOW(), s.fecha_fin_estimada) AS segundos_restantes,
                    TIMESTAMPDIFF(SECOND, s.fecha_inicio_secado, NOW()) AS segundos_transcurridos,
                    (s.id IS NOT NULL AND s.fecha_fin_estimada <= NOW()) AS esta_seco
             FROM casillas_secado cs
             LEFT JOIN secado_produccion s  ON cs.id = s.casilla_id AND s.estado = 'secando'
             LEFT JOIN ordenes_produccion op ON s.orden_produccion_id = op.id
             LEFT JOIN productos p           ON s.producto_id = p.id
             WHERE cs.activa = 1
             ORDER BY cs.planta ASC, cs.codigo ASC"
        )->fetchAll();
    }

    /**
     * Casillas disponibles (libres actualmente) para asignar a una orden
     */
    public function getCasillasDisponibles(): array {
        return $this->db->query(
            "SELECT cs.*
             FROM casillas_secado cs
             WHERE cs.activa = 1
               AND cs.id NOT IN (
                   SELECT casilla_id FROM secado_produccion WHERE estado = 'secando'
               )
             ORDER BY cs.planta ASC, cs.codigo ASC"
        )->fetchAll();
    }

    /**
     * Registra una nueva casilla en Planta A o Planta B
     */
    public function crearCasilla(string $planta, string $codigo, string $nombre, float $capacidadQq): int {
        if (!in_array($planta, ['A', 'B'], true)) {
            throw new Exception('Planta inválida. Debe ser Planta A o Planta B.');
        }
        $stmt = $this->db->prepare(
            "INSERT INTO casillas_secado (planta, codigo, nombre, capacidad_qq) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$planta, strtoupper(trim($codigo)), trim($nombre), $capacidadQq]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Devuelve todos los lotes actualmente en secado (incluye los ya secos listos para pasar a producto terminado)
     */
    public function getActivos(): array {
        return $this->db->query(
            "SELECT s.*,
                    cs.planta,
                    cs.codigo AS casilla_codigo,
                    cs.nombre AS casilla_nombre,
                    op.numero_orden,
                    op.cantidad_planificada,
                    op.estado AS orden_estado,
                    p.codigo AS producto_codigo,
                    p.nombre AS producto_nombre,
                    p.unidad AS producto_unidad,
                    p.tiempo_secado_dias AS producto_tiempo_default_dias,
                    u.nombre AS responsable,
                    TIMESTAMPDIFF(SECOND, NOW(), s.fecha_fin_estimada) AS segundos_restantes,
                    TIMESTAMPDIFF(SECOND, s.fecha_inicio_secado, NOW()) AS segundos_transcurridos,
                    (s.fecha_fin_estimada <= NOW()) AS esta_seco
             FROM secado_produccion s
             JOIN casillas_secado cs    ON s.casilla_id = cs.id
             JOIN ordenes_produccion op ON s.orden_produccion_id = op.id
             JOIN productos p           ON s.producto_id = p.id
             JOIN usuarios u            ON s.usuario_id  = u.id
             WHERE s.estado = 'secando'
             ORDER BY (s.fecha_fin_estimada <= NOW()) DESC, s.fecha_fin_estimada ASC"
        )->fetchAll();
    }

    /**
     * Devuelve únicamente los lotes que YA cumplieron sus días de secado y están listos para Producto Terminado
     */
    public function getListosParaTerminado(): array {
        return $this->db->query(
            "SELECT s.*,
                    cs.planta,
                    cs.codigo AS casilla_codigo,
                    cs.nombre AS casilla_nombre,
                    op.numero_orden,
                    op.cantidad_planificada,
                    p.codigo AS producto_codigo,
                    p.nombre AS producto_nombre,
                    p.unidad AS producto_unidad,
                    TIMESTAMPDIFF(SECOND, s.fecha_fin_estimada, NOW()) AS segundos_excedidos
             FROM secado_produccion s
             JOIN casillas_secado cs    ON s.casilla_id = cs.id
             JOIN ordenes_produccion op ON s.orden_produccion_id = op.id
             JOIN productos p           ON s.producto_id = p.id
             WHERE s.estado = 'secando'
               AND s.fecha_fin_estimada <= NOW()
             ORDER BY s.fecha_fin_estimada ASC"
        )->fetchAll();
    }

    /**
     * Busca el registro de secado por ID de orden de producción
     */
    public function findByOrdenId(int $ordenId): array|false {
        $stmt = $this->db->prepare(
            "SELECT s.*,
                    cs.planta,
                    cs.codigo AS casilla_codigo,
                    cs.nombre AS casilla_nombre,
                    op.numero_orden,
                    p.nombre AS producto_nombre,
                    p.unidad AS producto_unidad,
                    TIMESTAMPDIFF(SECOND, NOW(), s.fecha_fin_estimada) AS segundos_restantes,
                    (s.fecha_fin_estimada <= NOW()) AS esta_seco
             FROM secado_produccion s
             JOIN casillas_secado cs    ON s.casilla_id = cs.id
             JOIN ordenes_produccion op ON s.orden_produccion_id = op.id
             JOIN productos p           ON s.producto_id = p.id
             WHERE s.orden_produccion_id = ?"
        );
        $stmt->execute([$ordenId]);
        return $stmt->fetch();
    }

    /**
     * Historial de secados finalizados o cancelados
     */
    public function getHistorial(int $limit = 50): array {
        $limit = max(1, (int)$limit);
        return $this->db->query(
            "SELECT s.*,
                    cs.planta,
                    cs.codigo AS casilla_codigo,
                    cs.nombre AS casilla_nombre,
                    op.numero_orden,
                    op.cantidad_planificada,
                    op.cantidad_producida,
                    op.merma,
                    p.codigo AS producto_codigo,
                    p.nombre AS producto_nombre,
                    p.unidad AS producto_unidad,
                    u.nombre AS responsable
             FROM secado_produccion s
             JOIN casillas_secado cs    ON s.casilla_id = cs.id
             JOIN ordenes_produccion op ON s.orden_produccion_id = op.id
             JOIN productos p           ON s.producto_id = p.id
             JOIN usuarios u            ON s.usuario_id  = u.id
             WHERE s.estado IN ('finalizado', 'cancelado')
             ORDER BY s.id DESC
             LIMIT $limit"
        )->fetchAll();
    }

    /**
     * Órdenes en proceso de producción que aún deben ingresar a una casilla de secado
     */
    public function getOrdenesPendientesSecado(): array {
        return $this->db->query(
            "SELECT op.*,
                    p.codigo AS producto_codigo,
                    p.nombre AS producto_nombre,
                    p.unidad AS producto_unidad,
                    p.tiempo_secado_dias
             FROM ordenes_produccion op
             JOIN productos p ON op.producto_id = p.id
             WHERE op.estado = 'en_proceso'
               AND op.id NOT IN (
                   SELECT orden_produccion_id FROM secado_produccion WHERE estado = 'secando'
               )
             ORDER BY op.id DESC"
        )->fetchAll();
    }

    /**
     * Productos activos con su tiempo estándar de secado en días
     */
    public function getProductosTiempoSecado(): array {
        return $this->db->query(
            "SELECT id, codigo, nombre, unidad, tiempo_secado_dias
             FROM productos
             WHERE activo = 1
             ORDER BY nombre ASC"
        )->fetchAll();
    }

    /**
     * Actualiza el tiempo de secado estándar (en días) de un producto
     */
    public function actualizarTiempoProducto(int $productoId, float $dias): bool {
        $stmt = $this->db->prepare(
            "UPDATE productos SET tiempo_secado_dias = ? WHERE id = ?"
        );
        return $stmt->execute([$dias, $productoId]);
    }

    /**
     * Inicia el proceso de secado en una casilla de Planta A o B (tiempo en días)
     */
    public function iniciarSecado(
        int    $ordenId,
        int    $casillaId,
        float  $dias,
        ?float $temperatura,
        ?float $humedad,
        string $observaciones,
        int    $usuarioId
    ): int {
        if ($dias <= 0) {
            throw new Exception('El tiempo de secado debe ser mayor a 0 días.');
        }

        $segundos = max(1, (int)round($dias * 86400));

        try {
            $this->db->beginTransaction();

            $stmtOp = $this->db->prepare(
                "SELECT id, producto_id, estado FROM ordenes_produccion WHERE id = ? FOR UPDATE"
            );
            $stmtOp->execute([$ordenId]);
            $orden = $stmtOp->fetch();

            if (!$orden || $orden['estado'] !== 'en_proceso') {
                throw new Exception('La orden no está en proceso o no es válida para enviar a secado.');
            }

            // Verificar que la casilla exista, esté activa y libre
            $stmtCas = $this->db->prepare(
                "SELECT id, codigo, planta FROM casillas_secado WHERE id = ? AND activa = 1"
            );
            $stmtCas->execute([$casillaId]);
            $casilla = $stmtCas->fetch();
            if (!$casilla) {
                throw new Exception('La casilla seleccionada no existe o está inactiva.');
            }

            $stmtOcup = $this->db->prepare(
                "SELECT id FROM secado_produccion WHERE casilla_id = ? AND estado = 'secando' FOR UPDATE"
            );
            $stmtOcup->execute([$casillaId]);
            if ($stmtOcup->fetch()) {
                throw new Exception("La casilla {$casilla['codigo']} (Planta {$casilla['planta']}) ya está ocupada con otro fideo.");
            }

            // Verificar si existía un registro previo (ej. cancelado) para esa orden
            $stmtExist = $this->db->prepare("SELECT id FROM secado_produccion WHERE orden_produccion_id = ?");
            $stmtExist->execute([$ordenId]);
            $existenteId = $stmtExist->fetchColumn();

            if ($existenteId) {
                $stmtUpd = $this->db->prepare(
                    "UPDATE secado_produccion
                     SET producto_id = ?,
                         casilla_id = ?,
                         tiempo_configurado_dias = ?,
                         fecha_inicio_secado = NOW(),
                         fecha_fin_estimada = DATE_ADD(NOW(), INTERVAL ? SECOND),
                         fecha_fin_real = NULL,
                         temperatura = ?,
                         humedad_objetivo = ?,
                         estado = 'secando',
                         observaciones = ?,
                         usuario_id = ?
                     WHERE id = ?"
                );
                $stmtUpd->execute([
                    $orden['producto_id'],
                    $casillaId,
                    $dias,
                    $segundos,
                    $temperatura,
                    $humedad,
                    $observaciones,
                    $usuarioId,
                    $existenteId,
                ]);
                $secadoId = (int)$existenteId;
            } else {
                $stmtIns = $this->db->prepare(
                    "INSERT INTO secado_produccion
                     (orden_produccion_id, producto_id, casilla_id, tiempo_configurado_dias, fecha_inicio_secado,
                      fecha_fin_estimada, temperatura, humedad_objetivo, estado, observaciones, usuario_id)
                     VALUES (?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? SECOND), ?, ?, 'secando', ?, ?)"
                );
                $stmtIns->execute([
                    $ordenId,
                    $orden['producto_id'],
                    $casillaId,
                    $dias,
                    $segundos,
                    $temperatura,
                    $humedad,
                    $observaciones,
                    $usuarioId,
                ]);
                $secadoId = (int)$this->db->lastInsertId();
            }

            $this->db->prepare("UPDATE ordenes_produccion SET estado = 'en_secado' WHERE id = ?")
                     ->execute([$ordenId]);

            $this->db->commit();
            return $secadoId;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Modifica los días de secado (y opcionalmente reubica de casilla) de un lote activo
     */
    public function modificarTiempoLote(
        int    $secadoId,
        float  $nuevosDias,
        ?int   $nuevaCasillaId,
        ?float $temperatura,
        ?float $humedad,
        string $observaciones,
        string $modoCalculo = 'desde_inicio'
    ): bool {
        if ($nuevosDias <= 0) {
            throw new Exception('El nuevo tiempo de secado debe ser mayor a 0 días.');
        }

        $segundos = max(1, (int)round($nuevosDias * 86400));

        // Si se solicita cambiar de casilla, verificar que esté libre
        if ($nuevaCasillaId !== null && $nuevaCasillaId > 0) {
            $stmtChk = $this->db->prepare(
                "SELECT id FROM secado_produccion WHERE casilla_id = ? AND estado = 'secando' AND id != ?"
            );
            $stmtChk->execute([$nuevaCasillaId, $secadoId]);
            if ($stmtChk->fetch()) {
                throw new Exception('La casilla destino ya se encuentra ocupada.');
            }
        }

        $setCasilla = ($nuevaCasillaId !== null && $nuevaCasillaId > 0) ? "casilla_id = ?, " : "";

        if ($modoCalculo === 'desde_ahora') {
            $sql = "UPDATE secado_produccion
                    SET {$setCasilla}
                        tiempo_configurado_dias = ROUND(TIMESTAMPDIFF(SECOND, fecha_inicio_secado, DATE_ADD(NOW(), INTERVAL ? SECOND)) / 86400, 2),
                        fecha_fin_estimada = DATE_ADD(NOW(), INTERVAL ? SECOND),
                        temperatura = ?,
                        humedad_objetivo = ?,
                        observaciones = ?
                    WHERE id = ? AND estado = 'secando'";
            $params = [];
            if ($setCasilla !== '') $params[] = $nuevaCasillaId;
            array_push($params, $segundos, $segundos, $temperatura, $humedad, $observaciones, $secadoId);
        } else {
            $sql = "UPDATE secado_produccion
                    SET {$setCasilla}
                        tiempo_configurado_dias = ?,
                        fecha_fin_estimada = DATE_ADD(fecha_inicio_secado, INTERVAL ? SECOND),
                        temperatura = ?,
                        humedad_objetivo = ?,
                        observaciones = ?
                    WHERE id = ? AND estado = 'secando'";
            $params = [];
            if ($setCasilla !== '') $params[] = $nuevaCasillaId;
            array_push($params, $nuevosDias, $segundos, $temperatura, $humedad, $observaciones, $secadoId);
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Marca el lote de secado como finalizado cuando la orden pasa a Producto Terminado
     */
    public function marcarFinalizadoPorOrden(int $ordenId): bool {
        $stmt = $this->db->prepare(
            "UPDATE secado_produccion
             SET estado = 'finalizado', fecha_fin_real = NOW()
             WHERE orden_produccion_id = ? AND estado = 'secando'"
        );
        return $stmt->execute([$ordenId]);
    }

    /**
     * Cancela el secado si se cancela la orden
     */
    public function cancelarPorOrden(int $ordenId): bool {
        $stmt = $this->db->prepare(
            "UPDATE secado_produccion
             SET estado = 'cancelado', fecha_fin_real = NOW()
             WHERE orden_produccion_id = ? AND estado = 'secando'"
        );
        return $stmt->execute([$ordenId]);
    }

    /**
     * KPIs del módulo de secado
     */
    public function getKpis(): array {
        return $this->db->query(
            "SELECT
                SUM(CASE WHEN estado = 'secando' AND fecha_fin_estimada > NOW() THEN 1 ELSE 0 END) AS secando_en_curso,
                SUM(CASE WHEN estado = 'secando' AND fecha_fin_estimada <= NOW() THEN 1 ELSE 0 END) AS listos_para_terminado,
                COUNT(CASE WHEN estado = 'secando' THEN 1 END) AS total_activos,
                SUM(CASE WHEN estado = 'finalizado'
                          AND MONTH(fecha_fin_real) = MONTH(CURDATE())
                          AND YEAR(fecha_fin_real)  = YEAR(CURDATE()) THEN 1 ELSE 0 END) AS finalizados_mes
             FROM secado_produccion"
        )->fetch() ?: [
            'secando_en_curso'      => 0,
            'listos_para_terminado' => 0,
            'total_activos'         => 0,
            'finalizados_mes'       => 0,
        ];
    }
}
