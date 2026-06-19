<?php 
require_once './Models/Persona.php';
session_start();
if(!empty($_GET)){
    $idEl=$_GET['id'];
    foreach($_SESSION['personas'] as $key=>$persona){
        if($persona->getId()==$idEl){
            $personaEliminar=$persona;
        }
    }
    
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
    
    if($_POST['accion']=='eliminar'){
        $idEliminar=$_POST['idOculto'];
         foreach($_SESSION['personas'] as $key=>$persona){
        if($persona->getId()==$idEliminar){
            unset($_SESSION['personas'][$key]);
            $_SESSION['personas']=array_values($_SESSION['personas']);
            header('Location:index.php');
            exit();
            break;
        }
        }
        
    }else if($_POST['accion']=='cancelarEliminar'){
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
        <title>Eliminar Persona</title>
        <link rel="stylesheet" href="./css/estilos.css">

    </head>
    <body>
        <h1>Eliminar persona</h1>
        <h2>¿Está seguro de que desea a eliminar <?php echo $personaEliminar->getNombre(); ?> ?</h2>
        <form method="POST" action="">
            <input type="text" name="idOculto" hidden value="<?php echo $personaEliminar->getId(); ?>">
            <button type="submit" name="accion" value="eliminar">Si,eliminar</button>
            <button type="submit" name="accion" value="cancelarEliminar">Cancelar</button>

        </form>
        <?php
        // put your code here
        ?>
    </body>
</html>
