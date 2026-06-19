<?php
require_once __DIR__ . '/../config/conexion.php';

class GimnasioDAO {
    public function leerTodos(): array {
        $cx = new Conexion();
        $db = $cx->conectar();
        $st = $db->query("SELECT * FROM gimnasios ORDER BY Nombre ASC");
        $rows = $st->fetchAll();
        $cx->desconectar();
        return $rows;
    }
}
