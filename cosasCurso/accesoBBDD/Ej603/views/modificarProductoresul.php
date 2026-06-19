<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <title>ACTUALIZAR producto RESULTADO</title>
        <link href="css/formulario.css" rel="stylesheet">
    </head>
    <body>

    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
            require_once __DIR__ . '/../dao/ProductoDAO.php';
            $producto = new Producto($_POST['nombreProducto'], $_POST['precioProducto'], $_POST['fechaProducto'], $_POST['stockProducto'],$_POST['idProducto']);
            $productoDAO = new ProductoDAO();
            $resultado = $productoDAO->actualizarProducto($producto);
            if ($resultado) {
                echo "Alta con exito <br/><br/>";
                echo "Los datos del producto introducidos son:<br/><br/>";
                echo "Nombre: " . $_POST['nombreProducto'] . "<br/>";
                echo "Precio:" . $_POST['precioProducto'] . "<br/>";
                echo "Fecha: " . $_POST['fechaProducto'] . "<br/>";
                echo "Stock:" . $_POST['stockProducto'] . "<br/>";
            } else {
                echo "Error en el alta<br>";
            }
        }
        ?>
        <a href="../index.php">Volver</a>

    </body>
</html>
