<?php 
$nombre=$_POST['nombre'];
$apellidos=$_POST['apellidos'];
$sexo=$_POST['sexo'];
$correo=$_POST['correo'];
$info=$_POST['info'];
$condiciones=$_POST['legal'];
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if(empty($nombre) || empty($apellidos) || empty($correo)){
           echo "<script>alert('Error nombre,apellidos o correo vacío');
        window.location.href='index.html';
        
        </script>";
        exit();
    }else if(strlen($nombre)>20){
         echo "<script>alert('Error nombre demasiado largo');
        window.location.href='index.html';
        
        </script>";
    }else if(strlen($apellidos)>40){
        echo "<script>alert('Error apellidos demasiado largo');
        window.location.href='index.html';
        
        </script>";
    }else if(empty($condiciones)){
         echo "<script>alert('No aceptaste condiciones');
        window.location.href='index.html';
        
        </script>";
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
    <?php 
    echo "<h2>Nombre: $nombre</h2>";
    echo "<h2>Apellidos: $apellidos</h2>";
    echo "<h2>Correo: $correo</h2>";
    if($info=="on"){
        echo "<h3>Aceptaste recibir informacion</h3>";
    }else{
             echo "<h3>Rechazaste recibir informacion</h3>";
    }
    // echo "<h2>$condiciones</h2>";
    
    ?>
    <?php if($sexo==="h"):?>
        <h2>Hombre</h2>
    <?php else:?>
            <h2>Mujer</h2>
    <?php endif;?>
    <a href="index.html">Volver</a>
</body>
</html>