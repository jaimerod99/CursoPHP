<?php
// pasar array en formulario
// Definimos un array PHP
$datos = array("Peras", "Manzanas","Limones");

// Convertimos el array a JSON para enviar en el hidden
$jsonDatos = json_encode($datos);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulario con array en hidden</title>
</head>
<body>

<h2>Formulario con campo oculto JSON</h2>

<form method="POST" action="procesar.php">

    <!-- Campo oculto-->
    <input type="hidden" name="info" value='<?= $jsonDatos ?>'>

    <button type="submit">Enviar por POST</button>
</form>

</body>
</html>