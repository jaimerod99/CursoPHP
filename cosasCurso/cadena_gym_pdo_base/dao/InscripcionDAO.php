<?php
require_once __DIR__ . '/../config/conexion.php';

class InscripcionDAO {
 public function apuntar(int $IdSocio, int $idClase): bool {
    $cx = new Conexion();
    $db = $cx->conectar();

    try {
        $db->beginTransaction();

        // Bloquea la fila de la clase para evitar que se apunten 2 a la vez sin cupo
        $st = $db->prepare("
            SELECT c.CupoMax, COUNT(i.idClase) AS inscritos
            FROM clases c
            LEFT JOIN inscripciones i ON i.idClase = c.idClase
            WHERE c.idClase = ?
            FOR UPDATE
        ");
        $st->execute([$idClase]);
        $row = $st->fetch();

        if (!$row) { $db->rollBack(); return false; }

        $disponible = (int)$row['CupoMax'] - (int)$row['inscritos'];
        if ($disponible <= 0) { $db->rollBack(); return false; }

       
        $st = $db->prepare("INSERT INTO inscripciones (IdSocio, idClase) VALUES (?, ?)");
        $st->execute([$IdSocio, $idClase]);

        $db->commit();
        return true;

    } catch (PDOException $e) {
        if ($db->inTransaction()) $db->rollBack();
        return false;
    } finally {
        $cx->desconectar();
    }
}


    public function misClases(int $IdSocio): array {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("SELECT c.*, g.Nombre AS nombreGimnasio, g.Poblacion, i.FechaInscripcion
                            FROM inscripciones i
                            INNER JOIN clases c ON i.idClase=c.idClase
                            INNER JOIN gimnasios g ON c.idGimnasio=g.idGimnasio
                            WHERE i.IdSocio=?
                            ORDER BY c.DiaDelMes ASC, c.HoraInicio ASC");
        $st->execute([$IdSocio]);
        $rows = $st->fetchAll();
        $cx->desconectar();
        return $rows;
    }

 public function desapuntar(int $IdSocio, int $idClase): bool {
    $cx = new Conexion();
    $db = $cx->conectar();

    $st = $db->prepare("DELETE FROM inscripciones WHERE IdSocio=? AND idClase=?");
    $ok = $st->execute([$IdSocio, $idClase]);

    $cx->desconectar();
    return $ok && ($st->rowCount() > 0);
}

}
