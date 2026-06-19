<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->

<html>
    <head>
        <title>CRUD Abarrotes</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../css/style.css">
        <link rel="icon" href="../images/logo.png">
    </head>
    <body>
        <?php require_once __DIR__ . '/../inc/header.php'; 
        require_once __DIR__ . '/../dao/CategoriaDAO.php';
        
        ?>
        <form method="POST" action="altaProductoResul.php">
            <p><label>Nombre producto</label><input type="text" name="nombreProducto" id="nombreProducto"></p>

            <p><label>Precio producto</label><input type="float" name="precioProducto" id="precioProducto"></p>
            <p><label>Fecha Caducidad</label><input type="date" name="fechaProducto" id="fechaProducto"></p>
            <p><label>Stock producto</label><input type="text" name="stockProducto" id="stockProducto"></p>
            <p><label>Categoria producto</label>
                <select name="categoria" id="categoria">
                    <?php 
                    $categoriasDao=new CategoriaDAO();
                    $result=$categoriasDao->leerTodos();
                    foreach($result as $opcion){
                        echo "<option value=".$opcion['idCategoria'].">".$opcion['nombreCategoria']."</option>";
                    }
                    
                    
                    ?>
                </select>
            </p>




            <button type="submit">Enviar</button

        </form>
        <?php require_once __DIR__ . '/../inc/footer.php'; ?>
    </body>
</html>
