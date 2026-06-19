<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rellenar array con 10 enteros,pares e impares</title>
</head>
<body>
    <?php 
    $arrayNumeros=[];
    function rellenarArray(){
        for( $i=0;$i<10;$i++){
        $array[$i]=rand(1,10);

            }
            return $array;
        }
    $arrayGenerado=rellenarArray($arrayNumeros);
    function mostrarArrayCompleto($array){
        foreach($array as $key=>$value){
            echo "<p>El número con índice $key es $value</p>";
        }
    }
    echo "<h4>Mostrar array completo</h4>";
    echo mostrarArrayCompleto($arrayGenerado);
        echo "<h4>Mostrar resultado media de los pares</h4>";
    function calculoMediaPar($array){
        $media=0;
        $contador=0;
         for( $i=0;$i<10;$i++){
            if($i%2==0 || $i==0){
                $media+=$array[$i];
                $contador++;
            }

         }
         return $media/$contador;
    }
    echo "La media de los pares es de ".calculoMediaPar($arrayGenerado);
    echo "<p>Mostrar números impares</p>";
    function mostrarElementosImparesArray($array){
        for($i=1;$i<count($array);$i+=2){
             echo "<p>El número con índice $i es $array[$i]</p>";
        }
    }
    mostrarElementosImparesArray($arrayGenerado);
    ?>
    
</body>
</html>