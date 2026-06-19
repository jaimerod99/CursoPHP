<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
include_once 'Persona.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $nombre=trim($_POST['nombre']);
    $edad=trim($_POST['edad']);
    $telefono=trim($_POST['telefono']);
    $persona1=new Persona($nombre,$edad,$telefono);

}else{
    header('Location:index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <p><label>Nombre<input type="text" name="nombre" required></label></p>
        <p><label>Edad<input type="number" name="edad" required></label></p>
        <p><label>Telefono<input type="number" name="telefono" required></label></p>
        <button type="submit">Enviar</button>      
    </form>
    <?php 
    if($persona1){
            echo $persona1->mostrarDatos();

    }
    ?>
</body>
</html>