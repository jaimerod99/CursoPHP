<?php
session_start();
require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/SocioDAO.php';
$socioDao = new SocioDAO();
$error = null;

if (!empty($_POST['btnLogin'])) {
  $Email = trim($_POST['Email'] ?? '');
  $Password = $_POST['Password'] ?? '';
  $u = $socioDao->buscarPorEmail($Email);
  if ($u && password_verify($Password, $u['PasswordHash'])) {
    $_SESSION['user_id'] = (int)$u['IdSocio'];
    header("Location: ../user/area.php"); exit;
  } else $error = "Credenciales incorrectas";
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login socio</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../../inc/header.php'; ?>
<main>
<div class="form-box">
  <h1>Login socio</h1>
  <?php if ($error): ?><div class="notice"><?= h($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="form-row"><label>Email</label><input name="Email" type="email"></div>
    <div class="form-row"><label>Contraseña</label><input name="Password" type="password"></div>
    <input type="submit" name="btnLogin" value="🔓 Entrar">
    <a href="register.php">➕ Registrarme</a>
  </form>
</div>
</main>
<?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body>
</html>
