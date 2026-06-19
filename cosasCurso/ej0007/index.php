<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array switch y match</title>
</head>
<body>
    <?php 
    $num=rand(0,6);
    $diasDeLaSemana=array("lunes","martes","miercoles","jueves","viernes","sabado","domingo");
    echo $diasDeLaSemana[$num];
    switch($num){
        case 1:
            echo "Hoy es martes";
            break;
    // etc
    }
    $resultado=match(true){
         $num<=3=>"Eres bobo",
         $num>3 => "Eres listo",
    };
    echo $resultado;
    ?>
</body>
</html>