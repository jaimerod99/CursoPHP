<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operaciones aritméticas</title>
</head>
<body>
    <?php
    $num1=rand(1,100);
    $num2=rand(1,100);
    print "Numero 1 $num1 <br>";
    print "Numero 2 $num2 <br>";
    echo "Suma ".$num1+$num2."<br>";
    echo "Resta ".$num1-$num2."<br>";
    echo "Multiplicacion ".$num1*$num2."<br>";
    echo "Divison ".round($num1/$num2,2)."<br>";
    ?>
</body>
</html>