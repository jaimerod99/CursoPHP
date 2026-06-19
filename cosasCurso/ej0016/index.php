<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio piedra papel o tijera</title>
    <style>
        .flex{
            display:flex;
            justify-content:space-around;
        }
        h2{
            text-align:center;
        }
    </style>
</head>
<body>
    <?php 
    $elecciones=["piedra","papel","tijera"];
    $num1=rand(0,2);
    $num2=rand(0,2);
    echo "<div class='flex'>
    <div><img src='./img/imagen$num1.jpg'></div>
    
    <div><img src='./img/imagen$num2.jpg'></div>
    
    </div>";
    echo "<div class='flex'>
    <div><p>Jugador 1 ha sacado $elecciones[$num1]</p></div>
    <div><p>Jugador 2 ha sacado $elecciones[$num2]</p></div>
    
    </div>";

    $resultado=match(true){
        $num1==0 && $num2==0=>"empate",
        $num1==1 && $num2==1=>"empate",
        $num1==2 && $num2==2=>"empate",
        $num1==0 && $num2==2=>"Gana el 1",
        $num1==1 && $num2==0=>"Gana el 1",
        $num1==2 && $num2==1=>"Gana el 1",
        $num1==0 && $num2==1=>"Gana el 2",
        $num1==2 && $num2==0=>"Gana el 2",
        $num1==1 && $num2==2=>"Gana el 2",
    };
    echo "<h2>$resultado</h2>";
    ?>
    <button type="button" onclick="(window.location='index.php')">BOTON</button>
</body>
</html>