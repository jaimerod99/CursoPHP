<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['info'])) {

        // Recuperar el JSON enviado
        $json = $_POST['info'];

        // Decodificar de JSON a array PHP
        $array = json_decode($json, true);

        echo "<h2>Datos recibidos:</h2>";
        echo "<pre>";
        print_r($array);
        echo "</pre>";
    }
}
?>
