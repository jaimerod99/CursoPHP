<?php
// Comprobamos si existe la sesión de usuario
session_start();
if (!isset($_SESSION['usuario'])) {
    // En caso contrario devolvemos a la página index.php
    header('Location: index.php');
    die();
}
$usuario=$_SESSION['usuario']
?>
<html>
    <body>
        <!-- Saludamos -->
        <h1>Bienvenido <?= $usuario ?></h1>
        <!-- Botón para cerrar la sesión -->
        <a href="logout.php">Cerrar sesión</a>
    </body>
</html>
