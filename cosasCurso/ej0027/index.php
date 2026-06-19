<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recorrer array y mostrar valores</title>
</head>
<body>
    <?php 
    $ciudades=array("Madrid","Barcelona","Londres","New York","Los Angeles","Chicago");
    function recorrerArray($ciudades){
        foreach($ciudades as $key=>$value){
            echo "<h4>La ciudad con el índice $key tiene el nombre $value</h4>";
        }
    }
    recorrerArray($ciudades)
    
    ?>
</body>
</html>