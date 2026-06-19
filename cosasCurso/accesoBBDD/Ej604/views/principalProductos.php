<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<?php
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../dao/ProductoDAO.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);
//$prodDao = new ProductoDAO();

if (!empty($_GET)) {
    $ordenar = $_GET['ordenar'];
} else {
    $ordenar = null;
}
$prodDao = new ProductoDAO();

// Inicializar $ordenar
$ordenar = null;

// Determinar qué acción realizar
if (isset($_POST['btnVerTodos'])) {

    $ordenar = null;
    $resultado = $prodDao->leerTodos($ordenar);
} elseif (isset($_POST['btnbuscar'])) {
    $resultado = $prodDao->leerProductosFiltrado($_POST['txtbuscar']);
    $valor = $_POST['txtbuscar'];
} elseif (isset($_POST['btnordenar'])) {
    $resultado = $prodDao->ordenarProductosFecha();
} elseif (isset($_GET['ordenar'])) {

    $ordenar = $_GET['ordenar'];
    $resultado = $prodDao->leerTodos($ordenar);
} else {
    // Por defecto, sin ordenar (o con orden por idProducto que ya está en el DAO)
    $resultado = $prodDao->leerTodos($ordenar);
}
?>
<html>
    <title>CRUD Abarrotes</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../images/logo.png">
    <body>
        <?php require_once __DIR__ . '/../inc/header.php'; ?>
        <table>
            <thead>
                <tr>
                    <th colspan="8"><h1>LISTA DE PRODUCTOS</h1></th></tr>
                <tr>
                    <th><a href="../index.php">&#128400; Inicio</a></th>
            <form method="POST" action="#">
                <th colspan="3">

                    <input type="submit" value="&#128270; Buscar" name="btnbuscar">
                    <input type="submit" value="&#128270; Ver todos" name="btnVerTodos">
                    <?php echo "<input type='text' name='txtorden' id='orden' value='$ordenar'>" ?>

                    <input type="text" name="txtbuscar" id="cajabuscar" placeholder="Buscar producto" autocomplete="off" value="<?php echo $valor ?? ""; ?>" ></th>

                </th>
                <th colspan="2">
                    <input type="submit" value="&#8593; Ord ASC" name="btnordenar">
            </form>
            <th colspan="2">
                <?php echo "<a href='alta.php'>&#10010; Alta</a>"; ?>
            </th>
        </tr>
        <tr>
            <th>Id</th>
            <th>Nombre
                <?php
                echo "<a id='ordenar' href='principalProductos.php?ordenar=ASC'><span style='font-size:16px; cursor:pointer;'>↑</span>";
                echo "<a id='ordenar2' href='principalProductos.php?ordenar=DESC'><span style='font-size:16px; cursor:pointer;'>↓</span>";
                ?>
            </th>
            <th>Precio</th>
            <th>Fecha Caducidad</th>
            <th>Stock</th>
            <th>Categoria</th>
            <th colspan="2">Acción</th>
        </tr>
    </thead>
    <tbody>

        <?php
        foreach ($resultado as $producto) {
            echo "<tr>";
            echo "<td>" . $producto['idProducto'] . "</td>";
            echo "<td>" . $producto['nombreProducto'] . "</td>";
            $numero = sprintf("%.2f", $producto['precio']);
            echo "<td>" . $numero . "</td>";
            $fecha = date("d/m/Y", strtotime($producto['fecha_caducidad']));
            echo "<td>" . $fecha . "</td>";
            echo "<td>" . $producto['stock'] . "</td>";
            echo "<td>" . $producto['nombreCategoria'] . "</td>";

            echo "<td><a href='modificarProducto.php?id=" . $producto['idProducto'] . "' class='btn'>Modificar</a></td>";
            echo "<td><a href='eliminarProducto.php?id=" . $producto['idProducto'] . "' class='btn'>Eliminar</a></td>";

            echo "</tr>";
        }
        ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>

</body>
</html>
