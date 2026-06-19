<?php
session_start();
require_once __DIR__ . '/../../config/auth.php';
require_admin();

require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/SocioDAO.php';
require_once __DIR__ . '/../../dao/GimnasioDAO.php';

$dao = new SocioDAO();
$gymDao = new GimnasioDAO();
$gyms = $gymDao->leerTodos();

$id = (int)($_GET['id'] ?? 0);
$row = $dao->buscarPorId($id);
if (!$row) {
  header("Location: principalSocios.php");
  exit;
}

$errors = [];
if (!empty($_POST['btnSave'])) {
  $d = [
    'IdSocio' => $id,
    'Nombre' => trim($_POST['Nombre'] ?? ''),
    'DNI' => trim($_POST['DNI'] ?? ''),
    'Email' => trim($_POST['Email'] ?? ''),
    'CuotaMensual' => (float)($_POST['CuotaMensual'] ?? 0),
    'FechaAlta' => $_POST['FechaAlta'] ?? '',
    'idGimnasio' => (int)($_POST['idGimnasio'] ?? 0),
  ];
  if ($d['Nombre'] === '') $errors[] = 'Nombre obligatorio';
  if ($d['DNI'] === '') $errors[] = 'DNI obligatorio';
  if (!filter_var($d['Email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email no válido';
  if ($d['FechaAlta'] === '') $errors[] = 'Fecha alta obligatoria';
  if ($d['idGimnasio'] <= 0) $errors[] = 'Selecciona gimnasio';
  $fotoNombre = null;
$reemplazaFoto = false;

if (!empty($_FILES['Foto']['name'])) {
  if ($_FILES['Foto']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "Error subiendo la foto";
  } else {
    $tmp = $_FILES['Foto']['tmp_name'];
    $size = (int)$_FILES['Foto']['size'];

    if ($size > 2 * 1024 * 1024) {
      $errors[] = "La foto supera 2MB";
    } else {
      // Si NO está la extensión fileinfo en MAMP
      $ext = strtolower(pathinfo($_FILES['Foto']['name'], PATHINFO_EXTENSION));
      $allowedExt = ['jpg','jpeg','png','webp'];

      if (!in_array($ext, $allowedExt)) {
        $errors[] = "Formato no permitido (solo jpg/png/webp)";
      } else {
        $dir = __DIR__ . "/../../uploads";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $fotoNombre = "socio_" . time() . "_" . bin2hex(random_bytes(4)) . "." . ($ext === 'jpeg' ? 'jpg' : $ext);
        $dest = $dir . "/" . $fotoNombre;

        if (!move_uploaded_file($tmp, $dest)) {
          $errors[] = "No se pudo guardar la foto";
          $fotoNombre = null;
        } else {
          $reemplazaFoto = true;
        }
      }
    }
  }
}

  if (!$errors) {
  // Actualiza con foto si se sube nueva
  $ok = $dao->actualizarConFoto($d, $fotoNombre);

 
  if ($ok && $reemplazaFoto) {
    $anterior = $row['Foto'] ?? null; 
    if (!empty($anterior)) {
      $pathAnterior = __DIR__ . "/../../uploads/" . $anterior;
      if (is_file($pathAnterior)) @unlink($pathAnterior);
    }
  }

  header("Location: principalSocios.php");
  exit;
}

}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Modificar socio</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
  <?php require_once __DIR__ . '/../../inc/header.php'; ?>
  <main>
    <div class="form-box">
      <h1>Modificar socio #<?= (int)$id ?></h1>
      <?php if ($errors): ?><div class="notice"><?php foreach ($errors as $e) echo "• " . h($e) . "<br>"; ?></div><?php endif; ?>
      <form method="post" enctype="multipart/form-data">

        <div class="form-row"><label>Nombre</label><input name="Nombre" value="<?= h($_POST['Nombre'] ?? $row['Nombre']) ?>"></div>
        <div class="form-row"><label>DNI</label><input name="DNI" value="<?= h($_POST['DNI'] ?? $row['DNI']) ?>"></div>
        <div class="form-row"><label>Email</label><input name="Email" type="email" value="<?= h($_POST['Email'] ?? $row['Email']) ?>"></div>
        <?php
        $fotoUrl = '../../uploads/' . ($row['Foto'] ?? '');
        $fotoExiste = !empty($row['Foto']) && file_exists(__DIR__ . '/../../uploads/' . $row['Foto']);
        ?>

        <div class="form-row">
          <label>Foto actual</label>
          <?php if ($fotoExiste): ?>
            <img class="avatar-lg" src="<?= h($fotoUrl) ?>" alt="Foto actual">
          <?php else: ?>
            <div class="avatar-lg avatar-fallback">👤</div>
          <?php endif; ?>
        </div>

        <div class="form-row">
          <label>Nueva foto (jpg/png/webp)</label>
          <input type="file" name="Foto" accept="image/*">
        </div>

        <div class="form-row"><label>Cuota</label><input name="CuotaMensual" type="number" step="0.01" value="<?= h($_POST['CuotaMensual'] ?? $row['CuotaMensual']) ?>"></div>
        <div class="form-row"><label>Fecha alta</label><input name="FechaAlta" type="date" value="<?= h($_POST['FechaAlta'] ?? $row['FechaAlta']) ?>"></div>
        <div class="form-row">
          <label>Gimnasio</label>
          <select name="idGimnasio">
            <?php foreach ($gyms as $g): ?>
              <option value="<?= (int)$g['idGimnasio'] ?>" <?= ((string)($_POST['idGimnasio'] ?? $row['idGimnasio']) === (string)$g['idGimnasio']) ? 'selected' : '' ?>>
                <?= h($g['Nombre']) ?> (<?= h($g['Poblacion']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <input type="submit" name="btnSave" value="💾 Guardar">
        <a href="principalSocios.php">↩️ Volver</a>
      </form>
    </div>
  </main>
  <?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body>

</html>