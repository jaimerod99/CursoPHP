<?php
//require_once './config.php';
//ini_set('display_errors', 1);
//error_reporting(E_ALL);
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Acceso a datos</title>
    </head>
    <body>
        
        <?php
        
        require_once './dao/ProductoDAO.php';
        $prodDao=new ProductoDAO();
        $result=$prodDao->leerTodos();
    
       
        echo "<table>";
        echo "<tr>";
        echo "<td>idProducto</td>";
        echo "<td>Nombre Producto</td>";
        echo "<td>Precio</td>";
        echo "<td>Fecha_caducidad</td>";
        echo "<td>Stock</td>";

        echo "</tr>";
        //$resultado= leerTodos();
        foreach ($result as $key => $producto) {
            //nombreProducto,precio,fecha,cantidad,stock
            echo "<tr>";
            echo "<td>" . $producto['idProducto'] . "</td>";
            echo "<td>" . $producto['nombreProducto'] . "</td>";
            echo "<td>" . $producto['precio'] . "</td>";
            echo "<td>" . $producto['fecha_caducidad'] . "</td>";
            echo "<td>" . $producto['stock'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        ?>
        <a href="views/altaProducto.php">Alta producto</a>
    </body>
</html>
