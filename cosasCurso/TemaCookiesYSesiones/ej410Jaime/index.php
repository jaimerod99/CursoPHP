<?php 
session_start();
if(!isset($_SESSION['numeroRandom']) || !isset($_SESSION['intentos'])){
$_SESSION['numeroRandom']=rand(1,10);
$_SESSION['intentos']=5;

}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    if($_POST['envio']==='enviar'){
        if($_POST['numero_elegido']==$_SESSION['numeroRandom']){
            echo "<h4>Ganaste</h4>";
       
        }else{
            $_SESSION['intentos']--;
            if($_SESSION['intentos']<0){
                echo "<h4>Perdiste</h4>";
            //   $_SESSION['intentos']=5;
            session_unset();
            session_destroy();
            header('Location:index.php');
            exit();
    }
        }

    }else if($_POST['envio']==="resetear" ){
        // $_SESSION['intentos']=5;
        session_unset();
        session_destroy();
        header('Location:index.php');
        exit();
    }
}
$numRandom=$_SESSION['numeroRandom'];
$intentos=$_SESSION['intentos'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numero aleatorio</title>
</head>
<body>
    <form action="" method="POST">
        <p>Número random <?php echo $numRandom ;?></p>
        <input type="text" name="numero_elegido">
        <p>Número de intentos <?php echo $intentos ;?></p>
        <button type="submit" name="envio" value="enviar">Enviar</button>
        <button type="submit" name="envio" value="resetear">Reset</button>
    </form>
</body>
</html>