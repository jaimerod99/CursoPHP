<?php
 
session_start();
$telefono = $_POST["telefono"];
 
$_SESSION['telefono'] = $telefono;
 

    // echo "<br> Este dato no es numerico";
    header( "Location: index.php");
 

 
?>