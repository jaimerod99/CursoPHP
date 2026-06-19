<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array multidimensional añadir y borrar</title>
</head>
<body>
    <?php
    // Apartado 1
$inventario_libros = [
    [
        'id' => 101,
        'titulo' => 'Desarrollo Web en PHP',
        'autor' => 'Sanchez',
        'precio' => 45.99
    ],
    [
        'id' => 102,
        'titulo' => 'Bases de Datos con MySQL',
        'autor' => 'Gomez',
        'precio' => 35.50
    ],
    [
        'id' => 103,
        'titulo' => 'POO Avanzada',
        'autor' => 'Perez',
        'precio' => 60.00
    ]
];
$inventario_libros[3]['id']=104;
$inventario_libros[3]['titulo']='Patrones de Diseño';
$inventario_libros[3]['autor']='Perez';
$inventario_libros[3]['precio']=52.75;
print_r($inventario_libros[3]);
$nuevo_libro=array("id"=>105,"titulo"=>"Libro de la selva","autor"=>"yo","precio"=>72);
array_push($inventario_libros,$nuevo_libro);
print_r($inventario_libros[4]);
// Apartado 2
for( $i=0;$i<count($inventario_libros);$i++)
{
    $num=rand(1,10);
    $inventario_libros[$i]["stock"]=$num;
};
echo "<h4>Mostrar libros</h4>";
foreach($inventario_libros as $libro){
        echo "<h4>Libro</h4>";
    foreach($libro as $campo=>$valor){
    
        echo "<h4>$campo $valor</h4>";
    }
}
// Apartado 3
echo "<h4>Mostrar libros tras borrado</h4>";

// Buscar el índice del libro con id = 102
$elemento = null;
foreach ($inventario_libros as $indice => $libro) {
    if ($libro['id'] == 102) {
        $elemento = $indice;
        break;
    }
}

// Si se encontró, eliminar el libro
if ($elemento !== null) {
    unset($inventario_libros[$elemento]);
}

// Mostrar los libros restantes
foreach ($inventario_libros as $libro) {
    echo "<h4>Libro</h4>";
    foreach ($libro as $campo => $valor) {
        echo "<h4>$campo: $valor</h4>";
    }
}
// Apartado 4 ordenar array multidimensional
$titulos=array_column($inventario_libros,'titulo');
$autores=array_column($inventario_libros,'autor');
array_multisort($titulos,SORT_ASC,$autores,SORT_ASC,$inventario_libros);
echo "<h4>Libros ordenados por título:</h4>";
foreach ($inventario_libros as $libro) {
    echo "<p>{$libro['titulo']} - {$libro['autor']} - {$libro['precio']}€</p>";
}
?>

</body>
</html>