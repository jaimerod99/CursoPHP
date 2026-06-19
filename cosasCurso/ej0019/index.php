<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pintar arrays</title>
</head>
<body>
<?php 
$meses = array(
    0 => "Enero",
    1 => "Febrero", 
    2 => "Marzo",
    3 => "Abril",
    4 => "Mayo",
    5 => "Junio",
    6 => "Julio",
    7 => "Agosto",
    8 => "Septiembre",
    9 => "Octubre",
    10 => "Noviembre",
    11 => "Diciembre"
);
    // COSAS PROFESORA
    //1-IMPRIMO SIN ORDENAR
		foreach ($meses as $clave => $valor) {
			echo "Clave: $clave => Valor: $valor <br>";
		}
		print "ORDENO<br>";
		//2-ORDENAR E IMPRIMIR ORDENADO
		asort($meses);
		foreach ($meses as $clave => $valor) {
			echo "Clave: $clave => Valor: $valor <br>";
		}
 
        // COSAS MIAS
        // sort($meses);
        foreach($meses as $key=>$value){
        echo "<h3>Clave: ".$key."=>Valor:".$value."</h3>";
    }
    // ordenar longitud valor
    $mesesOrden=[];
    // CORRECCIÓN: usar uasort() para mantener las claves
    // asort mantiene claves
    $mesesOrden = $meses; // copiar el array
    uasort($mesesOrden, fn($a,$b) => strlen($a)-strlen($b));
    // array_splice($meses,1,1);
    echo "</br>";
    echo "</br>";
    echo "</br>";
    echo "</br>";
    echo "</br>";
    foreach($mesesOrden as $key=>$value){
        echo "<h3>Clave: ".$key."=>Valor:".$value."</h3>";
    }
    ?>
</body>
</html>