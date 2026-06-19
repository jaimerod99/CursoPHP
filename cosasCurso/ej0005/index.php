<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables y función</title>
</head>
<body>
    <?php 
    $nombre="Jaime";
    $numero=11;
    $dinero=5.5;
    $inteligente=true;
    echo "Me llamo $nombre <br> , mi numero es $numero <br>, en el banco $dinero <br> y mi inteligencia es $inteligente";
    function rico($numero):bool{
        if($numero<12){
            return false;
        }else{
            return true;
        }
    };
    echo rico($numero)
    ?>
</body>
</html>