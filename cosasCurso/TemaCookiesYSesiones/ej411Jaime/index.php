<?php 
session_start();
if(!empty($_SESSION['visitantes'])){
    print_r($_SESSION['visitantes']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio mostrar Usuarios</title>
</head>
<body>
    <h2>Registro de visitantes</h2>

<form method="post" action="procesarvisitante.php">
    <label>Nombre del visitante:</label>
    <input type="text" name="nombre" required>
    <button type="submit" >Registrar</button>
</form>

<p>
    <a href="mostrar.php">Ver todos los visitantes</a> |
    <a href="vaciar.php">Vaciar lista</a>
</p>

</body>
</html>