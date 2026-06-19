<html>
<head>
        <title>ELIMINAR PRODUCTO RESULTADO</title>
        <link href="css/formulario.css" rel="stylesheet">
</head>
<body>
        <div class="testbox">
<?php
if (!isset($_GET["id"])) {
    echo "No se ha podido borrar porque no hay dni";
}
else {
        $id = $_GET["id"];
          require_once __DIR__ . '/../dao/ProductoDAO.php';
            $prodDao=new ProductoDAO();
		$resultado = $prodDao->borrar($id);
        if ($resultado){
            //eliminado con exito
            echo "Eliminado con exito<br>";
        }
        else {
            echo "Error al eliminar el registro";
        }
   }
    ?>

    <a href="principalProductos.php"  class="button">Volver</a>
    </div>
</body>
</html>
