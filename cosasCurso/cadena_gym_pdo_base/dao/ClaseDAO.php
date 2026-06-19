<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Clase.php';

class ClaseDAO {
public function leerPaginado(
    int $page = 1,
    int $perPage = 10,
    ?string $orden = null,
    ?int $idGimnasio = null,
    ?int $dia = null
): array {
    $cx = new Conexion(); 
    $db = $cx->conectar();

    $page = max(1, $page);
    $perPage = max(1, min(50, $perPage));
    $offset = ($page - 1) * $perPage;

    $where = [];
    $params = [];

    if (!empty($idGimnasio)) { $where[] = "c.idGimnasio = ?"; $params[] = $idGimnasio; }
    if (!empty($dia))        { $where[] = "c.DiaDelMes = ?";  $params[] = $dia; }

    $baseFrom = "
        FROM clases c
        INNER JOIN gimnasios g ON c.idGimnasio = g.idGimnasio
        LEFT JOIN inscripciones i ON i.idClase = c.idClase
    ";

    $whereSql = $where ? (" WHERE " . implode(" AND ", $where)) : "";

    // TOTAL (para paginación)
    $sqlCount = "SELECT COUNT(DISTINCT c.idClase) AS total " . $baseFrom . $whereSql;
    $st = $db->prepare($sqlCount);
    $st->execute($params);
    $total = (int)($st->fetch()['total'] ?? 0);

    // FILAS 
    $sql = "SELECT
                c.*,
                g.Nombre AS nombreGimnasio,
                g.Poblacion,
                (c.CupoMax - COUNT(i.idClase)) AS CupoDisponible
            " . $baseFrom . $whereSql . "
            GROUP BY c.idClase
    ";

    if ($orden === 'ASC')      $sql .= " ORDER BY c.Nombre ASC";
    elseif ($orden === 'DESC') $sql .= " ORDER BY c.Nombre DESC";
    else                       $sql .= " ORDER BY c.DiaDelMes ASC, c.HoraInicio ASC";

    $sql .= " LIMIT $perPage OFFSET $offset"; 

    $st = $db->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();

    $cx->desconectar();

    return [
        'rows' => $rows,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'pages' => (int)ceil($total / $perPage),
    ];
}

public function leerTodos(?string $orden=null, ?int $idGimnasio=null, ?int $dia=null): array {
    $cx = new Conexion(); 
    $db = $cx->conectar();

    $sql = "SELECT 
                c.*,
                g.Nombre AS nombreGimnasio,
                g.Poblacion,
                (c.CupoMax - COUNT(i.idClase)) AS CupoDisponible
            FROM clases c
            INNER JOIN gimnasios g ON c.idGimnasio = g.idGimnasio
            LEFT JOIN inscripciones i ON i.idClase = c.idClase";

    $params = [];
    $where  = [];

    if (!empty($idGimnasio)) { $where[] = "c.idGimnasio = ?"; $params[] = $idGimnasio; }
    if (!empty($dia))        { $where[] = "c.DiaDelMes = ?";  $params[] = $dia; }

    if ($where) $sql .= " WHERE " . implode(" AND ", $where);

    $sql .= " GROUP BY c.idClase"; 

    if ($orden === 'ASC')      $sql .= " ORDER BY c.Nombre ASC";
    elseif ($orden === 'DESC') $sql .= " ORDER BY c.Nombre DESC";
    else                       $sql .= " ORDER BY c.DiaDelMes ASC, c.HoraInicio ASC";

    $st = $db->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();

    $cx->desconectar();
    return $rows;
}


    public function insertar(Clase $c): bool {
        $cx = new Conexion();
        $db = $cx->conectar();

        $st = $db->prepare(
            "INSERT INTO clases (Nombre, DiaDelMes, HoraInicio, HoraFin, CupoMax, idGimnasio)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $ok = $st->execute([
            $c->getNombre(),
            $c->getDiaDelMes(),
            $c->getHoraInicio(),
            $c->getHoraFin(),
            $c->getCupoMax(),
            $c->getIdGimnasio()
        ]);

        $cx->desconectar();
        return $ok;
    }

    public function buscarPorId(int $id): ?array {
        $cx = new Conexion();
        $db = $cx->conectar();

        $st = $db->prepare("SELECT * FROM clases WHERE idClase = ?");
        $st->execute([$id]);
        $row = $st->fetch();

        $cx->desconectar();
        return $row ?: null;
    }

    public function actualizar(array $d): bool {
        $cx = new Conexion();
        $db = $cx->conectar();

        $st = $db->prepare(
            "UPDATE clases
             SET Nombre = ?, DiaDelMes = ?, HoraInicio = ?, HoraFin = ?, CupoMax = ?, idGimnasio = ?
             WHERE idClase = ?"
        );

        $ok = $st->execute([
            $d['Nombre'],
            $d['DiaDelMes'],
            $d['HoraInicio'],
            $d['HoraFin'],
            $d['CupoMax'],
            $d['idGimnasio'],
            $d['idClase']
        ]);

        $cx->desconectar();
        return $ok;
    }

    public function borrar(int $id): bool {
        $cx = new Conexion();
        $db = $cx->conectar();

        $st = $db->prepare("DELETE FROM clases WHERE idClase = ?");
        $ok = $st->execute([$id]);

        $cx->desconectar();
        return $ok;
    }
    public function leerPorGimnasio(int $idGimnasio): array {
    $cx = new Conexion();
    $db = $cx->conectar();

    $st = $db->prepare("
        SELECT 
            c.*,
            g.Nombre AS nombreGimnasio,
            g.Poblacion
        FROM clases c
        INNER JOIN gimnasios g ON c.idGimnasio = g.idGimnasio
        WHERE c.idGimnasio = ?
        ORDER BY c.DiaDelMes ASC, c.HoraInicio ASC
    ");

    $st->execute([$idGimnasio]);
    $rows = $st->fetchAll();

    $cx->desconectar();
    return $rows;
}

}
