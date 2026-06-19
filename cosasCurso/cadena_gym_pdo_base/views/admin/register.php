<?php
session_start();
require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/AdminDAO.php';
require_once __DIR__ . '/../../models/Admin.php';
$dao = new AdminDAO();
$errors = [];

if (!empty($_POST['btnRegister'])) {
  $Nombre = trim($_POST['Nombre'] ?? '');
  $Email = trim($_POST['Email'] ?? '');
  $Password = $_POST['Password'] ?? '';

  if ($Nombre==='') $errors[]='Nombre obligatorio';
  if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) $errors[]='Email no válido';
  if (strlen($Password) < 4) $errors[]='Contraseña mínimo 4 caracteres';
  if (!$errors && $dao->buscarPorEmail($Email)) $errors[]='Ese email ya existe';

  if (!$errors) {
    $hash = password_hash($Password, PASSWORD_DEFAULT);
    $dao->insertar(new Admin($Nombre,$Email,$hash));
    header("Location: login.php"); exit;
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro admin</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../../inc/header.php'; ?>
<main>
<div class="form-box">
  <h1>Registro admin</h1>
  <?php if ($errors): ?><div class="notice"><?php foreach ($errors as $e) echo "• ".h($e)."<br>"; ?></div><?php endif; ?>
  <form method="post">
    <div class="form-row"><label>Nombre</label><input name="Nombre" value="<?= h($_POST['Nombre'] ?? '') ?>"></div>
    <div class="form-row"><label>Email</label><input name="Email" type="email" value="<?= h($_POST['Email'] ?? '') ?>"></div>
    <div class="form-row"><label>Contraseña</label><input name="Password" type="password"></div>
    <input type="submit" name="btnRegister" value="✅ Crear admin">
    <a href="login.php">🛡️ Login admin</a>
  </form>
</div>
</main>
<?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body>
</html>
