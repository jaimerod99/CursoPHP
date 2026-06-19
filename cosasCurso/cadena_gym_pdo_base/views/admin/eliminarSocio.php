<?php
session_start();
require_once __DIR__ . '/../../config/auth.php';
require_admin();

require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../dao/SocioDAO.php';
$dao = new SocioDAO();

$id = (int)($_GET['id'] ?? 0);
$row = $dao->buscarPorId($id);
if (!$row) { header("Location: principalSocios.php"); exit; }

if (!empty($_POST['btnBorrar'])) {
  $dao->borrar($id);
  header("Location: principalSocios.php"); exit;
}
?>
<!doctype html><html lang="es">
<head><meta charset="utf-8"><title>Eliminar socio</title><link rel="stylesheet" href="../../css/style.css"></head>
<body>
<?php require_once __DIR__ . '/../../inc/header.php'; ?>
<main>
<div class="form-box">
  <h1>Confirmar borrado</h1>
  <p>¿Seguro que quieres borrar el socio <strong><?= h($row['Nombre']) ?></strong> (ID <?= (int)$id ?>)?</p>
  <form method="post">
    <input type="submit" name="btnBorrar" value="🗑️ Sí, borrar">
    <a href="principalSocios.php">❌ Cancelar</a>
  </form>
</div>
</main>
<?php require_once __DIR__ . '/../../inc/footer.php'; ?>
</body></html>
