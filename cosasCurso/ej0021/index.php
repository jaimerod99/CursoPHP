<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juego cartas array</title>
</head>
<body>
    <?php 
    
    $arrayCartas=array();
    $i=0;
    while($i<7){
        $arrayCartas[$i]=rand(6,10);
        $i++;
    }
    echo "<h2>Sin ordenar</h2>";
    foreach($arrayCartas as $carta){
        echo $carta." ";
    }
  echo "<br>";
  $resultado="";
    for($i=0;$i<count($arrayCartas);$i++){

        switch($arrayCartas[$i]){
            case 6:
                // echo "<img src='imagenes/seis.PNG'/>";
                $resultado="seis";
                break; 
            case 7:
                $resultado="siete";
                // echo "<img src='imagenes/siete.PNG'/>";
                break;
            case 8:
                $resultado="ocho";

                // echo "<img src='imagenes/ocho.PNG'/>";
                break;
            case 9:
                $resultado="nueve";

                // echo "<img src='imagenes/nueve.PNG'/>";
                break;
            case 10:
                $resultado="diez";

                // echo "<img src='imagenes/diez.PNG'/>";
                break;

        }
          echo "<img src='imagenes/$resultado.PNG'/>";
    }
    
     echo "<br>";
    // Ordeno
       for($i=0;$i<count($arrayCartas)-1;$i++){
        for($j=0;$j<count($arrayCartas)-1;$j++){
            if($arrayCartas[$j]>$arrayCartas[$j+1]){
                $temp=$arrayCartas[$j];
                $arrayCartas[$j]=$arrayCartas[$j+1];
                $arrayCartas[$j+1]=$temp;
            }
        }
    }
    echo "<h2>Ordenadas</h2>";
    echo "<br>";
       foreach($arrayCartas as $carta){
        echo $carta." ";
    }
        echo "<br>";
     $resultado="";
    for($i=0;$i<count($arrayCartas);$i++){

        switch($arrayCartas[$i]){
            case 6:
                // echo "<img src='imagenes/seis.PNG'/>";
                $resultado="seis";
                break; 
            case 7:
                $resultado="siete";
                // echo "<img src='imagenes/siete.PNG'/>";
                break;
            case 8:
                $resultado="ocho";

                // echo "<img src='imagenes/ocho.PNG'/>";
                break;
            case 9:
                $resultado="nueve";

                // echo "<img src='imagenes/nueve.PNG'/>";
                break;
            case 10:
                $resultado="diez";

                // echo "<img src='imagenes/diez.PNG'/>";
                break;

        }
          echo "<img src='imagenes/$resultado.PNG'/>";
    }



    
    
    ?>
</body>
</html>