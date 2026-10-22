<?php
// models/MateriaPrima.php

require_once __DIR__ . '/Model.php';

class MateriaPrima extends Model {
    protected string $table = 'materias_primas';

    /** Lista activos ordenados por nombre */
    public function getAll(string $extra = ''): array {
        return $this->db->query(
            "SELECT * FROM materias_primas WHERE activo = 1 ORDER BY nombre ASC"
        )->fetchAll();
    }

    /** Materias primas con stock por debajo del mínimo (RF-05)
     *  Incluye ratio de stock y nivel de criticidad para alertas visuales */
    public function getAlertas(): array {
        $rows = $this->db->query(
            "SELECT *,
                    ROUND(stock_actual / NULLIF(stock_minimo, 0) * 100, 1) AS pct_stock
             FROM materias_primas
             WHERE stock_actual <= stock_minimo AND activo = 1
             ORDER BY (stock_actual / NULLIF(stock_minimo, 0)) ASC"
        )->fetchAll();

        // Enriquecer con nivel de criticidad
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

    /** Conteo rápido de alertas por nivel para badges del navbar */
    public function getConteoAlertas(): array {
        $alertas = $this->getAlertas();
        $conteo = ['agotado' => 0, 'critico' => 0, 'bajo' => 0, 'advertencia' => 0, 'total' => count($alertas)];
        foreach ($alertas as $a) {
            $conteo[$a['nivel']]++;
        }
        return $conteo;
    }

    /** Actualiza el stock (suma o resta) */
    public function ajustarStock(int $id, float $cantidad, string $operacion = 'sumar'): bool {
        $op = ($operacion === 'sumar') ? '+' : '-';
        $stmt = $this->db->prepare(
            "UPDATE materias_primas SET stock_actual = stock_actual $op ? WHERE id = ?"
        );
        return $stmt->execute([$cantidad, $id]);
    }

    /** Verifica si hay stock suficiente para producir */
    public function hayStockSuficiente(int $id, float $cantidadNecesaria): bool {
        $stmt = $this->db->prepare(
            "SELECT stock_actual FROM materias_primas WHERE id = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row && $row['stock_actual'] >= $cantidadNecesaria;
    }
}
