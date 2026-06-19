<?php 
require_once './Models/Libro.php';
session_start();
if($_SERVER["REQUEST_METHOD"]==="POST" && !empty($_POST)){
    $tituloLibro=trim($_POST['titulo']);
    $autorLibro=trim($_POST['autor']);
    $anioLibro=trim($_POST['anio']);
    $libro=new Libro($tituloLibro,$autorLibro,$anioLibro); 
    array_push($_SESSION['arraylibros'],$libro);
    header('Location:index.php');
    exit();
    
}
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>ALTA LIBROS</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Agregar Libro</h1>
        <form method="POST" action=''>
            <p><label>Titulo</label></p>
       <input type="text" name="titulo" required>
            <p><label>Autor</label></p>
       <input type="text" name="autor" required>
            <p><label>Año</label></p>    
       <input type="text" name="anio" required>
       <div>
           <br>
       <button type="submit" >Enviar</button>
       </div>
        </form>
     
        <a href='index.php' class='btn'>Volver</a>
    </body>
</html>
