<?php
session_start();
require_once __DIR__ . '/../../config/auth.php';
require_admin();

require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/ClaseDAO.php';
require_once __DIR__ . '/../../dao/GimnasioDAO.php';
require_once __DIR__ . '/../../models/Clase.php';

$dao = new ClaseDAO();
$gymDao = new GimnasioDAO();
$gyms = $gymDao->leerTodos();
$errors = [];

if (!empty($_POST['btnAlta'])) {
  $Nombre = trim($_POST['Nombre'] ?? '');
  $DiaDelMes = (int)($_POST['DiaDelMes'] ?? 0);
  $HoraInicio = $_POST['HoraInicio'] ?? '';
  $HoraFin = $_POST['HoraFin'] ?? '';
  $CupoMax = (int)($_POST['CupoMax'] ?? 20);
  $idGimnasio = (int)($_POST['idGimnasio'] ?? 0);

  if ($Nombre==='') $errors[]='Nombre obligatorio';
  if ($DiaDelMes < 1 || $DiaDelMes > 31) $errors[]='Día 1..31';
  if ($HoraInicio==='' || $HoraFin==='') $errors[]='Horario obligatorio';
  if ($HoraFin <= $HoraInicio) $errors[]='Hora fin debe ser mayor';
  if ($idGimnasio<=0) $errors[]='Selecciona gimnasio';

  if (!$errors) {
    $dao->insertar(new Clase($Nombre,$DiaDelMes,$HoraInicio,$HoraFin,$CupoMax,$idGimnasio));
    header("Location: principalClases.php"); exit;
  }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Alta clase</title><link rel="stylesheet" href="../../css/style.css"></head>
<body>
<?php require_once __DIR__ . '/../../inc/header.php'; ?>
<main>
<div class="form-box">
  <h1>Alta de clase</h1>
  <?php if ($errors): ?><div class="notice"><?php foreach ($errors as $e) echo "• ".h($e)."<br>"; ?></div><?php endif; ?>
  <form method="post">
    <div class="form-row"><label>Nombre</label><input name="Nombre" value="<?= h($_POST['Nombre'] ?? '') ?>"></div>
    <div class="form-row"><label>Día del mes</label><input name="DiaDelMes" type="number" min="1" max="31" value="<?= h($_POST['DiaDelMes'] ?? '') ?>"></div>
    <div class="form-row"><label>Hora inicio</label><input name="HoraInicio" type="time" value="<?= h($_POST['HoraInicio'] ?? '') ?>"></div>
    <div class="form-row"><label>Hora fin</label><input name="HoraFin" type="time" value="<?= h($_POST['HoraFin'] ?? '') ?>"></div>
    <div class="form-row"><label>Cupo máximo</label><input name="CupoMax" type="number" min="1" value="<?= h($_POST['CupoMax'] ?? '20') ?>"></div>
    <div class="form-row">
      <label>Gimnasio</label>
      <select name="idGimnasio">
        <option value="">Selecciona…</option>
        <?php foreach ($gyms as $g): ?>
          <option value="<?= (int)$g['idGimnasio'] ?>" <?= ((string)($_POST['idGimnasio']??'')===(string)$g['idGimnasio'])?'selected':'' ?>>
            <?= h($g['Nombre']) ?> (<?= h($g['Poblacion']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <input type="submit" name="btnAlta" value="✅ Guardar">
    <a href="principalClases.php">↩️ Volver</a>
  </form>
</div>
</main>
<?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body></html>
