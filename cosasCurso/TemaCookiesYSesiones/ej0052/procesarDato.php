<?php 
ini_set('display_errors',1);
error_reporting(E_ALL);
session_start();
if($_SERVER["REQUEST_METHOD"]==="POST"){
    
    if($_POST['enviar']=="sumar"){
        $_SESSION['numero']++;
        header('Location:index.php');
    }
    if($_POST['enviar']=="resetear"){
        $_SESSION['numero']=0;
        session_destroy();
        header('Location:index.php');
        exit();
    }

}else{
    header('Location:index.php');
}
?>