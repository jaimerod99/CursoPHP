<?php
session_start();
require_once __DIR__ . '/../../config/auth.php';
require_user();

require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/ClaseDAO.php';
require_once __DIR__ . '/../../dao/GimnasioDAO.php';
require_once __DIR__ . '/../../dao/SocioDAO.php';

require_once __DIR__ . '/../../dao/InscripcionDAO.php';
$socioDao = new SocioDAO();
$perfil = $socioDao->buscarPerfilPorId((int)$_SESSION['user_id']);

$claseDao = new ClaseDAO();
$gymDao = new GimnasioDAO();
$inscDao = new InscripcionDAO();

$gyms = $gymDao->leerTodos();
$ordenar = $_GET['ordenar'] ?? null;
$idGimnasio = !empty($_GET['idGimnasio']) ? (int)$_GET['idGimnasio'] : null;
$dia = !empty($_GET['dia']) ? (int)$_GET['dia'] : null;

if (!empty($_POST['btnApuntar'])) {
  $idClase = (int)($_POST['idClase'] ?? 0);
  if ($idClase > 0) $inscDao->apuntar((int)$_SESSION['user_id'], $idClase);

  // volver a la misma página y filtros 
  $qs = $_GET;
  $redirect = 'area.php' . (empty($qs) ? '' : ('?' . http_build_query($qs)));
  header("Location: $redirect");
  exit;
}


/* $clases = $claseDao->leerTodos($ordenar, $idGimnasio, $dia); */
$page = !empty($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 2; 

$result = $claseDao->leerPaginado($page, $perPage, $ordenar, $idGimnasio, $dia);
$clases = $result['rows'];
$totalPages = $result['pages'];

$mis = $inscDao->misClases((int)$_SESSION['user_id']);
?>



<!doctype html><html lang="es">
<head><meta charset="utf-8"><title>Mi zona</title><link rel="stylesheet" href="../../css/style.css"></head>
<body>
<?php require_once __DIR__ . '/../../inc/header.php'; ?>
<main>

<div class="notice">
  <h1>Zona de socio</h1>
  <p>Aquí puedes ver horarios y apuntarte a clases.</p>
</div>
<?php
$fotoUrl = '../../uploads/' . ($perfil['Foto'] ?? '');
$fotoExiste = !empty($perfil['Foto']) && file_exists(__DIR__ . '/../../uploads/' . $perfil['Foto']);
?>

<div class="profile-card">
  <div class="profile-left">
    <?php if ($fotoExiste): ?>
      <img class="avatar-lg" src="<?= h($fotoUrl) ?>" alt="Foto de perfil">
    <?php else: ?>
      <div class="avatar-lg avatar-fallback">👤</div>
    <?php endif; ?>
  </div>

  <div class="profile-right">
    <div class="profile-kicker">SESION INICIADA</div>
    <div class="profile-name"><?= h($perfil['Nombre'] ?? 'Socio') ?></div>
    <div class="profile-sub">Gestiona tus clases y horarios desde aquí.</div>
  </div>
</div>

<table>
  <thead>
    <tr><th colspan="7"><h1>CLASES DISPONIBLES</h1></th></tr>
    <tr>
      <th colspan="7" class="left">
        <form method="get">
          <input type="submit" value="🔎 Filtrar" name="btnbuscar">
          <a href="area.php">🔄 Ver todas</a>
          <select name="idGimnasio">
            <option value="">Todos los gimnasios</option>
            <?php foreach ($gyms as $g): ?>
              <option value="<?= (int)$g['idGimnasio'] ?>" <?= ($idGimnasio==(int)$g['idGimnasio'])?'selected':'' ?>>
                <?= h($g['Nombre']) ?> (<?= h($g['Poblacion']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <input type="number" name="dia" min="1" max="31" placeholder="Día" value="<?= h((string)($dia ?? '')) ?>">
          <a href="area.php?ordenar=ASC">↑ Ord ASC</a>
          <a href="area.php?ordenar=DESC">↓ Ord DESC</a>
        </form>
      </th>
    </tr>
    <tr>
      <th>ID</th><th>Clase</th><th>Día</th><th>Inicio</th><th>Fin</th><th>Gimnasio</th><th>Acción</th>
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
        <td><?= h($c['nombreGimnasio']) ?> <span class="badge"><?= h($c['Poblacion']) ?></span></td>
        <td>
          <form method="post" style="display:inline">
            <input type="hidden" name="idClase" value="<?= (int)$c['idClase'] ?>">
            <input type="submit" name="btnApuntar" value="➕ Apuntarme">
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php if ($totalPages > 1): ?>
  <div class="pager">
    <?php
      $qs = $_GET;             
      unset($qs['page']);    
      for ($p=1; $p <= $totalPages; $p++):
        $qs['page'] = $p;
        $url = 'area.php?' . http_build_query($qs);
    ?>
      <a class="<?= ($p==$page)?'active':'' ?>" href="<?= h($url) ?>"><?= $p ?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>
<table>
  <thead>
    <tr><th colspan="7"><h1>MIS CLASES</h1></th></tr>
    <tr><th>Clase</th><th>Día</th><th>Inicio</th><th>Fin</th><th>Gimnasio</th><th>Inscrito</th><th>Acción</th></tr>
  </thead>
  <tbody>
    <?php foreach ($mis as $c): ?>
      <tr>
        <td><?= h($c['Nombre']) ?></td>
        <td class="right"><?= (int)$c['DiaDelMes'] ?></td>
        <td class="right"><?= h(substr($c['HoraInicio'],0,5)) ?></td>
        <td class="right"><?= h(substr($c['HoraFin'],0,5)) ?></td>
        <td><?= h($c['nombreGimnasio']) ?> <span class="badge"><?= h($c['Poblacion']) ?></span></td>
        <td><?= date('d/m/Y H:i', strtotime($c['FechaInscripcion'])) ?></td>
        <td>
          <form method="post" action="desapuntar.php" style="display:inline">
            <input type="hidden" name="idClase" value="<?= (int)$c['idClase'] ?>">
            <input type="submit" name="btnDesapuntar" value="➖ Quitar">
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$mis): ?>
      <tr><td colspan="7">No tienes clases apuntadas todavía.</td></tr>
    <?php endif; ?>
  </tbody>
</table>


</main>
<?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body></html>
