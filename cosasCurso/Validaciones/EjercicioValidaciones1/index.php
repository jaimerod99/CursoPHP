
<?php
require_once './util/Validacion.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Formulario de Validación</title>
    </head>
    <body>
        <!--fechas-->
        <!--devolver año-->
        <?php echo date("Y"); ?>
        <!--formatear Y en mayuscula saca 4-->
        <?php echo date("m/d/Y"); ?>
        <?php
        $hoy = date("d/m/Y");
        //mismo constructor, se puede poner new DateTime(date("d/m/Y"))
        $fechaFin = new DateTime($hoy);
        $fechaNacimiento = new DateTime("01/01/2009");
        $diferencia = $fechaFin->diff($fechaNacimiento);
        echo "Diferencia en dias ".$diferencia->days." dias<br>";
        echo "Diferencia en meses ".$diferencia->m." meses<br>";
        echo "Diferencia en años ".$diferencia->y." años<br>";
        echo "Diferencia en dias ".$diferencia->format('%R%a')." dias<br>";
        ?>
        <form action="procesar.php" method="POST">
            <label>Email:*</label><br>
            <input type="text" name="email" ><br><br>

            <label>Dirección IP:*</label><br>
            <input type="text" name="ip" ><br><br>

            <label>Número entero (0 a 120):*</label><br>
            <input type="number" name="numero"  ><br><br>

            <label>Precio decimal (2 decimales):*</label><br>
            <input type="float" name="precio" step="0.01" ><br><br>

            <label>Telefono:*</label><br>
            <input type="number" name="telefono"  ><br><br>

            <label>Telefono Fijo:*</label><br>
            <input type="number" name="telefonoFijo"  ><br><br>

            <label>Codigo Postal:*</label><br>
            <input type="number" name="codigoPostal"  ><br><br>


            <label>Nombre:*</label><br>
            <input type="text" name="nombre"><br><br>

            <label>dni:*</label><br>
            <input type="text" name="dni" ><br><br>

            <label>Fecha:*</label><br>
            <input type="date" name="fecha" ><br><br>



            <button type="submit">Enviar</button>
            <button type="reset">Limpiar</button>
        </form>

    </body>
</html>