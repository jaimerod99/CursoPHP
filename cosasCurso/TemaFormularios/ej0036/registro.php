<?php 
if($_SERVER["REQUEST_METHOD"]==="POST"){
  if(empty($_POST["Nombre"])){
    echo "<script>alert('Error nombre vacío');
    window.location.href='index.html';
    
    </script>";
    exit();
  }else{
    $nombre=$_POST['Nombre'] ;
    $email=$_POST['Email'];
    $telefono=$_POST['Telefono'];
    $lenguajes=$_POST['lenguajes'] ?? [];
    $nivelIngles=$_POST['nivelIngles'];
  }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2>Nombre <?=$nombre?></h2>
<h2>correo <?=$email?></h2>
<h2>telefono <?=$telefono?></h2>
<h2>Lenguajes</h2>
<?php  
foreach($lenguajes as $l){
    echo "<h2>$l</h2>";
}
?>
<h2>Nivel Ingles <?=$nivelIngles?></h2>
<button ><a href="index.html">Volver</a></button>
</body>
</html>