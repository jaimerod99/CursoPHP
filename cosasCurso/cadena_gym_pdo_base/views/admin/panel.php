<?php
require_once __DIR__ . '/../../config/auth.php';
require_admin();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel admin</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../../inc/header.php'; ?>
<main>
<div class="notice">
  <h1>Panel de administración</h1>
  <p>Gestiona clases y socios.</p>
  <a href="principalClases.php">📅 Gestionar clases</a>
  <a href="principalSocios.php">👥 Gestionar socios</a>
</div>
</main>
<?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body>
</html>
