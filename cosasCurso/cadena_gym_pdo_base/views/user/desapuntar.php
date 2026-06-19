<?php
session_start();
require_once __DIR__ . '/../../config/auth.php';
require_user();

require_once __DIR__ . '/../../dao/InscripcionDAO.php';
$dao = new InscripcionDAO();

if (!empty($_POST['btnDesapuntar'])) {
  $idClase = (int)($_POST['idClase'] ?? 0);
  if ($idClase > 0) $dao->desapuntar((int)$_SESSION['user_id'], $idClase);
}
header("Location: area.php");
exit;
