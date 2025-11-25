<?php
require_once __DIR__ . '/../includes/database.php';

class Tarifa {
    public static function all() {
        $db = Database::getInstance();
        return $db->query("SELECT * FROM tarifas ORDER BY tipo, modalidad");
    }

    public static function find($id) {
        $db = Database::getInstance();
        $res = $db->query("SELECT * FROM tarifas WHERE id = ?", [$id]);
        return $res ? $res[0] : null;
    }

    public static function findByTypeModalidad($tipo, $modalidad) {
        $db = Database::getInstance();
        $res = $db->query("SELECT * FROM tarifas WHERE tipo = ? AND modalidad = ? LIMIT 1", [$tipo, $modalidad]);
        return $res ? $res[0] : null;
    }

    public static function save($data) {
        $db = Database::getInstance();
        if (!empty($data['id'])) {
            return $db->execute("UPDATE tarifas SET tipo = ?, modalidad = ?, precio = ? WHERE id = ?", [$data['tipo'], $data['modalidad'], $data['precio'], $data['id']]);
        } else {
            $db->execute("INSERT INTO tarifas (tipo, modalidad, precio) VALUES (?, ?, ?)", [$data['tipo'], $data['modalidad'], $data['precio']]);
            return $db->lastInsertId();
        }
    }

    public static function delete($id) {
        $db = Database::getInstance();
        return $db->execute("DELETE FROM tarifas WHERE id = ?", [$id]);
    }
}
