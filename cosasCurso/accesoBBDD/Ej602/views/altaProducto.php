<!DOCTYPE html>
<html>
    <head>
        <title>ALTA EMPLEADO</title>
        <link href="../css/formulario.css" rel="stylesheet">
    </head>
    <body>
        <div class="testbox">
            <h3>Alta de Empleado</h3>
            <form action="altaProductoResult.php" method="POST">
                <br>
                <label for="nombre">Nombre producto:</label>

                <br>
                <input type="text" name="nombreP" placeholder="Nombre Producto" required>
                <br>
                <label for="apellidos">Precio Producto:</label>

                <br>
                <input type="float" name="precioP" placeholder="Escriba precio" required>
                <br>
                <label for="fecha">Fecha Caducidad:</label>

                <br>
                <input type="date" name="fecha"  required>
                <br>
                <label for="stock">Stock</label>
                <br>
                <input type="number" name="stock"  required>

                <br>
                <br>
                <input type="submit" value="Crear">
                <br>
                <br>
                <a href="../index.php"  class="button">Volver</a>
            </form>
        </div>	
    </body>
</html>

