<?php 
  session_start();
if(empty($_POST)){
header('Location:index.php');
}else{
    if(empty($_POST['numero']) || !isset($_SESSION['numero'])){
        $_SESSION['numero']=0;
    }else{
        $_SESSION['numero']=$_POST['numero'];
    }
        if($_POST['enviar']=='sumar'){
        $_SESSION['numero']++;
        }else if($_POST['enviar']=='restar'){
        $_SESSION['numero']--;
        }
}
$numero=$_SESSION['numero'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 407 Sesiones</title>
</head>
<body>
    <form action="." method="post">
        <input type="number" name="numero" value=<?php echo $numero;  ?>>
        <button type="submit" name="enviar" value="enviar">Enviar</button>
        <button type="submit" name="enviar" value="sumar" >+</button>
        <button type="submit" name="enviar" value="restar">-</button>
    </form>
</body>
</html>