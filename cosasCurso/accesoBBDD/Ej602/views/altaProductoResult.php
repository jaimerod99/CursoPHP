<html>
    <head>
        <title>ALTA PRODUCTO RESULTADO</title>
        <link href="css/formulario.css" rel="stylesheet">
    </head> 
    <body>
        <div class="textbox">

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
                require_once '../dao/ProductoDAO.php';
                $producto = new Producto($_POST['nombreP'], $_POST['precioP'], $_POST['fecha'], $_POST['stock']);
                $productoDAO = new ProductoDAO();
                $resul = $productoDAO->insertar($producto);
                if ($resul) {
                    echo "Alta con exito <br/><br/>";
                    echo "Los datos del producto introducidos son:<br/><br/>";
                    echo "Nombre: " . $_POST['nombreP'] . "<br/>";
                    echo "Precio:" . $_POST['precioP'] . "<br/>";
                    echo "Fecha: " . $_POST['fecha'] . "<br/>";
                    echo "Stock:" . $_POST['stock'] . "<br/>";
               
                }else{
                    echo "Error en el alta<br>";
                }
            }
            ?>
            <a href="../index.php">Volver</a>
        </div>
    </body>
</html>
