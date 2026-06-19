<?php 
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/estilos.css">
</head>
<body>
    <form action="procesarFormulario.php" method="POST" enctype="multipart/form-data" >
        <input type="file" name="archivo">
        <textarea type="text" name="textoAgregar" id=""></textarea>
        <textarea type="text" name="textoLeer" id=""><?php 
    if(isset($_SESSION['contenido'])){
    echo htmlspecialchars($_SESSION['contenido']);
    } else {
    echo '';
    } 
?></textarea>
        <button type="submit" name="accion" value="enviar">Enviar</button>
        <button type="submit" name="accion" value="leer">Leer texto</button>
        <button type="submit" name="accion" value="escribir">Agregar Texto</button>

    </form>
</body>
</html>