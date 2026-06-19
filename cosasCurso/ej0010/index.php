<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Número random</title>
</head>
<body>
    
    <?php 
    echo "<h2 style='text-align:center'>Saludo</h2>";
    echo "<h4>Actualice la página para cambiar el tamaño del saludo</h4>";
    $num=rand(1,50);
    echo "<p style='font-size:".$num."px;outline:1px solid black;width:fit-content'>!Hola¡</p>";
    ?>
</body>
</html>