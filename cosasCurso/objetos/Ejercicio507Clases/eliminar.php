<?php 
require_once './Models/Libro.php';
session_start();
if(!empty($_GET))
    $titulobuscado=$_GET['titulo'];
    //con este titulo busco en el array
    //cuando encuentro hago el unset
    foreach($_SESSION['arraylibros'] as $key=>$libro){
        if($libro->getTitulo()==$titulobuscado){
            unset($_SESSION['arraylibros'][$key]);
            break;
          
        }
    }
    $_SESSION['arraylibros']=array_values($_SESSION['arraylibros']);
    header('Location:index.php');
    exit();
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>BORRAR LIBROS</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
      
        <?php
        // put your code here
        ?>
           <a href='index.php' class='btn'>Volver</a>
    </body>
</html>
