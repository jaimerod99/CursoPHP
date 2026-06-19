<?php
session_start();
require_once __DIR__ . '/../../config/auth.php';
require_admin();

require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/SocioDAO.php';

$dao = new SocioDAO();
$ordenar = $_GET['ordenar'] ?? null;
$q = $_POST['txtbuscar'] ?? null;

if (!empty($_POST['btnbuscar']) && $q !== null) $socios = $dao->leerFiltrado($q);
else $socios = $dao->leerTodos($ordenar);
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Admin · Socios</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
  <?php require_once __DIR__ . '/../../inc/header.php'; ?>
  <main>
    <table>
      <thead>
        <tr>
          <th colspan="9">
            <h1>LISTA DE SOCIOS</h1>
          </th>
        </tr>
        <tr>
          <th><a href="panel.php">↩️ Panel</a></th>
          <form method="post" action="#">
            <th colspan="4" class="left">
              <input type="submit" value="🔎 Buscar" name="btnbuscar">
              <a href="principalSocios.php">👁️ Ver todos</a>
              <input type="text" name="txtbuscar" id="cajabuscar" placeholder="Buscar socio" autocomplete="off" value="<?php echo h($q ?? ''); ?>">
            </th>
          </form>
          <th colspan="4" class="left">
            <a href="principalSocios.php?ordenar=ASC">↑ Ord ASC</a>
            <a href="principalSocios.php?ordenar=DESC">↓ Ord DESC</a>
          </th>
        </tr>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>Nombre</th>
          <th>DNI</th>
          <th>Email</th>
          <th>Gimnasio</th>
          <th class="right">Cuota</th>
          <th>Fecha alta</th>
          <th>Acción</th>

        </tr>
      </thead>
      <tbody>
        <?php foreach ($socios as $s): ?>
          <tr>
            <td class="right"><?= (int)$s['IdSocio'] ?></td>
            <?php
            $foto = $s['Foto'] ?? null; 
            $fotoPath = __DIR__ . '/../../uploads/' . $foto;
            $fotoUrl  = '../../uploads/' . $foto;
            $fotoExiste = !empty($foto) && is_file($fotoPath);
            ?>

            <td>
              <?php if ($fotoExiste): ?>
                <img class="avatar" src="<?= h($fotoUrl) ?>" alt="Foto socio">
              <?php else: ?>
                <div class="avatar avatar-fallback">👤</div>
              <?php endif; ?>
            </td>

            <td><?= h($s['Nombre']) ?></td>
            <td><?= h($s['DNI']) ?></td>
            <td><?= h($s['Email']) ?></td>
            <td><?= h($s['nombreGimnasio']) ?></td>
            <td class="right"><?= format_num($s['CuotaMensual']) ?></td>
            <td><?= format_fecha($s['FechaAlta']) ?></td>
            <td>
              <a class="btn" href="modificarSocio.php?id=<?= (int)$s['IdSocio'] ?>">Modificar</a>
              <a class="btn" href="eliminarSocio.php?id=<?= (int)$s['IdSocio'] ?>">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
  <?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body>

</html>