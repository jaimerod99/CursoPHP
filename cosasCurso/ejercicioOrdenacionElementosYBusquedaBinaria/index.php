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
    echo "<h2>Numeros burbuja ordenados</h2>"; 
    $numeros=[3,2,1,7,5,6,9,4,8];
    
    for($i=0;$i<count($numeros)-1;$i++){
        for($j=0;$j<count($numeros)-1;$j++){
            if($numeros[$j]>$numeros[$j+1]){
                 $temp=$numeros[$j];
                $numeros[$j]=$numeros[$j+1];
                $numeros[$j+1]=$temp;
            }
        }
    }
    foreach ($numeros as $num){
        echo $num;
    }
    echo "<h2>Numeros menor ordenados</h2>"; 
    $numeros2=[3,2,1,7,5,6,9,4,8];
    for($i=0;$i<count($numeros2);$i++){
        $min=$i;
        for($j=$i+1;$j<count($numeros2);$j++){
            if($numeros2[$j]<$numeros2[$min]){
                $min=$j;
            }
        }
        $temp = $numeros2[$i];
        $numeros2[$i] = $numeros2[$min];
        $numeros2[$min] = $temp;
    }
    foreach ($numeros as $num){
        echo $num;
    }
    echo "<h2>Numeros llave ordenados</h2>"; 
    $numeros3=[3,2,1,7,5,6,9,4,8];
    for($i=0;$i<count($numeros3);$i++){
        $key=$numeros3[$i];
        $j=$i-1;
        while($j>0 && $key<$numeros3[$j]){
            $numeros3[$j+1]=$numeros[$j];
            $j--;
        }
        $numeros3[$j+1]=$key;

    }
    foreach ($numeros as $num){
        echo $num;
    }
    echo "<h2>Busqueda binaria</h2>";
    $inicio=0;
    $fin=count($numeros3)-1;
    $valor=2;
    while($inicio<=$fin){
        $medio=($inicio+$fin)/2;
        if($numeros3[$medio]==$valor){
            echo "<h5>Encontrado</h5>";
            break;
        }
        if($numeros3[$medio]<$valor){
            $inicio=$medio+1;
        }
        if($numeros3[$medio]>$valor){
            $fin=$medio+-1;
        }

    }
    ?>
</body>
</html>