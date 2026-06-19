<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo IMC</title>
</head>
<body>
    <h1>Cálculo del índice de masa corporal</h1>
    <p>Actualice la página para mostrar un nuevo cálculo</p>
    <?php

    $altura=rand(150,200)/100;
    $peso=rand(50,100);
    function calculoIMC($dato1,$dato2){
        $resultadoIMC=$dato1/pow($dato2,2);
        echo "<h2>Con un peso de $dato1 kg y una altura de {$dato2} m , el IMC es ".round($resultadoIMC,2);
    }
    calculoIMC($peso,$altura);

 
  
    ?>
    <p></p>
</body>
</html>