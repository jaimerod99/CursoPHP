<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<?php 
//ini_set('display_errors',1);
//error_reporting(E_ALL);
if(!empty($_GET)){
    require_once __DIR__ . '/../dao/ProductoDAO.php';
    $prodDao=new ProductoDAO();
    $producto=$prodDao->buscarPorId($_GET['id']);
    if(!$producto){
        echo ("Error no hay resultados para ese id");
    }
    
}
?>
<html>
    <head>
        <title>CRUD Abarrotes</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../css/style.css">
        <link rel="icon" href="../images/logo.png">
    </head>
    <body>
        
          <?php require_once __DIR__ . '/../inc/header.php'; ?>
        <form method="POST" action="modificarProductoresul.php">
            <input type="hidden" name="idProducto" value="<?php echo $producto->getIdProducto(); ?>">
            <p><label>Nombre producto</label><input type="text" name="nombreProducto" id="nombreProducto" value="<?php echo $producto->getNombreProducto(); ?>"></p>
           
            <p><label>Precio producto</label><input type="float" name="precioProducto" id="precioProducto" value="<?php echo $producto->getPrecio(); ?>"></p>
            <p><label>Fecha Caducidad</label><input type="date" name="fechaProducto" id="fechaProducto" value="<?php 
            
            echo $producto->getFecha_caducidad()->format('Y-m-d'); ?>"></p>
            <p><label>Stock producto</label><input type="text" name="stockProducto" id="stockProducto" value="<?php echo $producto->getStock(); ?>"></p>
            

            <button type="submit">Enviar</button>

        </form>
        <?php require_once __DIR__ . '/../inc/footer.php'; ?>
                    <a href="../index.php" class="btn">Volver</a>

    </body>
</html>
