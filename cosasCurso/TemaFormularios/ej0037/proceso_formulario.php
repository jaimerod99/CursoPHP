<?php 
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if(!isset($_POST["nombre"]) || empty($_POST["nombre"]) ){
        echo "<script>alert('Error nombre vacío');
        window.location.href='index.html';
        
        </script>";
        exit();
    }else{
        $nombre=$_POST["nombre"];
        $valorIngresos=$_POST["ingresos"];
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
<?php if($valorIngresos<3):?> 
<h2>No pagas impuestos <?php echo $nombre ?></h2>
<?php endif; ?>
<?php if($valorIngresos>2):?> 
<h2>A pagar impuestos <?php echo $nombre ?></h2>
<?php endif; ?>
<button ><a href="index.html">Volver</a></button>
</body>
</html>