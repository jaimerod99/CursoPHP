<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/GimnasioDAO.php';
require_once __DIR__ . '/../../dao/SocioDAO.php';
require_once __DIR__ . '/../../models/Socio.php';

$gymDao = new GimnasioDAO();
$socioDao = new SocioDAO();
$gyms = $gymDao->leerTodos();
$errors = [];

if (!empty($_POST['btnRegister'])) {
  $Nombre = trim($_POST['Nombre'] ?? '');
  $DNI = trim($_POST['DNI'] ?? '');
  $Email = trim($_POST['Email'] ?? '');
  $Password = $_POST['Password'] ?? '';
  $CuotaMensual = (float)($_POST['CuotaMensual'] ?? 0);
  $idGimnasio = (int)($_POST['idGimnasio'] ?? 0);

  if ($Nombre === '') $errors[] = 'Nombre obligatorio';
  if ($DNI === '') $errors[] = 'DNI obligatorio';
  if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email no válido';
  if (strlen($Password) < 4) $errors[] = 'Contraseña mínimo 4 caracteres';
  if ($idGimnasio <= 0) $errors[] = 'Selecciona gimnasio';

  if (!$errors && $socioDao->buscarPorEmail($Email)) $errors[] = 'Ese email ya existe';

  if (!$errors) {
    $hash = password_hash($Password, PASSWORD_DEFAULT);
    $socio = new Socio($Nombre, $DNI, $Email, $hash, $CuotaMensual, date('Y-m-d'), $idGimnasio);
    $fotoNombre = null;

    if (!empty($_FILES['Foto']['name']) && $_FILES['Foto']['error'] === UPLOAD_ERR_OK) {
      $tmp = $_FILES['Foto']['tmp_name'];
      $size = (int)$_FILES['Foto']['size'];

      // valida tamaño (ej 2MB)
      if ($size > 2 * 1024 * 1024) {
        $errors[] = "La foto supera 2MB";
      } else {
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['Foto']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt)) {
          $errors[] = "Formato no permitido (solo jpg/png/webp)";
        } else {
          $dir = __DIR__ . "/../../uploads";
          if (!is_dir($dir)) mkdir($dir, 0777, true);

          $fotoNombre = "socio_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
          $dest = $dir . "/" . $fotoNombre;

          if (!move_uploaded_file($tmp, $dest)) {
            $errors[] = "No se pudo guardar la foto";
            $fotoNombre = null;
          }
        }
      }
    }

    if (!$errors) {
      $ok = $socioDao->insertar($socio, $fotoNombre);

      if (!$ok) {
        $errors[] = "No se pudo insertar el socio (insertar() devolvió false).";
      } else {
        @mail(
          $Email,
          "Bienvenido a Cadena Gym",
          "Hola $Nombre,\n\nTu cuenta se ha creado correctamente.\n\n¡Nos vemos en el gimnasio!",
          "From: no-reply@cadenagym.local\r\n"
        );

        header("Location: login.php");
        exit;
      }
    }
  }
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Registro socio</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
  <?php require_once __DIR__ . '/../../inc/header.php'; ?>
  <main>
    <div class="form-box">
      <h1>Registro de socio</h1>
      <?php if ($errors): ?>
        <div class="notice"><?php foreach ($errors as $e) echo "• " . h($e) . "<br>"; ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">

        <div class="form-row"><label>Nombre</label><input name="Nombre" value="<?= h($_POST['Nombre'] ?? '') ?>"></div>
        <div class="form-row"><label>DNI</label><input name="DNI" value="<?= h($_POST['DNI'] ?? '') ?>"></div>
        <div class="form-row"><label>Email</label><input name="Email" type="email" value="<?= h($_POST['Email'] ?? '') ?>"></div>
        <div class="form-row"><label>Contraseña</label><input name="Password" type="password"></div>
        <div class="form-row"><label>Cuota mensual</label><input name="CuotaMensual" type="number" step="0.01" value="<?= h($_POST['CuotaMensual'] ?? '0.00') ?>"></div>
        <div class="form-row">
          <label>Foto (jpg/png/webp)</label>
          <input type="file" name="Foto" accept="image/*">
        </div>

        <div class="form-row">
          <label>Gimnasio</label>
          <select name="idGimnasio">
            <option value="">Selecciona…</option>
            <?php foreach ($gyms as $g): ?>
              <option value="<?= (int)$g['idGimnasio'] ?>" <?= ((string)($_POST['idGimnasio'] ?? '') === (string)$g['idGimnasio']) ? 'selected' : '' ?>>
                <?= h($g['Nombre']) ?> (<?= h($g['Poblacion']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <input type="submit" name="btnRegister" value="✅ Crear cuenta">
        <a href="login.php">🔐 Ya tengo cuenta</a>
      </form>
    </div>
  </main>
  <?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body>

</html>