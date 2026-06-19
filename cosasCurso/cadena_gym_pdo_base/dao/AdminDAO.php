<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Admin.php';

class AdminDAO {
    public function insertar(Admin $a): bool {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("INSERT INTO admins (Nombre,Email,PasswordHash) VALUES (?,?,?)");
        $ok = $st->execute([$a->getNombre(), $a->getEmail(), $a->getPasswordHash()]);
        $cx->desconectar();
        return $ok;
    }

    public function buscarPorEmail(string $email): ?array {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("SELECT * FROM admins WHERE Email=?");
        $st->execute([$email]);
        $row = $st->fetch();
        $cx->desconectar();
        return $row ?: null;
    }
}
