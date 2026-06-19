<?php
ini_set('display_errors',1);
error_reporting(E_ALL); 
session_start();

if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito']=[];
}
$arrayCarrito=$_SESSION['carrito'];
if($_SERVER["REQUEST_METHOD"]==="POST"){
if($_POST['action']==="compra1"){
    array_push($arrayCarrito,[$_POST['producto1'],$_POST['precio1']]);
}
else if($_POST['action']==="compra2"){
    array_push($arrayCarrito,[$_POST['producto2'],$_POST['precio2']]);
}
$_SESSION['carrito']=$arrayCarrito;
header('Location:index.php');
exit();
}
?>