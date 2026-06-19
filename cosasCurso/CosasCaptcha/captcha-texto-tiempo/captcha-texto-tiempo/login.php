<?php
session_start();
$codigo = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 6);
$_SESSION['captcha'] = $codigo;
// devuelve el tiempo en segundos
$_SESSION['inicio'] = time();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
</head>
<body>

<h2>Iniciar sesión</h2>

<form method="post" action="validar.php">
    Usuario:<br>
    <input type="text" name="usuario" required><br><br>

    Contraseña:<br>
    <input type="password" name="password" required><br><br>

    <p>
Escribe este código:
<span style="
    font-size:22px;
    letter-spacing:5px;
    transform:rotate(-3deg);
    display:inline-block;
">
<?= $codigo ?>
</span>
</p>
    <input type="text" name="captcha" required><br><br>

    <button type="submit">Entrar</button>
</form>

</body>
</html>
