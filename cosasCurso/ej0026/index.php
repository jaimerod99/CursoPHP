<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar array Asociativo de números enteros</title>
</head>
<body>
    <?php 
    function generaMatrizEnterosRand( $n, $min, $max):array{
    $nums=array();
    for($i=0;$i<$n;$i++){
        $clave=(string)("Coche ".$i);
        // $nums["$i"]=(rand($min*100,$max*100))/100;
        $nums[$clave]=(rand($min*100,$max*100))/100;
    };
    return $nums;
    };
 $nums=generaMatrizEnterosRand(10,1,10);
    // print_r($nums);
    function mostrarArray($array){
        foreach($array as $key=>$a){
            echo "<h4>Llaves: ".$key." ".$a."</h4>";
        }
    }
    mostrarArray($nums);
    ?>
</body>
</html>