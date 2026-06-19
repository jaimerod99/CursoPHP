<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays asociativos ordenar</title>
</head>
<body>
    <?php 
    $stock_productos=[
        "A45"=>15,
        "B10"=>250,
        "C99"=>5,
        "D01"=>150
    ];
 
    // array_push($stock_productos,"E50"=>75)
    $stock_productos["E50"]=75;
    echo "<h2>Array añadiendo</h2>";
       print_r($stock_productos);
       $elemento=array_search("5",$stock_productos);
       if(!$elemento){
        echo "<h3>No encontrado</h3>";
       };
         echo "<h2>Array Borrando</h2>";
       unset($stock_productos[$elemento]);
        print_r($stock_productos);
       
        echo "<h2>Array Ordenado clave ascendente</h2>";
        ksort($stock_productos);
        print_r($stock_productos);
        echo "<h2>Array Ordenado clave descendente</h2>";
        krsort($stock_productos);
        print_r($stock_productos);
        echo "<h2>Array Ordenado valor ascendente</h2>";
        asort($stock_productos);
        print_r($stock_productos);
        echo "<h2>Array Ordenado valor descendente</h2>";
        arsort($stock_productos);
        print_r($stock_productos);

    ?>
</body>
</html>