<?php 
ini_set('display_errors',1);
error_reporting(E_ALL);
session_start();
if(!isset($_SESSION['numero'])){
$_SESSION['numero']=0;
}
$numero=$_SESSION['numero'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contar visitas con sesiones</title>
</head>
<body>
    <form action="procesarDato.php" method="POST">
        <p>Número de visitas <?php echo $numero ; ?><p>
        <button type="submit" name="enviar" value="sumar">Enviar visita</button>
        <button type="submit" name="enviar" value="resetear">Reiniciar visita</button>
    </form>
</body>
</html>