<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio array mayor y menor y media</title>
</head>
<body>
    <?php 
    $i=0;
    $arrayNum=[];
    while($i<5){
        $num=rand(1,10);
        array_push($arrayNum,$num);
        $i++;
    };
    foreach ($arrayNum as $num){
        echo $num." ";
    };
    $numMayor=$arrayNum[0];
    $numMenor=$arrayNum[0];
    $media=0;
    for ($i = 0; $i < count($arrayNum); $i++) {
    if ($arrayNum[$i] > $numMayor) {
        $numMayor = $arrayNum[$i];
    }
    if ($arrayNum[$i] < $numMenor) {
        $numMenor = $arrayNum[$i];
    }
    $media += $arrayNum[$i];
};
// para el sumatorio se puede usar array_sum
    echo "<h4>El número mayor es $numMayor</h4>";
    echo "<h4>El número menor es $numMenor</h4>";
    echo "<h4>La media es de ".$media/count($arrayNum)."</h4>";
    print "<h4>Máximo con max ".max($arrayNum)."</h4>";
    print "<h4>Máximo con max ".min($arrayNum)."</h4>";
     echo "<h4>La media  con función es de ".array_sum($arrayNum)/count($arrayNum)."</h4>";
    
    ?>
</body>
</html>