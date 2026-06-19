
    <?php 
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if(empty($_POST['nombre']) || empty($_POST['pais']) || empty($_POST['mensaje'])){
        echo "<script>alert('Error datos vacíos')
        window.location.href='index.html';
        </script>";
        
        exit();
    }else{
        $nombre=$_POST['nombre'];
        $apellidos=$_POST['apellidos'];
        $correo=$_POST['correo'];
        $pais=$_POST['pais'];
        $mensaje=$_POST['mensaje'];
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
<h2>Apellidos <?=$apellidos?></h2>
<h2>correo <?=$correo?></h2>
<h2>Pais <?=$pais?></h2>
<h2>Mensaje <?=$mensaje?></h2>
</body>
</html>