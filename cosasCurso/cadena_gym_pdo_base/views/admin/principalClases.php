<?php
session_start();
require_once __DIR__ . '/../../config/auth.php';
require_admin();

require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/ClaseDAO.php';
require_once __DIR__ . '/../../dao/GimnasioDAO.php';

$dao = new ClaseDAO();
$gymDao = new GimnasioDAO();
$gyms = $gymDao->leerTodos();

$ordenar = $_GET['ordenar'] ?? null;
$idGimnasio = !empty($_GET['idGimnasio']) ? (int)$_GET['idGimnasio'] : null;
$dia = !empty($_GET['dia']) ? (int)$_GET['dia'] : null;

$clases = $dao->leerTodos($ordenar, $idGimnasio, $dia);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Admin · Clases</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../../inc/header.php'; ?>
<main>
<table>
  <thead>
    <tr><th colspan="8"><h1>LISTA DE CLASES</h1></th></tr>
    <tr>
      <th><a href="../../index.php">🏠 Inicio</a></th>
      <th colspan="5" class="left">
        <form method="get">
          <input type="submit" value="🔎 Filtrar" name="btnbuscar">
          <a href="principalClases.php">🔄 Ver todas</a>
          <select name="idGimnasio">
            <option value="">Todos los gimnasios</option>
            <?php foreach ($gyms as $g): ?>
              <option value="<?= (int)$g['idGimnasio'] ?>" <?= ($idGimnasio==(int)$g['idGimnasio'])?'selected':'' ?>>
                <?= h($g['Nombre']) ?> (<?= h($g['Poblacion']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <input type="number" name="dia" min="1" max="31" placeholder="Día" value="<?= h((string)($dia ?? '')) ?>">
          <a href="principalClases.php?ordenar=ASC">↑ Ord ASC</a>
          <a href="principalClases.php?ordenar=DESC">↓ Ord DESC</a>
        </form>
      </th>
      <th colspan="2"><?php echo "<a href='altaClase.php'>➕ Alta</a>"; ?></th>
    </tr>
    <tr>
      <th>Id</th>
      <th>Nombre
        <a href="principalClases.php?ordenar=ASC">↑</a>
        <a href="principalClases.php?ordenar=DESC">↓</a>
      </th>
      <th>Día</th><th>Inicio</th><th>Fin</th><th>Cupo</th><th>Gimnasio</th><th>Acción</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($clases as $c): ?>
      <tr>
        <td class="right"><?= (int)$c['idClase'] ?></td>
        <td><?= h($c['Nombre']) ?></td>
        <td class="right"><?= (int)$c['DiaDelMes'] ?></td>
        <td class="right"><?= h(substr($c['HoraInicio'],0,5)) ?></td>
        <td class="right"><?= h(substr($c['HoraFin'],0,5)) ?></td>
        <td class="right"><?= (int)$c['CupoDisponible'] ?> / <?= (int)$c['CupoMax'] ?></td>

        <td><?= h($c['nombreGimnasio']) ?></td>
        <td>
          <a class="btn" href="modificarClase.php?id=<?= (int)$c['idClase'] ?>">Modificar</a>
          <a class="btn" href="eliminarClase.php?id=<?= (int)$c['idClase'] ?>">Eliminar</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</main>
<?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body>
</html>
