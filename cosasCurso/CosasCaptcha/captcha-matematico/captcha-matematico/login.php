<?php
session_start();

// CAPTCHA matemático
$a = rand(1,9);
$b = rand(1,9);
$_SESSION['captcha'] = $a + $b;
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

    ¿Cuánto es <?= $a ?> + <?= $b ?> ?<br>
    <input type="text" name="captcha" required><br><br>

    <button type="submit">Entrar</button>
</form>

</body>
</html>
