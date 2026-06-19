<?php
require_once'./Models/Persona.php';
require_once './util/Validador.php';
session_start();
if(!isset($_SESSION['personas'])){
    header('Location:index.php');
    exit();
}
if($_SERVER["REQUEST_METHOD"]==="POST" && !empty($_POST)){
    $nombreP=trim($_POST['nombre']);
    $edadP=$_POST['edad'];
    $generoP=$_POST['genero'] ?? 'Otro';
    $activoP=$_POST['activo'] ?? 0;
    $observacionesP=$_POST['observaciones'];
    if(empty($nombreP)){
        echo "<script>alert('Nombre vacío');window.location.href='index.php';</script>";
        exit();
    }else if(!Validador::numValidador($edadP)){
         echo "<script>alert('Edad debe ser mayor que 0 y como máximo 120');window.location.href='index.php';</script>";
        exit();
    }else{
        $nuevaPersona=new Persona($nombreP,$edadP,$generoP,$activoP,$observacionesP);
        array_push($_SESSION['personas'],$nuevaPersona);
        header('Location:index.php');
        exit();
    }
}

?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Agregar persona</title>
         <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Alta de  persona</h1>
        <form method="POST" action="" class="formulario">
            <p<<label>Nombre <input type="text" name="nombre" id="nombre" ></label></p>
            <p><label>Edad <input type="number" name="edad" id="edad" required></label></p>
            <p><label>Genero <select name="genero">
                            <option value="seleccione" disabled selected>Seleccione</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>

                    </select></label></p>
            <p><label><input type="checkbox" name="activo">Activo</label></p>
            <p><label>Observaciones</p></label> <p><textarea name="observaciones" cols="15" rows="5"></textarea></p>
        <button type="submit" class="btn">Enviar</button>
        <button type="reset" class="btn">Limpiar</button>
        <a href="index.php" class="btn">Volver</a>

        </form>
        <?php
        // put your code here
        ?>
       
    </body>
</html>
