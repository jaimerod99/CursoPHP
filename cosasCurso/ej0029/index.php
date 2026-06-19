<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mezclar arrays</title>
</head>
<body>
    <?php 
    $nombres=["Lagartija","Araña","Perro","Gato","Raton"];
    $numeros=array("12","34","45","52","12");
    $cosas=["Sauce","Pino","Naranjo","Chopo","Perro","34"];
    $arrayGenerado=array_merge($nombres,$numeros,$cosas);
    print_r($arrayGenerado);

      $arrayConFor = array();
    $elementos = count($nombres) + count($numeros) + count($cosas);
 echo "<br>";
    for($i = 0; $i < $elementos; $i++) {
        if($i < count($nombres)) {
            $arrayConFor[$i] = $nombres[$i];
        } elseif($i < count($nombres) + count($numeros)) {
            $arrayConFor[$i] = $numeros[$i - count($nombres)];
        } else {
            $arrayConFor[$i] = $cosas[$i - count($nombres) - count($numeros)];
        }
    }

    print_r($arrayConFor);
    ?>
</body>
</html>