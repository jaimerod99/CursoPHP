<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $semana=[
        "lunes",
        "martes",
        "miercoles",
        "jueves",
        "viernes",
        "sabado",
        "domingo"
    ];
    echo $semana[0]."</br>";
    echo $semana[3]."</br>";
    // añadir elemento
    array_push($semana,'Nuevo día');
    echo "<h4>$semana[7]</h4>";
    foreach($semana as $s){
        echo $s." ";
    }
    // modificar elemento
    $semana[6]="Dia de la Iglesia";
    echo "<h4>$semana[6]</h4>";

    // eliminar elemento
    unset($semana[7]);
    // array_splice también util
    
    // ver número de elementos
    echo "<h3>".count($semana)."</h3>";

    // ordenar array
    echo sort($semana);
    echo "</br>";

    // mostrar elementos
    foreach($semana as $s){
        echo $s." ";
    }

    // array asociativo
    $persona=[
        "nombre"=>"Juan",
        "edad"=>30,
        "ciudad"=>"Madrid"
    ];

    echo "</br>".$persona["nombre"];
    echo "</br>".$persona["edad"];
    echo "</br>".$persona["ciudad"];
    
    // prueba array con arrays
    $notas=[
        [0,1,2],
        ["cero","uno","dos"]
    ];
    echo "<h4>".$notas[1][1]."</h4>";

    $notas=[
        array(1,2,3),
        array("cero","uno","dos")
    ];
      echo "<h4>".$notas[1][2]."</h4>";


    // recorrer array
    $colores=array("rojo","verde","azul");
    // for normal
    for($x=0;$x<count($colores);$x++){
    echo "<h5>".$colores[$x]."</h5>";
    };
    
    // foreach
    $animales=['jirafa','cebra','elefante'];
    foreach($animales as $animal){
        echo $animal;
    }
    echo "<br>";
    // recorrer array asociativo
    foreach($persona as $key=>$value){
        echo " ".$key ." ".$value;
    }

    $array=[
        "lunes"=>1,
        "martes"=>2,
        "miercoles"=>3,
        "jueves"=>4
    ];
    foreach($array as $clave=>$valor){
        echo "<h4>Clave:".$clave."=>Valor:".$valor."</h4>";
    }
    // recorrer array multidimensional
    $grid = [];
    $grid[0][0] = "a";
    $grid[0][1] = "b";
    $grid[1][0] = "y";
    $grid[1][1] = "z";

    foreach ($grid as $y => $row) {
    foreach ($row as $x => $value) {
        echo "Valor en posición x=$x y y=$y: $value\n";
        }
    }
    echo "</br>";
    // funcion print_r
    $datos["nombre"]="Santiago";
    $datos["apellidos"]="Ramón y Cajal";
    print_r($datos);
    print "<p>La matriz es " . print_r($datos, true) . "</p>\n";

    // Convertir un string en un array
    $frase = 'En un lugar de la mancha';
    $arrayDeFrase = preg_split('/[\s,]+/', $frase);
    echo $arrayDeFrase[2];
    var_dump($arrayDeFrase);
    // barajar con shuffle
    // extraer rango con range
    ?>
</body>
</html>