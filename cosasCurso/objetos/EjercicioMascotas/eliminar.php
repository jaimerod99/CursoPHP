<?php 
require_once'./Models/Mascotas.php';
session_start();
if(!empty($_GET)){
    $idEliminar=$_GET['id'];
    foreach($_SESSION['mascotas'] as $key=>$mascota){
        if($mascota->getId()==$idEliminar){
            $mascotaEliminar=$mascota;
           
        }
    }
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $idBorrar=$_POST['idOculto'];
    foreach($_SESSION['mascotas'] as $key=>$mascota){
        if($mascota->getId()==$idBorrar){
            $mascotaEliminar=$mascota;
           unset($_SESSION['mascotas'][$key]);
            $_SESSION['mascotas']=array_values($_SESSION['mascotas']);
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
        <title>Eliminar Mascota</title>
    </head>
    <body>
        <h2>Eliminar Mascota</h2>
        <p>¿Desea eliminar a <?php echo $mascotaEliminar->getNombre();?>?</p>
        <form method="POST" action="">
            <input type="text" hidden name="idOculto" id="idOculto" value="<?php echo $mascotaEliminar->getId();  ?>">
            <button type="submit">Si,eliminar</button>
        </form>
        <a href="index.php">Volver</a>
    </body>
</html>
