<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Bienvenido <?= $_SESSION['usuario'] ?></h2>
<p>Zona protegida</p>

<a href="logout.php">Cerrar sesión</a>
