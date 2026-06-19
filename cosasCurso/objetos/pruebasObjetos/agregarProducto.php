<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

require_once './Models/Producto.php';
session_start();
if(!isset($_SESSION['arrayProductos'])){
    $_SESSION['arrayProductos']=[];
}
if($_SERVER["REQUEST_METHOD"]==="POST" && !empty($_POST)){
    $nomProducto=$_POST['nombre'];
    $tipoProducto=$_POST['tipo'];
         $notificaciones = ($_POST['notificaciones'] === 'si') ? true : false;
    $caractProducto=$_POST['caracteristicas']?? [];
    $nuevoProducto=new Producto($nomProducto,$tipoProducto,$notificaciones,$caractProducto);
    array_push($_SESSION['arrayProductos'],$nuevoProducto);
    header('Location:index.php');
    exit();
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
        <title>Agregrar Productos</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Agregar productos</h1>
        <form action="" method="POST">
            <label>Nombre<input type="text" name="nombre"></label>
            <label>Tipo &nbsp;<select name="tipo">
                        <option value="comida">Comida</option>
                        <option value="bebida">Bebida</option>
                        <option value="ropa">Ropa</option>

                </select></label>
             <label>Notificaciones: </label>
            <label>
                <input type="radio" name="notificaciones" value="si"> Sí
            </label>
            <label>
                <input type="radio" name="notificaciones" value="no" checked> No
            </label><br><br>
            
            <label>
            <label><p>Características:</p>
                <label>Grande   <input type="checkbox" name="caracteristicas[]" value="Grande"></label>
                <label>Nuevo   <input type="checkbox" name="caracteristicas[]" value="Nuevo"></label>
                <label>Mayores   <input type="checkbox" name="caracteristicas[]" value="Mayores"></label>

            </label>
            <button type="submit" name="accion" value="enviar">Enviar</button>
            
        </form>
        <a href="index.php" class="btn">Volver</a>
    </body>
</html>
