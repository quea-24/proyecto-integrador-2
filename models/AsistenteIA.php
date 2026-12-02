<?php
// models/AsistenteIA.php
// Motor de Inteligencia Operativa y Análisis Predictivo (Futuro) para Sistema Q Díaz

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/Secado.php';

class AsistenteIA extends Model {
    protected string $table = 'materias_primas';

    /**
     * Genera un análisis integral presente y futuro de toda la fábrica:
     * - Pronóstico de agotamiento de insumos y sugerencias de compra
     * - Capacidad máxima de producción hoy por receta
     * - Proyección de secado (Planta A / Planta B)
     * - Costo de receta por quintal y rentabilidad futura
     * - Proyección mensual de compras y carguíos
     */
    public function getAnalisisFuturo(): array {
        // 1. Pronóstico de agotamiento de Materias Primas (últimos 30 días de consumo en producción)
        $mps = $this->db->query(
            "SELECT mp.id, mp.nombre, mp.unidad, mp.stock_actual, mp.stock_minimo, mp.precio_unitario,
                    COALESCE((
                        SELECT SUM(mi.cantidad)
                        FROM movimientos_inventario mi
                        WHERE mi.tipo_item = 'materia_prima'
                          AND mi.item_id = mp.id
                          AND mi.tipo_movimiento = 'salida'
                          AND mi.creado_en >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    ), 0) AS consumo_30d,
                    (
                        SELECT pr.nombre
                        FROM compras_materia_prima_detalle cd
                        JOIN compras_materia_prima cm ON cd.compra_id = cm.id
                        JOIN proveedores pr ON cm.proveedor_id = pr.id
                        WHERE cd.materia_prima_id = mp.id AND cm.estado = 'registrada'
                        ORDER BY cm.fecha_compra DESC, cm.id DESC
                        LIMIT 1
                    ) AS ultimo_proveedor
             FROM materias_primas mp
             WHERE mp.activo = 1
             ORDER BY (mp.stock_actual / NULLIF(mp.stock_minimo, 0)) ASC"
        )->fetchAll();

        $pronosticoCompras = [];
        $riesgoCritico = 0;
        $costoReposicionTotal = 0.0;

        foreach ($mps as $mp) {
            $stock       = (float)$mp['stock_actual'];
            $minimo      = (float)$mp['stock_minimo'];
            $consumo30d  = (float)$mp['consumo_30d'];
            $consumoDia  = $consumo30d > 0 ? round($consumo30d / 30, 2) : 0.0;
            $diasRest    = $consumoDia > 0 ? round($stock / $consumoDia, 1) : null;

            $necesitaCompra = ($stock <= $minimo) || ($diasRest !== null && $diasRest <= 15);
            $prioridad = 'OPTIMO';
            if ($stock <= 0) {
                $prioridad = 'URGENTE';
                $riesgoCritico++;
            } elseif ($stock <= $minimo || ($diasRest !== null && $diasRest <= 5)) {
                $prioridad = 'ALTA';
                $riesgoCritico++;
            } elseif ($necesitaCompra || $stock <= $minimo * 1.4) {
                $prioridad = 'MEDIA';
            }

            // Sugerir compra para cubrir 15 días + margen sobre stock mínimo
            $objetivoStock = max($minimo * 2.0, $consumoDia * 15);
            $sugeridoCant  = $necesitaCompra ? max(0, round($objetivoStock - $stock, 2)) : 0;
            if ($sugeridoCant > 0 && $sugeridoCant < 1 && $mp['unidad'] === 'quintal') {
                $sugeridoCant = 5.0;
            }
            $costoEst = round($sugeridoCant * (float)$mp['precio_unitario'], 2);
            if ($prioridad !== 'OPTIMO') {
                $costoReposicionTotal += $costoEst;
            }

            $pronosticoCompras[] = [
                'id'               => (int)$mp['id'],
                'nombre'           => $mp['nombre'],
                'unidad'           => $mp['unidad'],
                'stock_actual'     => $stock,
                'stock_minimo'     => $minimo,
                'precio_unitario'  => (float)$mp['precio_unitario'],
                'consumo_30d'      => $consumo30d,
                'consumo_diario'   => $consumoDia,
                'dias_restantes'   => $diasRest,
                'prioridad'        => $prioridad,
                'sugerido_comprar' => $sugeridoCant,
                'costo_estimado'   => $costoEst,
                'ultimo_proveedor' => $mp['ultimo_proveedor'] ?: 'Sin compra previa',
            ];
        }

        // 2. Capacidad máxima de producción futura por receta (en quintales) + costo por quintal
        $productos = $this->db->query(
            "SELECT id, codigo, nombre, unidad, precio_venta, stock_actual, stock_minimo, tiempo_secado_dias
             FROM productos WHERE activo = 1 ORDER BY nombre ASC"
        )->fetchAll();

        $stmtForm = $this->db->prepare(
            "SELECT f.cantidad, mp.id AS mp_id, mp.nombre AS mp_nombre, mp.unidad, mp.stock_actual, mp.precio_unitario
             FROM formulas f
             JOIN materias_primas mp ON f.materia_prima_id = mp.id
             WHERE f.producto_id = ? AND mp.activo = 1"
        );

        $capacidadProduccion = [];
        foreach ($productos as $p) {
            $stmtForm->execute([$p['id']]);
            $items = $stmtForm->fetchAll();

            $maxQQ = null;
            $cuelloBotella = 'Sin receta';
            $costoPorQQ = 0.0;

            if (!empty($items)) {
                $maxQQ = INF;
                foreach ($items as $it) {
                    $cantReq = (float)$it['cantidad'];
                    $stockMp = (float)$it['stock_actual'];
                    $costoPorQQ += $cantReq * (float)$it['precio_unitario'];

                    if ($cantReq > 0) {
                        $posible = floor(($stockMp / $cantReq) * 100) / 100;
                        if ($posible < $maxQQ) {
                            $maxQQ = $posible;
                            $cuelloBotella = "{$it['mp_nombre']} (" . number_format($stockMp, 2) . " {$it['unidad']})";
                        }
                    }
                }
                if ($maxQQ === INF) $maxQQ = 0;
            }

            $capacidadProduccion[] = [
                'id'               => (int)$p['id'],
                'codigo'           => $p['codigo'],
                'nombre'           => $p['nombre'],
                'precio_venta'     => (float)$p['precio_venta'],
                'stock_actual'     => (float)$p['stock_actual'],
                'stock_minimo'     => (float)$p['stock_minimo'],
                'tiempo_secado_dias'=> (float)$p['tiempo_secado_dias'],
                'max_qq'           => $maxQQ,
                'cuello_botella'   => $cuelloBotella,
                'costo_qq'         => round($costoPorQQ, 2),
                'tiene_receta'     => !empty($items),
            ];
        }

        // 3. Proyección de Secado (Planta A y Planta B)
        $secadoModel = new Secado();
        $casillas = $secadoModel->getCasillasConEstado();
        $libresA = array_values(array_filter($casillas, fn($c) => $c['planta'] === 'A' && empty($c['secado_id'])));
        $libresB = array_values(array_filter($casillas, fn($c) => $c['planta'] === 'B' && empty($c['secado_id'])));
        $activosSecado = $secadoModel->getActivos();
        $listosSecado  = $secadoModel->getListosParaTerminado();
        $pendientesSec = $secadoModel->getOrdenesPendientesSecado();

        // 4. Proyección financiera del mes actual (Compras + Carguíos)
        $diaMes = max(1, (int)date('j'));
        $diasTotalesMes = (int)date('t');

        $carguioMes = $this->db->query(
            "SELECT COUNT(*) AS total_ordenes,
                    COALESCE(SUM(total_bultos), 0) AS total_bolsas,
                    COALESCE(SUM(total_precio), 0) AS total_bs
             FROM ordenes_carguio
             WHERE estado = 'cargado'
               AND MONTH(fecha_carguio) = MONTH(CURDATE())
               AND YEAR(fecha_carguio)  = YEAR(CURDATE())"
        )->fetch();

        $comprasMes = $this->db->query(
            "SELECT COUNT(*) AS total_compras,
                    COALESCE(SUM(total_compra), 0) AS total_bs
             FROM compras_materia_prima
             WHERE estado = 'registrada'
               AND MONTH(fecha_compra) = MONTH(CURDATE())
               AND YEAR(fecha_compra)  = YEAR(CURDATE())"
        )->fetch();

        $proyeccionDespachoBs = round(((float)$carguioMes['total_bs'] / $diaMes) * $diasTotalesMes, 2);
        $proyeccionComprasBs  = round(((float)$comprasMes['total_bs'] / $diaMes) * $diasTotalesMes, 2);

        // Índice de salud operativa (0-100)
        $salud = 100;
        $salud -= min(40, $riesgoCritico * 12);
        if (!empty($listosSecado)) $salud -= 5; // Recordatorio para pasar a Producto Terminado
        $salud = max(25, $salud);

        return [
            'salud_planta'          => $salud,
            'riesgo_critico'        => $riesgoCritico,
            'costo_reposicion_bs'   => round($costoReposicionTotal, 2),
            'pronostico_compras'    => $pronosticoCompras,
            'capacidad_produccion'  => $capacidadProduccion,
            'secado' => [
                'libres_a'       => count($libresA),
                'libres_b'       => count($libresB),
                'primera_libre_a'=> $libresA[0]['codigo'] ?? null,
                'primera_libre_b'=> $libresB[0]['codigo'] ?? null,
                'activos'        => $activosSecado,
                'listos'         => $listosSecado,
                'pendientes'     => $pendientesSec,
            ],
            'finanzas_mes' => [
                'carguios_ordenes'       => (int)$carguioMes['total_ordenes'],
                'carguios_bolsas'        => (float)$carguioMes['total_bolsas'],
                'carguios_bs'            => (float)$carguioMes['total_bs'],
                'compras_ordenes'        => (int)$comprasMes['total_compras'],
                'compras_bs'             => (float)$comprasMes['total_bs'],
                'proyeccion_despacho_bs' => $proyeccionDespachoBs,
                'proyeccion_compras_bs'  => $proyeccionComprasBs,
            ],
        ];
    }

    /**
     * Responde preguntas en lenguaje natural usando los datos en tiempo real de Q Díaz
     */
    public function responderPregunta(string $pregunta): array {
        $raw  = trim($pregunta);
        $norm = $this->normalizar($raw);
        $data = $this->getAnalisisFuturo();

        $sugerencias = [
            '¿Qué debo comprar urgente?',
            '¿Cuántos quintales puedo producir hoy?',
            'Estado de secado en Planta A y B',
            'Proyección del mes y recomendaciones futuras',
        ];

        if ($norm === '' || preg_match('/^(hola|buen|ayuda|que puedes|comandos|menu)/', $norm)) {
            $html = "👋 <strong>¡Hola! Soy Q Díaz IA</strong>, tu asistente operativo y predictivo.<br>"
                  . "Analizo en tiempo real tu inventario, recetas, secado en Planta A/B, compras a proveedores y despachos.<br><br>"
                  . "📊 <strong>Estado rápido hoy:</strong><br>"
                  . "• Salud de planta: <strong>{$data['salud_planta']}%</strong><br>"
                  . "• Insumos en alerta: <strong>{$data['riesgo_critico']}</strong><br>"
                  . "• Lotes secos listos para Terminado: <strong>" . count($data['secado']['listos']) . "</strong><br>"
                  . "• Casillas libres: <strong>{$data['secado']['libres_a']} en Planta A</strong> y <strong>{$data['secado']['libres_b']} en Planta B</strong>.";
            return ['respuesta_html' => $html, 'sugerencias' => $sugerencias];
        }

        // Intención 1: Compras / Stock bajo / Agotamiento / Proveedores
        if (preg_match('/(comprar|compra|reposicion|agot|falta|urgente|minimo|proveedor|abastec)/', $norm)) {
            $urgentes = array_filter($data['pronostico_compras'], fn($x) => $x['prioridad'] !== 'OPTIMO');
            if (empty($urgentes)) {
                $html = "✅ <strong>Excelentes noticias:</strong> Todos los insumos tienen stock saludable para los próximos 15 días. No se requieren compras urgentes por ahora.";
            } else {
                $html = "🛒 <strong>Plan Inteligente de Compras (Próximos 15 días):</strong><br>";
                $html .= "<ul class='mb-2 pl-3'>";
                foreach (array_slice($urgentes, 0, 6) as $u) {
                    $badge = $u['prioridad'] === 'URGENTE' ? '🔴' : ($u['prioridad'] === 'ALTA' ? '🟠' : '🟡');
                    $diasTxt = $u['dias_restantes'] !== null ? " · alcanza ~{$u['dias_restantes']} días" : "";
                    $html .= "<li>$badge <strong>{$u['nombre']}</strong>: stock <strong>{$u['stock_actual']} {$u['unidad']}</strong> (mín: {$u['stock_minimo']}$diasTxt). "
                           . "Sugerido comprar <strong>{$u['sugerido_comprar']} {$u['unidad']}</strong> (~Bs " . number_format($u['costo_estimado'], 2) . ") con <em>{$u['ultimo_proveedor']}</em>.</li>";
                }
                $html .= "</ul>";
                $html .= "💰 <strong>Inversión estimada de reposición:</strong> Bs " . number_format($data['costo_reposicion_bs'], 2)
                       . "<br><a href='index.php?c=compras&a=create' class='btn btn-xs btn-success mt-2'><i class='fas fa-cart-plus mr-1'></i> Ir a Registrar Compra</a>";
            }
            return ['respuesta_html' => $html, 'sugerencias' => ['¿Cuántos quintales puedo producir hoy?', 'Estado de secado en Planta A y B']];
        }

        // Intención 2: Secado / Seco / Planta A / Planta B / Casillas
        if (preg_match('/(secado|seco|casilla|planta a|planta b|planta|camara)/', $norm)) {
            $listos    = $data['secado']['listos'];
            $activos   = $data['secado']['activos'];
            $pend      = $data['secado']['pendientes'];
            $html      = "🌡️ <strong>Diagnóstico de Secado (Planta A y Planta B):</strong><br>";

            if (!empty($listos)) {
                $html .= "<div class='text-success font-weight-bold mt-1'>✅ ¡Lotes ya secos y listos para Producto Terminado!</div><ul class='mb-2 pl-3'>";
                foreach ($listos as $l) {
                    $html .= "<li><strong>{$l['numero_orden']}</strong> ({$l['producto_nombre']}) en <strong>Planta {$l['planta']} · {$l['casilla_codigo']}</strong> "
                           . "→ <a href='index.php?c=produccion&a=completar&id={$l['orden_produccion_id']}'><strong>Pasar a Terminado</strong></a></li>";
                }
                $html .= "</ul>";
            }

            $secandoAhora = array_filter($activos, fn($a) => empty($a['esta_seco']));
            if (!empty($secandoAhora)) {
                $html .= "<strong>⏳ Secándose actualmente:</strong><ul class='mb-2 pl-3'>";
                foreach ($secandoAhora as $sa) {
                    $diasRest = round(max(0, (int)$sa['segundos_restantes']) / 86400, 2);
                    $html .= "<li><strong>{$sa['numero_orden']}</strong> ({$sa['producto_nombre']}) en <strong>Planta {$sa['planta']} · {$sa['casilla_codigo']}</strong> — faltan aprox. <strong>{$diasRest} días</strong>.</li>";
                }
                $html .= "</ul>";
            }

            $html .= "🏭 <strong>Disponibilidad de Casillas:</strong> Planta A tiene <strong>{$data['secado']['libres_a']} libres</strong>"
                   . ($data['secado']['primera_libre_a'] ? " (próxima: {$data['secado']['primera_libre_a']})" : "")
                   . " · Planta B tiene <strong>{$data['secado']['libres_b']} libres</strong>"
                   . ($data['secado']['primera_libre_b'] ? " (próxima: {$data['secado']['primera_libre_b']})" : "") . ".";

            if (!empty($pend)) {
                $html .= "<br>⚠️ Hay <strong>" . count($pend) . " orden(es)</strong> en proceso esperando casilla. "
                       . "<a href='index.php?c=secado&a=index' class='btn btn-xs btn-warning mt-1'>Asignar en Control de Secado</a>";
            }
            return ['respuesta_html' => $html, 'sugerencias' => ['¿Qué debo comprar urgente?', 'Proyección del mes y recomendaciones futuras']];
        }

        // Intención 3: Capacidad de producción / Recetas / Quintales
        if (preg_match('/(producir|produccion|quintal|qq|receta|formula|cuello|capacidad)/', $norm)) {
            $html = "🏭 <strong>Capacidad Máxima de Producción con el Stock Actual:</strong><br><ul class='mb-2 pl-3'>";
            foreach (array_slice($data['capacidad_produccion'], 0, 7) as $cp) {
                if (!$cp['tiene_receta']) continue;
                $html .= "<li><strong>{$cp['nombre']}</strong>: hasta <strong>{$cp['max_qq']} qq</strong> "
                       . "(Costo MP: Bs " . number_format($cp['costo_qq'], 2) . "/qq · Limita: <em>{$cp['cuello_botella']}</em>)</li>";
            }
            $html .= "</ul>💡 <em>Si repones el insumo limitante (como Sal o Huevos), tu capacidad con la Harina disponible subirá de inmediato.</em>";
            return ['respuesta_html' => $html, 'sugerencias' => ['¿Qué debo comprar urgente?', 'Proyección del mes y recomendaciones futuras']];
        }

        // Intención 4: Futuro / Predicción / Proyección / Ventas / Carguíos
        if (preg_match('/(futuro|proyeccion|predic|tendencia|mes|carguio|camion|venta|despacho|recomend|resumen)/', $norm)) {
            $f = $data['finanzas_mes'];
            $html = "🔮 <strong>Proyección Estratégica para el Futuro (Q Díaz IA):</strong><br>"
                  . "• <strong>Despachos actuales del mes:</strong> {$f['carguios_ordenes']} carguíos ({$f['carguios_bolsas']} bolsas · <strong>Bs " . number_format($f['carguios_bs'], 2) . "</strong>).<br>"
                  . "• <strong>Proyección de despacho al cierre de mes:</strong> ~<strong>Bs " . number_format($f['proyeccion_despacho_bs'], 2) . "</strong>.<br>"
                  . "• <strong>Compras registradas este mes:</strong> {$f['compras_ordenes']} compras (<strong>Bs " . number_format($f['compras_bs'], 2) . "</strong>) → Proyección mensual: ~Bs " . number_format($f['proyeccion_compras_bs'], 2) . ".<br><br>"
                  . "🎯 <strong>Recomendaciones prioritarias para los próximos días:</strong><br>"
                  . "1. Reabastecer <strong>{$data['riesgo_critico']} insumo(s)</strong> en alerta (inversión est. Bs " . number_format($data['costo_reposicion_bs'], 2) . ").<br>"
                  . "2. Pasar <strong>" . count($data['secado']['listos']) . " lote(s) ya secos</strong> a Producto Terminado para liberar casillas.<br>"
                  . "3. Usar las casillas libres de <strong>Planta A ({$data['secado']['libres_a']})</strong> o <strong>Planta B ({$data['secado']['libres_b']})</strong> para las órdenes en espera.";
            return ['respuesta_html' => $html, 'sugerencias' => ['¿Qué debo comprar urgente?', 'Estado de secado en Planta A y B']];
        }

        // Intención 5: Búsqueda específica por nombre de materia prima o producto
        foreach ($data['pronostico_compras'] as $mp) {
            if (str_contains($norm, $this->normalizar($mp['nombre']))) {
                $diasTxt = $mp['dias_restantes'] !== null ? "{$mp['dias_restantes']} días" : "sin consumo reciente suficiente";
                $html = "📦 <strong>Análisis de {$mp['nombre']}:</strong><br>"
                      . "• Stock actual: <strong>{$mp['stock_actual']} {$mp['unidad']}</strong> (Mínimo: {$mp['stock_minimo']} {$mp['unidad']})<br>"
                      . "• Consumo último mes: <strong>{$mp['consumo_30d']} {$mp['unidad']}</strong> (Cobertura estimada: <strong>$diasTxt</strong>)<br>"
                      . "• Prioridad: <strong>{$mp['prioridad']}</strong> · Último proveedor: <em>{$mp['ultimo_proveedor']}</em>.";
                return ['respuesta_html' => $html, 'sugerencias' => $sugerencias];
            }
        }

        foreach ($data['capacidad_produccion'] as $pr) {
            if (str_contains($norm, $this->normalizar($pr['nombre']))) {
                $html = "🍝 <strong>Análisis de {$pr['nombre']}:</strong><br>"
                      . "• Stock Producto Terminado: <strong>{$pr['stock_actual']} bolsas</strong> (Precio: Bs " . number_format($pr['precio_venta'], 2) . ")<br>"
                      . "• Tiempo de secado estándar: <strong>" . Secado::formatearDias($pr['tiempo_secado_dias']) . "</strong><br>"
                      . "• Capacidad producible hoy: <strong>" . ($pr['max_qq'] ?? 0) . " qq</strong> (Costo MP: Bs " . number_format($pr['costo_qq'], 2) . "/qq · Limita: {$pr['cuello_botella']}).";
                return ['respuesta_html' => $html, 'sugerencias' => $sugerencias];
            }
        }

        // Respuesta inteligente general por defecto
        $html = "🤖 Analicé tu consulta sobre <em>\"" . htmlspecialchars($raw) . "\"</em>. Aquí tienes el resumen actual del sistema:<br>"
              . "• <strong>Insumos en riesgo:</strong> {$data['riesgo_critico']} · <strong>Lotes secos listos:</strong> " . count($data['secado']['listos']) . "<br>"
              . "• <strong>Casillas libres:</strong> Planta A ({$data['secado']['libres_a']}), Planta B ({$data['secado']['libres_b']})<br>"
              . "Prueba seleccionando uno de los botones rápidos de abajo para un análisis detallado.";
        return ['respuesta_html' => $html, 'sugerencias' => $sugerencias];
    }

    private function normalizar(string $texto): string {
        $texto = mb_strtolower($texto, 'UTF-8');
        return strtr($texto, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
    }
}
