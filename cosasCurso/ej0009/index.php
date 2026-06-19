<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparar randoms</title>
</head>
<body>
    <!-- <p>aaa</p> -->
    <?php 
    $num1=rand(1,100);
    $num2=rand(1,100);
    $resultado=match(true){
        $num1<$num2=>"Número 2 es mayor que Número 1",
        $num1>$num2=>"Número 1 es mayor que Número 2",
        $num1==$num2=>"Número 2 es igual al Número 1",
    };
    echo "El número 1 es $num1 y el número 2 es $num2, 
    por lo que el resultado es $resultado";
    ?>
</body>
</html>