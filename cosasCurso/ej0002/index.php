<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Prueba de alerta</title>
</head>
<body>
   <?php
    $nombre="Jaime";
    echo "Hola , mi nombre es\t".$nombre. ", encantado </br>";
    $num1=5;
    $num2= 3;
    echo "La suma de ".$num1." + ".$num2." es igual a ".$num1+$num2;
    echo "<br>Hola $nombre </bodybr>";
    define("PI",3.141516);
    const ciudad="Valladolid";
    echo var_dump($nombre);
    echo "<br>";
    $i=5;
    echo ($i++);
    $j=5;
    echo (++$j);
    function sumar($num1,$num2){
        $suma=$num1+$num2;
        return $suma;
    }
    echo "<br>".sumar($num1,$num2);
    ?>

</body>
</html>
