<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array asociativo doble</title>
</head>
<body>
    <?php
    $datos=[
        ["nombre"=>"pepe","edad"=>25,"peso"=>80],
        ["nombre"=>"juan","edad"=>22,"peso"=>75]  
    ];
    echo $datos[0]["nombre"]." tiene ".$datos[0]["edad"]."\taños </br>" ;
    echo $datos[1]["nombre"]." pesa ".$datos[1]["peso"]."\tkilos" ;
    ?>
</body>
</html>