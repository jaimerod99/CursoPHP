
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda</title>
</head>
<body>
<h1>Productos disponibles</h1>
<form action="procesarCompra.php" method="post" style="display:inline;">
<ul>
    <li>
            <input type="text"          name="producto1" value="manzanas">
            <input type="number"  name="precio1" value="1">
            <button type="submit" name='action' value="compra1">Comprar</button>
    </li>
    <li>
            <input type="text"          name="producto2" value="peras">
            <input type="number"  name="precio2" value="2">
            <button type="submit" name='action' value="compra2">Comprar</button>
    </li>
</ul>
</form>
<p><a href="verCarrito.php">Ver carrito</a></p>
<p><a href="vaciarcarrito.php">Vaciar carrito</a></p>
</body>
</html>