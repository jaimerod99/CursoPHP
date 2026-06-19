<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays asociativos</title>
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
    ?>
</body>
</html>