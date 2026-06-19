
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nombre']) && !empty($_POST['nombre'])) {
        $nombre = htmlspecialchars($_POST['nombre']);//sanitizar datos
        echo "¡Hola, " . $nombre . "!";
    }else {
        echo "No se han enviado datos.";
    }
    
} 
?>
<a href="index.php">Boton vuelta</a>
</body>
</html>