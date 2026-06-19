<html>
    <head>
        <title>ALTA PRODUCTO RESULTADO</title>
        <link href="css/formulario.css" rel="stylesheet">
    </head> 
    <body>
        <div class="textbox">
<?php

require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../dao/ProductoDAO.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $nombreProducto = trim(htmlspecialchars($_POST['nombreProducto']));
    $precioProducto = trim(htmlspecialchars($_POST['precioProducto']));
    $fechaProducto = trim(htmlspecialchars($_POST['fechaProducto']));
    $stockProducto = trim(htmlspecialchars($_POST['stockProducto']));
    $categoriaProducto = trim(htmlspecialchars($_POST['categoria']));

    $nuevoProducto=new Producto($nombreProducto,$precioProducto,$fechaProducto,$stockProducto,$categoriaProducto);
    $productoDAO=new ProductoDAO();
      $resul = $productoDAO->insertar($nuevoProducto);
                if ($resul) {
                    echo "Alta con exito <br/><br/>";
                    echo "Los datos del producto introducidos son:<br/><br/>";
                    echo "Nombre: " . $_POST['nombreProducto'] . "<br/>";
                    echo "Precio:" . $_POST['precioProducto'] . "<br/>";
                    echo "Fecha: " . $_POST['fechaProducto'] . "<br/>";
                    echo "Stock:" . $_POST['stockProducto'] . "<br/>";
                    echo "Categoria:" . $_POST['idCategoria'] . "<br/>";

               
                }else{
                    echo "Error en el alta<br>";
                }
}
?>
            <a href="../index.php">Volver</a>
        </div>
    </body>
</html>
