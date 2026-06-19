<?php
include './Models/Producto.php';
session_start();
if(!empty($_GET)){
    $idMod=$_GET['id'];
    foreach($_SESSION['arrayProductos'] as $key=>$producto){
        if($producto->getId()==$idMod){
            $productoMod=$producto;
        }
    }
    
}
if($_SERVER["REQUEST_METHOD"]==="POST" && !empty($_POST)){
    $idModP=$_POST['idOculto'];
    $nombreMod=$_POST['nombre'];
    $tipoMod=$_POST['tipo'];
    $notificacionesMod = ($_POST['notificaciones'] === 'si') ? true : false;
        $caractProductoMod=$_POST['caracteristicas']?? [];
     foreach($_SESSION['arrayProductos'] as $key=>$producto){
        if($producto->getId()==$idMod){
            $producto->setNombre($nombreMod);
            $producto->setTipo($tipoMod);
            $producto->setNotificaciones($notificacionesMod);
            $producto->setCaracteristicas($caractProductoMod);
            
        }
    }
    header('Location:index.php');
    exit();
        
}
/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Modificar Productos</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Modificar productos</h1>
        <form action="" method="POST">
            <input type="text" hidden name="idOculto" value="<?php echo $productoMod->getId() ;?>">
            <label>Nombre<input type="text" name="nombre" value="<?php echo $productoMod->getNombre(); ?>"></label>
            <label>Tipo &nbsp;<select name="tipo">
                        <option value="comida" <?php if($productoMod->getTipo()=="comida"){echo "selected";} ?>>Comida</option>
                        <option value="bebida" <?php if($productoMod->getTipo()=="bebida"){echo "selected";} ?>>Bebida</option>
                        <option value="ropa" <?php if($productoMod->getTipo()=="ropa"){echo "selected";} ?>>Ropa</option>

                </select></label>
             <label>Notificaciones: </label>
            <label>
                <input type="radio" name="notificaciones" value="si" <?php if($productoMod->getNotificaciones()){echo "checked";} ?>> Sí
            </label>
            <label>
                <input type="radio" name="notificaciones" value="no" <?php if(!$productoMod->getNotificaciones()){echo "checked";} ?>> No
            </label><br><br>
            
            <label>
            <label><p>Características:</p>
                <label>Grande   <input type="checkbox" name="caracteristicas[]" value="Grande" <?php if(array_search("Grande",$productoMod->getCaracteristicas())!==false){ echo "checked";} ?>></label>
                <label>Nuevo   <input type="checkbox" name="caracteristicas[]" value="Nuevo" <?php if(array_search("Nuevo",$productoMod->getCaracteristicas())!==false){ echo "checked";} ?>></label>
                <label>Mayores   <input type="checkbox" name="caracteristicas[]" value="Mayores" <?php if(array_search("Mayores",$productoMod->getCaracteristicas())!==false){ echo "checked";} ?>></label>

            </label>
            <button type="submit" name="accion" value="enviar">Enviar</button>
            
        </form>
        <a href="index.php" class="btn">Volver</a>
    </body>
</html>