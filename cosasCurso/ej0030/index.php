<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión elementos de array</title>
</head>
<body>
   <?php 
   
   $animales=["Lagartija","Araña","Gato","Perro","Ratón"];
   array_push($animales,"Periquito");
    function recorrerArray($array){
        foreach($array as $animal){
        echo "<h4>$animal</h4>";
    }

   }
   echo "<br>";
 recorrerArray($animales);
//  Buscar clave de un elemento
   $clave=array_search("Araña",$animales);
  
        unset($animales[$clave]);
        echo "<br>";
        recorrerArray($animales);
        sort($animales);
        echo "<br>";
      recorrerArray($animales);
   ?> 
</body>
</html>