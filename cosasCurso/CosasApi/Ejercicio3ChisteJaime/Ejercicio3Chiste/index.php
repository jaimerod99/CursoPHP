<?php
include './Model/Chiste.php';
$url = "https://api.chucknorris.io/jokes/random";
$response = file_get_contents($url);
?>
<!DOCTYPE html>
<html>
<head>
    <title>ACCESO API</title>
</head>
<body>
    <h2>Chiste Chuck Norris</h2>

    <?php
    if ($response === false) {
        echo "Error al obtener datos de la API.";
    } else {
        $data = json_decode($response, true);
        
        if (isset($data)) {
            // Creamos el objeto pasando el array al constructor
            $joke = new ChuckNorrisJoke($data);

            // Accedemos a los datos mediante los Getters
            echo "<h3>" . $joke->getValue() . "</h3>";
            echo "<img src='" . $joke->getIconUrl() . "'  />";
            echo "<p><strong>ID:</strong> " . $joke->getId() . "</p>";
            echo "<p><strong>Publicado:</strong> " . $joke->getCreatedAt() . "</p>";
        } else {
            echo "No se pudieron obtener los datos.";
        }
    }
    ?>
</body>
</html>