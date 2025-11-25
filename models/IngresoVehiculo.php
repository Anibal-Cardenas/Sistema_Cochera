<?php
require_once __DIR__ . '/../includes/database.php';

class IngresoVehiculo {
    public static function create($data) {
        $db = Database::getInstance();
        $db->execute("INSERT INTO ingresos (placa, tipo, modalidad, tarifa_id, ingreso_at, user_id) VALUES (?, ?, ?, ?, ?, ?)", [
            $data['placa'], $data['tipo'], $data['modalidad'], $data['tarifa_id'] ?: null, $data['ingreso_at'], $data['user_id'] ?? null
        ]);
        return $db->lastInsertId();
    }

    public static function all() {
        $db = Database::getInstance();
        return $db->query("SELECT i.*, t.precio AS tarifa_precio FROM ingresos i LEFT JOIN tarifas t ON i.tarifa_id = t.id ORDER BY i.ingreso_at DESC");
    }

    // Obtener solo vehículos activos (sin salida registrada)
    public static function activos() {
        $db = Database::getInstance();
        return $db->query("SELECT i.*, t.precio AS tarifa_precio, TIMESTAMPDIFF(MINUTE, i.ingreso_at, NOW()) as minutos_transcurridos FROM ingresos i LEFT JOIN tarifas t ON i.tarifa_id = t.id WHERE i.salida_at IS NULL ORDER BY i.ingreso_at DESC");
    }

    // Buscar por placa (último registro de esa placa)
    public static function findByPlaca($placa) {
        $db = Database::getInstance();
        $res = $db->query("SELECT i.*, t.precio AS tarifa_precio FROM ingresos i LEFT JOIN tarifas t ON i.tarifa_id = t.id WHERE UPPER(i.placa) = UPPER(?) ORDER BY i.id DESC LIMIT 1", [$placa]);
        return $res ? $res[0] : null;
    }

    public static function find($id) {
        $db = Database::getInstance();
        $res = $db->query("SELECT i.*, t.precio AS tarifa_precio FROM ingresos i LEFT JOIN tarifas t ON i.tarifa_id = t.id WHERE i.id = ?", [$id]);
        return $res ? $res[0] : null;
    }

    public static function exitAndCalculate($id, $salida_at, $calculatedTotal) {
        $db = Database::getInstance();
        return $db->execute("UPDATE ingresos SET salida_at = ?, total = ? WHERE id = ?", [$salida_at, $calculatedTotal, $id]);
    }

    // Estadísticas del día
    public static function estadisticasDia($fecha) {
        $db = Database::getInstance();
        $res = $db->query("
            SELECT 
                COUNT(*) as total_parqueos,
                SUM(CASE WHEN salida_at IS NOT NULL THEN total ELSE 0 END) as ganancias_dia,
                COUNT(CASE WHEN salida_at IS NULL THEN 1 END) as vehiculos_activos,
                COUNT(CASE WHEN salida_at IS NOT NULL THEN 1 END) as vehiculos_salieron
            FROM ingresos 
            WHERE DATE(ingreso_at) = ?
        ", [$fecha]);
        return $res ? $res[0] : null;
    }

    // Registros del día
    public static function registrosDia($fecha) {
        $db = Database::getInstance();
        return $db->query("
            SELECT i.*, t.precio AS tarifa_precio 
            FROM ingresos i 
            LEFT JOIN tarifas t ON i.tarifa_id = t.id 
            WHERE DATE(i.ingreso_at) = ? 
            ORDER BY i.ingreso_at DESC
        ", [$fecha]);
    }
}
