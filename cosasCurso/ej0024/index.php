<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suma valores array random</title>
</head>
<body>
    <?php 
    include("funcionExterna.php");

    $arrayGenerado=generaMatrizEnterosRand(10,1,2);
    recorrerArray($arrayGenerado);
    echo "Resultado suma : ".sumarElementos($arrayGenerado);
    ?>
</body>
</html>