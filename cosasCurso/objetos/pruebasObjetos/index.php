<?php 
require_once './Models/Producto.php';
session_start();

?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Lista de Productos</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Lista de productos</h1>
        <a href="agregarProducto.php" class="btn">Agregar Producto</a>
        <table>
            <thead>
            <th>Id</th>
            <th>Nombre</th>
            <th>precio</th>
            <th>Tipo</th>
            <th>Notificaciones</th>
            <th>Caracteristicas</th>
            <th colspan="2">Acciones</th>

            </thead>
            <tbody>
        <?php 
        if(!empty($_SESSION['arrayProductos'])){
            foreach($_SESSION['arrayProductos'] as $indice=>$producto){
                echo "<tr>";
                echo "<td>".$producto->getId()."</td>";
                echo "<td>".$producto->getNombre()."</td>";
                echo "<td>".$producto->getPrecio()."</td>";
                echo "<td>".$producto->getTipo()."</td>";
                echo "<td>".$producto->getNotificacionesTexto()."</td>";
                $resultado=implode(',',$producto->getCaracteristicas());
                echo "<td>".$resultado."</td>";
                echo "<td><a href='modificarProducto.php?id=".$producto->getId()."' class='btn'>Modificar</a></td>";
                echo "<td><a href='eliminarProducto.php?id=".$producto->getId()."' class='btn'>Eliminar</a></td>";
             
                echo "</tr>";
            }
        }
        ?>
                    </tbody>
                    </table>
        
    </body>
</html>
