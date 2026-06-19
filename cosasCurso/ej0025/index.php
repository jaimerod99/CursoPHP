<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplicacion valores array random</title>
</head>
<body>
    <?php 
    include("funcionExterna.php");

    $arrayGenerado=generaMatrizEnterosRand(10,1,2);
    recorrerArray($arrayGenerado);
     echo "Resultado multiplicacion : ".round(multiplicaElementos($arrayGenerado),2);
    ?>
</body>
</html>