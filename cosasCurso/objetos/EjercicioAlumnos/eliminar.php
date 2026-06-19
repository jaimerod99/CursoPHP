<?php 
require_once'./Models/Alumno.php';
session_start();
if(!empty($_GET)){
    $idEliminar=$_GET['id'];
    foreach($_SESSION['alumnos'] as $key=>$alumno){
        if($alumno->getId()==$idEliminar){
            $alumnoEliminar=$alumno;
        }
    }
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
        $idEl=$_POST['idOculto'];
         foreach($_SESSION['alumnos'] as $key=>$alumno){
        if($alumno->getId()==$idEl){
            unset($_SESSION['alumnos'][$key]);
            $_SESSION['alumnos']=array_values($_SESSION['alumnos']);
            header('Location:index.php');
            exit();
        }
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
        <title>Eliminar alumno</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h2>¿Desea eliminar a <?php echo $alumnoEliminar->getNombre(); ?>?</h2>
        <form method="POST" action="" >
            <input type="text" name="idOculto" id="idOculto" hidden value="<?php echo $alumnoEliminar->getId(); ?>">
            <button type="submit" name="accion" value="eliminar">Si, eliminar</button
        </form>
        <a href="index.php" class="btn">Volver</a>
    </body>
</html>
