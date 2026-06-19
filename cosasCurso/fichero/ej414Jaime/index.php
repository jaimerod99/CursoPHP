<?php
$archivo = "files/datos.txt";
// Si se ha enviado el formulario

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    if ( isset($_POST['borrar']) && $_POST['borrar'] == "Borrar contenido en el fichero") {
        // Forma 1
        /*   $fichero = fopen($archivo, "w");
        if ($fichero) {
            fwrite($fichero, "");
            fclose($fichero);
            echo "<p><b>Texto borrado correctamente.</b></p>";
        } else {
            echo "<p><b>Error al abrir el fichero.</b></p>";
        } */
        //    forma 2
        if (file_put_contents($archivo, "") !== false) {
            echo "<p><b>Texto borrado correctamente.</b></p>";
        } else {
            echo "<p><b>Error al borrar el fichero.</b></p>";
        }
    } else if(!empty($_POST['almacenar'])) {
        // Abrir el fichero en modo "a" para añadir contenido
        // $fichero = fopen($archivo, "a");
        $texto = $_POST["texto"] . "\n";



        if (file_put_contents($archivo, $texto, FILE_APPEND | LOCK_EX) !== false) {
            echo "<p><b>Texto guardado correctamente.</b></p>";
        } else {
            echo "<p><b>Error al guardar en el fichero.</b></p>";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio PHP: Manejo de Ficheros TXT</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <h2>Ejercicio PHP: Lectura y Escritura en un fichero TXT: </h2>
    <label for="texto">Nombre del fichero <b><?php echo $archivo; ?></b></label>
    <?php
    // Leer contenido del fichero
    if (file_exists($archivo)) {
        $contenido = file_get_contents($archivo);
        echo "<div class='contenido'><h4>Contenido del fichero:</h4><pre>$contenido</pre></div>";
    } else {
        echo "<div class='contenido'><h4>FICHERO NO EXISTE</h4><pre></div>";
    }
    ?>
    <br>
    <form action="" method="post">
        <label for="texto"><b>Escribe algo para añadir al fichero:</b></label><br><br>
        <textarea name="texto"></textarea><br>
        <input name="almacenar" type="submit" value="Guardar en el fichero" />
        <input name="borrar" type="submit" value="Borrar contenido en el fichero" />
    </form>



</body>

</html>