<?php
session_start();

// Datos de ejemplo (en producción usar BD + password_hash)
$usuario_correcto = "admin";
$password_correcta = "1234";
$tiempo = time() - $_SESSION['inicio'];


if (time() - $_SESSION['inicio'] < 2) {
    die("❌ Envío demasiado rápido (bot)");
}
// Validar CAPTCHA
if (!isset($_POST['captcha']) || $_POST['captcha'] != $_SESSION['captcha']) {
    die("❌ CAPTCHA incorrecto <br><a href='login.php'>Volver</a>");
}

// Validar login
if ($_POST['usuario'] === $usuario_correcto && $_POST['password'] === $password_correcta) {
    $_SESSION['login'] = true;
    $_SESSION['usuario'] = $_POST['usuario'];
    header("Location: panel.php");
    exit;
} else {
    echo "❌ Usuario o contraseña incorrectos <br><a href='login.php'>Volver</a>";
}
?>