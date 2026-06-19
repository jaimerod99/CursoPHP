<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Socio.php';

class SocioDAO {
   public function insertar(Socio $socio, ?string $foto = null): bool {
    $cx = new Conexion(); 
    $db = $cx->conectar();

    $sql = "INSERT INTO socios (Nombre,DNI,Email,PasswordHash,CuotaMensual,FechaAlta,idGimnasio,Foto)
            VALUES (?,?,?,?,?,?,?,?)";

    $st = $db->prepare($sql);
    $ok = $st->execute([
        $socio->getNombre(),
        $socio->getDNI(),
        $socio->getEmail(),
        $socio->getPasswordHash(),
        $socio->getCuotaMensual(),
        $socio->getFechaAlta()->format('Y-m-d'),
        $socio->getIdGimnasio(),
        $foto 
    ]);

    $cx->desconectar();
    return $ok;
}
public function actualizarConFoto(array $d, ?string $foto = null): bool {
  $cx = new Conexion(); 
  $db = $cx->conectar();

  if ($foto !== null) {
    $st = $db->prepare("UPDATE socios
      SET Nombre=?, DNI=?, Email=?, CuotaMensual=?, FechaAlta=?, idGimnasio=?, Foto=?
      WHERE IdSocio=?");
    $ok = $st->execute([
      $d['Nombre'], $d['DNI'], $d['Email'], $d['CuotaMensual'],
      $d['FechaAlta'], $d['idGimnasio'], $foto, $d['IdSocio']
    ]);
  } else {
    $st = $db->prepare("UPDATE socios
      SET Nombre=?, DNI=?, Email=?, CuotaMensual=?, FechaAlta=?, idGimnasio=?
      WHERE IdSocio=?");
    $ok = $st->execute([
      $d['Nombre'], $d['DNI'], $d['Email'], $d['CuotaMensual'],
      $d['FechaAlta'], $d['idGimnasio'], $d['IdSocio']
    ]);
  }

  $cx->desconectar();
  return $ok;
}

public function buscarPerfilPorId(int $id): ?array {
  $cx = new Conexion(); 
  $db = $cx->conectar();

  $st = $db->prepare("SELECT Nombre, Foto FROM socios WHERE IdSocio=?");
  $st->execute([$id]);
  $row = $st->fetch();

  $cx->desconectar();
  return $row ?: null;
}


    public function buscarPorEmail(string $email): ?array {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("SELECT * FROM socios WHERE Email=?");
        $st->execute([$email]);
        $row = $st->fetch();
        $cx->desconectar();
        return $row ?: null;
    }

    public function leerTodos(?string $orden=null): array {
        $cx = new Conexion(); $db = $cx->conectar();
        $sql = "SELECT s.*, g.Nombre AS nombreGimnasio
                FROM socios s INNER JOIN gimnasios g ON s.idGimnasio=g.idGimnasio";
        if ($orden === 'ASC') $sql .= " ORDER BY s.Nombre ASC";
        elseif ($orden === 'DESC') $sql .= " ORDER BY s.Nombre DESC";
        else $sql .= " ORDER BY s.IdSocio ASC";
        $st = $db->query($sql);
        $rows = $st->fetchAll();
        $cx->desconectar();
        return $rows;
    }

    public function leerFiltrado(string $q): array {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("SELECT s.*, g.Nombre AS nombreGimnasio
                            FROM socios s INNER JOIN gimnasios g ON s.idGimnasio=g.idGimnasio
                            WHERE s.Nombre LIKE ? OR s.DNI LIKE ? OR s.Email LIKE ?
                            ORDER BY s.IdSocio ASC");
        $like = "%$q%";
        $st->execute([$like,$like,$like]);
        $rows = $st->fetchAll();
        $cx->desconectar();
        return $rows;
    }

    public function buscarPorId(int $id): ?array {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("SELECT * FROM socios WHERE IdSocio=?");
        $st->execute([$id]);
        $row = $st->fetch();
        $cx->desconectar();
        return $row ?: null;
    }

    public function actualizar(array $d): bool {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("UPDATE socios SET Nombre=?, DNI=?, Email=?, CuotaMensual=?, FechaAlta=?, idGimnasio=? WHERE IdSocio=?");
        $ok = $st->execute([$d['Nombre'],$d['DNI'],$d['Email'],$d['CuotaMensual'],$d['FechaAlta'],$d['idGimnasio'],$d['IdSocio']]);
        $cx->desconectar();
        return $ok;
    }

    public function borrar(int $id): bool {
        $cx = new Conexion(); $db = $cx->conectar();
        $st = $db->prepare("DELETE FROM socios WHERE IdSocio=?");
        $ok = $st->execute([$id]);
        $cx->desconectar();
        return $ok;
    }
}
